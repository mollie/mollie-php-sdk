# Disputes

## Overview

### Available Operations

* [listForPayment](#listforpayment) - List payment disputes
* [list](#list) - List disputes
* [get](#get) - Get dispute
* [listDefenses](#listdefenses) - List defenses
* [createDefense](#createdefense) - Create defense
* [createResolution](#createresolution) - Create dispute resolution
* [getDefense](#getdefense) - Get defense

## listForPayment

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Returns disputes linked to a payment.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-payment-disputes" method="get" path="/v2/payments/{paymentId}/disputes" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(true)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListPaymentDisputesRequest(
    paymentId: 'tr_5B8cwPMGnU',
    from: 'dsp_7MgL4wea46qkRcoTZjWEH',
    limit: 10,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->disputes->listForPayment(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\ListPaymentDisputesRequest](../../Models/Operations/ListPaymentDisputesRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\ListPaymentDisputesResponse](../../Models/Operations/ListPaymentDisputesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 403, 404, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## list

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Returns disputes for the authenticated merchant. Filter by status or payment ID, or sort by response deadline.
For update-time synchronization, sort by `updatedAt` in ascending order and follow each next link unchanged.
Pages can repeat disputes. This is an at-least-once scan, not an exactly-once change feed.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-disputes" method="get" path="/v2/disputes" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;
use Mollie\Api\Utils;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListDisputesRequest(
    from: 'dsp_7MgL4wea46qkRcoTZjWEH',
    limit: 10,
    status: Components\DisputeStatus::ResponseRequired,
    paymentId: 'tr_5B8cwPMGnU',
    sortResponseDueBefore: Components\DisputeSortResponseDueBefore::Desc,
    sortUpdatedAt: Components\DisputeSortUpdatedAt::Asc,
    updatedSince: Utils\Utils::parseDateTime('2026-01-15T10:30:00Z'),
    cursor: 'opaque-cursor-value',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->disputes->list(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                        | Type                                                                             | Required                                                                         | Description                                                                      |
| -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `$request`                                                                       | [Operations\ListDisputesRequest](../../Models/Operations/ListDisputesRequest.md) | :heavy_check_mark:                                                               | The request object to use for the request.                                       |

### Response

**[?Operations\ListDisputesResponse](../../Models/Operations/ListDisputesResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 403, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## get

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Returns details about a dispute, including its status, reason, amount, related payment, and requested embeds.

### Example Usage: get-dispute-200-1

<!-- UsageSnippet language="php" operationID="get-dispute" method="get" path="/v2/disputes/{disputeId}" example="get-dispute-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDisputeRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    embed: Components\DisputeEmbed::Evidence,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->get(
    request: $request
);

if ($response->entityDisputeEmbedded !== null) {
    // handle response
}
```
### Example Usage: get-dispute-200-2

<!-- UsageSnippet language="php" operationID="get-dispute" method="get" path="/v2/disputes/{disputeId}" example="get-dispute-200-2" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(true)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDisputeRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    embed: Components\DisputeEmbed::Evidence,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->get(
    request: $request
);

if ($response->entityDisputeEmbedded !== null) {
    // handle response
}
```
### Example Usage: get-dispute-200-3

<!-- UsageSnippet language="php" operationID="get-dispute" method="get" path="/v2/disputes/{disputeId}" example="get-dispute-200-3" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDisputeRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    embed: Components\DisputeEmbed::Evidence,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->get(
    request: $request
);

if ($response->entityDisputeEmbedded !== null) {
    // handle response
}
```
### Example Usage: get-dispute-200-4

<!-- UsageSnippet language="php" operationID="get-dispute" method="get" path="/v2/disputes/{disputeId}" example="get-dispute-200-4" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(true)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDisputeRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    embed: Components\DisputeEmbed::Evidence,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->get(
    request: $request
);

if ($response->entityDisputeEmbedded !== null) {
    // handle response
}
```
### Example Usage: get-dispute-200-5

<!-- UsageSnippet language="php" operationID="get-dispute" method="get" path="/v2/disputes/{disputeId}" example="get-dispute-200-5" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(true)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDisputeRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    embed: Components\DisputeEmbed::Evidence,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->get(
    request: $request
);

if ($response->entityDisputeEmbedded !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                    | Type                                                                         | Required                                                                     | Description                                                                  |
| ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `$request`                                                                   | [Operations\GetDisputeRequest](../../Models/Operations/GetDisputeRequest.md) | :heavy_check_mark:                                                           | The request object to use for the request.                                   |

### Response

**[?Operations\GetDisputeResponse](../../Models/Operations/GetDisputeResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 403, 404, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## listDefenses

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Returns defenses submitted for a dispute. Each defense contains the merchant's explanation and evidence.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-defenses" method="get" path="/v2/disputes/{disputeId}/defenses" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListDefensesRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    from: 'dspd_5B8cwPMGnU6qLbRvo7qEZo',
    limit: 10,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->disputes->listDefenses(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                        | Type                                                                             | Required                                                                         | Description                                                                      |
| -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `$request`                                                                       | [Operations\ListDefensesRequest](../../Models/Operations/ListDefensesRequest.md) | :heavy_check_mark:                                                               | The request object to use for the request.                                       |

### Response

**[?Operations\ListDefensesResponse](../../Models/Operations/ListDefensesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 403, 404, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## createDefense

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Submits a defense for a dispute. The API stores the defense before it submits the defense to the payment provider
asynchronously. Reuse the same idempotency key when you retry a request.

### Example Usage

<!-- UsageSnippet language="php" operationID="create-defense" method="post" path="/v2/disputes/{disputeId}/defenses" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CreateDefenseRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    idempotencyKey: '123e4567-e89b-12d3-a456-426614174000',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\CreateDefenseRequest(
        description: 'Customer received the product and used it before disputing.',
        evidence: [
            new Components\CreateDefenseRequestEvidence(
                fileId: 'file_1A2B3C4D5E',
                description: 'Shipping confirmation',
                type: Components\EvidenceType::ShippingProof,
            ),
        ],
    ),
);

$response = $sdk->disputes->createDefense(
    request: $request
);

if ($response->entityDisputeDefense !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\CreateDefenseRequest](../../Models/Operations/CreateDefenseRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\CreateDefenseResponse](../../Models/Operations/CreateDefenseResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ErrorResponse         | 400, 401, 403, 404, 422, 429 | application/hal+json         |
| Errors\ErrorResponse         | 503                          | application/hal+json         |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## createResolution

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Accepting the loss is an available action for a dispute.

Accepting the loss means that you have no evidence to submit and acknowledge the dispute as lost.

The dispute status changes to `lost`. The payment provider may create a chargeback or confirm an existing
chargeback.

The API processes this request synchronously. The action is irreversible.
Reuse the same idempotency key when you retry a request.

### Example Usage

<!-- UsageSnippet language="php" operationID="create-dispute-resolution" method="post" path="/v2/disputes/{disputeId}/resolutions" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CreateDisputeResolutionRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    idempotencyKey: '123e4567-e89b-12d3-a456-426614174000',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Operations\CreateDisputeResolutionRequestBody(
        type: Components\ResolutionType::LossAccepted,
    ),
);

$response = $sdk->disputes->createResolution(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\CreateDisputeResolutionRequest](../../Models/Operations/CreateDisputeResolutionRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\CreateDisputeResolutionResponse](../../Models/Operations/CreateDisputeResolutionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ErrorResponse         | 400, 401, 403, 404, 422, 429 | application/hal+json         |
| Errors\ErrorResponse         | 503                          | application/hal+json         |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## getDefense

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change.

Retrieves the details of a specific defense, including all evidence and the merchant's explanation. Useful for
reviewing previously submitted responses to a dispute.

### Example Usage

<!-- UsageSnippet language="php" operationID="get-defense" method="get" path="/v2/disputes/{disputeId}/defenses/{defenseId}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setTestmode(false)
    ->setSecurity(
        new Components\Security(
            apiKey: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetDefenseRequest(
    disputeId: 'dsp_5B8cwPMGnU',
    defenseId: 'dspd_5B8cwPMGnU6qLbRvo7qEZo',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->disputes->getDefense(
    request: $request
);

if ($response->entityDisputeDefense !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                    | Type                                                                         | Required                                                                     | Description                                                                  |
| ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `$request`                                                                   | [Operations\GetDefenseRequest](../../Models/Operations/GetDefenseRequest.md) | :heavy_check_mark:                                                           | The request object to use for the request.                                   |

### Response

**[?Operations\GetDefenseResponse](../../Models/Operations/GetDefenseResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 403, 404, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |