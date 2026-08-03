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
