# Cron Configuration

Add the following crontab entry to run daily backups:

0 3 * * * /bin/bash /var/www/jahanpaiwand/config/backup.sh >> /var/www/jahanpaiwand/storage/logs/backup.log 2>&1

Optional: rotate logs with logrotate.
