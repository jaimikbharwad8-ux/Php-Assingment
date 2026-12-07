# Customer Loyalty Rewards System
A factory prints a unique one-time code inside each product box. Customers register, enter the code to earn points, and spend points on rewards. The owner generates code batches, manages rewards/claims and monitors fraud from an admin dashboard.

**Stack:** PHP 8.1+ (PDO), MySQL/MariaDB (InnoDB), vanilla HTML/CSS.

## Setup
1. `mysql -u root -p -e "CREATE DATABASE loyalty"` then `mysql -u root -p loyalty < sql/schema.sql`
2. `cp .env.example .env`; set DB credentials, a long random `CODE_PEPPER`, and admin email/password.
3. `php setup.php` (creates the owner account), then `php -S localhost:8000`
4. Customers: `http://localhost:8000/` · Owner logs in at the same page → admin dashboard.
5. Tests: `php tests/run_tests.php` and `tests/MANUAL_TEST_PLAN.md`.
6. In production use HTTPS and keep `.env` out of the web root.

Deployed link: _add yours here_
