# ListMandateResponseStatus

The status of the mandate. A status can be `pending` for mandates when the first payment is not yet finalized, or
when we did not received the IBAN yet from the first payment.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name      | Value     |
| --------- | --------- |
| `Valid`   | valid     |
| `Pending` | pending   |
| `Invalid` | invalid   |