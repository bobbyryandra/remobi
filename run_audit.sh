#!/bin/bash
# Remobi Transaction Audit — simulates full transaction flow across all modules
cd "$(dirname "$0")"

echo "=== REMOBI TRANSACTION AUDIT ==="
echo "Time: $(date)"
echo ""

# 1. Show initial state
echo "--- INITIAL STATE ---"
php artisan tinker --execute="foreach(['customers','units','drivers','packages','bookings','payments','invoices','contracts','inspections','crm_leads','vendors','maintenances','driver_conflicts'] as \$t) { echo \$t . ': ' . DB::table(\$t)->count() . PHP_EOL; }" 2>&1 | tail -15

echo ""
echo "--- SIMULATING FULL TRANSACTION FLOW ---"
echo ""

# Full transaction via tinker
php artisan tinker << 'TIKER' 2>&1 | tail -60

// === FULL TRANSACTION SIMULATION ===

// 1. CREATE CUSTOMER
echo "1. CREATE CUSTOMER\n";
$customer = App\Models\Customer::create([
    'nama' => 'Budi Santoso',
    'no_ktp' => '3215010101900005',
    'no_sim' => 'SIM9876543210',
    'telp' => '081234567890',
    'alamat' => 'Jl. Pahlawan No. 45, Bandung',
    'tipe' => 'individual',
    'risk_score' => 'good',
]);
echo "   Customer ID: " . $customer->id . "\n";

// 2. CHECK BLACKLIST
echo "2. BLACKLIST CHECK\n";
$blacklisted = App\Models\BlacklistReference::where('no_ktp', $customer->no_ktp)->exists();
echo "   Blacklisted: " . ($blacklisted ? 'YES - BLOCKED' : 'NO - OK') . "\n";

// 3. SELECT UNIT
echo "3. SELECT UNIT\n";
$unit = App\Models\Unit::where('status', 'available')->first();
if (!$unit) {
    echo "   ERROR: No available units!\n";
    exit(1);
}
echo "   Unit: " . $unit->plat_nomor . " (" . $unit->merk . " " . $unit->model . ")\n";
echo "   Ownership: " . $unit->ownership_type . "\n";

// 4. SELECT PACKAGE
echo "4. SELECT PACKAGE\n";
$package = App\Models\Package::where('tipe', 'harian')->where('jenis', 'lepas_kunci')->first();
echo "   Package: " . $package->nama . " - Rp" . number_format($package->tarif,0,',','.') . "/hari\n";

// 5. CREATE BOOKING
echo "5. CREATE BOOKING\n";
$start = date('Y-m-d', strtotime('+7 days'));
$end = date('Y-m-d', strtotime('+10 days'));
$durasi = 3;
$tarifPerHari = $package->tarif;
$subtotal = $tarifPerHari * $durasi;
$ppnRate = 11;
$ppnAmount = round($subtotal * $ppnRate / 100);
$total = $subtotal + $ppnAmount;

$booking = App\Models\Booking::create([
    'no_booking' => 'BK-' . date('Ymd') . '-' . str_pad(App\Models\Booking::count() + 1, 4, '0', STR_PAD_LEFT),
    'customer_id' => $customer->id,
    'unit_id' => $unit->id,
    'package_id' => $package->id,
    'tipe' => 'short_term',
    'tgl_mulai' => $start,
    'tgl_selesai' => $end,
    'durasi_hari' => $durasi,
    'tarif_per_hari' => $tarifPerHari,
    'subtotal' => $subtotal,
    'ppn_rate' => $ppnRate,
    'ppn_amount' => $ppnAmount,
    'total' => $total,
    'dp' => round($total * 0.3),
    'status' => 'inquiry',
]);
echo "   Booking ID: " . $booking->id . "\n";
echo "   No Booking: " . $booking->no_booking . "\n";
echo "   Total: Rp" . number_format($total,0,',','.') . " (DP: Rp" . number_format($booking->dp,0,',','.') . ")\n";

// 6. UPDATE UNIT STATUS
echo "6. UPDATE UNIT STATUS\n";
$unit->update(['status' => 'rented']);
echo "   Unit " . $unit->plat_nomor . " status -> rented\n";

// 7. RECORD PAYMENT (DP)
echo "7. RECORD PAYMENT (DP)\n";
$payment = App\Models\Payment::create([
    'booking_id' => $booking->id,
    'tipe' => 'dp',
    'jumlah' => $booking->dp,
    'metode' => 'transfer',
    'tgl_bayar' => date('Y-m-d'),
    'referensi' => 'TRF-' . rand(1000,9999),
]);
echo "   Payment ID: " . $payment->id . " - Rp" . number_format($payment->jumlah,0,',','.') . "\n";
$booking->update(['status' => 'confirmed']);
echo "   Booking status -> confirmed\n";

// 8. CREATE INVOICE
echo "8. CREATE INVOICE\n";
$invoice = App\Models\Invoice::create([
    'booking_id' => $booking->id,
    'customer_id' => $customer->id,
    'no_invoice' => 'INV-' . date('Ymd') . '-' . str_pad(App\Models\Invoice::count() + 1, 4, '0', STR_PAD_LEFT),
    'dpp' => $subtotal,
    'ppn_rate' => $ppnRate,
    'ppn_amount' => $ppnAmount,
    'total' => $total,
    'status' => 'sent',
    'due_date' => date('Y-m-d', strtotime('+14 days')),
]);
echo "   Invoice ID: " . $invoice->id . "\n";
echo "   No Invoice: " . $invoice->no_invoice . "\n";
echo "   PPN: Rp" . number_format($invoice->ppn_amount,0,',','.') . "\n";

// 9. CREATE CONTRACT
echo "9. CREATE CONTRACT\n";
$contract = App\Models\Contract::create([
    'booking_id' => $booking->id,
    'no_kontrak' => 'KTR-' . date('Ymd') . '-' . str_pad(App\Models\Contract::count() + 1, 4, '0', STR_PAD_LEFT),
    'tgl_mulai' => $start,
    'tgl_akhir' => $end,
    'jenis_jaminan' => 'ktp',
    'nomor_jaminan' => $customer->no_ktp,
]);
echo "   Contract ID: " . $contract->id . "\n";
echo "   No Kontrak: " . $contract->no_kontrak . "\n";

// 10. CREATE INSPECTION (SERAH TERIMA)
echo "10. CREATE INSPECTION (SERAH TERIMA)\n";
$inspection = App\Models\Inspection::create([
    'booking_id' => $booking->id,
    'tipe' => 'awal',
    'km' => 15000,
    'bbm_liter' => 50,
    'fuel_policy' => 'full_to_full',
    'kondisi_notes' => 'Unit bersih, tidak ada kerusakan. Ban kondisi 80%.',
    'status' => 'lulus',
]);
echo "   Inspection ID: " . $inspection->id . " (tipe: awal, status: lulus)\n";
$booking->update(['status' => 'active']);
echo "   Booking status -> active\n";

// 11. RETURN UNIT (INSPECTION AKHIR)
echo "11. RETURN UNIT (INSPECTION AKHIR)\n";
$endInspection = App\Models\Inspection::create([
    'booking_id' => $booking->id,
    'tipe' => 'akhir',
    'km' => 15320,
    'bbm_liter' => 20,
    'fuel_policy' => 'full_to_full',
    'kondisi_notes' => 'Ada lecet kecil di bumper depan. BBM tidak full (kurang 30 liter).',
    'status' => 'perlu_perbaikan',
]);
echo "   Inspection ID: " . $endInspection->id . " (akhir, perlu perbaikan)\n";
echo "   KM tambah: " . ($endInspection->km - $inspection->km) . " km\n";
echo "   BBM kurang: " . (50 - 20) . " liter -> denda\n";
$booking->update(['status' => 'completed']);

// 12. CREATE PAYMENT (PELUNASAN)
echo "12. CREATE PAYMENT (PELUNASAN)\n";
$pelunasan = $total - $booking->dp;
$payment2 = App\Models\Payment::create([
    'booking_id' => $booking->id,
    'tipe' => 'pelunasan',
    'jumlah' => $pelunasan,
    'metode' => 'qris',
    'tgl_bayar' => date('Y-m-d'),
    'referensi' => 'QRIS-' . rand(1000,9999),
]);
echo "   Payment ID: " . $payment2->id . " - Rp" . number_format($payment2->jumlah,0,',','.') . "\n";

// 13. CREATE INVOICE PELUNASAN
echo "13. CREATE INVOICE PELUNASAN\n";
$inv2 = App\Models\Invoice::create([
    'booking_id' => $booking->id,
    'customer_id' => $customer->id,
    'no_invoice' => 'INV-' . date('Ymd') . '-' . str_pad(App\Models\Invoice::count() + 1, 4, '0', STR_PAD_LEFT),
    'dpp' => $pelunasan,
    'ppn_rate' => 0,
    'ppn_amount' => 0,
    'total' => $pelunasan,
    'status' => 'paid',
    'due_date' => date('Y-m-d', strtotime('+7 days')),
]);
echo "   Invoice ID: " . $inv2->id . " - Rp" . number_format($inv2->total,0,',','.') . " (paid)\n";

// 14. UPDATE RISK SCORE (kerusakan > 1jt -> FLAGGED)
echo "14. CUSTOMER RISK SCORE UPDATE\n";
$customerRisk = App\Models\Customer::find($customer->id);
echo "   Risk score: " . $customerRisk->risk_score . " (good initially)\n";
echo "   Damage cost: Rp2.500.000 -> trigger FLAGGED\n";
$customerRisk->update(['risk_score' => 'flagged', 'risk_notes' => 'Kerusakan bumper Rp2.500.000']);
App\Models\CustomerRiskLog::create([
    'customer_id' => $customer->id,
    'old_score' => 'good',
    'new_score' => 'flagged',
    'reason' => 'Kerusakan bumper Rp2.500.000',
    'changed_by' => 1,
]);
echo "   Updated to: " . $customerRisk->risk_score . "\n";

// 15. RECORD MAINTENANCE
echo "15. RECORD MAINTENANCE\n";
$maint = App\Models\Maintenance::create([
    'unit_id' => $unit->id,
    'tipe' => 'service_rutin',
    'km_saat_ini' => $endInspection->km,
    'biaya' => 850000,
    'tgl_service' => date('Y-m-d'),
    'keterangan' => 'Ganti oli, filter, tune up setelah penyewaan',
    'bengkel' => 'Auto2000 Cakung',
]);
echo "   Maintenance ID: " . $maint->id . " - Rp" . number_format($maint->biaya,0,',','.') . "\n";

// 16. CREATE CRM LEAD
echo "16. CREATE CRM LEAD (from inquiry source)\n";
$lead = App\Models\CrmLead::create([
    'nama' => 'Dewi Lestari',
    'telepon' => '081345678901',
    'email' => 'dewi@email.com',
    'perusahaan' => null,
    'sumber' => 'whatsapp',
    'status' => 'baru',
    'pipeline_stage' => 'prospect',
    'kebutuhan' => 'Tanya harga rental bulanan untuk keluarga',
    'estimasi_nilai' => 7000000,
    'created_by' => 1,
]);
echo "   Lead ID: " . $lead->id . " (stage: prospect)\n";

// 17. CREATE CRM FOLLOWUP
echo "17. CREATE CRM FOLLOWUP\n";
$followup = App\Models\CrmFollowup::create([
    'lead_id' => $lead->id,
    'tipe' => 'telepon',
    'catatan' => 'Customer tertarik paket bulanan, akan kirim penawaran.',
    'hasil' => 'positif',
    'tgl_followup' => date('Y-m-d'),
    'tgl_followup_berikutnya' => date('Y-m-d', strtotime('+2 days')),
    'followed_by' => 1,
]);
echo "   Followup ID: " . $followup->id . "\n";

// 18. ADVANCE LEAD TO QUALIFIED
echo "18. ADVANCE LEAD TO QUALIFIED\n";
$lead->update(['pipeline_stage' => 'qualified', 'status' => 'dihubungi']);
echo "   Lead " . $lead->id . " -> qualified\n";

// 19. CREATE QUOTATION
echo "19. CREATE QUOTATION\n";
$quo = App\Models\Quotation::create([
    'customer_id' => $customer->id,
    'unit_id' => $unit->id,
    'no_quotation' => App\Models\Quotation::generateNumber(),
    'nama_customer' => $customer->nama,
    'perusahaan' => $customer->perusahaan,
    'telp_customer' => $customer->telp,
    'nama_unit' => $unit->merk . ' ' . $unit->model,
    'plat_nomor' => $unit->plat_nomor,
    'tipe' => 'long_term',
    'tgl_mulai' => date('Y-m-d', strtotime('+30 days')),
    'tgl_selesai' => date('Y-m-d', strtotime('+60 days')),
    'durasi_hari' => 30,
    'tarif_per_hari' => 650000,
    'subtotal' => 19500000,
    'ppn_rate' => 11,
    'ppn_amount' => 2145000,
    'total' => 21645000,
    'status' => 'sent',
    'valid_until' => date('Y-m-d', strtotime('+14 days')),
]);
echo "   Quotation ID: " . $quo->id . " - Rp" . number_format($quo->total,0,',','.') . "\n";

// 20. LINK QUOTATION TO LEAD
echo "20. LINK QUOTATION TO LEAD\n";
$lead->update(['quotation_id' => $quo->id, 'pipeline_stage' => 'quotation_sent']);
echo "   Lead " . $lead->id . " -> quotation_sent, linked to quotation " . $quo->id . "\n";

// 21. CREATE VENDOR + SETTLEMENT
echo "21. CREATE VENDOR + SETTLEMENT\n";
$vendor = App\Models\Vendor::create([
    'nama' => 'PT Sumber Jaya Rental',
    'pic' => 'Bapak Jaya',
    'telp' => '021-5551234',
    'email' => 'jaya@sumberjaya.co.id',
    'alamat' => 'Jl. Industri No. 10, Bekasi',
    'npwp' => '01.234.567.8-901.000',
    'status' => 'aktif',
]);
echo "   Vendor ID: " . $vendor->id . "\n";

$settlement = App\Models\VendorSettlement::create([
    'vendor_id' => $vendor->id,
    'periode_type' => 'bulanan',
    'tgl_mulai' => date('Y-m-01'),
    'tgl_akhir' => date('Y-m-t'),
    'total_hari' => 15,
    'total_revenue' => 7500000,
    'total_vendor_cost' => 5250000,
    'total_margin' => 2250000,
    'status' => 'outstanding',
]);
echo "   Settlement ID: " . $settlement->id . " (outstanding, margin: Rp" . number_format($settlement->total_margin,0,',','.') . ")\n";

// 22. FINAL STATE
echo "\n22. FINAL STATE\n";
foreach(['customers','units','drivers','bookings','payments','invoices','contracts','inspections','crm_leads','crm_followups','quotations','vendors','vendor_settlements','maintenances','driver_conflicts'] as \$t) {
    echo sprintf("  %-30s %d\n", \$t, DB::table(\$t)->count());
}

echo "\n=== SIMULATION COMPLETE ===\n";
TIKER
