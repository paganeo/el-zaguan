# Deployment & Version Control Log — Restaurante El Zaguán

## 2026-12-02 — Editorial Redesign, Internal Pages & Journal Expansion

### Changes Included
- **Editorial Art Direction:** Updated `public/assets/css/styles.css` and `src/Views/home.php` with deep charcoal (`#191714`), warm ivory (`#F3EFE6`), natural cream (`#E9E1D3`), dark burgundy (`#542B29`), muted olive (`#65664A`), copper (`#A36D45`), and `Cormorant Garamond` + `Inter` typography.
- **Strict Food-Only Gallery:** Updated the "From Our Kitchen & Table" section to display only verified dish photography alongside clearly labeled kitchen photography placeholders.
- **Database-Driven Menu, Timeline & Inquiries:** Expanded `src/Database/Schema.php` with `menu_categories`, `menu_items`, `timeline_events`, `inquiries`, and `site_settings`, plus staff CRUD in `src/Views/staff_dashboard.php`.
- **9 Internal Pages:** Added `/menu`, `/steaks-and-grill`, `/drinks-and-desserts`, `/our-story`, `/granada`, `/guest-reviews`, `/private-events`, `/catering`, and `/contact`.
- **Editorial Journal (`/journal`):** Added magazine index and 10 SEO-ready articles under `/journal/{slug}`.

### Verification
- `php -l` passed across all 39 PHP files.
- In-memory SQLite integration tests passed (`ALL_EXPANDED_TESTS_PASSED`).
- HTTP `200` verified across all 21 public routes; unauthenticated `/staff` returned `302` redirect to `/staff/login`.

### Git & SFTP Status
- **Git Commit:** Committed locally on branch `master`.
- **GitHub Push:** Pending — no `origin` remote is configured in this repository yet (`git remote add origin <repo-url>` required before `git push -u origin master`).
- **SFTP Production Upload:** Uploaded via SFTP to `/home/elzaguangranada/htdocs/elzaguangranada.com` on `159.69.37.190`.
