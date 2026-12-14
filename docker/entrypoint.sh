#!/bin/sh
set -e
cd "${APP_DIR:-/var/www/html}"

# storage/app bisa berupa bucket Cloud Storage yang masih kosong.
mkdir -p storage/app/public/invoices storage/app/backups

# File bahasa bisa diedit dari aplikasi, jadi disimpan di storage permanen.
if [ -n "$LANG_PATH" ]; then
    mkdir -p "$LANG_PATH"
    for file in lang/*.json; do
        [ -e "$LANG_PATH/$(basename "$file")" ] || cp "$file" "$LANG_PATH/"
    done
fi

# Folder yang baru dibuat di atas milik root; serahkan ke user Apache.
# (Di bucket Cloud Run kepemilikan sudah diatur lewat opsi mount.)
chown www-data:www-data storage/app storage/app/public storage/app/public/invoices storage/app/backups 2>/dev/null || true
if [ -n "$LANG_PATH" ]; then
    chown -R www-data:www-data "$LANG_PATH" 2>/dev/null || true
fi

exec apache2-foreground
