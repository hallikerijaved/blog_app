# Simple Blog CRUD (PHP + MySQL)

## Description
A minimal blog application demonstrating Create, Read, Update, Delete (CRUD) operations with user authentication using PHP (PDO) and MySQL.

## Setup
1. Place the files in your webserver directory (e.g., XAMPP `htdocs/blog_app`).
2. Import `schema.sql` into your MySQL server (phpMyAdmin or `mysql` CLI).
3. Update DB credentials in `config.php`.
4. Start Apache & MySQL and visit `http://localhost/blog_app/register.php`.

## Files
- `config.php` - DB connection and helpers
- `header.php`, `footer.php` - layout
- `register.php`, `login.php`, `logout.php` - authentication
- `index.php`, `create.php`, `edit.php`, `delete.php` - posts CRUD
- `schema.sql` - database schema

## Security Notes
- Uses `password_hash` and `password_verify`.
- PDO prepared statements to prevent SQL injection.
- Output escaped with `htmlspecialchars`.
- Consider adding CSRF protection and HTTPS in production.
