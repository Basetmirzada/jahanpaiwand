# JahanPaiwand (جهان پیوند) — Immigration Website

Premium bilingual (EN/FA) immigration consulting website.
Redesigned from Raham Immigration → JahanPaiwand.

## Local setup

1. Serve the repository root with PHP 8.1+ and Apache `mod_rewrite`, or use Herd.
2. Create a local MySQL database and import `database/raham.sql` **only when setting up a new, empty database**. This file contains seed records; never import it over a database containing website content.
3. Copy `.env.example` to `.env` and set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` to the values for your local database. Do not edit `includes/db.php` to add credentials.
4. Open the local site URL. The admin panel is at `/admin/login.php`.

The login depends on the admin account already present in the selected database. Do not rely on credentials listed in old setup notes; use the account created for your database and change any initial password before public deployment.

## cPanel deployment

See [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) for a step-by-step deployment, safe database handling, environment configuration, Git updates, and verification.

## Upload Your Logo
1. Go to Admin → Settings → Branding & Identity
2. Upload your logo file (PNG with transparent background recommended)
3. The logo updates everywhere automatically — no code changes needed.

## Language Switching
Append `?lang=fa` or `?lang=en` to any URL, or click the language button in the header.

## Project Structure
```
.
├── admin/           Admin panel (CMS)
├── assets/css/      main.css, rtl.css, admin.css
├── assets/js/       main.js (vanilla, no dependencies)
├── assets/images/   Brand assets and world-map.svg
├── database/        raham.sql
├── includes/        db.php, header.php, footer.php, lang.php
├── uploads/         User-uploaded images (auto-managed)
├── index.php        Homepage
├── services.php     Services list + detail
├── countries.php    Countries list + detail
├── news.php         News + search + filter
├── about.php        About page
└── contact.php      Contact form
```

## Design System
- Primary Blue: `#103C91`
- Primary Red:  `#C8102E`
- Dark Navy:    `#10264D`
- Background:   `#FFFFFF`
- Fonts: Plus Jakarta Sans (EN) + Vazirmatn (FA)
