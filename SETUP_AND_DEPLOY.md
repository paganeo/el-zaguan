# Setup & CloudPanel Deployment Guide — Restaurante El Zaguán

## 1. Requirements
- **PHP:** 8.2 or 8.3+
- **Required PHP Extensions:** `pdo`, `pdo_sqlite` (or `pdo_mysql` for MariaDB/MySQL), `mbstring`, `openssl`, `json`, `session` (plus `gd` if re-running `bin/optimize-media.php`).

## 2. Environment Configuration
1. Copy `.env.example` to `.env` in the project root (outside `public/`):
   ```bash
   cp .env.example .env
   ```
2. Update `APP_URL`, `DB_DRIVER` (`sqlite` or `mysql`), and database credentials if using MySQL/MariaDB.
3. Never commit `.env` or `storage/database/*.sqlite` to Git.

## 3. Database Setup & Staff Account Creation
The schema (`staff_users`, `reservations`, `rate_limits`) is created automatically on first request or when running any CLI script.

Create your first staff account from the command line (never hardcode passwords in code):
```bash
php bin/create-staff.php manager "Restaurant Manager"
```
You will be prompted for a password (minimum 12 characters), hashed with `password_hash(..., PASSWORD_DEFAULT)`.

## 4. CloudPanel Deployment (SFTP)
1. In CloudPanel, create a **PHP** site and set the **Root Directory** to `/home/<site-user>/htdocs/<domain>/public` so `src/`, `bin/`, `storage/`, and `.env` stay **outside** the public web root.
2. Upload the project files via SFTP (`.vscode/sftp.json` is configured with `uploadOnSave: true`; fill in your CloudPanel host, site user, password/key, and `remotePath`).
3. Ensure `storage/` and `storage/database/` are writable by the PHP-FPM user (`chmod 750 storage storage/database`).
4. Enable **Let's Encrypt SSL/HTTPS** in CloudPanel and force HTTP → HTTPS redirection. When served over HTTPS, the app automatically enables `Secure` session cookies and `Strict-Transport-Security`.

## 5. Reservation Data Retention & Backups
- **Retention policy:** Run `php bin/purge-old-reservations.php` via a daily cron job in CloudPanel to delete reservation records older than `RESERVATION_RETENTION_DAYS` (default: 90 days).
- **Backups:** Back up `storage/database/elzaguan.sqlite` (or your MySQL database) and `.env` daily using CloudPanel's backup schedule.

## 6. Local Development
Run PHP's built-in server from the project root:
```bash
php -S 127.0.0.1:8000 -t public public/index.php
```
