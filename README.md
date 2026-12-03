# Customer Loyalty Rewards System
PHP/MySQL academic prototype for a factory loyalty programme. Customers register, enter a unique code hidden inside a product box, earn points and redeem rewards. The factory owner creates products, generates codes, creates rewards and monitors redemptions.

## Stack
HTML5, CSS3, vanilla JavaScript, PHP 8+, PDO, MySQL/MariaDB, XAMPP.

## Setup
1. Extract `customer-loyalty-rewards-app.zip` into `C:\xampp\htdocs\`.
2. Start MySQL and Apache in XAMPP. If Windows blocks Apache's PHP DLL, resolve the application-control issue safely or use an approved PHP server; do not disable security protections solely for this assignment.
3. Open `http://localhost/phpmyadmin/` and import `database/schema.sql`.
4. Check `config/db.php` credentials (default XAMPP commonly uses root with empty password).
5. Open `http://localhost/customer-loyalty-rewards-app/setup_admin.php` once. Temporary admin: `admin` / `ChangeMe-123!`. Delete `setup_admin.php` immediately and change the password before real use.
6. Visit `http://localhost/customer-loyalty-rewards-app/`.

## Demo
Admin creates a product and a batch of codes; copy/print the codes once and place one in each box. Customer registers, redeems a code, checks points, then redeems a reward. Reusing the same code must fail.

## Security / limitations
Codes are random and only SHA-256 hashes are stored. Redemption uses an InnoDB transaction and row lock. This prototype uses session-level failed-attempt limiting; production requires shared rate limiting, HTTPS, MFA, code-print batch controls, tamper-evident packaging, audit and fulfilment workflows. A code proves possession of packaging, not independent proof of a retail purchase. No email verification, QR scanning, password reset or deployed URL is included.

See ASSUMPTIONS.md, ARCHITECTURE.md, AI_LOG.md and tests/TEST_PLAN.md. Record actual test results before submission. Add your public GitHub URL after publishing.
