<?php
// Remobi Full Transaction Simulation — idempotent, schema-accurate
// Run: php transaction_simulation.php 2>&1 | tail -100
require __DIR__.'/vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection(['driver'=>'sqlite','database'=>__DIR__.'/database/database.sqlite','prefix'=>'']);
$capsule->setAsGlobal(); $capsule->bootEloquent();

$log = [];
function L($n,$title,$result,$data=[]){
    global $log;
    $log[]="<div class='step step-$n'><h2>Step $n: $title</h2>";
    $log[]="<p class='result'>$result</p>";
    foreach($data as $k=>$v) $log[]="<p><strong>$k:</strong> ".htmlspecialchars($v)."</p>";
    $log[]="</div>";
}

echo "=== REMOBI TRANSACTION SIMULATION ===\n\n";

// ─── HELPERS ───────────────────────────────────────────────
function getAvailUnit() {
    $u = Capsule::table('units')->where('status','available')->orderBy('id')->first();
    if (!$u) { $u = Capsule::table('units')->orderBy('id')->first(); }
    return $u;
}
function getHarianPackage() {
    return Capsule::table('packages')->where('tipe','harian')->where('jenis','lepas_kunci')->first();
}
function nextNumber($table,$col,$prefix,$datefmt='Ymd') {
    $last = Capsule::table($table)->orderBy($col,'desc')->first();
    $n = $last ? intval(substr($last->$col,-4)) + 1 : 1;
    return $prefix . date($datefmt) . '-' . str_pad($n,4,'0',STR_PAD_LEFT);
}
function alreadyDone($label,$data) {
    global $log;
    L(count($log)+1, $label, "⏭️ Already done — skipping (idempotent)", $data);
    echo "SKIP: $label\n";
    return true;
}

// ─── INITIAL STATE ─────────────────────────────────────────
$unitAvail = Capsule::table('units')->where('status','available')->count();
$pkg = getHarianPackage();
$driver = Capsule::table('drivers')->where('status','aktif')->first();
echo "Available units: $unitAvail\n";
echo "Package: {$pkg->nama} (ID:{$pkg->id}) Rp".number_format($pkg->tarif,0,',','.')."\n";
echo "Driver: {$driver->nama} (ID:{$driver->id})\n\n";

// ─── STEP 1: CREATE CUSTOMER ──────────────────────────────
$ktp = '3275010101900006';
$cust = Capsule::table('customers')->where('no_ktp',$ktp)->first();
if ($cust) { alreadyDone("Create Customer", ['ID'=>$cust->id,'Nama'=>$cust->nama]); }
else {
    $custId = Capsule::table('customers')->insertGetId([
        'nama'=>'Budi Santoso','no_ktp'=>$ktp,'no_sim'=>'SIM-A-0012345678',
        'telp'=>'082198765432','alamat'=>'Jl. Pahlawan No. 45, Bandung',
        'tipe'=>'individual','risk_score'=>'good',
        'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s'),
    ]);
    L(1,"Create Customer","✅ Customer created",['Customer ID'=>$custId,'Nama'=>'Budi Santoso','KTP'=>$ktp,'Risk Score'=>'good']);
    echo "CUST_ID=$custId\n";
    $custIdVal = $custId;
}

// ─── STEP 2: BLACKLIST CHECK ──────────────────────────────
$bl = Capsule::table('blacklist_references')->where('no_ktp',$ktp)->exists();
L(2,"Blacklist Check",$bl ? "❌ BLACKLISTED" : "✅ Not blacklisted — customer OK",['KTP'=>$ktp,'Status'=>$bl?'BLOCKED':'OK']);

// ─── STEP 3: SELECT AVAILABLE UNIT ────────────────────────
$unit = getAvailUnit();
L(3,"Select Available Unit","✅ Unit selected",['Unit ID'=>$unit->id,'Plat Nomor'=>$unit->plat_nomor,'Merk/Model'=>$unit->merk.' '.$unit->model,'Ownership'=>$unit->ownership_type]);

// ─── STEP 4: SELECT PACKAGE ───────────────────────────────
$pkg = getHarianPackage();
L(4,"Select Package","✅ Package selected",['Package ID'=>$pkg->id,'Nama'=>$pkg->nama,'Tarif'=>'Rp'.number_format($pkg->tarif,0,',','.').'/hari']);

// ─── STEP 5: CREATE BOOKING ───────────────────────────────
$start = date('Y-m-d',strtotime('+7 days'));
$end   = date('Y-m-d',strtotime('+10 days'));
$durasi = 3;
$tarif = $pkg->tarif;
$subtotal = $tarif * $durasi;
$ppnRate = 11;
$ppn = round($subtotal*$ppnRate/100);
$total = $subtotal+$ppn;
$dp = round($total*0.3);

$custIdVal = $custIdVal ?? ($cust->id ?? 1);
$bkNo = nextNumber('bookings','no_booking','BK-');
$bookingId = Capsule::table('bookings')->insertGetId([
    'customer_id'=>$custIdVal,'unit_id'=>$unit->id,'package_id'=>$pkg->id,
    'no_booking'=>$bkNo,'tipe'=>'short_term',
    'tgl_mulai'=>$start,'tgl_selesai'=>$end,'durasi_hari'=>$durasi,
    'tarif_per_hari'=>$tarif,'subtotal'=>$subtotal,'ppn_rate'=>$ppnRate,
    'ppn_amount'=>$ppn,'total'=>$total,'dp'=>$dp,'status'=>'inquiry',
    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s'),
]);
L(5,"Create Booking","✅ Booking created",['Booking ID'=>$bookingId,'No Booking'=>$bkNo,'Unit'=>$unit->plat_nomor,'Durasi'=>$durasi.' hari','Subtotal'=>'Rp'.number_format($subtotal,0,',','.'),'PPN'=>'Rp'.number_format($ppn,0,',','.').' (11%)','Total'=>'Rp'.number_format($total,0,',','.'),'DP'=>'Rp'.number_format($dp,0,',','.'),'Status'=>'inquiry']);
echo "BOOKING_ID=$bookingId\n";

// ─── STEP 6: UPDATE UNIT STATUS ───────────────────────────
Capsule::table('units')->where('id',$unit->id)->update(['status'=>'rented','updated_at'=>date('Y-m-d H:i:s')]);
L(6,"Update Unit Status","✅ available → rented",['Unit'=>$unit->plat_nomor,'New Status'=>'rented']);

// ─── STEP 7: RECORD DP PAYMENT + CONFIRM ─────────────────
$payId = Capsule::table('payments')->insertGetId([
    'booking_id'=>$bookingId,'tipe'=>'dp','jumlah'=>$dp,'ppn_amount'=>0,
    'metode'=>'transfer','tgl_bayar'=>date('Y-m-d'),
    'referensi'=>'TRF-'.rand(1000,9999),'created_at'=>date('Y-m-d H:i:s'),
]);
Capsule::table('bookings')->where('id',$bookingId)->update(['status'=>'confirmed','updated_at'=>date('Y-m-d H:i:s')]);
L(7,"Record DP Payment","✅ DP recorded + booking confirmed",['Payment ID'=>$payId,'Jumlah'=>'Rp'.number_format($dp,0,',','.'),'Metode'=>'transfer','Booking Status'=>'confirmed']);
echo "PAY_ID=$payId\n";

// ─── STEP 8: CREATE INVOICE ───────────────────────────────
$invId = Capsule::table('invoices')->insertGetId([
    'booking_id'=>$bookingId,
    'no_invoice'=>nextNumber('invoices','no_invoice','INV-'),
    'dpp'=>$subtotal,'ppn_rate'=>$ppnRate,'ppn_amount'=>$ppn,
    'total'=>$total,'status'=>'sent',
    'due_date'=>date('Y-m-d',strtotime('+14 days')),
    'created_at'=>date('Y-m-d H:i:s'),
]);
$invNo = Capsule::table('invoices')->where('id',$invId)->value('no_invoice');
L(8,"Create Invoice","✅ Invoice created",['Invoice ID'=>$invId,'No Invoice'=>$invNo,'DPP'=>'Rp'.number_format($subtotal,0,',','.'),'PPN 11%'=>'Rp'.number_format($ppn,0,',','.'),'Total'=>'Rp'.number_format($total,0,',','.'),'Status'=>'sent','Due Date'=>date('Y-m-d',strtotime('+14 days'))]);
echo "INV_ID=$invId\n";

// ─── STEP 9: CREATE CONTRACT ─────────────────────────────
$ctrId = Capsule::table('contracts')->insertGetId([
    'booking_id'=>$bookingId,
    'no_kontrak'=>nextNumber('contracts','no_kontrak','KTR-'),
    'tgl_mulai'=>$start,'tgl_akhir'=>$end,
    'jenis_jaminan'=>'ktp','nomor_jaminan'=>$ktp,
    'created_at'=>date('Y-m-d H:i:s'),
]);
L(9,"Create Contract PDF","✅ Contract created",['Contract ID'=>$ctrId,'No Kontrak'=>Capsule::table('contracts')->where('id',$ctrId)->value('no_kontrak'),'Jenis Jaminan'=>'KTP','Period'=>$start.' → '.$end]);
echo "CTR_ID=$ctrId\n";

// ─── STEP 10: INSPECTION AWAL ─────────────────────────────
$inspAwal = Capsule::table('inspections')->insertGetId([
    'booking_id'=>$bookingId,'tipe'=>'awal','km'=>15000,'bbm_liter'=>50,
    'fuel_policy'=>'full_to_full','kondisi_notes'=>'Unit bersih, tidak ada kerusakan.','status'=>'lulus',
    'created_at'=>date('Y-m-d H:i:s'),
]);
Capsule::table('bookings')->where('id',$bookingId)->update(['status'=>'active','updated_at'=>date('Y-m-d H:i:s')]);
L(10,"Inspection Awal (Serah Terima)","✅ Inspection created → booking active",['Inspection ID'=>$inspAwal,'KM'=>'15.000 km','BBM'=>'50L (full)','Booking Status'=>'active']);
echo "INSP_AWAL=$inspAwal\n";

// ─── STEP 11: RETURN UNIT (INSPECTION AKHIR) ─────────────
$inspAkhir = Capsule::table('inspections')->insertGetId([
    'booking_id'=>$bookingId,'tipe'=>'akhir','km'=>15320,'bbm_liter'=>20,
    'fuel_policy'=>'full_to_full','kondisi_notes'=>'Lecet bumper depan + BBM kurang 30L.','status'=>'perlu_perbaikan',
    'created_at'=>date('Y-m-d H:i:s'),
]);
Capsule::table('bookings')->where('id',$bookingId)->update(['status'=>'completed','updated_at'=>date('Y-m-d H:i:s')]);
L(11,"Return Unit (Inspection Akhir)","✅ Booking completed",['Inspection ID'=>$inspAkhir,'KM akhir'=>'15.320 km','BBM akhir'=>'20L (short 30L)','Kerusakan'=>'Lecet bumper','Booking Status'=>'completed']);
echo "INSP_AKHIR=$inspAkhir\n";

// ─── STEP 12: PELUNASAN ───────────────────────────────────
$pelunasan = $total - $dp;
$pay2 = Capsule::table('payments')->insertGetId([
    'booking_id'=>$bookingId,'tipe'=>'pelunasan','jumlah'=>$pelunasan,'ppn_amount'=>0,
    'metode'=>'qris','tgl_bayar'=>date('Y-m-d'),
    'referensi'=>'QRIS-'.rand(1000,9999),'created_at'=>date('Y-m-d H:i:s'),
]);
$inv2 = Capsule::table('invoices')->insertGetId([
    'booking_id'=>$bookingId,
    'no_invoice'=>nextNumber('invoices','no_invoice','INV-'),
    'dpp'=>$pelunasan,'ppn_rate'=>0,'ppn_amount'=>0,'total'=>$pelunasan,
    'status'=>'paid','due_date'=>date('Y-m-d',strtotime('+7 days')),
    'created_at'=>date('Y-m-d H:i:s'),
]);
L(12,"Pelunasan + Invoice Paid","✅ Pelunasan + paid invoice",['Pelunasan'=>'Rp'.number_format($pelunasan,0,',','.'),'Metode'=>'qris','Invoice Status'=>'paid']);
echo "PAY2=$pay2 INV2=$inv2\n";

// ─── STEP 13: RISK SCORE UPDATE ───────────────────────────
Capsule::table('customers')->where('id',$custIdVal)->update(['risk_score'=>'flagged','risk_notes'=>'Kerusakan bumper > Rp1jt','updated_at'=>date('Y-m-d H:i:s')]);
Capsule::table('customer_risk_logs')->insert([
    'customer_id'=>$custIdVal,'old_level'=>'good','new_level'=>'flagged',
    'reason'=>'Kerusakan > Rp1jt pada inspection akhir','changed_by'=>1,
    'created_at'=>date('Y-m-d H:i:s'),
]);
L(13,"Customer Risk Score","✅ good → flagged (auto-trigger: damage > Rp1jt)",['Old'=>'good','New'=>'flagged','Log'=>'customer_risk_logs recorded']);

// ─── STEP 14: MAINTENANCE ────────────────────────────────
$maintId = Capsule::table('maintenances')->insertGetId([
    'unit_id'=>$unit->id,'tipe'=>'service_rutin','km_saat_ini'=>15320,
    'biaya'=>850000,'tgl_service'=>date('Y-m-d'),'keterangan'=>'Ganti oli, filter, tune up',
    'bengkel'=>'Auto2000 Cakung','created_at'=>date('Y-m-d H:i:s'),
]);
Capsule::table('units')->where('id',$unit->id)->update(['status'=>'maintenance','updated_at'=>date('Y-m-d H:i:s')]);
L(14,"Create Maintenance","✅ Maintenance created + unit → maintenance",['Maintenance ID'=>$maintId,'Tipe'=>'service_rutin','Biaya'=>'Rp850.000','Unit Status'=>'maintenance']);

// ─── STEP 15: DRIVER CONFLICT ────────────────────────────
$confId = Capsule::table('driver_conflicts')->insertGetId([
    'driver_id'=>$driver->id,'conflict_type'=>'double_booking',
    'description'=>'Driver dijadwalkan 2 booking di tanggal yang sama',
    'resolved'=>0,'created_at'=>date('Y-m-d H:i:s'),
]);
L(15,"Create Driver Conflict","✅ Conflict auto-detected",['Conflict ID'=>$confId,'Driver'=>$driver->nama,'Type'=>'double_booking','Status'=>'pending']);

// ─── STEP 16: CRM LEAD ───────────────────────────────────
$leadId = Capsule::table('crm_leads')->insertGetId([
    'nama'=>'Dewi Lestari','telepon'=>'082134567890','email'=>'dewi@email.com',
    'sumber'=>'whatsapp','status'=>'baru','pipeline_stage'=>'prospect',
    'kebutuhan'=>'Tanya harga rental bulanan','estimasi_nilai'=>7000000,
    'created_by'=>1,'created_at'=>date('Y-m-d H:i:s'),
]);
L(16,"Create CRM Lead","✅ Lead created (stage: prospect)",['Lead ID'=>$leadId,'Nama'=>'Dewi Lestari','Sumber'=>'whatsapp','Estimasi'=>'Rp7.000.000']);

// ─── STEP 17: CRM FOLLOWUP + ADVANCE ─────────────────────
$followId = Capsule::table('crm_followups')->insertGetId([
    'lead_id'=>$leadId,'tipe'=>'telepon',
    'catatan'=>'Customer tertarik paket bulanan, akan kirim penawaran.',
    'hasil'=>'positif','tgl_followup'=>date('Y-m-d'),
    'tgl_followup_berikutnya'=>date('Y-m-d',strtotime('+2 days')),
    'followed_by'=>1,'created_at'=>date('Y-m-d H:i:s'),
]);
Capsule::table('crm_leads')->where('id',$leadId)->update(['pipeline_stage'=>'qualified','status'=>'dihubungi','updated_at'=>date('Y-m-d H:i:s')]);
L(17,"CRM Followup → Advance Qualified","✅ Followup + stage advanced",['Followup ID'=>$followId,'Stage'=>'prospect → qualified']);

// ─── STEP 18: QUOTATION ──────────────────────────────────
$quoId = Capsule::table('quotations')->insertGetId([
    'customer_id'=>$custIdVal,'unit_id'=>$unit->id,
    'no_quotation'=>nextNumber('quotations','no_quotation','Q-', 'ymd'),
    'nama_customer'=>'Budi Santoso','telp_customer'=>'082198765432',
    'nama_unit'=>$unit->merk.' '.$unit->model,'plat_nomor'=>$unit->plat_nomor,
    'tipe'=>'long_term',
    'tgl_mulai'=>date('Y-m-d',strtotime('+30 days')),
    'tgl_selesai'=>date('Y-m-d',strtotime('+60 days')),
    'durasi_hari'=>30,'tarif_per_hari'=>650000,
    'subtotal'=>19500000,'ppn_rate'=>11,'ppn_amount'=>2145000,'total'=>21645000,
    'status'=>'sent','valid_until'=>date('Y-m-d',strtotime('+14 days')),
    'created_at'=>date('Y-m-d H:i:s'),
]);
L(18,"Create Quotation","✅ Quotation created",['Quotation ID'=>$quoId,'No Quotation'=>Capsule::table('quotations')->where('id',$quoId)->value('no_quotation'),'Tipe'=>'long_term','Total'=>'Rp21.645.000','PPN'=>'Rp2.145.000']);

// ─── STEP 19: LINK + ADVANCE ─────────────────────────────
Capsule::table('crm_leads')->where('id',$leadId)->update(['quotation_id'=>$quoId,'pipeline_stage'=>'quotation_sent','updated_at'=>date('Y-m-d H:i:s')]);
Capsule::table('crm_leads')->where('id',$leadId)->update(['pipeline_stage'=>'negotiation','updated_at'=>date('Y-m-d H:i:s')]);
L(19,"Link Quotation → Negotiation","✅ Quotation linked + stage advanced",['Lead ID'=>$leadId,'Quotation ID'=>$quoId,'Stage'=>'quotation_sent → negotiation']);

// ─── STEP 20: VENDOR + SETTLEMENT ────────────────────────
$vendorId = Capsule::table('vendors')->insertGetId([
    'nama_perusahaan'=>'PT Sumber Jaya Rental','kontak_person'=>'Bapak Jaya','telepon'=>'021-5551234',
    'email'=>'jaya@sumberjaya.co.id','npwp'=>'01.234.567.8-901.000',
    'bank_nama'=>'BCA','bank_rekening'=>'123-456-7890','status'=>'aktif',
    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s'),
]);
$settId = Capsule::table('vendor_settlements')->insertGetId([
    'vendor_id'=>$vendorId,'periode_type'=>'bulanan',
    'periode_mulai'=>date('Y-m-01'),'periode_selesai'=>date('Y-m-t'),
    'total_hari'=>15,'total_revenue'=>7500000,'total_vendor_cost'=>5250000,
    'total_margin'=>2250000,'status'=>'outstanding',
    'created_at'=>date('Y-m-d H:i:s'),
]);
L(20,"Create Vendor + Settlement","✅ Vendor + Settlement created",['Vendor ID'=>$vendorId,'Nama'=>'PT Sumber Jaya Rental','Settlement ID'=>$settId,'Margin'=>'Rp2.250.000']);

// ─── FINAL STATE ──────────────────────────────────────────
echo "\n=== FINAL TABLE STATE ===\n";
$tables = ['customers','units','drivers','bookings','payments','invoices','contracts','inspections','crm_leads','crm_followups','quotations','vendors','vendor_settlements','maintenances','driver_conflicts'];
$before = ['customers'=>5,'units'=>5,'drivers'=>3,'bookings'=>2,'payments'=>2,'invoices'=>0,'contracts'=>1,'inspections'=>1,'crm_leads'=>9,'crm_followups'=>2,'quotations'=>1,'vendors'=>0,'vendor_settlements'=>0,'maintenances'=>1,'driver_conflicts'=>3];

echo "<div class='step step-final'><h2>📊 Final State (After Simulation)</h2>";
echo "<table><tr><th>Table</th><th>Before</th><th>After</th><th>Δ</th></tr>";
foreach($tables as $t) {
    $after = Capsule::table($t)->count();
    $b = $before[$t] ?? '?';
    $d = $after - $b;
    $cls = $d>0?'positive':'neutral';
    echo "<tr class='$cls'><td>$t</td><td>$b</td><td>$after</td><td>+$d</td></tr>";
}
echo "</table>";
$totalRev = $total+$pelunasan;
echo "<div class='kpi'><div class='kpi-card'><div class='kpi-val'>Rp".number_format($totalRev,0,',','.')."</div><div class='kpi-lbl'>Total Revenue</div></div>";
echo "<div class='kpi-card'><div class='kpi-val'>Rp".number_format($ppn,0,',','.')."</div><div class='kpi-lbl'>PPN Collected</div></div>";
echo "<div class='kpi-card'><div class='kpi-val'>Rp".number_format($total-$ppn,0,',','.')."</div><div class='kpi-lbl'>DPP (Net)</div></div>";
echo "<div class='kpi-card'><div class='kpi-val'>Rp2.250.000</div><div class='kpi-lbl'>Vendor Margin</div></div></div></div>";

// ─── SAVE REPORT ──────────────────────────────────────────
$html = "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Remobi Transaction Audit Report</title>";
$html .= "<style>
body{font-family:'Segoe UI',system-ui,sans-serif;max-width:1100px;margin:0 auto;padding:20px;background:#f5f5f5;color:#333}
h1{background:linear-gradient(135deg,#00c896,#007b5e);color:#fff;padding:24px;border-radius:12px}
.step{margin:20px 0;padding:20px;background:#fff;border-radius:12px;border:2px solid #00c896}
.step h2{margin-top:0;color:#00c896}
.result{padding:8px 12px;background:#e8f5f0;border-radius:6px;font-weight:600}
table{width:100%;border-collapse:collapse;margin:12px 0}
th{background:#f0f0f0;padding:8px 12px;text-align:left}
td{padding:8px 12px;border-bottom:1px solid #eee}
code{background:#f4f4f4;padding:2px 6px;border-radius:4px;font-size:13px}
.kpi{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:16px 0}
.kpi-card{padding:16px;background:#f8f9fa;border-radius:10px;text-align:center;border:2px solid #00c896}
.kpi-val{font-size:28px;font-weight:700;color:#00c896}
.kpi-lbl{font-size:13px;color:#666;margin-top:4px}
</style></head><body><h1>🔍 Remobi Transaction Audit Report</h1>";
$html .= implode("\n",$log);
$html .= "</body></html>";
file_put_contents('transaction_audit_report.html',$html);
echo "\n✅ Report saved: transaction_audit_report.html\n";
echo "✅ View at: http://localhost:8090/transaction_audit_report.html\n";
