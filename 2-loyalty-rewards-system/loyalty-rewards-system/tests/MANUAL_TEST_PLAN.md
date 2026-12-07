# Manual test plan (fill Result column)
| # | Test | Expected | Result |
|---|---|---|---|
| 1 | Admin generates 10-code batch | CSV downloads; DB has hashes only | |
| 2 | Customer redeems valid code | Points added once | |
| 3 | Redeem same code again (and from a 2nd account) | Rejected | |
| 4 | Two tabs submit same code simultaneously | Exactly one succeeds | |
| 5 | 5 wrong codes | Locked out 15 min; shows in Fraud watch | |
| 6 | Void batch, then redeem unused code | Rejected | |
| 7 | Claim reward with too few points | Rejected | |
| 8 | Claim last-stock reward from 2 accounts | One succeeds | |
| 9 | Admin cancels claim | Points refunded, stock restored | |
| 10 | Customer opens admin.php | Redirected to login | |
