#!/bin/bash
# ============================================================
# JahanPaiwand (جهان پیوند) — Database & Files Backup Script
# ============================================================
# This script creates daily backups of the database and uploaded files.
# Run via cron:
#   0 3 * * * /var/www/jahanpaiwand/config/backup.sh
# ============================================================

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
ENV_FILE="$PROJECT_DIR/.env"

if [ -f "$ENV_FILE" ]; then
  set -a
  source "$ENV_FILE"
  set +a
fi

BACKUP_DIR="${BACKUP_DIR:-$PROJECT_DIR/storage/backups}"
DB_NAME="${DB_NAME:-raham_db}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"
DB_HOST="${DB_HOST:-localhost}"
SOURCE_DIR="${SOURCE_DIR:-$PROJECT_DIR}"
RETENTION_DAYS="${BACKUP_RETENTION_DAYS:-30}"
DATE="$(date +"%Y-%m-%d_%H-%M-%S")"

mkdir -p "$BACKUP_DIR/database" "$BACKUP_DIR/files"

echo "[$DATE] Backing up database: $DB_NAME"
if [ -n "$DB_PASS" ]; then
  mysqldump --host="$DB_HOST" --user="$DB_USER" --password="$DB_PASS" --single-transaction --routines --triggers --quick "$DB_NAME" | gzip > "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz"
else
  mysqldump --host="$DB_HOST" --user="$DB_USER" --single-transaction --routines --triggers --quick "$DB_NAME" | gzip > "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz"
fi

find "$BACKUP_DIR/database" -name "*.sql.gz" -type f -mtime +"$RETENTION_DAYS" -delete

echo "[$DATE] Backing up uploaded files"
tar -czf "$BACKUP_DIR/files/uploads_${DATE}.tar.gz" -C "$SOURCE_DIR" uploads/ --exclude="uploads/.gitkeep" --exclude="uploads/index.php" 2>/dev/null || true
find "$BACKUP_DIR/files" -name "uploads_*.tar.gz" -type f -mtime +"$RETENTION_DAYS" -delete

echo "[$DATE] Backup process completed successfully."

if [ -f "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz" ]; then
  gzip -t "$BACKUP_DIR/database/${DB_NAME}_${DATE}.sql.gz" && echo "✓ Database backup integrity check passed"
fi

echo "Backup location: $BACKUP_DIR"
echo "Retention: $RETENTION_DAYS days"
