# Delicious Bites — PHP deployment

Requires PHP 8.1+, MySQL/MariaDB, and PDO MySQL. This is not a static-site project and PHP pages cannot run on Vercel static hosting.

## Database
1. Create a MySQL database and database user in your PHP hosting control panel.
2. Import schema.sql using phpMyAdmin.
3. Copy config.example.php to config.local.php and enter the database host, name, username and password. Never commit config.local.php.
Alternatively set DB_HOST, DB_NAME, DB_USER and DB_PASS environment variables.

## Upload
Upload the repository contents to your PHP host document root (often public_html). Ensure index.php is in that root. Keep image/video assets and Bootstrap files alongside the PHP files.

## Admin
Register your own account. In phpMyAdmin, promote it with:
UPDATE users SET role='admin' WHERE email='YOUR_EMAIL_ADDRESS';
The admin order-management page is admin.php.

## Current scope
Orders require login and are stored in a database transaction. Reservations and contact messages are stored in MySQL. Online payments, email notifications, and reservation confirmation automation are not included.
Use HTTPS and strong database credentials.