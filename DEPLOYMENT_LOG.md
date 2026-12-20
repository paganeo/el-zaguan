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

## 2026-12-02 (Update 2) — Individual Menu Product Pages, Reviews & Removal of OlaClick References

### Changes Included
- **Removed Public OlaClick References:** Replaced all public-facing OlaClick mentions/links with direct WhatsApp ordering (`+505 8463-6975`) and copied service/delivery/menu details directly into the site database.
- **Individual Menu Product Pages (`/menu/{slug}`):** Added `slug` and `elaboration` columns (with automatic schema migration and backfill in `src/Database/Schema.php`), created `src/Views/pages/menu_item.php` with dish description, preparation/elaboration notes, pricing, and related dishes, and enabled `elaboration` editing in `/staff`.
- **Tripadvisor & Google Maps Reviews:** Added `src/Data/ReviewsData.php` with 3 English Tripadvisor reviews, Google Maps guest feedback highlights, and direct links to Tripadvisor and Google Maps on `/` and `/guest-reviews`.

### Verification & Deployment
- `php -l` passed across all 41 PHP files (`ALL_SYNTAX_CLEAN`).
- In-memory tests passed (`ALL_MENU_AND_REVIEWS_TESTS_PASSED`) and `HTTP 200` verified on `/`, `/menu`, `/menu/filete-don-bernando`, `/menu/vigoron-granadino`, `/menu/pio-v`, `/guest-reviews`, and `/contact`.
- Committed locally and uploaded to CloudPanel via SFTP.

## 2026-12-02 (Update 3) — Full Removal of Legacy Node.js Project

### Changes Included
- Removed all Node.js / Next.js / Vinext / Wrangler / Drizzle / Vite directories and config files (`app/`, `db/`, `drizzle/`, `examples/`, `node_modules/`, `tests/`, `work/`, `worker/`, `build/`, `dist/`, `.vinext/`, `.wrangler/`, `.openai/`, `package.json`, `package-lock.json`, `next.config.ts`, `vite.config.ts`, `tsconfig.json`, `drizzle.config.ts`, `eslint.config.mjs`, `postcss.config.mjs`, `dev-server*.log`).
- Removed unused starter SVGs (`public/file.svg`, `public/globe.svg`, `public/window.svg`) and obsolete `src/Data/MenuData.php`.
- Cleaned `.gitignore` and `README.md` for PHP-only project structure.

### Verification & Deployment
- `php -l` passed across all PHP files (`SYNTAX_OK`).
- Verified `HTTP 200` on all main, menu, product, and journal routes and `302` redirect on `/staff`.
- Committed locally and synced removals + updates via SFTP.

## 2026-12-02 (Update 4) — Technical SEO, `sitemap.xml` & `robots.txt`

### Changes Included
- Added dynamic `/robots.txt` disallowing `/staff`, `/reservations`, `/bin/`, `/src/`, `/storage/` and referencing `/sitemap.xml`.
- Added dynamic `/sitemap.xml` outputting 55 URLs across the homepage, 10 internal sections, 34 menu item pages (`/menu/{slug}`), and 10 Journal articles (`/journal/{slug}`).
- Enhanced `src/Views/layout.php` and `public/index.php` with `<link rel="canonical">`, `robots` meta (`noindex, nofollow` on `/staff*`), geo meta tags (`NI-GR`), Open Graph/Twitter cards, and Schema.org JSON-LD (`Restaurant`, `MenuItem`, `Article`, and `BreadcrumbList`).

### Verification & Deployment
- Validated XML structure (`URL_COUNT=55`), `robots.txt`, canonical links, JSON-LD output, and `noindex` on `/staff/login`.
- Committed locally and uploaded updated files to CloudPanel via SFTP.

## 2026-12-02 (Update 5) — Full `https://elzaguangranada.com` URLs, CSS Cache-Busting & `HEAD` Support

### Changes Included
- Added `Html::url()` and `Html::asset()` (with `filemtime` `?v=...` cache-busting) in `src/Support/Html.php` to bypass CloudPanel Nginx's long-lived static CSS/JS cache (`max-age=315360000`).
- Converted all asset paths, internal navigation links, form actions, and media URLs across `src/Views/` to full `https://elzaguangranada.com/...` URLs.
- Added `HEAD` method handling in `public/index.php` so `HEAD` requests return `HTTP 200` instead of `404`.

### Verification & Deployment
- Verified live on `https://elzaguangranada.com/`: `HEAD /` (`200 OK`), `GET /` (`200`), `/menu` (`200`), `/sitemap.xml` (`200`), `/robots.txt` (`200`), and `https://elzaguangranada.com/assets/css/styles.css?v=1796229131` (`200`).
- Committed locally and uploaded via SFTP.

## 2026-12-07 (Update 18) — 2003 INTUR Expansion Plan Timeline Entry & La Gaceta Source Link

### Changes Included
- Added `source_label` and `source_url` columns to `timeline_events` in `src/Database/Schema.php` and `src/Models/Timeline.php` (with idempotent migration for existing databases).
- Inserted the chronological `2003 | Plans to expand El Zaguán` entry (INTUR approval for proposed expansion including a 60-guest event room) and the source link `Read the official notice in La Gaceta (Spanish PDF)` (`https://sajurin.enriquebolanos.org/docs/Gaceta%20No.%20188%20lunes%2006%20de%20Octubre%20de%202003.pdf#page=8`).
- Updated `src/Views/pages/our_story.php` and `src/Views/home.php` to display the source link directly below the entry.

### Verification & Deployment
- Verified `php -l`, idempotent DB migration, live rendering on `/our-story/` and `/`, and SFTP upload.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 6) — Google Maps Place Card, Tripadvisor Photos, Full 68-Dish Menu & Real English Reviews

### Changes Included
- Updated Google Maps link across the site and `site_settings` to the official **Restaurante El Zaguán** Place Card (`/maps/place/Restaurante+El+Zaguán/...`).
- Downloaded and optimized 9 authentic Tripadvisor photos (colonial dining room & brick grill, courtyard arches, Churrasco Maya, Filete Jalapeño, Ceviche, Skewers, Steak with Queso Frito & Tostones, Salmon, and Chocolate Cake) into `public/assets/media/authentic/` (`.webp` and `.jpg`).
- Expanded the database menu catalog in `src/Database/Schema.php` from Tripadvisor's menu photos to **68 dishes across 10 categories**, each with `/menu/{slug}` product page, description, preparation/elaboration, and `MenuItem` + `BreadcrumbList` JSON-LD.
- Updated `src/Data/ReviewsData.php`, `src/Views/home.php`, and `src/Views/pages/guest_reviews.php` with verified English customer reviews from Google Maps and Tripadvisor.

### Verification & Deployment
- Verified `TOTAL_MENU_ITEMS=68`, clean `php -l`, local git commit, and SFTP upload to `159.69.37.190`.

## 2026-12-02 (Update 7) — Calligraphic Vector Logo, Preloader Animation, Custom Scrollbar, Lucide Icons & Trailing Slashes

### Changes Included
- Created infinitely sharp vector calligraphic SVG logos (`public/assets/brand/el-zaguan-logo.svg` and `el-zaguan-logo-dark.svg`) based on the restaurant's script wordmark.
- Added an editorial SVG stroke-drawing curtain preloader (`#ez-preloader`) in `src/Views/layout.php`, `public/assets/css/styles.css`, and `public/assets/js/app.js` (with `sessionStorage` once-per-session gating and `prefers-reduced-motion` support).
- Styled custom copper/charcoal scrollbars in `public/assets/css/styles.css`.
- Self-hosted `public/assets/js/lucide.min.js` and replaced all text arrows/icons across `src/Views/` with Lucide icons while fixing all UTF-8 mojibake.
- Enforced trailing slashes (`/menu/`, `/journal/story-of-el-zaguan/`, etc.) in `Html::url()`, `sitemap.xml`, JSON-LD, and via `301` canonical redirects in `public/index.php`.

### Verification & Deployment
- Verified clean `php -l`, local git commit, and SFTP upload to `159.69.37.190`.

## 2026-12-02 (Update 9) — Refined Culinary Copy for Dishes, Beverages & Desserts

### Changes Included
- Rewrote all 68 menu item descriptions, preparation/elaboration notes, and 10 category subtitles in `src/Database/Schema.php` with evocative, grounded culinary English prose.

### Verification & Deployment
- Verified `php -l` and database sync across all 68 items.
- Committed locally and uploaded `src/Database/Schema.php` and `DEPLOYMENT_LOG.md` via SFTP.

## 2026-12-02 (Update 10) — Custom El Zaguán Calligraphic Favicon

### Changes Included
- Replaced the legacy starter `public/favicon.svg` with an El Zaguán calligraphic `Z` monogram (`#191714` charcoal, `#A36D45` copper border, `#F3EFE6` ivory stroke).
- Updated `src/Views/layout.php` to load `favicon.svg` via `Html::asset('/favicon.svg')` for automatic cache-busting.

### Verification & Deployment
- Committed locally and uploaded `public/favicon.svg`, `src/Views/layout.php`, and `DEPLOYMENT_LOG.md` via SFTP.

## 2026-12-02 (Update 11) — New Hero Grill-Cooking Photography

### Changes Included
- Generated and optimized `public/assets/media/generated/hero-grill-cooking.{jpg,webp}` showing steaks and chorizo searing over glowing charcoal embers.
- Updated `src/Views/home.php` hero image to use the new grill-cooking visual and documented it in `MEDIA_MANIFEST.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 12) — Official WhatsApp (`+505 8886-6099`) & Opening Hours (`12:00 – 21:00`)

### Changes Included
- Updated all WhatsApp links and `site_settings` to use exclusively `+505 8886-6099` (`50588866099`), removing all secondary/old numbers (`+505 8463-6975`, `+505 8880-0088`).
- Updated confirmed daily opening hours (`12:00 – 21:00` / `12:00 PM – 9:00 PM`) in `src/Database/Schema.php`, `src/Views/home.php`, `src/Views/pages/contact.php`, and `Restaurant` JSON-LD `openingHoursSpecification` in `public/index.php`.

### Verification & Deployment
- Confirmed zero remaining `olaclick` / `ola.click` / `8463` / `8880` references in `src/` and `public/`.
- Committed locally and uploaded via SFTP.

## 2026-12-07 (Update 18) — 2003 INTUR Expansion Plan Timeline Entry & La Gaceta Source Link

### Changes Included
- Added `source_label` and `source_url` columns to `timeline_events` in `src/Database/Schema.php` and `src/Models/Timeline.php` (with idempotent migration for existing databases).
- Inserted the chronological `2003 | Plans to expand El Zaguán` entry (INTUR approval for proposed expansion including a 60-guest event room) and the source link `Read the official notice in La Gaceta (Spanish PDF)` (`https://sajurin.enriquebolanos.org/docs/Gaceta%20No.%20188%20lunes%2006%20de%20Octubre%20de%202003.pdf#page=8`).
- Updated `src/Views/pages/our_story.php` and `src/Views/home.php` to display the source link directly below the entry.

### Verification & Deployment
- Verified `php -l`, idempotent DB migration, live rendering on `/our-story/` and `/`, and SFTP upload.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 8) — In-Page Reservation Modal, Spanish WhatsApp Order Text & Page Conventions

### Changes Included
- Added `Html::whatsappOrderUrl()` in `src/Support/Html.php` to pre-fill Spanish WhatsApp order messages (dish-specific on `/menu/{slug}/` and general across all ordering buttons).
- Created `src/Views/partials/reservation_modal.php` and wired `[data-open-reserve]` in `public/assets/js/app.js` and `public/assets/css/styles.css` so every Reserve button across all pages opens the reservation form in place instead of redirecting to the homepage.
- Created `PAGE_CONVENTIONS.md` (referenced in `README.md`) documenting these standards for future pages.

### Verification & Deployment
- Verified clean `php -l`, local git commit, and SFTP upload to `159.69.37.190`.

## 2026-12-02 (Update 9) — Refined Culinary Copy for Dishes, Beverages & Desserts

### Changes Included
- Rewrote all 68 menu item descriptions, preparation/elaboration notes, and 10 category subtitles in `src/Database/Schema.php` with evocative, grounded culinary English prose.

### Verification & Deployment
- Verified `php -l` and database sync across all 68 items.
- Committed locally and uploaded `src/Database/Schema.php` and `DEPLOYMENT_LOG.md` via SFTP.

## 2026-12-02 (Update 10) — Custom El Zaguán Calligraphic Favicon

### Changes Included
- Replaced the legacy starter `public/favicon.svg` with an El Zaguán calligraphic `Z` monogram (`#191714` charcoal, `#A36D45` copper border, `#F3EFE6` ivory stroke).
- Updated `src/Views/layout.php` to load `favicon.svg` via `Html::asset('/favicon.svg')` for automatic cache-busting.

### Verification & Deployment
- Committed locally and uploaded `public/favicon.svg`, `src/Views/layout.php`, and `DEPLOYMENT_LOG.md` via SFTP.

## 2026-12-02 (Update 11) — New Hero Grill-Cooking Photography

### Changes Included
- Generated and optimized `public/assets/media/generated/hero-grill-cooking.{jpg,webp}` showing steaks and chorizo searing over glowing charcoal embers.
- Updated `src/Views/home.php` hero image to use the new grill-cooking visual and documented it in `MEDIA_MANIFEST.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 12) — Official WhatsApp (`+505 8886-6099`) & Opening Hours (`12:00 – 21:00`)

### Changes Included
- Updated all WhatsApp links and `site_settings` to use exclusively `+505 8886-6099` (`50588866099`), removing all secondary/old numbers (`+505 8463-6975`, `+505 8880-0088`).
- Updated confirmed daily opening hours (`12:00 – 21:00` / `12:00 PM – 9:00 PM`) in `src/Database/Schema.php`, `src/Views/home.php`, `src/Views/pages/contact.php`, and `Restaurant` JSON-LD `openingHoursSpecification` in `public/index.php`.

### Verification & Deployment
- Confirmed zero remaining `olaclick` / `ola.click` / `8463` / `8880` references in `src/` and `public/`.
- Committed locally and uploaded via SFTP.

## 2026-12-07 (Update 18) — 2003 INTUR Expansion Plan Timeline Entry & La Gaceta Source Link

### Changes Included
- Added `source_label` and `source_url` columns to `timeline_events` in `src/Database/Schema.php` and `src/Models/Timeline.php` (with idempotent migration for existing databases).
- Inserted the chronological `2003 | Plans to expand El Zaguán` entry (INTUR approval for proposed expansion including a 60-guest event room) and the source link `Read the official notice in La Gaceta (Spanish PDF)` (`https://sajurin.enriquebolanos.org/docs/Gaceta%20No.%20188%20lunes%2006%20de%20Octubre%20de%202003.pdf#page=8`).
- Updated `src/Views/pages/our_story.php` and `src/Views/home.php` to display the source link directly below the entry.

### Verification & Deployment
- Verified `php -l`, idempotent DB migration, live rendering on `/our-story/` and `/`, and SFTP upload.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 13) — Mobile Overflow & Responsive Layout Fix

### Changes Included
- Fixed horizontal overflow on mobile viewports (`<= 720px`) in `public/assets/css/styles.css` and `src/Views/home.php` (replaced inline 3-column Google Maps review grid with responsive `.reviews-mini-grid`, hid `.header-cta` on small viewports since it is in the mobile drawer, added `min-width: 0` on grid items, stacked `.story-milestone-row`, wrapped `.breadcrumbs` and `.footer-social`, and added `overflow-x: clip` on `body`/`main`).

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 14) — Google Tag (`GTM-P7TWPR3Q`) Installation & CSP Update

### Changes Included
- Installed Google Tag (`https://www.googletagmanager.com/gtm.js?id=GTM-P7TWPR3Q`) and `public/assets/js/gtag-init.js` in `src/Views/layout.php` on public pages (excluded from `/staff*`).
- Updated `Content-Security-Policy` in `src/Security/Headers.php` to allow `googletagmanager.com` and `google-analytics.com` without weakening `script-src` with `'unsafe-inline'`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 15) — Google Search Console Verification File

### Changes Included
- Added `public/google15f7040b52a2e131.html` for Google Search Console domain verification.

### Verification & Deployment
- Committed locally, uploaded via SFTP, and verified live at `https://elzaguangranada.com/google15f7040b52a2e131.html`.

## 2026-12-02 (Update 16) — Fix Image Aspect Ratio & Stretching Across Site

### Changes Included
- Added `height: auto;` to the global `img` rule in `public/assets/css/styles.css`.
- Removed inline `max-height: 240px` / `height: 100%` styles on `src/Views/home.php` food gallery images (`Filete Jalapeño`, `Ceviche`) that caused vertical stretching on iOS/Safari WebKit.
- Enforced explicit `aspect-ratio: 4 / 3` (and `16 / 10` on mobile hero) on `.food-feature-card .food-img-wrap`, `.food-support-card .food-img-wrap`, and `.granada-band-photo` with `object-fit: cover`.
- Documented image aspect-ratio rules in `PAGE_CONVENTIONS.md`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.

## 2026-12-02 (Update 17) — Press Mentions, Trademark, SICCS Certification & Granada Best in Travel 2027

### Changes Included
- Added `src/Data/PressData.php` with verified links to Condé Nast Traveler (2013), Lonely Planet (2016), Los Angeles Times (2014), The Huffington Post (2016), Rewired and Retired in Nicaragua (2011), Turismo Sin Fronteras (2026), AllRestaurants Magazine (`allrestaurants.eu`), and Best in Travel Magazine.
- Updated `src/Database/Schema.php` timeline milestones (`2001`, `2011–2016`, `2026–2027`) with Nicaragua logo trademark protection and delivered **SICCS** certification by **SITCA** and **CATA Centroamérica**.
- Integrated press sections and Granada Best in Travel 2027 recognition into `/our-story/`, `/granada/`, `/guest-reviews/`, `/`, and `/journal/`.

### Verification & Deployment
- Verified `php -l`, committed locally, and uploaded via SFTP.


## 2026-12-20 — PDF Menu Replacement, Dedicated Beverages Page, Spanish Staff Dashboard & Full Photo Refresh

### User Requests Documented
1. **Reemplazo completo del menú desde el PDF** (`src/Data/MenuCatalogData.php`, `src/Database/Schema.php`, `src/Models/Menu.php`):
   - Eliminado todo el catálogo anterior de Tripadvisor para evitar conflictos y sincronizado con el nuevo menú oficial del PDF (versión `2026-12-20-pdf-v3`).
   - Omitidos todos los ítems sin precio (`$0000` o `$` en blanco): *Fettuccine Carbonara*, *Refresco Cacao*, *Refresco Coyolito*, aguas Luna y Evian, *Jack Daniel's*, vinos blancos/tintos sin precio, *Rosé Wines*, *Aperol* y *Marie Brizard Blue Curacao*.
   - Corregidos errores tipográficos (*Carpaccio*, *Ensalada Tabulé*, *Churrasco Maya*, *Cola de Langosta*, *Micheladas*, *Toña Ultra*, *Absolut*, *Baileys*, *Brandy Torres*, *Cappuccino*, *Espresso*, *Latte*, *Mythos*, etc.).
   - Mantenido todo el sitio y descripciones en **inglés**, conservando los nombres de platillos y bebidas en **español**.
   - **Comida y postres (`/menu/`):** 9 categorías, 56 platillos (*Appetizers, Salads, Soups, Veal Steaks & Grill, Chicken, Pork, Seafood and Fish, Fettuccine, Desserts*).
   - **Bebidas y bar (`/beverages/`):** 13 categorías, 106 ítems (*Beverages, Coffee, National Beer, Foreign Beers, Seltzers, Flor de Caña Shots, Tequila Shots, Vodka Shots, Whisky, White Wines & Sparkling, Red Wines, Cocktails, Appetizers and Digestifs*).

2. **Precio dual legal (USD principal + Córdobas) e iconos dietéticos** (`src/Support/Html.php`, `public/assets/css/styles.css`):
   - Añadida tasa oficial BCN `USD_TO_NIO_RATE = 36.6243`.
   - `Html::renderDualPrice()` muestra `US$` destacado y el equivalente en córdobas (`C$`) más pequeño debajo, con soporte para rangos (`8oz & 16oz`, `8oz & 12oz`) y variantes copa/jarra (sangrías).
   - `Html::renderDietaryIcons()` y `Html::renderDietaryLegend()` con los 4 iconos SVG oficiales: **Without Wheat**, **Dairy-Free**, **Vegetarian** y **Vegan**.

3. **Nueva página de Bebidas y logos de Flor de Caña** (`src/Views/pages/beverages.php`, `public/assets/brand/`, `public/index.php`):
   - Creada ruta dedicada `/beverages/`, agregada al header, menú móvil, footer y `sitemap.xml`.
   - Redirección `301` desde `/drinks-and-desserts/` hacia `/beverages/`.
   - Creados logos vectoriales `public/assets/brand/flor-de-cana-logo.svg` y `public/assets/brand/flor-de-cana-seltzer-logo.svg`.
   - Incluido el recuadro de sabores de *Flor de Caña Premium Seltzer* y el aviso legal `+18 El consumo excesivo de este producto perjudica la salud.`.

4. **Dashboard del personal en español con alta y baja de menú** (`src/Views/staff_dashboard.php`, `src/Views/staff_login.php`, `src/Models/Menu.php`, `public/index.php`):
   - Traducidos completamente al español el panel del personal, login, estados, filtros y mensajes `staff_flash`.
   - Agregadas funciones `Menu::createItem()` (`POST /staff/menu/create`) y `Menu::deleteItem()` (`POST /staff/menu/delete`) con formulario completo para crear platillos/bebidas y botón **Eliminar** con confirmación.
   - `Menu::updateItem()` ampliado para editar segundo precio US$ y etiqueta de porción.

5. **Eliminación de todas las fotos anteriores y nueva galería auténtica** (`public/assets/media/`):
   - Eliminadas por completo `public/assets/media/authentic/` y `public/assets/media/generated/`.
   - **Hero principal mejorado:** `hero-el-zaguan-facade.jpg` (fachada colonial de El Zaguán mejorada en nitidez, iluminación de atardecer y extensión horizontal 16:9).
   - **Fotos únicas instaladas (18 en total, sin duplicados ni texto incrustado):**
     - `hero-el-zaguan-facade.jpg` → Hero principal (`/`), `/granada/` y `JournalData.php`.
     - `chorizo-el-zaguan-cenital.jpg` → Home (destacada) y `/menu/chorizo-el-zaguan/`.
     - `corte-res-romero.jpg` → Home, `/steaks-and-grill/`, `/menu/cowboy/` y `/menu/churrasco/`.
     - `carpaccio-de-salmon.jpg` → Home y `/menu/carpaccio-de-salmon/`.
     - `parrilla-en-vivo.jpg` → Home (banda Granada/Parrilla) y `/menu/filete-zaguan/`.
     - `parrillada-humo.jpg` → `/menu/parrillada/` y `/menu/brocheta-el-bramadero/`.
     - `parrilla-llamas.jpg` → `/menu/filete-a-la-pimienta/` y `JournalData.php` (*The Art of Grilling*).
     - `corte-parrilla-fuego.jpg` → `/menu/filete-don-bernardo/`.
     - `pincho-de-pollo-satay.jpg` → `/menu/pincho-de-pollo-satay/`.
     - `ceviche.jpg` → `/menu/ceviche/`.
     - `sopa-de-tomate.jpg` → `/menu/sopa-de-tomate-el-zaguan/`.
     - `sopa-de-tomate-crutones.jpg` → disponible en `public/assets/media/` (detalle de crutones y parmesano).
     - `nacatamales.jpg` → `/menu/nacatamales/`.
     - `pio-v.jpg` → `/menu/pio-v/`.
     - `margarita-maracuya.jpg` → `/beverages/` (sección cócteles) y `/menu/margarita-maracuya/`.
     - `refresco-natural-pitahaya.jpg` → `/beverages/` (sección bebidas) y `/menu/refrescos-naturales/`.
     - `tomates-asados-hierbas.jpg` → `JournalData.php` (*Traditional Nicaraguan Food*).
     - `chorizo-chimichurri.jpg` → disponible en `public/assets/media/`.
   - **Omitidas intencionalmente:** fotos duplicadas (segunda toma de *Pío V* y *Carpaccio de Salmón*), foto con perillas de horno visibles y fotos con texto promocional incrustado (*«Una combinación deliciosa…»* y *«Sabores con Historia»*).

### Verification
- `php -l` sin errores en todos los archivos PHP modificados/creados.
- SQLite migrado a `2026-12-20-pdf-v3`: 9 categorías de comida (56 ítems), 13 categorías de bebidas (106 ítems), 0 precios vacíos/cero, y **16/16** rutas de imagen de platillos verificadas en disco (`[OK]`).
- Probado CRUD completo en el panel (`createItem` → `updateItem` → `deleteItem`).
