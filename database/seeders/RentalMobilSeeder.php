<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Unit;
use App\Models\Driver;
use App\Models\Package;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Contract;
use App\Models\Inspection;
use App\Models\Maintenance;
use Illuminate\Database\Seeder;

class RentalMobilSeeder extends Seeder
{
    public function run(): void
    {
        // Customers
        $customers = [];
        $customerData = [
            ['Budi Santoso', '3173010101900001', '1234567890123', '081234567890', 'Jl. Merpati No. 10, Jakarta', 'individual', null],
            ['Siti Rahma', '3173010102900002', '1234567890124', '081234567891', 'Jl. Kenanga No. 5, Jakarta', 'individual', null],
            ['Ahmad Fauzi', '3173010103900003', '1234567890125', '081234567892', 'Jl. Mawar No. 15, Bekasi', 'individual', null],
            ['PT Maju Jaya', '3173010104900004', null, '021-1234567', 'Jl. Sudirman Kav. 20, Jakarta', 'perusahaan', 'PT Maju Jaya'],
            ['CV Karya Mandiri', '3173010105900005', null, '021-7654321', 'Jl. Gatot Subroto No. 8, Jakarta', 'perusahaan', 'CV Karya Mandiri'],
        ];
        foreach ($customerData as $d) {
            $customers[] = Customer::create([
                'nama' => $d[0], 'no_ktp' => $d[1], 'no_sim' => $d[2],
                'telp' => $d[3], 'alamat' => $d[4], 'tipe' => $d[5],
                'perusahaan' => $d[6], 'risk_score' => 'good',
            ]);
        }

        // Units
        $units = [];
        $unitData = [
            ['B 1234 CD', 'Toyota', 'Avanza', 2022, 'Putih', 180000000, 'cash', 'owned', 'available', 45000],
            ['D 5678 EF', 'Honda', 'Brio', 2023, 'Merah', 160000000, 'kredit', 'owned', 'available', 12000],
            ['F 9012 GH', 'Daihatsu', 'Xenia', 2021, 'Hitam', 170000000, 'cash', 'owned', 'available', 67000],
            ['B 3456 IJ', 'Suzuki', 'Ertiga', 2023, 'Silver', 190000000, 'kredit', 'owned', 'rented', 15000],
            ['D 7890 KL', 'Mitsubishi', 'Xpander', 2022, 'Abu-abu', 220000000, 'cash', 'owned', 'maintenance', 52000],
        ];
        foreach ($unitData as $d) {
            $units[] = Unit::create([
                'plat_nomor' => $d[0], 'merk' => $d[1], 'model' => $d[2],
                'tahun' => $d[3], 'warna' => $d[4], 'harga_perolehan' => $d[5],
                'metode_beli' => $d[6], 'ownership_type' => $d[7],
                'status' => $d[8], 'km_sekarang' => $d[9],
            ]);
        }

        // Drivers
        $driverData = [
            ['Supriyanto', '1234567890126', '081234567893', 'Jl. Anggrek No. 3, Jakarta', 'pagi', 150000, 25000],
            ['Hendra Gunawan', '1234567890127', '081234567894', 'Jl. Melati No. 7, Bekasi', 'flexible', 150000, 25000],
            ['Agus Wijaya', '1234567890128', '081234567895', 'Jl. Dahlia No. 12, Jakarta', 'malam', 175000, 30000],
        ];
        foreach ($driverData as $d) {
            Driver::create([
                'nama' => $d[0], 'no_sim' => $d[1], 'telp' => $d[2],
                'alamat' => $d[3], 'shift' => $d[4],
                'tarif_harian' => $d[5], 'tarif_overtime' => $d[6],
                'status' => 'aktif',
            ]);
        }

        // Packages
        $packageData = [
            ['Rental Harian', 'harian', 'lepas_kunci', 350000, 1, 100, 5000, 'Termasuk asuransi dasar'],
            ['Rental Harian + Supir', 'harian', 'dengan_supir', 500000, 1, null, null, 'Termasuk supir + BBM'],
            ['Rental Mingguan', 'mingguan', 'lepas_kunci', 2000000, 7, 500, 5000, 'Diskon 20% dari harian'],
            ['Rental Bulanan', 'bulanan', 'lepas_kunci', 7000000, 30, 1500, 5000, 'Diskon 33% dari harian'],
            ['Rental Bulanan + Supir', 'bulanan', 'dengan_supir', 10000000, 30, null, null, 'Termasuk supir dedicated'],
        ];
        foreach ($packageData as $d) {
            Package::create([
                'nama' => $d[0], 'tipe' => $d[1], 'jenis' => $d[2],
                'tarif' => $d[3], 'min_hari' => $d[4], 'max_km' => $d[5],
                'denda_km_lebih' => $d[6], 'keterangan' => $d[7],
                'is_active' => true,
            ]);
        }

        // Bookings
        $booking1 = Booking::create([
            'no_booking' => 'BK-' . now()->format('Ymd') . '-0001',
            'customer_id' => $customers[0]->id,
            'unit_id' => $units[3]->id,
            'driver_id' => 1,
            'package_id' => 2,
            'tipe' => 'short_term',
            'tgl_mulai' => now()->subDays(2),
            'tgl_selesai' => now()->addDays(1),
            'durasi_hari' => 3,
            'tarif_per_hari' => 500000,
            'subtotal' => 1500000,
            'ppn_rate' => 11,
            'ppn_amount' => 165000,
            'total' => 1665000,
            'dp' => 500000,
            'status' => 'active',
        ]);

        $booking2 = Booking::create([
            'no_booking' => 'BK-' . now()->format('Ymd') . '-0002',
            'customer_id' => $customers[1]->id,
            'unit_id' => $units[0]->id,
            'driver_id' => null,
            'package_id' => 1,
            'tipe' => 'short_term',
            'tgl_mulai' => now()->subDays(1),
            'tgl_selesai' => now(),
            'durasi_hari' => 1,
            'tarif_per_hari' => 350000,
            'subtotal' => 350000,
            'ppn_rate' => 11,
            'ppn_amount' => 38500,
            'total' => 388500,
            'dp' => 388500,
            'status' => 'active',
        ]);

        // Payments
        Payment::create([
            'booking_id' => $booking1->id,
            'tipe' => 'dp',
            'jumlah' => 500000,
            'metode' => 'transfer',
            'tgl_bayar' => now()->subDays(2),
        ]);

        Payment::create([
            'booking_id' => $booking2->id,
            'tipe' => 'pelunasan',
            'jumlah' => 388500,
            'metode' => 'tunai',
            'tgl_bayar' => now()->subDays(1),
        ]);

        // Contracts
        Contract::create([
            'booking_id' => $booking1->id,
            'no_kontrak' => 'KTR-' . now()->format('Ymd') . '-0001',
            'tgl_mulai' => now()->subDays(2),
            'tgl_akhir' => now()->addDays(1),
            'jenis_jaminan' => 'ktp',
            'nomor_jaminan' => '3173010101900001',
        ]);

        // Inspections
        Inspection::create([
            'booking_id' => $booking1->id,
            'tipe' => 'awal',
            'km' => 15000,
            'bbm_liter' => 40,
            'fuel_policy' => 'full_to_full',
            'kondisi_notes' => 'Unit bersih, tidak ada lecet. Ban kondisi 80%.',
        ]);

        // Maintenances
        Maintenance::create([
            'unit_id' => $units[4]->id,
            'tipe' => 'service_rutin',
            'km_saat_ini' => 52000,
            'biaya' => 850000,
            'tgl_service' => now()->subDays(3),
            'keterangan' => 'Ganti oli, filter, tune up',
            'bengkel' => 'Auto2000 Cakung',
        ]);

        $this->command->info('Rental Mobil seed data berhasil dibuat!');
        $this->command->info('Customer: ' . count($customers));
        $this->command->info('Unit: ' . count($units));
        $this->command->info('Driver: ' . count($driverData));
        $this->command->info('Package: ' . count($packageData));
        $this->command->info('Booking: 2');
    }
}
