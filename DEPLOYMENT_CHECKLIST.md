# cPanel Deployment Guide

This project is a PHP/MySQL application. Deploy the files and configure the existing database separately. A Git push does not update cPanel unless an automatic deployment hook has been configured.

## 1. Back up the current website

Before changing a live site:

1. In cPanel File Manager, archive the current document root and download the archive.
2. In phpMyAdmin, select the current site database and export it as SQL.
3. Keep a copy of the current `.env` somewhere private. Never upload it to GitHub or include it in a website archive.
4. For a first deployment, use a staging subdomain if the existing public site must remain available.

Do not continue until you know which database contains the real company content.

## 2. Check hosting support

In cPanel:

1. Open **MultiPHP Manager** and choose PHP 8.1 or later for the domain.
2. In **Select PHP Version** or the hosting PHP settings, enable `PDO`, `pdo_mysql`, `mbstring`, `fileinfo`, `curl`, `json`, and `session`.
3. Confirm the domain has an SSL certificate and HTTPS works.
4. Confirm Apache rewrite rules are supported. The project `.htaccess` uses `mod_rewrite`.

Ask the hosting provider to enable any missing PHP extension or Apache module.

## 3. Put the application files in the document root

The document root must contain `index.php`, `.htaccess`, `includes/`, `admin/`, `assets/`, and the other project files directly.

### cPanel Git Version Control

1. Open **Git Version Control**.
2. Clone `https://github.com/Basetmirzada/jahanpaiwand.git` using branch `main`.
3. Choose the domain document root only if it is empty or has been backed up and intentionally replaced. Otherwise deploy to a staging subdomain first.
4. Confirm the cloned repository root itself is the document root; avoid an extra nested project directory.
5. After future pushes, use the repository's **Update from Remote** action to pull `main`. GitHub pushes alone do not deploy files.

If Git Version Control is unavailable, download the repository archive from GitHub and extract its contents into the document root. Do not overwrite an existing production site without the backup above.

## 4. Preserve and configure the database

The website's existing database is the source of truth for services, destinations, articles, settings, and inquiries.

1. Open cPanel **MySQL Databases** and identify the existing database and database user, or create a new database/user if this is a genuinely new installation.
2. Add the user to the selected database and grant the privileges required by the site.
3. In the document root, copy `.env.example` to `.env`. In File Manager, enable **Show Hidden Files** to see dotfiles.
4. Edit `.env` on the server with the real cPanel values:

   ```ini
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=CPANEL_ACCOUNT_database
   DB_USER=CPANEL_ACCOUNT_user
   DB_PASS=the_database_user_password
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.example
   SESSION_SECURE_COOKIE=true
   ```

   Use the database host and port supplied by your hosting provider if they differ. cPanel database names and users commonly have an account-name prefix.

5. Keep `.env` private on the server. It is intentionally ignored by Git. Never paste passwords or API keys into PHP, HTML, GitHub, or this guide.
6. If migrating an existing site, preserve/restore its verified database backup and configure `.env` to that database. **Do not import `database/raham.sql` over a populated database**: it is an initial schema and contains seed records.
7. For a brand-new site only, import `database/raham.sql` into a newly created empty database, then configure the initial administrator using the account information appropriate to that database. Change any initial password before public launch.

## 5. Preserve uploaded media and writable directories

User-uploaded media is not part of Git. Before replacing an existing site, back up and transfer its `uploads/` files separately. Do not delete the live `uploads/` directory during a Git update.

Ensure `uploads/` and `storage/` (including `storage/logs/` and `storage/backups/`) exist and are writable by the PHP process. Typical starting permissions are `755` for directories and `644` for files; use the least permissive ownership/permissions supported by the host rather than applying broad write permissions.

## 6. Enable optional AI only after setup

AI is off by default. It requires the additive database migration and a valid provider key:

1. Export a fresh database backup.
2. In phpMyAdmin, select the intended website database and review/import `database/migrate_ai_v1.sql`. The migration creates AI tables if absent and leaves existing setting values unchanged.
3. Revoke any API key previously pasted into chat or committed accidentally; use a newly rotated key.
4. Put the new key only in the server's private `.env`:

   ```ini
   AI_ENABLED=true
   GROQ_API_KEY=your_new_rotated_key
   ```

5. Start with AI disabled if outbound provider access, rate limits, or data retention have not been reviewed. Do not add a paid fallback provider.
6. Verify chat behavior, privacy wording, rate limits, and the cleanup policy before enabling it publicly.

Without this migration and a valid provider key, leave `AI_ENABLED=false`.

## 7. Check routing and security

1. Confirm `.htaccess` is present and Apache permits overrides for the domain.
2. Confirm HTTPS redirects/canonical URLs are correct for the domain. Do not enable a second competing HTTPS redirect in a proxy/CDN without checking the host's configuration.
3. Verify `.env`, SQL files, configuration, logs, backups, and storage cannot be downloaded publicly. The supplied `.htaccess` denies these paths/files on Apache.
4. Confirm the `uploads/` folder does not execute PHP files.
5. Set `APP_ENV=production` and `APP_DEBUG=false` after configuration. Never leave verbose development errors enabled on the public site.

## 8. Verify before announcing the update

Check these URLs on the real domain:

- `/` and `/?lang=fa`
- `/about`, `/services`, `/countries`, `/news`, `/contact`
- `/privacy`, `/terms`, `/sitemap.xml`, `/health.php`
- `/admin/login.php` (confirm the expected administrator account can sign in)

Then verify existing content, images, language switching/RTL, the contact form and inquiry storage, page metadata, and the host's PHP error log. A healthy `/health.php` response does not by itself verify the database content or form delivery.

If the page displays a database error, recheck `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the server's `.env`, and confirm the user is assigned to that database in cPanel. Do not work around the error by importing sample data into the production database.

## 9. Future updates

For each update:

1. Review the GitHub commit and back up changed files/database data where appropriate.
2. In cPanel Git Version Control, click **Update from Remote** for branch `main` (or use `git pull --ff-only origin main` from the repository root in cPanel Terminal).
3. Preserve `.env`, uploaded files, and database records; these are not deployment source files.
4. Run the URL and functionality checks above and inspect the PHP error log.

## Optional scheduled AI cleanup

Only if AI persistence is enabled and the retention policy has been reviewed, add the cleanup job described in `CRON.md` using the absolute PHP and project paths provided by the hosting account. Do not expose a maintenance script as a public web endpoint.
