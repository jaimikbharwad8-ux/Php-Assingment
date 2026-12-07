# Assumptions
| Gap | Choice | Why |
|---|---|---|
| Proof of purchase | Unique single-use code printed inside the sealed box | Hidden until the box is opened; cheap for a factory to print. |
| Code format | 11 random chars + 1 checksum char, no 0/O/1/I | Typos are rejected without hitting the DB; ~55 bits of randomness is unguessable with lockout. |
| Code storage | Only HMAC-SHA256 (with secret pepper) stored | A DB leak does not leak usable codes. Plain codes exist only in the CSV downloaded once at generation. |
| Reuse prevention | Atomic `UPDATE … WHERE redeemed_by IS NULL`, check rowCount | Race-safe: concurrent submits cannot double-redeem. |
| Brute force | 5 failed tries / 15 min per user, all attempts logged with IP | Makes guessing infeasible; flagged in Fraud watch. |
| Fraud accepted risk | Someone who opens boxes in a shop and redeems early | Mitigate with batch expiry/void; not solvable in software alone. |
| Points | Append-only ledger; balance = SUM | Auditable; refunds are new rows. |
| Rewards | Owner-defined, finite stock, fulfilment is manual (pending → fulfilled/cancelled) | Factory ships rewards itself. |
| Accounts | Email + password (bcrypt), customers must register | Ties codes to a person. No email verification (out of scope). |
| Admin | Single role `admin`, created via CLI | No public admin signup. |
| Batch size | Max 5000 codes per batch | Keeps request time/memory sane. |
