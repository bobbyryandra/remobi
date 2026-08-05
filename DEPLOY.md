# Deployment Guide - Rental Mobil (Vireo/Laravel)

## Pre-Deploy Checklist (DONE)
- [x] 52 Controllers, 0 PHP syntax errors
- [x] 49 Models, 0 PHP syntax errors
- [x] 53 Migrations, all ran successfully
- [x] 385 Blade views
- [x] 328 Routes cached
- [x] View cache, config cache, route cache: OK
- [x] npm build: OK (assets di public/build/)
- [x] Dashboard: real data dari DB (DashboardController)
- [x] All endpoints 200 OK

## Deployment Steps

### 1. Persiapan Hosting
- PHP 8.3+ (Laravel 13 requirement)
- MySQL 8.0+ atau SQLite
- Composer
- Node.js 18+ (untuk build assets)

### 2. Upload Files
Upload SEMUA file project ke hosting, kecuali:
- node_modules/
- .env (akan dibuat baru di server)
- storage/logs/*
- storage/framework/cache/*
- storage/framework/sessions/*
- storage/framework/views/*

### 3. Setup .env
```
APP_NAME="Rental Mobil"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rental_mobil
DB_USERNAME=db_user
DB_PASSWORD=db_password
```

### 4. Composer Install (Production)
```bash
composer install --no-dev --optimize-autoloader
```

### 5. Build Assets
```bash
npm install
npm run build
```

### 6. Migrate + Seed
```bash
php artisan migrate --force
php artisan db:seed --force
php artisan key:generate
```

### 7. Optimize
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 8. Set Permissions
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 9. Document Root
Set document root ke: `/public`
(JANGAN pointing ke root project, HARUS /public)

### 10. Post-Deploy Test
- Akses homepage (dashboard)
- Login (cek auth)
- Test CRUD (create customer, booking)
- Cek charts render

## Stats Final
- 52 Controllers
- 49 Models
- 53 Migrations (52 tables + 1 alter)
- 385 Blade Views
- 328 Routes
- 50 CRUD Modules (P1-P7)
- 1 Dashboard (real-time)
- 1 Profile (show + settings)
