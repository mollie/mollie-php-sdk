# SalesInvoiceStatusResponse

The current status of the invoice.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name              | Value             |
| ----------------- | ----------------- |
| `Draft`           | draft             |
| `Issuing`         | issuing           |
| `Issued`          | issued            |
| `PendingPayment`  | pending-payment   |
| `Paid`            | paid              |
| `Overdue`         | overdue           |
| `PaymentReversed` | payment-reversed  |
| `Cancelled`       | cancelled         |
| `Expired`         | expired           |
| `Failed`          | failed            |