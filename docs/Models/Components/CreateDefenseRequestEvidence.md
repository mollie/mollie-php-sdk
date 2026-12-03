# CreateDefenseRequestEvidence


## Fields

| Field                                                              | Type                                                               | Required                                                           | Description                                                        | Example                                                            |
| ------------------------------------------------------------------ | ------------------------------------------------------------------ | ------------------------------------------------------------------ | ------------------------------------------------------------------ | ------------------------------------------------------------------ |
| `fileId`                                                           | *string*                                                           | :heavy_check_mark:                                                 | The ID of an uploaded evidence file.                               | file_1A2B3C4D5E                                                    |
| `description`                                                      | *?string*                                                          | :heavy_minus_sign:                                                 | A short description of the evidence.                               | Shipping confirmation                                              |
| `type`                                                             | [Components\EvidenceType](../../Models/Components/EvidenceType.md) | :heavy_check_mark:                                                 | The type of evidence attached to a dispute defense.                | shipping-proof                                                     |