# ListSubscriptionResponseStatus

The subscription's current status is directly related to the status of the underlying customer or mandate that is
enabling the subscription.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name        | Value       |
| ----------- | ----------- |
| `Pending`   | pending     |
| `Active`    | active      |
| `Canceled`  | canceled    |
| `Suspended` | suspended   |
| `Completed` | completed   |