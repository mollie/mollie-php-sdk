# PayoutStatus

The status of the payout.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name               | Value              |
| ------------------ | ------------------ |
| `Requested`        | requested          |
| `Initiated`        | initiated          |
| `ProcessingAtBank` | processing-at-bank |
| `Completed`        | completed          |
| `Failed`           | failed             |
| `Canceled`         | canceled           |