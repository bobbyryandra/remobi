#!/bin/bash
set -e

# Remobi Deploy Script - VPS Docker
# Usage: ./deploy.sh

echo "=== Remobi Deploy ==="

# 1. Build assets locally
echo "[1/5] Building assets..."
npm ci && npm run build

# 2. Optimize Laravel
echo "[2/5] Optimizing Laravel..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Git add + commit
echo "[3/5] Git commit..."
git add -A
git commit -m "deploy: $(date '+%Y-%m-%d %H:%M')"

# 4. Sync to VPS
echo "[4/5] Syncing to VPS..."
rsync -avz --exclude='.git' --exclude='node_modules' --exclude='storage/logs/*' \
    ./ root@43.157.200.3:/opt/remobi/

# 5. Build + restart on VPS
echo "[5/5] Building Docker on VPS..."
ssh root@43.157.200.3 'cd /opt/remobi && docker-compose down && docker-compose up -d --build'

echo "=== Deploy complete! ==="
echo "Access: http://43.157.200.3:8095"
