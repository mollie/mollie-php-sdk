# PaymentDetailsFailureReasonResponse

A failure code to help understand why the payment failed.

Note: `Unknown reason` is a PPRO-specific fallback value and is returned
as-is (title case, with a space), unlike every other value in this enum.
It's distinct from `unknown_reason`, which is the equivalent fallback for
card payments.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                           | Value                          |
| ------------------------------ | ------------------------------ |
| `AuthenticationAbandoned`      | authentication_abandoned       |
| `AuthenticationFailed`         | authentication_failed          |
| `AuthenticationRequired`       | authentication_required        |
| `AuthenticationUnavailableAcs` | authentication_unavailable_acs |
| `CardDeclined`                 | card_declined                  |
| `CardExpired`                  | card_expired                   |
| `InactiveCard`                 | inactive_card                  |
| `InsufficientFunds`            | insufficient_funds             |
| `InvalidAccount`               | invalid_account                |
| `InvalidCvv`                   | invalid_cvv                    |
| `InvalidCardHolderName`        | invalid_card_holder_name       |
| `InvalidCardNumber`            | invalid_card_number            |
| `InvalidCardType`              | invalid_card_type              |
| `PossibleFraud`                | possible_fraud                 |
| `RefusedByIssuer`              | refused_by_issuer              |
| `ShopperBlockedCard`           | shopper_blocked_card           |
| `UnknownReasonLower`           | unknown_reason                 |
| `UnknownReasonMixed`           | Unknown reason                 |