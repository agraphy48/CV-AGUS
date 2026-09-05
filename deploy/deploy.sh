#!/bin/bash
# Auto-deploy: polled by cron every 5 minutes on the production server. Pulls the latest main
# branch from GitHub and, only if there's something new, syncs the Laravel backend + rebuilds/
# syncs the frontend into the live CyberPanel site. Safe to run when there's nothing new (exits
# immediately).
#
# This is the reference copy, kept here for version control. The live copy that cron actually
# runs is /home/agus.portal-egn.com/deploy/deploy.sh on the production server - if you edit this
# file, copy the change there too (or scp it over) since cron does not read from this repo path.
set -e

REPO_DIR=/home/agus.portal-egn.com/deploy/repo
APP_DIR=/home/agus.portal-egn.com/public_html
LOG=/home/agus.portal-egn.com/deploy/deploy.log
LOCK=/home/agus.portal-egn.com/deploy/deploy.lock
SITE_USER=agusp6886

exec 9>"$LOCK"
flock -n 9 || exit 0

cd "$REPO_DIR"
git fetch origin main --quiet

LOCAL_REV=$(git rev-parse HEAD)
REMOTE_REV=$(git rev-parse origin/main)

if [ "$LOCAL_REV" = "$REMOTE_REV" ]; then
    exit 0
fi

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Deploying $LOCAL_REV -> $REMOTE_REV" >> "$LOG"

git reset --hard origin/main --quiet

# --- Backend: sync tracked files into the live app dir (never touches .env, vendor, storage
# runtime state, or uploaded files - none of those exist in the git checkout to sync from) ---
rsync -a \
    --exclude='.env' \
    --exclude='vendor' \
    --exclude='node_modules' \
    --exclude='storage/framework/sessions' \
    --exclude='storage/framework/views' \
    --exclude='storage/framework/cache' \
    --exclude='storage/logs' \
    --exclude='storage/app/public' \
    --exclude='public/storage' \
    --exclude='public/assets' \
    --exclude='public/spa' \
    "$REPO_DIR/cv-agus-laravel/" "$APP_DIR/" >> "$LOG" 2>&1

# Fix ownership BEFORE any agusp6886-run command - files touched by root (e.g. a manual fix
# applied outside this script) would otherwise block composer/artisan running as agusp6886.
chown -R "$SITE_USER:$SITE_USER" "$APP_DIR"

cd "$APP_DIR"
sudo -u "$SITE_USER" composer install --no-dev --optimize-autoloader --no-interaction >> "$LOG" 2>&1
sudo -u "$SITE_USER" php artisan migrate --force >> "$LOG" 2>&1

# --- Frontend: build fresh and sync only the compiled output, never source files ---
cd "$REPO_DIR"
VITE_API_BASE=https://agus.portal-egn.com npm install --no-audit --no-fund >> "$LOG" 2>&1
VITE_API_BASE=https://agus.portal-egn.com npm run build >> "$LOG" 2>&1

mkdir -p "$APP_DIR/public/spa" "$APP_DIR/public/assets"
rsync -a "$REPO_DIR/dist/assets/" "$APP_DIR/public/assets/" >> "$LOG" 2>&1
cp "$REPO_DIR/dist/index.html" "$APP_DIR/public/spa/index.html"

# --- Fix ownership, rebuild caches, apply ---
chown -R "$SITE_USER:$SITE_USER" "$APP_DIR"
cd "$APP_DIR"
sudo -u "$SITE_USER" php artisan optimize:clear >> "$LOG" 2>&1
sudo -u "$SITE_USER" php artisan config:cache >> "$LOG" 2>&1
sudo -u "$SITE_USER" php artisan route:cache >> "$LOG" 2>&1
sudo -u "$SITE_USER" php artisan view:cache >> "$LOG" 2>&1
sudo -u "$SITE_USER" php artisan filament:optimize >> "$LOG" 2>&1
/usr/local/lsws/bin/lswsctrl restart >> "$LOG" 2>&1

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Deploy complete: $REMOTE_REV" >> "$LOG"
