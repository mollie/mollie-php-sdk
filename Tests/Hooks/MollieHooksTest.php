<?php

declare(strict_types=1);

namespace Mollie\Api\Tests\Hooks;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Mollie\Api\Hooks\BeforeRequestContext;
use Mollie\Api\Hooks\HookContext;
use Mollie\Api\Hooks\MollieHooks;
use Mollie\Api\Models\Components\Security;
use Mollie\Api\SDKConfiguration;
use Psr\Http\Message\RequestInterface;
use PHPUnit\Framework\TestCase;

class MollieHooksTest extends TestCase
{
    /**
     * Regression test for a bug where MollieHooks::wrapClientWithMiddleware()
     * pushed a new 'mollie-request-finalizer' middleware onto the
     * HandlerStack on every sdkInit() call without removing a previous one.
     * Reusing the same Guzzle client across multiple
     * Client::builder()->setClient($sharedClient) calls left stale
     * finalizers stacked, which leaked one SDK instance's global fields
     * (e.g. profileId, testmode) into another instance's request body.
     */
    public function test_sdk_init_does_not_stack_duplicate_finalizers_on_shared_client(): void
    {
        $sharedClient = new GuzzleClient();

        for ($i = 0; $i < 3; $i++) {
            $config = new SDKConfiguration();
            $config->defaultClient = $sharedClient;
            $config->client = $sharedClient;

            $config = (new MollieHooks())->sdkInit($config);

            $sharedClient = $config->defaultClient;
        }

        $handlerStack = $sharedClient->getConfig('handler');

        self::assertInstanceOf(HandlerStack::class, $handlerStack);
        self::assertSame(
            2,
            substr_count((string) $handlerStack, "Name: 'mollie-request-finalizer'"),
            'Reusing the same Guzzle client across multiple build() calls must leave exactly one finalizer on the shared HandlerStack '
            .'(HandlerStack::__toString() lists each entry twice, so 1 real entry = 2 matches).'
        );
    }

    /**
     * Regression test for a bug where two SDK instances sharing one Guzzle
     * client, each with its own profileId, could leak each other's global
     * fields: only one instance's middleware could occupy the shared,
     * fixed-name finalizer slot, so whichever instance was built last
     * silently determined the values used for every request, including
     * ones made through the other instance.
     */
    public function test_two_sdk_instances_sharing_a_client_each_use_their_own_global_fields(): void
    {
        $sharedClient = new GuzzleClient();

        $configA = $this->buildConfig($sharedClient, 'pfl_MERCHANT_A');
        $sharedClient = $configA->defaultClient;

        $configB = $this->buildConfig($sharedClient, 'pfl_MERCHANT_B');
        $sharedClient = $configB->defaultClient;

        $bodyA = $this->sendPaymentRequest($configA, $sharedClient);
        $bodyB = $this->sendPaymentRequest($configB, $sharedClient);

        self::assertSame('pfl_MERCHANT_A', $bodyA['profileId'] ?? null);
        self::assertSame('pfl_MERCHANT_B', $bodyB['profileId'] ?? null);
    }

    private function buildConfig(GuzzleClient $sharedClient, string $profileId): SDKConfiguration
    {
        $config = new SDKConfiguration();
        $config->defaultClient = $sharedClient;
        $config->client = $sharedClient;
        $config->globals = ['parameters' => ['body' => ['profileId' => $profileId]]];
        $config->securitySource = fn () => new Security(apiKey: 'access_'.$profileId);

        return (new MollieHooks())->sdkInit($config);
    }

    /**
     * @return array<string, mixed>
     */
    private function sendPaymentRequest(SDKConfiguration $config, GuzzleClient $client): array
    {
        $hookContext = new HookContext($config, 'https://api.mollie.com', 'create-payment', null, $config->securitySource);
        $beforeRequestContext = new BeforeRequestContext($hookContext);

        $request = new Request('POST', 'https://api.mollie.com/v2/payments', [], (string) json_encode([
            'amount' => ['value' => '10.00', 'currency' => 'EUR'],
        ]));
        $request = (new MollieHooks())->beforeRequest($beforeRequestContext, $request);

        $handlerStack = $client->getConfig('handler');
        $finalRequest = null;
        $handlerStack->setHandler(function (RequestInterface $req, array $options) use (&$finalRequest) {
            $finalRequest = $req;

            return Create::promiseFor(new Response(200));
        });

        ($handlerStack->resolve())($request, []);

        $decoded = json_decode((string) $finalRequest->getBody(), true);

        return is_array($decoded) ? $decoded : [];
    }
}
