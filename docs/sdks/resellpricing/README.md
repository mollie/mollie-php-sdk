# ResellPricing

## Overview

### Available Operations

* [list](#list) - List pricing segments
* [create](#create) - Create pricing segment
* [get](#get) - Get pricing segment
* [update](#update) - Update pricing segment
* [delete](#delete) - Delete pricing segment
* [listSegmentRates](#listsegmentrates) - List segment pricing rates
* [updateSegmentRate](#updatesegmentrate) - Update segment pricing rate
* [deleteSegmentRate](#deletesegmentrate) - Reset segment pricing rate
* [listSegmentClients](#listsegmentclients) - List segment clients
* [listRates](#listrates) - List pricing rates
* [updateRate](#updaterate) - Update base pricing rate
* [deleteRate](#deleterate) - Reset base pricing rate
* [listClients](#listclients) - List partner clients
* [listClientRates](#listclientrates) - List client pricing rates
* [getClient](#getclient) - Get partner client
* [updateClientSegment](#updateclientsegment) - Update client segment association

## list

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a paginated list of all pricing segments configured for your organization.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-pricing-segments" method="get" path="/v2/connect/pricing-segments" example="list-pricing-segments-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListPricingSegmentsRequest(
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->list(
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
| `$request`                                                                                     | [Operations\ListPricingSegmentsRequest](../../Models/Operations/ListPricingSegmentsRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\ListPricingSegmentsResponse](../../Models/Operations/ListPricingSegmentsResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 429        | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## create

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Creates a new pricing segment for your organization, so you can assign clients to it and override your base
rates for them.

### Example Usage

<!-- UsageSnippet language="php" operationID="create-pricing-segment" method="post" path="/v2/connect/pricing-segments" example="create-pricing-segment-201-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Components\SegmentRequest(
    name: 'Amsterdam Bars',
);

$response = $sdk->resellPricing->create(
    body: $body,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z'

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                               | Type                                                                                                                                                                                    | Required                                                                                                                                                                                | Description                                                                                                                                                                             | Example                                                                                                                                                                                 |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `body`                                                                                                                                                                                  | [Components\SegmentRequest](../../Models/Components/SegmentRequest.md)                                                                                                                  | :heavy_check_mark:                                                                                                                                                                      | N/A                                                                                                                                                                                     |                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                        | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A unique key to ensure idempotent requests. This key should be a UUID v4 string.                                                                                                        | 123e4567-e89b-12d3-a456-426                                                                                                                                                             |
| `xClientSignature`                                                                                                                                                                      | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A cryptographic signature of the request, used to verify that it was sent by you and hasn't been tampered with. Required if you've enabled request signing for your integration.        | MEUCIQDx8sJvK3z...                                                                                                                                                                      |
| `xClientSignedAt`                                                                                                                                                                       | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | The timestamp, in ISO 8601 format, at which you generated the `X-Client-Signature`. Required together with `X-Client-Signature` if you've enabled request signing for your integration. | 2025-01-01T12:00:00Z                                                                                                                                                                    |

### Response

**[?Operations\CreatePricingSegmentResponse](../../Models/Operations/CreatePricingSegmentResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 422, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## get

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a single pricing segment by its ID.

### Example Usage

<!-- UsageSnippet language="php" operationID="get-pricing-segment" method="get" path="/v2/connect/pricing-segments/{pricingSegmentId}" example="get-pricing-segment-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->resellPricing->get(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z'

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                               | Type                                                                                                                                                                                    | Required                                                                                                                                                                                | Description                                                                                                                                                                             | Example                                                                                                                                                                                 |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `pricingSegmentId`                                                                                                                                                                      | *string*                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                      | Provide the ID of the pricing segment.                                                                                                                                                  | rpst_y27tcqhafthxeHYn5g9AH                                                                                                                                                              |
| `idempotencyKey`                                                                                                                                                                        | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A unique key to ensure idempotent requests. This key should be a UUID v4 string.                                                                                                        | 123e4567-e89b-12d3-a456-426                                                                                                                                                             |
| `xClientSignature`                                                                                                                                                                      | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A cryptographic signature of the request, used to verify that it was sent by you and hasn't been tampered with. Required if you've enabled request signing for your integration.        | MEUCIQDx8sJvK3z...                                                                                                                                                                      |
| `xClientSignedAt`                                                                                                                                                                       | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | The timestamp, in ISO 8601 format, at which you generated the `X-Client-Signature`. Required together with `X-Client-Signature` if you've enabled request signing for your integration. | 2025-01-01T12:00:00Z                                                                                                                                                                    |

### Response

**[?Operations\GetPricingSegmentResponse](../../Models/Operations/GetPricingSegmentResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## update

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Rename an existing pricing segment.

### Example Usage

<!-- UsageSnippet language="php" operationID="update-pricing-segment" method="patch" path="/v2/connect/pricing-segments/{pricingSegmentId}" example="update-pricing-segment-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\UpdatePricingSegmentRequest(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\SegmentRequest(
        name: 'Amsterdam Bars',
    ),
);

$response = $sdk->resellPricing->update(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\UpdatePricingSegmentRequest](../../Models/Operations/UpdatePricingSegmentRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\UpdatePricingSegmentResponse](../../Models/Operations/UpdatePricingSegmentResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 404, 422, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## delete

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Permanently delete a pricing segment. Clients assigned to this segment revert to your organization's base
rates.

### Example Usage

<!-- UsageSnippet language="php" operationID="delete-pricing-segment" method="delete" path="/v2/connect/pricing-segments/{pricingSegmentId}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->resellPricing->delete(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z'

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                               | Type                                                                                                                                                                                    | Required                                                                                                                                                                                | Description                                                                                                                                                                             | Example                                                                                                                                                                                 |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `pricingSegmentId`                                                                                                                                                                      | *string*                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                      | Provide the ID of the pricing segment.                                                                                                                                                  | rpst_y27tcqhafthxeHYn5g9AH                                                                                                                                                              |
| `idempotencyKey`                                                                                                                                                                        | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A unique key to ensure idempotent requests. This key should be a UUID v4 string.                                                                                                        | 123e4567-e89b-12d3-a456-426                                                                                                                                                             |
| `xClientSignature`                                                                                                                                                                      | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A cryptographic signature of the request, used to verify that it was sent by you and hasn't been tampered with. Required if you've enabled request signing for your integration.        | MEUCIQDx8sJvK3z...                                                                                                                                                                      |
| `xClientSignedAt`                                                                                                                                                                       | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | The timestamp, in ISO 8601 format, at which you generated the `X-Client-Signature`. Required together with `X-Client-Signature` if you've enabled request signing for your integration. | 2025-01-01T12:00:00Z                                                                                                                                                                    |

### Response

**[?Operations\DeletePricingSegmentResponse](../../Models/Operations/DeletePricingSegmentResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## listSegmentRates

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve the pricing rates specific to a pricing segment. A product with no rate override here falls back to
your organization's base rate.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-segment-pricing-rates" method="get" path="/v2/connect/pricing-segments/{pricingSegmentId}/rates" example="list-segment-pricing-rates-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListSegmentPricingRatesRequest(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->listSegmentRates(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\ListSegmentPricingRatesRequest](../../Models/Operations/ListSegmentPricingRatesRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\ListSegmentPricingRatesResponse](../../Models/Operations/ListSegmentPricingRatesResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## updateSegmentRate

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Update or create a rate override for a product within this pricing segment.

### Example Usage

<!-- UsageSnippet language="php" operationID="update-segment-pricing-rate" method="patch" path="/v2/connect/pricing-segments/{pricingSegmentId}/rates" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\UpdateSegmentPricingRateRequest(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    productVariantId: 'bvar_F7HzswwWiPa7BdUhzehoH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\UpdatePricingRateRequest(
        variableRate: '2.50',
        fixedRate: new Components\Amount(
            currency: 'EUR',
            value: '10.00',
        ),
    ),
);

$response = $sdk->resellPricing->updateSegmentRate(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\UpdateSegmentPricingRateRequest](../../Models/Operations/UpdateSegmentPricingRateRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\UpdateSegmentPricingRateResponse](../../Models/Operations/UpdateSegmentPricingRateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ErrorResponse         | 400, 401, 403, 404, 422, 429 | application/hal+json         |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## deleteSegmentRate

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Reset the pricing rate for a product within this segment back to your organization's base rate.

### Example Usage

<!-- UsageSnippet language="php" operationID="delete-segment-pricing-rate" method="delete" path="/v2/connect/pricing-segments/{pricingSegmentId}/rates" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\DeleteSegmentPricingRateRequest(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    productVariantId: 'bvar_F7HzswwWiPa7BdUhzehoH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->resellPricing->deleteSegmentRate(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\DeleteSegmentPricingRateRequest](../../Models/Operations/DeleteSegmentPricingRateRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\DeleteSegmentPricingRateResponse](../../Models/Operations/DeleteSegmentPricingRateResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## listSegmentClients

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a paginated list of clients assigned to this pricing segment.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-segment-clients" method="get" path="/v2/connect/pricing-segments/{pricingSegmentId}/clients" example="list-segment-clients-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListSegmentClientsRequest(
    pricingSegmentId: 'rpst_y27tcqhafthxeHYn5g9AH',
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->listSegmentClients(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\ListSegmentClientsRequest](../../Models/Operations/ListSegmentClientsRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\ListSegmentClientsResponse](../../Models/Operations/ListSegmentClientsResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## listRates

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a paginated list of the pricing rate for every product variant. Each rate is either your own
override or Mollie's default rate, check `source` to tell which. These rates apply to every client that
isn't assigned to a pricing segment overriding them.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-pricing-rates" method="get" path="/v2/connect/pricing-rates" example="list-pricing-rates-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListPricingRatesRequest(
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->listRates(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                | Type                                                                                     | Required                                                                                 | Description                                                                              |
| ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| `$request`                                                                               | [Operations\ListPricingRatesRequest](../../Models/Operations/ListPricingRatesRequest.md) | :heavy_check_mark:                                                                       | The request object to use for the request.                                               |

### Response

**[?Operations\ListPricingRatesResponse](../../Models/Operations/ListPricingRatesResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 429        | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## updateRate

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Update the base pricing rate for a product variant. This rate applies to every client that isn't assigned to
a pricing segment overriding it.

### Example Usage

<!-- UsageSnippet language="php" operationID="update-pricing-rate" method="patch" path="/v2/connect/pricing-rates" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\UpdatePricingRateRequest(
    productVariantId: 'bvar_F7HzswwWiPa7BdUhzehoH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\UpdatePricingRateRequest(
        variableRate: '2.50',
        fixedRate: new Components\Amount(
            currency: 'EUR',
            value: '10.00',
        ),
    ),
);

$response = $sdk->resellPricing->updateRate(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\UpdatePricingRateRequest](../../Models/Operations/UpdatePricingRateRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\UpdatePricingRateResponse](../../Models/Operations/UpdatePricingRateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ErrorResponse         | 400, 401, 403, 404, 422, 429 | application/hal+json         |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## deleteRate

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Reset the base pricing rate for a product variant back to Mollie's default pricing.

### Example Usage

<!-- UsageSnippet language="php" operationID="delete-pricing-rate" method="delete" path="/v2/connect/pricing-rates" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->resellPricing->deleteRate(
    productVariantId: 'bvar_F7HzswwWiPa7BdUhzehoH',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z'

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                               | Type                                                                                                                                                                                    | Required                                                                                                                                                                                | Description                                                                                                                                                                             | Example                                                                                                                                                                                 |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `productVariantId`                                                                                                                                                                      | *string*                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                      | Provide the ID of the product variant whose pricing rate you want to change.                                                                                                            | bvar_F7HzswwWiPa7BdUhzehoH                                                                                                                                                              |
| `idempotencyKey`                                                                                                                                                                        | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A unique key to ensure idempotent requests. This key should be a UUID v4 string.                                                                                                        | 123e4567-e89b-12d3-a456-426                                                                                                                                                             |
| `xClientSignature`                                                                                                                                                                      | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | A cryptographic signature of the request, used to verify that it was sent by you and hasn't been tampered with. Required if you've enabled request signing for your integration.        | MEUCIQDx8sJvK3z...                                                                                                                                                                      |
| `xClientSignedAt`                                                                                                                                                                       | *?string*                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                      | The timestamp, in ISO 8601 format, at which you generated the `X-Client-Signature`. Required together with `X-Client-Signature` if you've enabled request signing for your integration. | 2025-01-01T12:00:00Z                                                                                                                                                                    |

### Response

**[?Operations\DeletePricingRateResponse](../../Models/Operations/DeletePricingRateResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## listClients

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a paginated list of your clients, including the pricing segment each one is assigned to. This is the
same list as the [Clients API](list-clients), with pricing segment information embedded.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-partner-clients" method="get" path="/v2/connect/clients" example="list-partner-clients-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListPartnerClientsRequest(
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->listClients(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\ListPartnerClientsRequest](../../Models/Operations/ListPartnerClientsRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\ListPartnerClientsResponse](../../Models/Operations/ListPartnerClientsResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## listClientRates

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve the pricing rates that apply to a client. Check `source` to see whether each rate comes from a
segment, your base rate, or Mollie's default.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-client-pricing-rates" method="get" path="/v2/connect/clients/{organizationId}/pricing-rates" example="list-client-pricing-rates-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\ListClientPricingRatesRequest(
    organizationId: 'org_1234567',
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->resellPricing->listClientRates(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\ListClientPricingRatesRequest](../../Models/Operations/ListClientPricingRatesRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\ListClientPricingRatesResponse](../../Models/Operations/ListClientPricingRatesResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## getClient

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Retrieve a single client by its ID, including the pricing segment it's assigned to. This is the same client
as the [Clients API](get-client), with pricing segment information embedded.

### Example Usage

<!-- UsageSnippet language="php" operationID="get-partner-client" method="get" path="/v2/connect/clients/{organizationId}" example="get-partner-client-200-1" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\GetPartnerClientRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->resellPricing->getClient(
    request: $request
);

if ($response->entityPartnerClient !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                | Type                                                                                     | Required                                                                                 | Description                                                                              |
| ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| `$request`                                                                               | [Operations\GetPartnerClientRequest](../../Models/Operations/GetPartnerClientRequest.md) | :heavy_check_mark:                                                                       | The request object to use for the request.                                               |

### Response

**[?Operations\GetPartnerClientResponse](../../Models/Operations/GetPartnerClientResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## updateClientSegment

> 🚧 Beta feature
>
> This feature is currently in early access, and the API structure may still change.

Attach a client to a pricing segment, or pass `null` to detach them from their current segment. An attached
client inherits that segment's pricing rates.

### Example Usage

<!-- UsageSnippet language="php" operationID="update-client-segment-association" method="patch" path="/v2/connect/clients/{organizationId}" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Mollie\Api;
use Mollie\Api\Models\Components;
use Mollie\Api\Models\Operations;

$sdk = Api\Client::builder()
    ->setSecurity(
        new Components\Security(
            advancedAccessToken: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\UpdateClientSegmentAssociationRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\ClientSegmentAssociationRequest(
        pricingSegment: 'rpst_y27tcqhafthxeHYn5g9AH',
    ),
);

$response = $sdk->resellPricing->updateClientSegment(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\UpdateClientSegmentAssociationRequest](../../Models/Operations/UpdateClientSegmentAssociationRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\UpdateClientSegmentAssociationResponse](../../Models/Operations/UpdateClientSegmentAssociationResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 404, 422, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |