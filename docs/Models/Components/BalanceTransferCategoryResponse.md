# BalanceTransferCategoryResponse

The type of the transfer. Different fees may apply to different types of transfers.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                   | Value                  |
| ---------------------- | ---------------------- |
| `InvoiceCollection`    | invoice_collection     |
| `Purchase`             | purchase               |
| `Chargeback`           | chargeback             |
| `Refund`               | refund                 |
| `ServicePenalty`       | service_penalty        |
| `DiscountCompensation` | discount_compensation  |
| `ManualCorrection`     | manual_correction      |
| `OtherFee`             | other_fee              |