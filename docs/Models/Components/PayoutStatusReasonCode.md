# PayoutStatusReasonCode

A machine-readable code describing the reason for the payout's current status.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                   | Value                  |
| ---------------------- | ---------------------- |
| `Requested`            | requested              |
| `Initiated`            | initiated              |
| `ProcessingAtBank`     | processing_at_bank     |
| `Completed`            | completed              |
| `Canceled`             | canceled               |
| `Failed`               | failed                 |
| `InsufficientFunds`    | insufficient_funds     |
| `Returned`             | returned               |
| `InvalidRequest`       | invalid_request        |
| `OrganizationInactive` | organization_inactive  |
| `PayoutsBlocked`       | payouts_blocked        |
| `BankProcessingFailed` | bank_processing_failed |
| `BalanceNotFound`      | balance_not_found      |
| `Expired`              | expired                |