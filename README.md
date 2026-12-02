# Restaurante El Zaguán — Granada, Nicaragua

Official PHP 8.3 web application for **Restaurante El Zaguán** (Av. la Sirena, east side of Granada Cathedral).

## Project Layout
- `public/` — Web root (`index.php`, `.htaccess`, CSS, JS, optimized media)
- `src/` — Application code (database schema, PDO models, security/auth/CSRF, views)
- `bin/` — CLI utilities (`create-staff.php`, `purge-old-reservations.php`, `optimize-media.php`)
- `storage/` — Unedited authorized media sources and runtime SQLite database (outside web root)

## Documentation
- [`SETUP_AND_DEPLOY.md`](SETUP_AND_DEPLOY.md) — PHP requirements, database setup, CloudPanel deployment, and backups
- [`MEDIA_MANIFEST.md`](MEDIA_MANIFEST.md) — Verified media sources, captions, and asset inventory
- [`OWNER_CONFIRMATION.md`](OWNER_CONFIRMATION.md) — Owner confirmation checklist
- [`DEPLOYMENT_LOG.md`](DEPLOYMENT_LOG.md) — Version control and SFTP deployment history
- [`PAGE_CONVENTIONS.md`](PAGE_CONVENTIONS.md) — Standards for new pages (WhatsApp Spanish order text, reservation modal, trailing slashes, Lucide icons)
