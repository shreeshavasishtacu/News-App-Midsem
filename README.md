# Tech News (PHP & MySQL)

Simple PHP and MySQL News App built for **ECS303: Web Technologies** (Mid-Semester).

## Files
- `db.php`, `db.sql` — PDO connection, session, CSRF helper, and database schema/seed
- `header.php`, `footer.php` — Shared plain HTML header and footer
- `index.php`, `category.php`, `search.php`, `article.php` — Public news pages and comments
- `login.php`, `register.php`, `logout.php` — User authentication
- `admin.php`, `admin_form.php`, `admin_categories.php` — Admin CRUD for articles and categories

## Setup
1. Import `db.sql` into MySQL (`newstech_php`).
2. Run `php -S 127.0.0.1:8000`.
3. Open `http://127.0.0.1:8000`.
