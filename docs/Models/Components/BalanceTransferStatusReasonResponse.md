# BalanceTransferStatusReasonResponse

A machine-readable code that indicates the reason for the transfer's status.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                        | Value                       |
| --------------------------- | --------------------------- |
| `RequestCreated`            | request_created             |
| `Success`                   | success                     |
| `SourceNotAllowed`          | source_not_allowed          |
| `DestinationNotAllowed`     | destination_not_allowed     |
| `InsufficientFunds`         | insufficient_funds          |
| `InvalidSourceBalance`      | invalid_source_balance      |
| `InvalidDestinationBalance` | invalid_destination_balance |
| `TransferRequestExpired`    | transfer_request_expired    |
| `TransferLimitReached`      | transfer_limit_reached      |