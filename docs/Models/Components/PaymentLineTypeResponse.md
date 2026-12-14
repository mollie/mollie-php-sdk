# PaymentLineTypeResponse

The type of product purchased. For example, a physical or a digital product.

The `tip` payment line type is not available when creating a payment.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name          | Value         |
| ------------- | ------------- |
| `Physical`    | physical      |
| `Digital`     | digital       |
| `ShippingFee` | shipping_fee  |
| `Discount`    | discount      |
| `StoreCredit` | store_credit  |
| `GiftCard`    | gift_card     |
| `Surcharge`   | surcharge     |
| `Tip`         | tip           |