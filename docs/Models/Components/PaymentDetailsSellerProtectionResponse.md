# PaymentDetailsSellerProtectionResponse

Indicates to what extent the payment is eligible for PayPal's Seller Protection. Only available for PayPal
payments, and if the information is made available by PayPal.


## Values

Known values use native enum cases. An unrecognized value is returned as a `string` and can be passed back to the SDK.

| Name                                    | Value                                   |
| --------------------------------------- | --------------------------------------- |
| `EligibleUpper`                         | ELIGIBLE                                |
| `PartiallyEligibleUpper`                | PARTIALLY_ELIGIBLE                      |
| `NotEligible`                           | NOT_ELIGIBLE                            |
| `EligibleMixed`                         | Eligible                                |
| `Ineligible`                            | Ineligible                              |
| `PartiallyEligibleINROnly`              | Partially Eligible - INR Only           |
| `PartiallyEligibleUnauthOnly`           | Partially Eligible - Unauth Only        |
| `PartiallyEligibleMixed`                | Partially Eligible                      |
| `None`                                  | None                                    |
| `Active`                                | Active                                  |
| `FraudControlUnauthPremiumEligible`     | Fraud Control - Unauth Premium Eligible |