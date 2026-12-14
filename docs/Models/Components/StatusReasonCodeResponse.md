# StatusReasonCodeResponse

A machine-readable code indicating the reason for the transfer's terminal status.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                | Value               |
| ------------------- | ------------------- |
| `InsufficientFunds` | insufficient-funds  |
| `Rejected`          | rejected            |
| `Error`             | error               |