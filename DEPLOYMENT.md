# KEELSON Technical Services - cPanel Deployment Guide

## 1) Create Database (cPanel)
1. Login to cPanel.
2. Open `MySQL Databases`.
3. Create a new database (example: `keelson_db`).

## 2) Create Database User
1. In `MySQL Databases`, create a user.
2. Set a strong password.
3. Add user to the database and grant `ALL PRIVILEGES`.

## 3) Import SQL in phpMyAdmin
1. Open `phpMyAdmin`.
2. Select your database.
3. Click `Import`.
4. Choose `database/schema.sql` from this project.
5. Run import and verify tables are created.

## 4) Update DB Credentials
Edit `config/database.php`:
- `host`
- `port`
- `database`
- `username`
- `password`

## 4.1) Set SMTP Password Securely (Shared Hosting Friendly)
Do not hardcode SMTP passwords in `config/config.php`.

Preferred on shared hosting:
1. Copy `config/secrets.example.php` to `config/secrets.php`.
2. Set `contact_smtp_password` in `config/secrets.php`.
3. Keep `config/secrets.php` outside `public_html` (current structure already does this).
4. Set file permissions to `600` or `640`.

Optional alternative:
- If env vars are available on your host, set `CONTACT_SMTP_PASSWORD`.
- `config/config.php` supports both `config/secrets.php` and env var fallback.

## 5) Upload Files
1. Upload project directories to your hosting account.
2. Ensure web root points to `public_html` contents.
3. If your account already has `public_html` as root:
   - Place files from local `public_html/` into server `public_html/`
   - Place `app/`, `config/`, `database/` one level above `public_html`.

## 6) Set Upload Permissions
Set `public_html/assets/uploads` permission to `755`.

## 7) Set PHP Version
From cPanel `MultiPHP Manager` or `Select PHP Version`:
- Set domain to `PHP 8.x` (8.1+ recommended).

## Post-Deploy Security Checklist
1. Create the first admin manually with a bcrypt password hash.
2. Enforce HTTPS on domain.
3. Keep `display_errors` off in production.
4. Verify `app/.htaccess` and `config/.htaccess` deny direct access.
