# PaymentResponseEmbeddedEmbedded

An object with the embedded resources you requested via the `embed` query string parameter. Only present
when the `embed` parameter was used.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `captures`                                                                                    | array<[Components\CaptureResponse](../../Models/Components/CaptureResponse.md)>               | :heavy_minus_sign:                                                                            | The captures created for this payment. Only present when `embed=captures` is requested.       |
| `refunds`                                                                                     | array<[Components\RefundResponse](../../Models/Components/RefundResponse.md)>                 | :heavy_minus_sign:                                                                            | The refunds created for this payment. Only present when `embed=refunds` is requested.         |
| `chargebacks`                                                                                 | array<[Components\EntityChargeback](../../Models/Components/EntityChargeback.md)>             | :heavy_minus_sign:                                                                            | The chargebacks created for this payment. Only present when `embed=chargebacks` is requested. |