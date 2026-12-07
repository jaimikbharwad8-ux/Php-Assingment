# Architecture
**Why this stack:** PHP + MySQL is cheap to host and easy to explain. InnoDB transactions and row locks give the correctness needed for single-use codes and point spending. No framework keeps every line reviewable.

## Data model
```mermaid
erDiagram
  users ||--o{ points_ledger : has
  users ||--o{ attempts : makes
  users ||--o{ claims : places
  batches ||--o{ codes : contains
  users |o--o{ codes : redeems
  rewards ||--o{ claims : for
  users ||--o{ audit_log : "admin writes"
```
## Redeem flow
```mermaid
flowchart TD
  A[Customer submits code] --> B{Locked out?}
  B -- yes --> X[Reject]
  B -- no --> C{Checksum ok?}
  C -- no --> F[Log failed attempt] --> X
  C -- yes --> D[UPDATE codes SET redeemed_by WHERE hash AND redeemed_by IS NULL AND batch active/not expired]
  D -- 0 rows --> F
  D -- 1 row --> E[Ledger +points, log success]
```
Spending: transaction locks the user row and reward row, checks balance and stock, writes a negative ledger row + claim.
