<?php

declare(strict_types=1);

namespace Mollie\Api\Hooks;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface as GuzzleClientInterface;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Utils as Psr7Utils;
use Mollie\Api\SDKConfiguration;
use Psr\Http\Message\RequestInterface;

/**
 * Custom hook ported from Mollie's other generated SDKs (see mollie-api-py's
 * MollieHooks). It validates path parameters, auto-generates an idempotency
 * key, appends a custom User-Agent suffix, and injects global fields
 * (profileId/testmode) into the request body for operations that support
 * them.
 *
 * Speakeasy's generated PHP resource methods call `beforeRequest()` with a
 * blank PSR-7 request (no headers, no body yet) and only merge the caller's
 * real headers/body into it afterwards. That means idempotency-key handling
 * and body-field injection can't safely happen in `beforeRequest()` alone:
 * doing so there would either clobber a caller-supplied idempotency key or
 * operate on an always-empty body. Instead, `beforeRequest()` resolves the
 * actual values to apply (it always runs on the SDK instance that made the
 * call) and tags the request with short-lived internal headers carrying
 * them. An `SDKInitHook`-installed Guzzle middleware (which sees the
 * fully-merged, final request on every real send attempt, including
 * retries) then reads those tags, strips them, and applies the values. The
 * middleware itself holds no SDK-instance state, so it behaves correctly
 * even when multiple SDK instances share one Guzzle client and only one of
 * their middleware objects can occupy the named handler slot at a time.
 */
class MollieHooks implements BeforeRequestHook, SDKInitHook
{
    private const FALLBACK_IDEMPOTENCY_KEY_HEADER = 'x-mollie-sdk-fallback-idempotency-key';

    private const GLOBAL_FIELDS_HEADER = 'x-mollie-sdk-global-fields';

    /** @var array<string, array<int, string>> */
    private array $globalUsage;

    public function __construct()
    {
        $this->globalUsage = GlobalUsage::load();
    }

    public function beforeRequest(BeforeRequestContext $context, RequestInterface $request): RequestInterface
    {
        $this->validatePathParameters($request);

        $request = $this->customizeUserAgent($request, $context);

        // Idempotency keys only make sense for requests that create or mutate
        // data; GET/HEAD requests must never get one auto-generated.
        if (! $this->isSafeMethod($request)) {
            // Generated once per logical call (not per retry attempt), so the
            // fallback stays stable across retries of the same request.
            $request = $request->withHeader(self::FALLBACK_IDEMPOTENCY_KEY_HEADER, $this->generateIdempotencyKey());
        }

        $fieldsToInject = $this->resolveGlobalFieldsToInject($context);
        if (! empty($fieldsToInject)) {
            // Resolved here (not in the middleware) so the correct values are
            // used even if a shared Guzzle client's middleware slot currently
            // belongs to a different SDK instance.
            $request = $request->withHeader(self::GLOBAL_FIELDS_HEADER, (string) json_encode($fieldsToInject));
        }

        return $request;
    }

    public function sdkInit(SDKConfiguration $config): SDKConfiguration
    {
        $config->defaultClient = $this->wrapClientWithMiddleware(
            $config->defaultClient ?? $config->client ?? new GuzzleClient(['timeout' => 60])
        );

        // Most resource classes send requests via `defaultClient` (re-wrapping it
        // for security per call), but Oauth.php sends directly via `client`. Wrap
        // it too when it's a plain Guzzle client; if it's already been wrapped for
        // security (an instance Speakeasy's own SecurityClient), leave it alone
        // rather than risk breaking it - OAuth endpoints don't use idempotency
        // keys or global fields anyway.
        if ($config->client instanceof GuzzleClient) {
            $config->client = $this->wrapClientWithMiddleware($config->client);
        }

        // Fail fast, mirroring mollie-api-py's Sdk.__init__: configuring
        // profileId/testmode globally only makes sense with an organization-level
        // access token. Catching this at init time is clearer than silently
        // never injecting the fields on every request.
        if (! $this->hasAccessTokenSecurity($config) && $this->hasGlobalFields($config)) {
            throw new \InvalidArgumentException(
                'Global fields like testmode and profileId can only be set when using an Access or oAuth Key.'
            );
        }

        return $config;
    }

    private function validatePathParameters(RequestInterface $request): void
    {
        $path = $request->getUri()->getPath();
        $segments = explode('/', $path);

        foreach ($segments as $index => $segment) {
            if ($index === 0 && $segment === '') {
                continue;
            }

            if (trim($segment) === '') {
                throw new \InvalidArgumentException(
                    sprintf("Invalid request: empty path parameter detected in [%s] '%s'", $request->getMethod(), $path)
                );
            }
        }
    }

    private function generateIdempotencyKey(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0F | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3F | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    private function customizeUserAgent(RequestInterface $request, BeforeRequestContext $context): RequestInterface
    {
        // Mirrors mollie-api-py's MollieHooks, which always rebuilds the
        // User-Agent header in the shape `Speakeasy/{gen} {Lang}/{langVersion}
        // {package}/{sdkVersion}`, rather than using the generated default
        // (which has no PHP version in it at all).
        $userAgent = sprintf(
            'Speakeasy/%s PHP/%s mollie/php/%s',
            $context->config->genVersion,
            PHP_VERSION,
            $context->config->sdkVersion,
        );

        $customUserAgent = $this->flattenGlobals($context->config)['customUserAgent'] ?? null;
        if (is_string($customUserAgent) && $customUserAgent !== '') {
            $userAgent .= ' '.$customUserAgent;
        }

        return $request->withHeader('user-agent', $userAgent);
    }

    /**
     * Resolves which global fields (e.g. profileId, testmode) apply to this
     * specific operation and SDK instance, using the context's own config
     * rather than any state captured on this hook object.
     *
     * @return array<string, mixed>
     */
    private function resolveGlobalFieldsToInject(BeforeRequestContext $context): array
    {
        if (empty($this->globalUsage) || ! $this->hasAccessTokenSecurity($context->config)) {
            return [];
        }

        $globals = $this->flattenGlobals($context->config);

        $fieldsToInject = [];
        foreach ($this->globalUsage as $field => $operations) {
            if (in_array($context->operationID, $operations, true) && array_key_exists($field, $globals)) {
                $fieldsToInject[$field] = $globals[$field];
            }
        }

        return $fieldsToInject;
    }

    /**
     * Mirrors mollie-api-py's can_have_global_fields(): global field
     * injection (profileId/testmode) is only valid for organization-level
     * access tokens (which all start with "access_"), regardless of which
     * security field they're configured under, including OAuth.
     */
    private function hasAccessTokenSecurity(SDKConfiguration $config): bool
    {
        if (! $config->hasSecurity()) {
            return false;
        }

        $security = $config->getSecurity();
        $token = $security->apiKey ?? $security->advancedAccessToken ?? $security->oAuth;

        return is_string($token) && str_starts_with($token, 'access_');
    }

    /**
     * Mirrors mollie-api-py's has_global_fields(): true if the caller
     * configured profileId and/or testmode globally on the SDK builder.
     */
    private function hasGlobalFields(SDKConfiguration $config): bool
    {
        $globals = $this->flattenGlobals($config);

        return array_key_exists('profileId', $globals) || array_key_exists('testmode', $globals);
    }

    /**
     * Wraps a plain Guzzle client with a middleware that finalizes the
     * idempotency key and injects global fields on the fully-merged request.
     * Non-Guzzle `ClientInterface` implementations (e.g. test doubles, or a
     * client Speakeasy has already wrapped for security) are returned as-is
     * rather than risk breaking them.
     */
    private function wrapClientWithMiddleware(GuzzleClientInterface $client): GuzzleClientInterface
    {
        if (! $client instanceof GuzzleClient) {
            return $client;
        }

        $clientConfig = $client->getConfig();
        $handlerStack = $clientConfig['handler'] ?? null;

        if (! $handlerStack instanceof HandlerStack) {
            $handlerStack = HandlerStack::create($handlerStack);
        }

        // Remove stale finalizers from a shared Guzzle client before adding this one;
        // otherwise repeated builds on the same client accumulate dead middleware.
        $handlerStack->remove('mollie-request-finalizer');
        $handlerStack->push($this->middleware(), 'mollie-request-finalizer');
        $clientConfig['handler'] = $handlerStack;

        return new GuzzleClient($clientConfig);
    }

    private function middleware(): callable
    {
        return function (callable $handler) {
            return function (RequestInterface $request, array $options) use ($handler) {
                $request = $this->applyIdempotencyKeyFallback($request);
                $request = $this->finalizeGlobalFieldInjection($request);

                return $handler($request, $options);
            };
        };
    }

    private function applyIdempotencyKeyFallback(RequestInterface $request): RequestInterface
    {
        $fallback = $request->getHeaderLine(self::FALLBACK_IDEMPOTENCY_KEY_HEADER);
        $request = $request->withoutHeader(self::FALLBACK_IDEMPOTENCY_KEY_HEADER);

        // Idempotency keys must only ever be sent on non-GET/HEAD requests,
        // whether auto-generated or supplied by the caller.
        if ($this->isSafeMethod($request)) {
            return $request->withoutHeader('idempotency-key');
        }

        if ($fallback === '') {
            return $request;
        }

        if ($request->hasHeader('idempotency-key') && $request->getHeaderLine('idempotency-key') !== '') {
            return $request;
        }

        return $request->withHeader('idempotency-key', $fallback);
    }

    private function isSafeMethod(RequestInterface $request): bool
    {
        return in_array(strtoupper($request->getMethod()), ['GET', 'HEAD'], true);
    }

    private function finalizeGlobalFieldInjection(RequestInterface $request): RequestInterface
    {
        $encodedFields = $request->getHeaderLine(self::GLOBAL_FIELDS_HEADER);
        $request = $request->withoutHeader(self::GLOBAL_FIELDS_HEADER);

        if ($encodedFields === '') {
            return $request;
        }

        $fieldsToInject = json_decode($encodedFields, true);
        if (! is_array($fieldsToInject) || empty($fieldsToInject)) {
            return $request;
        }

        $content = (string) $request->getBody();
        $body = $content !== '' ? json_decode($content, true) : [];

        if (! is_array($body)) {
            return $request;
        }

        foreach ($fieldsToInject as $field => $value) {
            if (! array_key_exists($field, $body)) {
                $body[$field] = $value;
            }
        }

        $newContent = (string) json_encode($body);

        return $request
            ->withBody(Psr7Utils::streamFor($newContent))
            ->withHeader('content-length', (string) strlen($newContent));
    }

    /**
     * Flattens the SDK's globals (stored per parameter location: queryParam,
     * header, body, ...) into a single field-name => value lookup, since
     * global field names are unique across locations.
     *
     * @return array<string, mixed>
     */
    private function flattenGlobals(SDKConfiguration $config): array
    {
        $parameters = $config->globals['parameters'] ?? [];
        $flat = [];

        foreach ($parameters as $fields) {
            foreach ($fields as $name => $value) {
                $flat[$name] = $value;
            }
        }

        return $flat;
    }
}
