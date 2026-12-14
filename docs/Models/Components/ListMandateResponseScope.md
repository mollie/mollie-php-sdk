# ListMandateResponseScope

An array defining the eligible use cases for the mandate. For creditcard mandates, this field will always be 
present and can contain one or both of the following values:


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                 | Value                |
| -------------------- | -------------------- |
| `CustomerPresent`    | customer-present     |
| `CustomerNotPresent` | customer-not-present |