# SessionResponseShippingUnion

> 🚧 Private beta
>
> This feature of Mollie Components is in private beta. If you are interested in early access you can
> [reach out to us](mailto:mollie-components-beta@mollie.com).

Shipping information for the Checkout Session. Provide either `options` or `callbackUrl`, not both.

The `lines` of the Checkout Session must not contain a line with type `shipping_fee`. When `shipping` is set,
`requiredCustomerDetails` must contain `shipping-address`.


## Supported Types

### `Components\SessionResponseShipping1`

```php
/**
* @var \Mollie\Api\Models\Components\SessionResponseShipping1
*/
Components\SessionResponseShipping1 $value = /* values here */
```

### `Components\SessionResponseShipping2`

```php
/**
* @var \Mollie\Api\Models\Components\SessionResponseShipping2
*/
Components\SessionResponseShipping2 $value = /* values here */
```

