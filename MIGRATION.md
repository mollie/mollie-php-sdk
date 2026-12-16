# Migrating from `mollie/mollie-api-php` to `mollie/php`

This guide covers migrating from the legacy, hand-maintained PHP client (`mollie/mollie-api-php`, v4.x) to the official Speakeasy-generated PHP SDK (`mollie/php`).

These are two different Composer packages living in two different repositories. There is no automatic upgrade path; this document walks through the conceptual and code-level differences so you can port an existing integration by hand.

## Table of contents

- [Why migrate?](#why-migrate)
- [Installation](#installation)
- [Client initialization](#client-initialization)
- [Authentication](#authentication)
- [Resources and methods](#resources-and-methods)
- [camelCase field naming](#camelcase-field-naming)
- [Request parameters](#request-parameters)
- [Pagination and listing resources](#pagination-and-listing-resources)
- [Error handling](#error-handling)
- [New features](#new-features)
- [Full resource mapping](#full-resource-mapping)

---

## Why migrate?

`mollie/php` is generated directly from Mollie's OpenAPI specification using [Speakeasy](https://www.speakeasy.com/), which means:

- **Spec-accurate coverage**: every endpoint, parameter, and response field documented in the Mollie API reference has a matching, fully typed PHP class, generated straight from the OpenAPI source rather than hand-written and kept in sync manually.
- **Typed request and response models**: every operation has a dedicated `Operations\*Request` and `Operations\*Response` class, and every request/response body is a typed class under `Models\Components` instead of an untyped array.
- **Broader resource coverage out of the box**: resources that the legacy SDK never supported (Accounts, Disputes, Draft Transfers, Invoice Templates, Reports, Tax Schemes, Transfers, Unmatched Credit Transfers, Verify Payee, Files, and more) ship from day one because they come straight from the spec.
- **Built-in retry handling**: configurable exponential backoff retries are available per-operation or SDK-wide.
- **Consistent error model**: a single `Errors\APIException` base class plus a typed `Errors\ErrorResponse` for documented API error payloads, generated the same way for every operation.
- **Generator-based auto-pagination**: list operations return a native PHP `Generator` that transparently walks every page, instead of requiring you to call a separate iterator method.
- **Built-in webhook signature verification**: an HMAC-SHA256 `SignatureValidator` ships in the SDK, the same capability the legacy SDK has, so you are not left without it.

Trade-offs to be aware of before migrating:

- The legacy SDK's convenience layer (value objects like `Money`, nested resource accessors such as `$payment->refunds()`, a `MollieApiClient::fake()` test harness, typed webhook event objects such as `PaymentLinkPaid`, and currency-formatting traits) has no equivalent in `mollie/php` today. You work directly with generated request/response DTOs and raw HTTP responses.
- The legacy SDK auto-generates an idempotency key for every mutating request by default. In `mollie/php` you pass an `idempotencyKey` string on every operation call yourself; there is no automatic generator.
- The legacy SDK's Order/Shipment endpoints were already removed in its v2-to-v3 upgrade (replaced by the Payments API, per its `UPGRADING.md`). `mollie/php` likewise has no Orders API surface, so if you still depend on the (long-deprecated) Orders API you need to move to the Payments API regardless of which SDK you use.

## Installation

| | Legacy SDK | New SDK |
|---|---|---|
| Composer package | `mollie/mollie-api-php` | `mollie/php` |
| Minimum PHP version | `^8.2` | `>=8.2` |

```bash
# Old
composer require mollie/mollie-api-php

# New
composer require "mollie/php"
```

Both packages use the same `Mollie\Api\` PSR-4 namespace rooted at `src/`, so **do not install both at the same time in the same project** — their class names collide. Fully switch over before removing the old require, or isolate the migration behind a separate branch/package boundary.

## Client initialization

The legacy SDK exposes a single `MollieApiClient` class that you instantiate directly and configure via fluent setters:

```php
// Old (mollie/mollie-api-php)
use Mollie\Api\MollieApiClient;

$mollie = new MollieApiClient();
$mollie->setApiKey('test_dHar4XY7LxsDOtmnkVtjNVWXLSlXsM');
```

The new SDK uses a builder pattern: you obtain a `ClientBuilder` from `Client::builder()`, configure it fluently, and call `->build()` to get the `Client` instance:

```php
// New (mollie/php)
declare(strict_types=1);

use Mollie\Api;
use Mollie\Api\Models\Components;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();
```

Both clients let you supply your own HTTP client:

```php
// Old — accepts a PSR-18 adapter or Guzzle client in the constructor
$mollie = new MollieApiClient($myGuzzleClient);

// New — setClient() on the builder, must be a GuzzleHttp\ClientInterface
$sdk = Api\Client::builder()
    ->setClient($myGuzzleClient)
    ->build();
```

Note the new SDK's `setClient()` is typed to `\GuzzleHttp\ClientInterface` specifically (it ships with `guzzlehttp/guzzle` as a direct dependency), whereas the legacy SDK is built around its own `HttpAdapterContract` abstraction and supports any PSR-18 client through `PSR18MollieHttpAdapter`.

## Authentication

### API key

```php
// Old
$mollie = new MollieApiClient();
$mollie->setApiKey('test_...'); // or live_...

// New
$sdk = Api\Client::builder()
    ->setSecurity(new Components\Security(apiKey: 'test_...'))
    ->build();
```

### Advanced access token / OAuth access token

The legacy SDK has a single `setAccessToken()` method for any `access_...`-prefixed OAuth token, and a `setToken()` convenience method that inspects the token prefix and calls `setApiKey()` or `setAccessToken()` for you:

```php
// Old
$mollie = new MollieApiClient();
$mollie->setAccessToken('access_...');

// or, letting the SDK detect the token type:
$mollie->setToken('test_dHar4XY7LxsDOtmnkVtjNVWXLSlXsM');
```

The new SDK's `Components\Security` class has three distinct properties: `apiKey`, `advancedAccessToken`, and `oAuth`. There is no auto-detecting `setToken()` equivalent; pick the matching property yourself:

```php
// New — organization-level / Advanced Access Token
$sdk = Api\Client::builder()
    ->setSecurity(new Components\Security(advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>'))
    ->build();
```

### OAuth (Mollie Connect)

The legacy SDK does **not** include an OAuth authorization-code flow itself: `composer.json` only *suggests* the separate `mollie/oauth2-mollie-php` package ("Use OAuth to authenticate with the Mollie API") for that. Once you have obtained an access token through that separate package (or your own OAuth2 client), you hand it to the SDK with `setAccessToken()`.

The new SDK bakes the OAuth token exchange directly into the generated client as the `$sdk->oauth` resource, with `generate()` (exchange an authorization code or refresh token for an access token) and `revoke()` operations, authenticated per-operation with HTTP Basic client credentials via `Operations\OauthGenerateTokensSecurity`:

```php
// New — generate() is a per-operation security scheme (HTTP Basic client ID/secret)
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()->build();

$body = new Operations\OauthGenerateTokensRequestBody(
    grantType: Components\OauthGrantType::AuthorizationCode,
    code: 'auth_...',
    refreshToken: 'refresh_...',
    redirectUri: 'https://example.com/redirect',
);
$requestSecurity = new Operations\OauthGenerateTokensSecurity(
    username: '<oauth_client_id>',
    password: '<oauth_client_secret>',
);

$response = $sdk->oauth->generate(
    security: $requestSecurity,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    body: $body,
);
```

Once you have the resulting access token, configure it with `new Components\Security(oAuth: $accessToken)` (the SDK's `oAuth` property is documented as holding an "OAuth2 token"; the SDK's own documentation does not explicitly spell out when to prefer `oAuth` over `advancedAccessToken` for a token obtained this way, so if your integration relies on both schemes, verify against the specific endpoint's documented security requirements).

### Global `profileId` and `testmode`

Both SDKs support organization-level credentials (OAuth / Advanced Access Tokens) needing an explicit `profileId` and `testmode` because they aren't tied to a single website profile the way a regular API key is.

```php
// Old — testmode is toggled via test(), profileId is passed per call via named filters where the endpoint supports it
$mollie->test(true);
$payments = $mollie->payments->page(filters: ['profileId' => 'pfl_...']);

// New — profileId and testmode are SDK-wide globals set once on the builder
$sdk = Api\Client::builder()
    ->setTestmode(true)
    ->setProfileId('pfl_...')
    ->setSecurity(new Components\Security(advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>'))
    ->build();
```

The new SDK's globals (`profileId`, `testmode`, `customUserAgent`) are set once at SDK initialization and automatically applied to every operation that accepts them; each operation's request object also accepts a local override (e.g. `new Operations\ListBalancesRequest(testmode: false, ...)`) which takes precedence over the global value.

## Resources and methods

### Typed request objects vs. raw arrays

The legacy SDK (as of its v4 rewrite) already moved away from untyped arrays toward typed request objects (`Mollie\Api\Http\Requests\*`) sent through `$mollie->send(...)`, while also keeping a convenience layer of endpoint-collection methods (`$mollie->payments->create([...])`) that accept plain arrays and build the typed request internally:

```php
// Old — convenience array-based call (still supported)
$payment = $mollie->payments->create([
    'description' => 'My first API payment',
    'amount' => ['currency' => 'EUR', 'value' => '10.00'],
    'redirectUrl' => 'https://webshop.example.org/order/12345/',
    'webhookUrl' => 'https://webshop.example.org/mollie-webhook/',
]);

// Old — explicit typed request object
use Mollie\Api\Http\Data\Money;
use Mollie\Api\Http\Requests\CreatePaymentRequest;

$payment = $mollie->send(new CreatePaymentRequest(
    description: 'My first API payment',
    amount: new Money(currency: 'EUR', value: '10.00'),
    redirectUrl: 'https://webshop.example.org/order/12345/',
    webhookUrl: 'https://webshop.example.org/mollie-webhook/',
));
```

The new SDK requires a fully typed request object for every call; there is no array-based convenience path:

```php
// New
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$request = new Operations\CreatePaymentRequest(
    body: new Components\PaymentRequest(
        description: 'My first API payment',
        amount: new Components\Amount(currency: 'EUR', value: '10.00'),
        redirectUrl: 'https://webshop.example.org/order/12345/',
        webhookUrl: 'https://webshop.example.org/mollie-webhook/',
    ),
);

$response = $sdk->payments->create(request: $request);

if ($response->paymentResponse !== null) {
    // handle $response->paymentResponse
}
```

Every call on the new SDK returns a dedicated `Operations\*Response` wrapper object (carrying `statusCode`, `contentType`, `rawResponse`, and a typed payload property such as `paymentResponse` or `refundResponse`), rather than returning the hydrated resource directly as the legacy SDK's endpoint-collection methods do.

### Method names: create / get / update / delete / cancel

Both SDKs use largely the same verbs, with one consistent difference: the legacy SDK exposes both `delete()` and `cancel()` as aliases for cancellable resources, while the new SDK only exposes `cancel()` for payments, subscriptions, and payouts (there is no `delete()` alias) but keeps `delete()` for genuinely deletable resources like customers, profiles, webhooks, payment links, and sales invoices. Mandates use `revoke()` on both SDKs.

| Resource | Old method (`EndpointCollection`) | New method (resource class) |
|---|---|---|
| Payments | `create()`, `get()`, `update()`, `cancel()` / `delete()` (alias) | `create()`, `get()`, `update()`, `cancel()` |
| Refunds | see "Nested vs. flat resources" below | `create()`, `get()`, `cancel()` |
| Customers | `create()`, `get()`, `update()`, `delete()` | `create()`, `get()`, `update()`, `delete()` |
| Mandates | `createFor()`/`createForId()`, `getFor()`/`getForId()`, `revokeFor()`/`revokeForId()` | `create()`, `get()`, `revoke()` (customer ID passed as a request field) |
| Subscriptions | `createFor()`, `getFor()`, `updateFor()`, `cancelFor()` | `create()`, `get()`, `update()`, `cancel()` (customer ID passed as a request field) |
| Methods | `all()`, `allEnabled()`, `get()`, `enable()`/`disable()` (method), `enable()`/`disable()` (issuer, via `MethodIssuerEndpointCollection`) | `list()`, `all()`, `get()`, `enable()`, `disable()`, `enableIssuer()`, `disableIssuer()` |
| Settlements | `get()`, `page()` (via `SettlementEndpointCollection`), plus separate `SettlementPaymentEndpointCollection`/`SettlementCaptureEndpointCollection`/`SettlementRefundEndpointCollection`/`SettlementChargebackEndpointCollection` for sub-lists | `get()`, `list()`, `getOpen()`, `getNext()`, `listPayments()`, `listCaptures()`, `listRefunds()`, `listChargebacks()` (all on one `Settlements` class) |

### Nested resources via parent objects vs. flat top-level classes

This is the most structurally significant difference between the two SDKs.

The legacy SDK's hydrated resource objects (`Mollie\Api\Resources\Payment`, `Profile`, `Subscription`, `Settlement`) expose convenience methods that perform a follow-up API call using a link embedded in the resource itself:

```php
// Old — nested call via the parent resource object
$payment = $mollie->payments->get('tr_xxx');
$refunds = $payment->refunds(); // RefundCollection, fetched via $payment->_links->refunds->href

$profile = $mollie->profiles->getCurrent();
$methods = $profile->methods();   // MethodCollection
$payments = $profile->payments(); // PaymentCollection
```

There is also a parallel set of endpoint collections that let you do the same thing without first fetching the parent object, by passing the parent's ID directly (`$mollie->paymentRefunds->createForId($paymentId, ...)`, `$mollie->paymentRefunds->pageForId($paymentId, ...)`, etc.), exposed as the `paymentRefunds`, `paymentCaptures`, `paymentChargebacks`, `customerPayments`, `profileMethods`, `settlementPayments`, `settlementCaptures`, `settlementRefunds`, `settlementChargebacks`, and `subscriptionPayments` properties on `MollieApiClient`.

The new SDK has **no resource-object convenience methods at all** (every call returns a plain response DTO, not an object with its own HTTP-calling methods). Resources that are logically "children" of another resource are instead modeled as their own flat, top-level SDK classes whose operations take the parent ID as an explicit request field:

```php
// New — flat top-level class, paymentId passed explicitly
use Mollie\Api\Models\Operations;

$response = $sdk->refunds->list(
    request: new Operations\ListRefundsRequest(paymentId: 'tr_xxx'),
);

foreach ($response as $page) {
    // $page->object->embedded->refunds, etc.
}
```

| Old (nested, via parent object or `*ForId` endpoint collection) | New (flat, paymentId/customerId as a request field) |
|---|---|
| `$payment->refunds()` / `$mollie->paymentRefunds->createForId($paymentId, ...)` / `->pageForId($paymentId, ...)` | `$sdk->refunds->create(new Operations\CreateRefundRequest(paymentId: ..., body: ...))` / `$sdk->refunds->list(new Operations\ListRefundsRequest(paymentId: ...))` |
| `$mollie->paymentCaptures->getForId($paymentId, $captureId)` / `->pageForId($paymentId, ...)` | `$sdk->captures->get(new Operations\GetCaptureRequest(paymentId: ..., captureId: ...))` / `$sdk->captures->list(...)` |
| `$mollie->paymentChargebacks->getForId($paymentId, $chargebackId)` | `$sdk->chargebacks->get(new Operations\GetChargebackRequest(paymentId: ..., chargebackId: ...))` |
| `$mollie->paymentRoutes->createForId($paymentId, ...)` | `$sdk->delayedRouting->create(new Operations\PaymentCreateRouteRequest(paymentId: ..., body: ...))` |
| `$profile->methods()` / `$mollie->profileMethods->listForId($profileId, ...)` | `$sdk->methods->list(new Operations\ListMethodsRequest(profileId: ...))` |
| `$mollie->mandates->createForId($customerId, ...)` | `$sdk->mandates->create(new Operations\CreateMandateRequest(customerId: ..., body: ...))` |
| `$mollie->subscriptions->createFor($customer, ...)` | `$sdk->subscriptions->create(new Operations\CreateSubscriptionRequest(customerId: ..., body: ...))` |
| `$mollie->customerPayments->createForId($customerId, ...)` / `$customer->createPayment(...)` | `$sdk->customers->createPayment(new Operations\CreateCustomerPaymentRequest(customerId: ..., body: ...))` *(stays nested under Customers, not flattened)* |
| `$mollie->settlementPayments->pageForId($settlementId)` | `$sdk->settlements->listPayments(new Operations\ListSettlementPaymentsRequest(settlementId: ...))` *(stays nested under Settlements, not flattened)* |
| `$mollie->paymentLinkPayments->pageForId($paymentLinkId)` | `$sdk->paymentLinks->listPayments(new Operations\GetPaymentLinkPaymentsRequest(paymentLinkId: ...))` *(stays nested under PaymentLinks, not flattened)* |

Not every parent/child relationship is flattened into its own top-level class: customer payments, payment-link payments, settlement sub-lists, and subscription payments remain methods on their parent's resource class (`Customers::createPayment()`/`listPayments()`, `PaymentLinks::listPayments()`, `Settlements::listPayments()`/`listCaptures()`/`listRefunds()`/`listChargebacks()`, `Subscriptions::listPayments()`). Refunds, Captures, Chargebacks, and delayed routing (payment routes) are the ones that became fully independent top-level classes. Check the [Available Resources and Operations](README.md#available-resources-and-operations) section of the new SDK's README for the authoritative, per-resource method list.

### Embedding related resources via the `embed` parameter

The legacy SDK's nested-resource convenience methods (`$payment->refunds()`, `$payment->captures()`, `$payment->chargebacks()`, and the reverse `$refund->payment`, `$capture->payment`, `$chargeback->payment`) each make a separate follow-up API call. The new SDK has no equivalent convenience methods (see above), but `Get payment`, `Get capture`, `Get refund`, and `Get chargeback` all accept an `embed` query parameter that returns the related resources inline in the same response, avoiding the extra round trip:

```php
// New — captures/refunds/chargebacks embedded in a single call
$response = $sdk->payments->get(
    new Operations\GetPaymentRequest(paymentId: 'tr_xxx', embed: 'captures,refunds,chargebacks'),
);

$captures = $response->paymentResponseEmbedded->embedded?->captures ?? [];
$refunds = $response->paymentResponseEmbedded->embedded?->refunds ?? [];
$chargebacks = $response->paymentResponseEmbedded->embedded?->chargebacks ?? [];

// New — the reverse direction: the parent payment embedded on a capture/refund/chargeback
$response = $sdk->refunds->get(
    new Operations\GetRefundRequest(paymentId: 'tr_xxx', refundId: 're_xxx', embed: 'payment'),
);
$payment = $response->refundResponseEmbedded->embedded?->payment;
```

Note the response wrapper property differs per operation and does not match the plain (non-embedded) response property used elsewhere in this guide: `Payments::get()` returns `paymentResponseEmbedded` (not `paymentResponse`), `Captures::get()` returns `captureResponseEmbedded`, `Refunds::get()` returns `refundResponseEmbedded`, and `Chargebacks::get()` returns `entityChargebackEmbedded`. In every case the actual embedded data sits one level deeper, under `->embedded->captures`, `->embedded->refunds`, `->embedded->chargebacks`, or `->embedded->payment` depending on the operation.

## camelCase field naming

Both SDKs use **camelCase** property and request-field names that match the Mollie API's JSON payloads directly (`webhookUrl`, `redirectUrl`, `sequenceType`, `profileId`, `createdAt`, and so on). This is unchanged between the two PHP SDKs — unlike the sibling Python SDK (which converts the same API fields to `snake_case`), there is no naming-convention translation to account for when porting PHP code.

## Request parameters

### Idempotency keys

Both SDKs support Mollie's idempotency key mechanism, but the ergonomics differ significantly.

The legacy SDK handles idempotency **automatically** for all mutating requests (POST, PATCH, DELETE) via an `ApplyIdempotencyKey` middleware: if you don't supply a key, one is generated for you by the configured `IdempotencyKeyGeneratorContract` (defaulting to `DefaultIdempotencyKeyGenerator`). You only need to intervene if you want a specific key or custom generation strategy:

```php
// Old — fully automatic by default
$payment = $mollie->payments->create([...]); // idempotency key generated and sent for you

// Old — supply your own key for this next request
$mollie->setIdempotencyKey('your_custom_key_here');
$payment = $mollie->payments->create([...]);

// Old — plug in a custom generator
$mollie->setIdempotencyKeyGenerator(new MyCustomKeyGenerator());
```

The new SDK has **no automatic idempotency key generation**. Every operation accepts an `idempotencyKey` parameter directly, and if you want one applied you must generate and pass it yourself on every mutating call:

```php
// New — you generate and pass the key explicitly, every time
$response = $sdk->payments->create(
    request: new Operations\CreatePaymentRequest(
        idempotencyKey: '123e4567-e89b-12d3-a456-426', // e.g. a UUID you generate
        body: new Components\PaymentRequest(/* ... */),
    ),
);
```

### `testmode` / `profileId` per request

The legacy SDK accepts a `testmode` boolean as a trailing argument (or embedded in the filters/payload array) on most endpoint-collection methods, and `profileId` as a filter where the underlying endpoint supports it. The new SDK exposes `testmode` and `profileId` as explicit, named constructor arguments on the relevant `Operations\*Request` classes, which can override the SDK-wide global set at `Client::builder()` time (see [Authentication](#authentication) above).

## Pagination and listing resources

The two SDKs take fundamentally different approaches to pagination.

### Legacy SDK: cursor collections and a separate lazy iterator

List methods (`page()`) return a `*Collection` object. Most of these extend `CursorCollection`, which exposes `hasNext()` / `next()` (and `hasPrevious()` / `previous()`) to manually walk pages:

```php
// Old — manual cursor-based pagination
$payments = $mollie->payments->page(limit: 50);

while ($payments !== null) {
    foreach ($payments as $payment) {
        // handle $payment
    }

    $payments = $payments->hasNext() ? $payments->next() : null;
}
```

For convenience, every list-capable endpoint collection also offers a `getAutoIterator()` method that returns a `LazyCollection` (a PHP `IteratorAggregate` backed by a generator), which walks every page automatically:

```php
// Old — automatic pagination via the lazy iterator
foreach ($mollie->payments->getAutoIterator(limit: 50) as $payment) {
    // handle $payment, pages are fetched transparently as you iterate
}
```

### New SDK: `Generator`-based auto-pagination, no manual loop needed

Every list operation (`list()`, `all()`, `listPayments()`, etc.) returns a native PHP `Generator` that already yields one full `Operations\*Response` object per page, fetching subsequent pages as you iterate:

```php
// New — iterate the Generator directly; pages are fetched automatically
$responses = $sdk->balances->list(
    request: new Operations\ListBalancesRequest(currency: 'EUR', limit: 50),
);

foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle $response->object (the page's typed response body)
    }
}
```

There is no manual `hasNext()`/`next()` equivalent exposed to the caller in the new SDK: the `Generator` itself encapsulates that logic internally, fetching the next page by calling `next()` on the previous page's response object until no further page is available.

## Error handling

### Legacy SDK: a granular exception hierarchy

All request-level failures ultimately extend `Mollie\Api\Exceptions\RequestException`, with `ApiException` as the subclass raised for API error responses (it carries the parsed error `_links`, a `plainMessage`, and a `raisedAt` timestamp). On top of that, the SDK ships a set of more specific exceptions for common HTTP failure classes: `UnauthorizedException`, `ForbiddenException`, `NotFoundException`, `MethodNotAllowedException`, `RequestTimeoutException`, `TooManyRequestsException`, `ServerException`, `ServiceUnavailableException`, plus client-side exceptions such as `InvalidAuthenticationException`, `MissingAuthenticationException`, `InvalidSignatureException` (webhooks), `ValidationException`, `JsonParseException`, `NetworkRequestException` / `RetryableNetworkRequestException`, `UntrustedUrlException`, and `IncompatiblePlatformException`.

```php
// Old
use Mollie\Api\Exceptions\ApiException;

try {
    $payment = $mollie->payments->get('tr_xxx');
} catch (ApiException $e) {
    echo $e->getMessage();
    echo $e->getDocumentationUrl(); // from the API's _links.documentation, if present
}
```

### New SDK: a generated `APIException` plus a typed `ErrorResponse`

Every operation either returns a response object or throws. By default, any non-2xx response raises `Errors\APIException`, which exposes `$message`, `$statusCode`, `$rawResponse` (the PSR-7 response), and `$body` (raw response content). When an operation documents a specific error shape (as most Mollie endpoints do, for the standard `application/hal+json` error payload), the SDK instead throws an `Errors\ErrorResponseThrowable`, produced from a typed `Errors\ErrorResponse` (via its `toException()` method), carrying the parsed, typed error payload (`status`, `title`, `detail`, `field`, `links`) instead of just a status code and raw body.

```php
// New
use Mollie\Api\Models\Errors;

try {
    $response = $sdk->payments->get(new Operations\GetPaymentRequest(paymentId: 'tr_xxx'));
} catch (Errors\ErrorResponseThrowable $e) {
    // handle the typed, documented error payload
    throw $e;
} catch (Errors\APIException $e) {
    // handle any other (undocumented / network-layer) API error
    echo $e->message;
    echo $e->statusCode;
    throw $e;
}
```

There is no equivalent to the legacy SDK's per-status-code exception subclasses (`NotFoundException`, `UnauthorizedException`, etc.) in the new SDK; you inspect `$e->statusCode` on the generic `APIException`, or catch the operation-specific `ErrorResponse` type documented in each resource's README.

## New features

### Webhook signature validation

Both SDKs ship HMAC-SHA256 webhook signature verification:

```php
// Old
use Mollie\Api\Webhooks\SignatureValidator;

$validator = new SignatureValidator($signingSecret);
$isValid = $validator->validatePayload($requestBody, $signature);

// New
use Mollie\Api\Utils\Webhooks\SignatureValidator;

$validator = new SignatureValidator($signingSecret);
$isValid = $validator->validatePayload($requestBody, $signature);

// or, the static one-liner:
$isValid = SignatureValidator::validate($requestBody, $signingSecret, $signature);
```

Both support validating against multiple secrets at once (for key rotation):

```php
$validator = new SignatureValidator(['current_secret', 'previous_secret']);
```

The legacy SDK additionally ships a higher-level `WebhookEventMapper` that turns a verified payload into a typed event object (e.g. `PaymentLinkPaid`, `BalanceTransactionCreated`) with an `asResource()` helper to hydrate the embedded snapshot into a full SDK resource without an extra API call. The new SDK's webhook support (verified above) covers signature validation only; it has no equivalent typed-event mapper. If you relied on `WebhookEventMapper`/`asResource()`/`MockEvent` in the legacy SDK, plan to parse the raw webhook JSON yourself (or call the corresponding `get` operation) after verifying the signature with `mollie/php`.

### Retries

The legacy SDK retries network-level failures via a pluggable `RetryStrategyContract` (`shouldRetry(Throwable $exception): bool`, with `LinearRetryStrategy` and `ExponentialRetryStrategy` implementations), configured on the client.

The new SDK has built-in, spec-driven retry support configurable per call or SDK-wide, defaulting to an exponential backoff that also retries HTTP `429`/`5xx` responses (not just connection errors):

```php
use Mollie\Api\Utils\Options;
use Mollie\Api\Utils\Retry;

// Per-call override
$response = $sdk->oauth->generate(
    security: $requestSecurity,
    body: $body,
    options: Utils\Options::builder()->setRetryConfig(
        new Retry\RetryConfigBackoff(
            initialIntervalMs: 1,
            maxIntervalMs: 50,
            exponent: 1.1,
            maxElapsedTimeMs: 100,
            retryConnectionErrors: false,
        )
    )->build(),
);

// SDK-wide override
$sdk = Api\Client::builder()
    ->setRetryConfig(new Retry\RetryConfigBackoff(
        initialIntervalMs: 1,
        maxIntervalMs: 50,
        exponent: 1.1,
        maxElapsedTimeMs: 100,
        retryConnectionErrors: false,
    ))
    ->build();
```

### Custom HTTP client

Covered above in [Client initialization](#client-initialization): both SDKs let you inject your own HTTP client (the legacy SDK via any PSR-18 adapter or Guzzle instance passed to the `MollieApiClient` constructor; the new SDK via `ClientBuilder::setClient()`, which must be a `\GuzzleHttp\ClientInterface`).

### Server/base URL override

The new SDK exposes an explicit `setServerUrl(string $serverUrl, ?array $params = null)` / `setServerIndex(int $serverIdx)` builder method to point the SDK at a different base URL (useful for testing against a proxy or mock server):

```php
$sdk = Api\Client::builder()
    ->setServerUrl('https://api.mollie.com')
    ->build();
```

The legacy SDK has no single documented public setter for this on `MollieApiClient`; its base URL configuration is intended primarily for internal/test use.

### Debugging

The legacy SDK ships `debugRequest()`/`debugResponse()` callback hooks (backed by `symfony/var-dumper` when installed) for inspecting outgoing requests and incoming responses, documented in `docs/debugging.md`.

The new SDK instead exposes a generated `Hooks` system (`BeforeRequestHook`, `AfterSuccessHook`, `AfterErrorHook`, registered through `SDKHooks`/`MollieHooks`) that runs around every HTTP call and can be used to implement custom logging/debugging, plus the standard PSR-7 `$response->rawResponse` object available on every returned `Operations\*Response` for direct inspection.

### Async support

Not applicable to either SDK: PHP has no native `async`/`await`, and neither package offers an async execution mode. All calls in both SDKs are synchronous/blocking.

### Resource management

PHP has no context-manager idiom equivalent to Python's `with` statement, and neither SDK exposes one. The new SDK's `Client` is a plain object you can reuse across requests; there is nothing to explicitly close or dispose of in either SDK.

### Testing helpers

Only the legacy SDK ships dedicated testing helpers: `MollieApiClient::fake([...])` builds a `MockMollieClient` that intercepts `send()` calls against typed `MockResponse` factories, with `assertSent()` for assertions. The new SDK has no documented equivalent; tests against `mollie/php` typically mean injecting a mock Guzzle client via `ClientBuilder::setClient()`.

## Full resource mapping

### Resources available in both SDKs

| Resource | Old (`MollieApiClient` property / `EndpointCollection` class) | New (`Client` property / resource class) |
|---|---|---|
| Payments | `$mollie->payments` (`PaymentEndpointCollection`) | `$sdk->payments` (`Payments`) |
| Refunds (for a payment) | `$payment->refunds()` / `$mollie->paymentRefunds` (`PaymentRefundEndpointCollection`) | `$sdk->refunds` (`Refunds`, `paymentId` on the request) |
| Refunds (all, across payments) | `$mollie->refunds` (`RefundEndpointCollection`) | `$sdk->refunds->all()` |
| Customers | `$mollie->customers` (`CustomerEndpointCollection`) | `$sdk->customers` (`Customers`) |
| Customer payments | `$mollie->customerPayments` (`CustomerPaymentsEndpointCollection`) / `$customer->payments()` | `$sdk->customers->createPayment()` / `listPayments()` |
| Mandates | `$mollie->mandates` (`MandateEndpointCollection`) | `$sdk->mandates` (`Mandates`) |
| Subscriptions | `$mollie->subscriptions` (`SubscriptionEndpointCollection`) | `$sdk->subscriptions` (`Subscriptions`) |
| Subscription payments | `$mollie->subscriptionPayments` (`SubscriptionPaymentEndpointCollection`) / `$subscription->payments()` | `$sdk->subscriptions->listPayments()` |
| Methods | `$mollie->methods` (`MethodEndpointCollection`) | `$sdk->methods` (`Methods`) |
| Method issuers | `$mollie->methodIssuers` (`MethodIssuerEndpointCollection`) | `$sdk->methods->enableIssuer()` / `disableIssuer()` |
| Settlements | `$mollie->settlements` (`SettlementEndpointCollection`) | `$sdk->settlements` (`Settlements`) |
| Settlement sub-lists (payments/captures/refunds/chargebacks) | `$mollie->settlementPayments` / `settlementCaptures` / `settlementRefunds` / `settlementChargebacks` | `$sdk->settlements->listPayments()` / `listCaptures()` / `listRefunds()` / `listChargebacks()` |
| Payment captures | `$mollie->paymentCaptures` (`PaymentCaptureEndpointCollection`) | `$sdk->captures` (`Captures`, `paymentId` on the request) |
| Payment chargebacks | `$mollie->paymentChargebacks` (`PaymentChargebackEndpointCollection`) | `$sdk->chargebacks` (`Chargebacks`, `paymentId` on the request) |
| Chargebacks (all, across payments) | `$mollie->chargebacks` (`ChargebackEndpointCollection`) | `$sdk->chargebacks->all()` |
| Payment routes (delayed routing) | `$mollie->paymentRoutes` (`PaymentRouteEndpointCollection`) | `$sdk->delayedRouting` (`DelayedRouting`, `paymentId` on the request) |
| Payment links | `$mollie->paymentLinks` (`PaymentLinkEndpointCollection`) | `$sdk->paymentLinks` (`PaymentLinks`) |
| Payment link payments | `$mollie->paymentLinkPayments` (`PaymentLinkPaymentEndpointCollection`) | `$sdk->paymentLinks->listPayments()` |
| Profiles | `$mollie->profiles` (`ProfileEndpointCollection`) | `$sdk->profiles` (`Profiles`) |
| Profile methods | `$mollie->profileMethods` (`ProfileMethodEndpointCollection`) / `$profile->methods()` | `$sdk->methods->list(profileId: ...)` |
| Organizations | `$mollie->organizations` (`OrganizationEndpointCollection`) | `$sdk->organizations` (`Organizations`) |
| Organization partner status | `$mollie->organizationPartners` (`OrganizationPartnerEndpointCollection`) | `$sdk->organizations->getPartner()` |
| Onboarding | `$mollie->onboarding` (`OnboardingEndpointCollection`) | `$sdk->onboarding` (`Onboarding`) |
| Permissions | `$mollie->permissions` (`PermissionEndpointCollection`) | `$sdk->permissions` (`Permissions`) |
| Invoices | `$mollie->invoices` (`InvoiceEndpointCollection`) | `$sdk->invoices` (`Invoices`) |
| Payouts | `$mollie->payouts` (`PayoutEndpointCollection`) | `$sdk->payouts` (`Payouts`) |
| Clients (partner API) | `$mollie->clients` (`ClientEndpointCollection`) | `$sdk->clients` (`Clients`) |
| Client links | `$mollie->clientLinks` (`ClientLinkEndpointCollection`) | `$sdk->clientLinks` (`ClientLinks`) |
| Balances | `$mollie->balances` (`BalanceEndpointCollection`) | `$sdk->balances` (`Balances`) |
| Balance reports | `$mollie->balanceReports` (`BalanceReportEndpointCollection`) | `$sdk->balances->getReport()` |
| Balance transactions | `$mollie->balanceTransactions` (`BalanceTransactionEndpointCollection`) | `$sdk->balances->listTransactions()` |
| Connect balance transfers | `$mollie->connectBalanceTransfers` (`ConnectBalanceTransferEndpointCollection`) | `$sdk->balanceTransfers` (`BalanceTransfers`) |
| Capabilities | `$mollie->capabilities` (`CapabilityEndpointCollection`) | `$sdk->capabilities` (`Capabilities`) |
| Sessions (checkout) | `$mollie->sessions` (`SessionEndpointCollection`) | `$sdk->checkoutSessions` (`CheckoutSessions`) |
| Terminals | `$mollie->terminals` (`TerminalEndpointCollection`) | `$sdk->terminals` (`Terminals`) |
| Terminal pairing codes | `$mollie->terminalPairingCodes` (`TerminalPairingCodeEndpointCollection`) | `$sdk->terminals->terminalsRequestPairingCode()` / `terminalsListPairingCodes()` / `terminalsGetPairingCode()` / `terminalsRevokePairingCode()` |
| Sales invoices | `$mollie->salesInvoices` (`SalesInvoiceEndpointCollection`) | `$sdk->salesInvoices` (`SalesInvoices`) |
| Wallets (Apple Pay sessions) | `$mollie->wallets` (`WalletEndpointCollection`) | `$sdk->wallets` (`Wallets`) |
| Webhooks | `$mollie->webhooks` (`WebhookEndpointCollection`) | `$sdk->webhooks` (`Webhooks`) |
| Webhook events | `$mollie->webhookEvents` (`WebhookEventEndpointCollection`) | `$sdk->webhookEvents` (`WebhookEvents`) |

### Resources available only in the new SDK (`mollie/php`)

| Resource | Description |
|---|---|
| `Accounts` | Create, list, and get Connect business accounts, and list/get their transactions. |
| `Disputes` | List and get payment disputes, list/create defenses, and create dispute resolutions. |
| `DraftTransfers` | Create, list, get, and cancel draft transfers (Connect payouts awaiting confirmation). |
| `InvoiceTemplates` | Create, list, get, update, and delete reusable sales-invoice templates. |
| `Files` | Upload, retrieve, and list files (e.g. supporting documents attached to other resources). |
| `Reports` | Create and retrieve generated financial reports. |
| `ResellPricing` | Manage pricing segments and client-specific rates for large partners: create, list, get, update, and delete pricing segments and their base/segment rates, list and manage clients within a segment, and assign or detach a client from a pricing segment. |
| `TaxSchemes` | Create, list, get, update, and delete tax schemes for sales invoices. |
| `Transfers` | Create and get generic Connect transfers (distinct from `DraftTransfers`/`BalanceTransfers`). |
| `UnmatchedCreditTransfers` | List, get, match, and return unmatched incoming bank credit transfers. |
| `VerifyPayee` | Verify a payee's bank account details ahead of a payout or transfer. |
| `Clients` billing configuration | `getBillingConfiguration()` / `updateBillingConfiguration()` on the `Clients` resource have no legacy-SDK equivalent (the legacy `ClientEndpointCollection` only lists/gets clients). |

### Resources available only in the legacy SDK (removed or replaced)

| Resource | What replaces it |
|---|---|
| Orders / Shipments (`OrderEndpointCollection`, `$client->orderPayments`, `$client->orderRefunds`, `$client->orderLines`, `$client->shipments`) | Already removed from the legacy SDK itself in its v2-to-v3 upgrade (per `UPGRADING.md`); Mollie's Orders API has no replacement surface in `mollie/php` either. Use the Payments API (`payments`, `refunds`, `captures`) in both SDKs. |
| `MollieApiClient::fake()` / `MockMollieClient` / `MockResponse` test harness | No direct equivalent in `mollie/php`. Inject a mock Guzzle client via `ClientBuilder::setClient()` instead. |
| `Webhooks\WebhookEventMapper` / typed webhook event classes (`PaymentLinkPaid`, `BalanceTransactionCreated`, ...) / `Fake\MockEvent` | No direct equivalent. `mollie/php` ships signature validation (`Utils\Webhooks\SignatureValidator`) but you parse the verified JSON payload yourself. |
| `Http\Data\Money` and other value-object convenience/formatting methods | No direct equivalent; the new SDK's `Components\Amount` is a plain data class without currency-formatting helpers. |

