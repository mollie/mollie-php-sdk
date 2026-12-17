# Clients

## Overview

### Available Operations

* [list](#list) - List clients
* [get](#get) - Get client
* [getBillingConfiguration](#getbillingconfiguration) - Get billing configuration
* [updateBillingConfiguration](#updatebillingconfiguration) - Update billing configuration

## list

Retrieve a list of all clients linked to your account.

The results are paginated.

### Example Usage

<!-- UsageSnippet language="php" operationID="list-clients" method="get" path="/v2/clients" example="list-clients-200-1" -->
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

$request = new Operations\ListClientsRequest(
    limit: 50,
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$responses = $sdk->clients->list(
    request: $request
);


foreach ($responses as $response) {
    if ($response->statusCode === 200) {
        // handle response
    }
}
```

### Parameters

| Parameter                                                                      | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `$request`                                                                     | [Operations\ListClientsRequest](../../Models/Operations/ListClientsRequest.md) | :heavy_check_mark:                                                             | The request object to use for the request.                                     |

### Response

**[?Operations\ListClientsResponse](../../Models/Operations/ListClientsResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## get

Retrieve a single client by its ID.

### Example Usage: get-client-200-1

<!-- UsageSnippet language="php" operationID="get-client" method="get" path="/v2/clients/{organizationId}" example="get-client-200-1" -->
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

$request = new Operations\GetClientRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->get(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: get-client-200-2

<!-- UsageSnippet language="php" operationID="get-client" method="get" path="/v2/clients/{organizationId}" example="get-client-200-2" -->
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

$request = new Operations\GetClientRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->get(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: get-client-200-3

<!-- UsageSnippet language="php" operationID="get-client" method="get" path="/v2/clients/{organizationId}" example="get-client-200-3" -->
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

$request = new Operations\GetClientRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->get(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: get-client-200-4

<!-- UsageSnippet language="php" operationID="get-client" method="get" path="/v2/clients/{organizationId}" example="get-client-200-4" -->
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

$request = new Operations\GetClientRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->get(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                  | Type                                                                       | Required                                                                   | Description                                                                |
| -------------------------------------------------------------------------- | -------------------------------------------------------------------------- | -------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| `$request`                                                                 | [Operations\GetClientRequest](../../Models/Operations/GetClientRequest.md) | :heavy_check_mark:                                                         | The request object to use for the request.                                 |

### Response

**[?Operations\GetClientResponse](../../Models/Operations/GetClientResponse.md)**

### Errors

| Error Type           | Status Code          | Content Type         |
| -------------------- | -------------------- | -------------------- |
| Errors\ErrorResponse | 400, 401, 404, 429   | application/hal+json |
| Errors\APIException  | 4XX, 5XX             | \*/\*                |

## getBillingConfiguration

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change. To
> join the beta program, reach out to [partners@mollie.com](mailto:partners@mollie.com).

Retrieve the billing configuration for a single client.

### Example Usage: get-billing-configuration-200-1

<!-- UsageSnippet language="php" operationID="get-billing-configuration" method="get" path="/v2/clients/{organizationId}/billing-configuration" example="get-billing-configuration-200-1" -->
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

$request = new Operations\GetBillingConfigurationRequest(
    organizationId: 'org_1234567',
    embed: [
        Components\BillingConfigurationEmbed::InvoiceTemplate,
    ],
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->getBillingConfiguration(
    request: $request
);

if ($response->entityBillingConfiguration !== null) {
    // handle response
}
```
### Example Usage: get-billing-configuration-200-2

<!-- UsageSnippet language="php" operationID="get-billing-configuration" method="get" path="/v2/clients/{organizationId}/billing-configuration" example="get-billing-configuration-200-2" -->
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

$request = new Operations\GetBillingConfigurationRequest(
    organizationId: 'org_1234567',
    embed: [
        Components\BillingConfigurationEmbed::InvoiceTemplate,
    ],
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
);

$response = $sdk->clients->getBillingConfiguration(
    request: $request
);

if ($response->entityBillingConfiguration !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\GetBillingConfigurationRequest](../../Models/Operations/GetBillingConfigurationRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\GetBillingConfigurationResponse](../../Models/Operations/GetBillingConfigurationResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\ErrorResponse    | 400, 401, 403, 404, 429 | application/hal+json    |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## updateBillingConfiguration

> 🚧 Beta feature
>
> This feature is currently in private beta, and the final specification may still change. To
> join the beta program, reach out to [partners@mollie.com](mailto:partners@mollie.com).

Update a client's billing configuration by attaching or detaching a tax scheme and/or an invoice template.

### Example Usage

<!-- UsageSnippet language="php" operationID="update-billing-configuration" method="patch" path="/v2/clients/{organizationId}/billing-configuration" example="update-billing-configuration-400-1" -->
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

$request = new Operations\UpdateBillingConfigurationRequest(
    organizationId: 'org_1234567',
    idempotencyKey: '123e4567-e89b-12d3-a456-426',
    xClientSignature: 'MEUCIQDx8sJvK3z...',
    xClientSignedAt: '2025-01-01T12:00:00Z',
    body: new Components\RequestUpdateBillingConfiguration(
        taxSchemeId: 'taxs_y27tcqhafthxeHYn5g9BJ',
        invoiceTemplateId: 'invt_y27tcqhafthxeHYn5g9BJ',
    ),
);

$response = $sdk->clients->updateBillingConfiguration(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\UpdateBillingConfigurationRequest](../../Models/Operations/UpdateBillingConfigurationRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\UpdateBillingConfigurationResponse](../../Models/Operations/UpdateBillingConfigurationResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\ErrorResponse         | 400, 401, 403, 404, 422, 429 | application/hal+json         |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |