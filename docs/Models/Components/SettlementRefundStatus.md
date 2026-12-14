# SettlementRefundStatus

The refund's status. Settlement refunds are normally `refunded`, but can be `failed` if the refund
could not be processed.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name       | Value      |
| ---------- | ---------- |
| `Refunded` | refunded   |
| `Failed`   | failed     |