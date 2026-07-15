# JahanPaiwand (جهان پیوند) — Immigration Website

Premium bilingual (EN/FA) immigration consulting website.
Redesigned from Raham Immigration → JahanPaiwand.

## Quick Setup

### 1. Place files
Copy the `Raham/` folder into your XAMPP/Laragon `htdocs` directory.

### 2. Create database
- Open phpMyAdmin → create database `raham_db`
- Import `database/raham.sql`

### 3. Configure DB (if needed)
Edit `includes/db.php` if your credentials differ:
```php
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Run
- Site: `http://localhost/Raham/`
- Admin: `http://localhost/Raham/admin/login.php`

**Default admin credentials:**
- Username: `admin@jahanpaiwand.com`
- Password: `admin123`

> ⚠️ Change the password immediately after first login.

## Upload Your Logo
1. Go to Admin → Settings → Branding & Identity
2. Upload your logo file (PNG with transparent background recommended)
3. The logo updates everywhere automatically — no code changes needed.

## Language Switching
Append `?lang=fa` or `?lang=en` to any URL, or click the language button in the header.

## Project Structure
```
Raham/
├── admin/           Admin panel (CMS)
├── assets/css/      main.css, rtl.css, admin.css
├── assets/js/       main.js (vanilla, no dependencies)
├── assets/images/   world-map.svg, logo.png (your logo goes here)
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
- Primary Blue: `#05308C`
- Primary Red:  `#BD031A`
- Dark Navy:    `#0A0B3D`
- Background:   `#FEFDF9`
- Fonts: Plus Jakarta Sans (EN) + Vazirmatn (FA)
