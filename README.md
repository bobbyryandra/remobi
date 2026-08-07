# Remobi - Rental Mobil Management System

Sistem manajemen rental mobil berbasis Laravel + Vireo Template. Dibangun untuk operasional rental mobil harian seperti armada, booking, serah terima, hingga keuangan dan CRM.

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.2+)
- **Frontend:** Blade + Alpine.js + Tailwind CSS (Vireo Template)
- **Bundler:** Vite
- **Database:** SQLite (dev), MySQL (production)
- **Icons:** Heroicons via Blade Components

## Fitur Utama

### Operasional
- Dashboard real-time (revenue, total booking, utilization rate, status unit)
- Booking management (inquiry -> booked -> active -> completed)
- Serah Terima kendaraan
- Armada (unit kendaraan + status)
- Supir (driver management)
- Customer database

### Vendor & Keuangan
- Vendor management
- Keuangan (pemasukan/pengeluaran)
- Asuransi (policy + claim)

### HR & Marketing
- Payroll karyawan
- CRM (leads, campaigns)

### Pengaturan
- Harga & Promo
- Laporan
- Manajemen Pengguna (RBAC)
- Notifikasi sistem (STNK/KIR auto-alert H-30)

### Sistem
- Dark mode + light mode (theme switcher)
- Command palette (Cmd+K)
- Multi-bahasa (ID/EN)
- Theme customizer
- Playbook & dokumentasi internal

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL atau SQLite

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/bobbyryandra/remobi.git
cd remobi

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
#    DB_CONNECTION=mysql / sqlite

# 5. Migrate + seed
php artisan migrate --seed

# 6. Build assets
npm run build

# 7. Jalankan server
php artisan serve
```

Buka http://localhost:8000

## Development

```bash
# Hot reload frontend
npm run dev

# Production build
npm run build
```

## Default Login

```
Email:    admin@remobi.id
Password: (lihat database seeder)
```

## Deploy ke Production

Lihat [DEPLOY.md](DEPLOY.md) untuk panduan deploy ke cPanel / VPS.

## Lisensi

Proprietary - Bobby Ryandra 2026
