# Remobi Deploy Guide - Exabytes VPS

Target: 103.25.223.64:8288 (Exabytes VPS)
Access: SSH key-based only (password auth disabled)

## VPS Context (DO NOT DISTURB)
Already running on this VPS:
- nginx (WordPress cxindonesia.id + n8n proxy)
- n8n (port 5678, proxied via nginx)
- MariaDB (localhost, wordpress_db)
- Hermes Agent (Telegram bot)
- FileBrowser (port 8080)
- Composio MCP

Remobi runs in its own Docker containers with dedicated MySQL.
Port 8095 is unused. No conflict with existing services.

## Files (all in project root)

| File | Purpose |
|------|---------|
| Dockerfile | PHP 8.3-FPM Alpine + nginx + supervisor + composer + node build |
| docker-compose.yml | App container + MySQL 8 container, isolated network |
| .env.production | Production env (APP_DEBUG=false, MySQL, port 8095) |
| .dockerignore | Excludes node_modules, vendor, .git, logs from image |
| docker/entrypoint.sh | Startup: migrate, seed, cache, permissions, start supervisor |
| docker/nginx.conf | nginx config listening on port 8095 |
| docker/supervisord.conf | Manages php-fpm + nginx + queue worker |

## Deploy Steps

### Step 1: Copy project to VPS

```bash
# From local machine (has SSH key access to VPS)
rsync -avz --exclude='.git' --exclude='node_modules' \
  -e "ssh -p 8288" \
  /Users/bobbyryandra/Documents/Hermes/vireo-template/vireo/Templates/Laravel/ \
  root@103.25.223.64:/opt/remobi/
```

### Step 2: Build and start on VPS

```bash
ssh -p 8288 root@103.25.223.64 << 'EOF'
cd /opt/remobi

# Build + start
docker-compose up -d --build

# Wait for startup, check logs
sleep 10
docker-compose logs --tail=30 app

# Verify
curl -s -o /dev/null -w "%{http_code}" http://localhost:8095/login
EOF
```

### Step 3: Verify

```bash
# Health check
curl http://103.25.223.64:8095/login

# Login test (default credentials)
# Email: admin@remobi.id
# Password: password
```

## Credentials

- App URL: http://103.25.223.64:8095
- DB (inside Docker): MySQL 8, host=remobi-db, db=remobi, user=remobi, pass=Rem0bi!Demo2026
- Login: admin@remobi.id / password (CHANGE AFTER FIRST LOGIN)

## Useful Commands

```bash
# View logs
docker-compose logs -f app

# Restart
docker-compose restart app

# Rebuild after code change
docker-compose up -d --build app

# Run artisan inside container
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force

# Database shell
docker-compose exec remobi-db mysql -u remobi -p'Rem0bi!Demo2026' remobi
```

## Port Allocation

| Port | Service | Status |
|------|---------|--------|
| 80 | nginx (cxindonesia.id) | EXISTING - do not touch |
| 5678 | n8n | EXISTING - do not touch |
| 8080 | FileBrowser | EXISTING - do not touch |
| 8095 | Remobi | NEW |
| 3306 | MariaDB (WordPress) | EXISTING - Remobi has own MySQL in container |

## Troubleshooting

### Blank page / 500 error
```bash
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Database connection refused
```bash
docker-compose exec app php artisan db:monitor
docker-compose restart remobi-db
sleep 10
docker-compose restart app
```

### Assets missing (CSS/JS 404)
```bash
docker-compose exec app npm run build
docker-compose restart app
```
