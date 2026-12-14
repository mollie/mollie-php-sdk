# ListEntityBalanceTransferFrequency

The frequency with which the available amount on the balance will be settled to the configured transfer
destination.

Settlements created during weekends or on bank holidays will take place on the next business day.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name             | Value            |
| ---------------- | ---------------- |
| `EveryDay`       | every-day        |
| `Daily`          | daily            |
| `EveryMonday`    | every-monday     |
| `EveryTuesday`   | every-tuesday    |
| `EveryWednesday` | every-wednesday  |
| `EveryThursday`  | every-thursday   |
| `EveryFriday`    | every-friday     |
| `Monthly`        | monthly          |
| `RevenueDay`     | revenue-day      |
| `Never`          | never            |