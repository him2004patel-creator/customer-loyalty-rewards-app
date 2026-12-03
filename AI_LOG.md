# AI interaction log — personalize before submission
This is a starter example. Replace or edit entries to accurately reflect the prompts, outputs, mistakes and fixes from your own development process. Do not claim an event or test occurred unless you verified it.

1. **Requirements breakdown** — Prompt: "Convert the factory loyalty brief into customer/admin workflows, security requirements and assumptions." Outcome: customer accounts, one-time box codes, points ledger, reward catalogue and admin dashboard.
2. **Proof of purchase** — Prompt: "Compare receipt upload, QR and hidden scratch codes for a small factory." Outcome: chose unique hidden codes for a low-cost prototype; documented that possession of a code is not independent retail verification.
3. **Potential AI mistake: plaintext codes** — A naive suggestion could store readable codes or trust a browser-side used flag. I checked the schema/handler and selected SHA-256 hashes plus server-side state. Replace this with the actual AI output and your own observed correction.
4. **Potential AI mistake: race condition** — A simple SELECT then UPDATE can permit simultaneous requests to award points twice. I reviewed the transaction and used InnoDB `SELECT ... FOR UPDATE`, conditional update and a ledger insert in one transaction. Replace this with your actual prompt and test evidence.
5. **Authentication** — Prompt: "Implement PHP customer registration/login with PDO." Outcome: prepared statements, password hashing and session regeneration.
6. **Admin workflow** — Prompt: "Build product code generation and reward management for the factory owner." Outcome: bounded batch generation, one-time code display, product points and reward stock.
7. **Testing** — Prompt: "Create manual tests for duplicate code use, invalid codes, insufficient points and unauthenticated access." Outcome: test plan added; enter actual results after running tests.
