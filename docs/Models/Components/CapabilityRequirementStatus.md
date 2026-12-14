# CapabilityRequirementStatus

The status of the requirement depends on its due date.
If no due date is given, the status will be `requested`.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name           | Value          |
| -------------- | -------------- |
| `CurrentlyDue` | currently-due  |
| `PastDue`      | past-due       |
| `Requested`    | requested      |