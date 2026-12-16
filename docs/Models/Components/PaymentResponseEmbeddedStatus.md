# PaymentResponseEmbeddedStatus

The payment's status. Refer to the [documentation regarding statuses](https://docs.mollie.com/docs/handling-payment-status) for more info about which
statuses occur at what point.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name         | Value        |
| ------------ | ------------ |
| `Open`       | open         |
| `Pending`    | pending      |
| `Authorized` | authorized   |
| `Paid`       | paid         |
| `Canceled`   | canceled     |
| `Expired`    | expired      |
| `Failed`     | failed       |