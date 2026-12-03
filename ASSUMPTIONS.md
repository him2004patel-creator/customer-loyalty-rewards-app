# Assumptions
1. Each product box contains one unique hidden code. This is low-cost and easy to demonstrate; it proves possession of a code, not independently verified retail purchase.
2. One code earns the fixed point value assigned to its product and can be redeemed once.
3. Customers use a unique email and password; email verification and password recovery are outside the prototype.
4. Points are whole numbers and do not expire in this prototype.
5. Factory admin defines rewards, points cost and optional stock. Customer redemption is a request; fulfilment is outside the prototype.
6. Points are deducted when a reward request is created.
7. Codes are generated with cryptographically secure randomness; only SHA-256 hashes and a short hint are stored. Full codes are displayed once for printing.
8. InnoDB row locks and transactions prevent ordinary replay and concurrent double redemption. Production needs distributed rate limiting, anomaly detection and batch auditing.
9. One initial administrator is provisioned with a one-time setup script that must be deleted after use. Production needs MFA, password change and roles.
10. Local XAMPP deployment is assumed; no public hosting is included.
11. Customer name, email, password hash and hashed IP for activity monitoring are stored. Production needs privacy notice, retention and deletion policy.
12. Example reward names and points are placeholders for the factory owner to replace.
