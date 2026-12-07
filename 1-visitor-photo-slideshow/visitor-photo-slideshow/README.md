# Visitor Photo Slideshow
Visitors enter a name, tick a consent box and upload photos. Each new photo plays on a TV/computer screen (`display.html`) within ~3 seconds, followed by that visitor's previous photos if they are returning.

**Stack:** PHP 8.1+ (PDO, GD), MySQL/MariaDB, vanilla HTML/CSS/JS.

## Setup
1. `mysql -u root -p -e "CREATE DATABASE slideshow"` then `mysql -u root -p slideshow < sql/schema.sql`
2. `cp .env.example .env` and fill in DB credentials.
3. Run: `php -S 0.0.0.0:8000 -t public` (needs `php-gd`, `php-mysql`, `php-fileinfo`).
4. Visitors open `http://<host>:8000/`; open `http://<host>:8000/display.html` on the TV.
5. Tests: `php tests/run_tests.php` + manual plan in `tests/MANUAL_TEST_PLAN.md`.
6. Upload limit: also set `upload_max_filesize=6M`, `post_max_size=30M` in php.ini.

Deployed link: _add yours here_
