#!/bin/bash
# ============================================================
# JahanPaiwand (جهان پیوند) — Database & Files Backup Script
# ============================================================
# This script creates daily backups of the database and
# uploaded files. Run via cron:
#   0 3 * * * /var/www/jahanpaiwand/config/backup.sh
# ============================================================

set -e

# ── Configuration ──
BACKUP_DIR="/var/www/jahanpaiwand/storage/backups"
DB_NAME="raham_db"
DB_USER="raham_user"
DB_PASS="secure_password"
DB_HOST="localhost"
SOURCE_DIR="/var/www/jahanpaiwand"
RETENTION_DAYS=30
DATE=$(date +"%Y-%m-%d_%H-%M-%S")

# ── Create backup directory if needed ──
mkdir -p "$BACKUP_DIR"
mkdir -p "$BACKUP_DIR/database"
mkdir -p "$BACKUP_DIR/files"

# ── 1. Database Backup ──
echo "[$DATE] Backing up database: $DB_NAME"
mysqldump --host="$DB_HOST" --user="$DB_USER" --password="$DB_PASS" \
    --single-transaction --routines --triggers --quick \
    "$DB_NAME" | gzip > "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz"

# Remove backups older than retention period
find "$BACKUP_DIR/database" -name "*.sql.gz" -type f -mtime +$RETENTION_DAYS -delete

echo "[$DATE] Database backup completed: ${DB_NAME}_${DATE}.sql.gz"

# ── 2. Uploaded Files Backup ──
echo "[$DATE] Backing up uploaded files"
tar -czf "$BACKUP_DIR/files/uploads_${DATE}.tar.gz" \
    -C "$SOURCE_DIR" uploads/ \
    --exclude="uploads/.gitkeep" \
    --exclude="uploads/index.php" 2>/dev/null || true

# Remove old file backups
find "$BACKUP_DIR/files" -name "uploads_*.tar.gz" -type f -mtime +$RETENTION_DAYS -delete

echo "[$DATE] File backup completed: uploads_${DATE}.tar.gz"

# ── 3. Send notification (optional) ──
# mail -s "Backup completed: $DB_NAME" admin@jahanpaiwand.com <<< "Daily backup completed successfully."

echo "[$DATE] Backup process completed successfully."

# ── 4. Verify backup integrity ──
echo "[$DATE] Verifying database backup integrity..."
gzip -t "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz" && echo "✓ Database backup integrity check passed" || echo "✗ Database backup integrity check FAILED"

echo "============================================"
echo "Backup location: $BACKUP_DIR"
echo "Retention: $RETENTION_DAYS days"
echo "============================================"
