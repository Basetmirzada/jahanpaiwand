# Raham Immigration Website

## Quick Setup

### 1. Place files
Copy the `raham/` folder into your XAMPP/Laragon `htdocs` directory.

### 2. Create database
- Open phpMyAdmin → create database `raham_db`
- Import `database/raham.sql`

### 3. Configure DB
Edit `includes/db.php` if your MySQL credentials differ from defaults:
```php
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Run
Visit: `http://localhost/raham/`  
Admin: `http://localhost/raham/admin/login.php`

**Default admin credentials:**
- Username: `admin`
- Password: `admin123`

> Change the password immediately after first login via phpMyAdmin:
> `UPDATE admin_users SET password = '$2y$10$...' WHERE username='admin';`
> Generate hash with: `echo password_hash('yourpassword', PASSWORD_DEFAULT);`

## Structure
- `index.php` — Home page
- `services.php` — Services list + detail
- `news.php` — News/blog + search
- `countries.php` — Country cards + detail
- `about.php` — About page
- `contact.php` — Contact form (saves to DB)
- `admin/` — Admin dashboard (CRUD for all content)
- `assets/css/main.css` — All styles (no frameworks)
- `assets/css/rtl.css` — RTL overrides for Persian
- `uploads/` — Uploaded images land here

## Language Switching
Append `?lang=fa` or `?lang=en` to any URL, or click the language button in the header.

## Admin Panel Pages
| Page | URL |
|------|-----|
| Dashboard | `/raham/admin/` |
| News CRUD | `/raham/admin/news.php` |
| Services CRUD | `/raham/admin/services.php` |
| Countries CRUD | `/raham/admin/countries.php` |
| Contact Messages | `/raham/admin/contacts.php` |
| Site Settings | `/raham/admin/settings.php` |
