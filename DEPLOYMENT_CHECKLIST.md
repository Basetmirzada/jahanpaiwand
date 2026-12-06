# Deployment Checklist

## Server Requirements
- PHP 8.1+ with PDO MySQL, mbstring, json, session, fileinfo enabled
- MySQL/MariaDB
- Web server with mod_rewrite (Apache) or nginx + PHP-FPM
- SSL certificate configured

## Pre-deployment
- Copy .env.example to .env and set real values
- Ensure storage/logs and uploads are writable
- Set file permissions: 755 for directories, 644 for PHP files
- Confirm database credentials and import schema

## Security
- Disable directory listing
- Enable HTTPS and HSTS
- Ensure admin credentials are strong
- Review access logs and error logs

## Post-deployment
- Test /health.php and admin login
- Verify contact form submission and file uploads
- Confirm backups run via cron

## AI Consultant Deployment

1. Run `database/migrate_ai_v1.sql` on a database backup only after the migration is reviewed.
2. Copy `.env.example` to `.env` and set `AI_ENABLED=true` only after a provider account and approved free tier are available.
3. Set `GROQ_API_KEY` only in `.env`; never put it in settings, database text, JavaScript, HTML, or git.
4. Confirm outbound HTTPS access from cPanel to `https://api.groq.com`.
5. Start with `AI_RATE_LIMIT_PER_IP=10`, `AI_DAILY_LIMIT=30`, `AI_MAX_OUTPUT_TOKENS=700`, and `AI_REQUEST_TIMEOUT=15`.
6. Test `/api/ai-chat.php` as a POST endpoint only through the chat UI and CSRF-protected form.
7. Do not enable a paid provider or add paid fallback behavior.
8. Verify the `/sitemap.xml`, `/privacy`, `/terms`, and `/404` behavior after routing is active.
9. Add a daily cleanup cron for expired AI conversations and usage records if persistent retention is enabled.
