# Architecture
## Stack
HTML/CSS for responsive UI; vanilla JavaScript for small interactions; PHP for server-side validation, sessions and reward rules; PDO with MySQL/MariaDB for prepared statements and transactions; XAMPP for local development.

## Workflow
1. Admin creates a product and code batch.
2. PHP creates random codes with `random_bytes`, stores only SHA-256 hashes, and shows plaintext codes once.
3. Codes are inserted inside matching product boxes.
4. Customer logs in and submits a code.
5. Server normalizes and hashes it, locks the matching row with `SELECT ... FOR UPDATE`, checks unused status, marks it redeemed and inserts a points ledger row in one transaction.
6. Customer reward request locks the reward row, checks balance/stock, deducts points and records the request in one transaction.

## Data model
`admins`, `customers`, `products`, `product_codes`, `point_transactions`, `rewards`, `reward_redemptions`, `activity_logs`.

## ER diagram
```mermaid
erDiagram
 CUSTOMERS ||--o{ PRODUCT_CODES : redeems
 PRODUCTS ||--o{ PRODUCT_CODES : has
 CUSTOMERS ||--o{ POINT_TRANSACTIONS : owns
 CUSTOMERS ||--o{ REWARD_REDEMPTIONS : requests
 REWARDS ||--o{ REWARD_REDEMPTIONS : selected
 CUSTOMERS ||--o{ ACTIVITY_LOGS : generates
```

## Controls
Unique random codes and one-time status prevent replay; row locks and transactions prevent concurrent double awards; prepared statements reduce SQL injection; CSRF tokens protect POST forms; output escaping reduces XSS; `password_hash`/`password_verify` protect passwords. The prototype's failed-code limit is session-only and is not sufficient for production.
