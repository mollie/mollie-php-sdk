# CaptureModeResponse

Indicate if the funds should be captured immediately or if you want to [place a hold](https://docs.mollie.com/docs/place-a-hold-for-a-payment#/) 
and capture at a later time.

This field needs to be set to `manual` for method `riverty`.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name        | Value       |
| ----------- | ----------- |
| `Automatic` | automatic   |
| `Manual`    | manual      |