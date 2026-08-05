<?php
require __DIR__.'/vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;
$capsule = new Capsule;
$capsule->addConnection(['driver'=>'sqlite','database'=>__DIR__.'/database/database.sqlite','prefix'=>'']);
$capsule->setAsGlobal(); $capsule->bootEloquent();

echo "=== CLEANUP SIMULATION DATA ===
";
$patterns = [
    'bookings' => ['no_booking' => 'BK-20260805%'],
    'contracts' => ['no_kontrak' => 'KTR-20260805%'],
    'invoices' => ['no_invoice' => 'INV-20260805%'],
    'quotations' => ['no_quotation' => 'Q-20260805%'],
    'crm_leads' => ['nama' => 'Dewi Lestari'],
    'customers' => ['nama' => 'Budi Santoso'],
    'vendors' => ['nama' => ['like' => '%Sumber Jaya%']],
];
foreach($patterns as $table => $cond) {
    $q = Capsule::table($table);
    foreach($cond as $col => $val) {
        if (is_array($val) && isset($val['like'])) $q->where($col, 'like', $val['like']);
        else $q->where($col, $val);
    }
    $ids = $q->pluck('id')->toArray();
    if (empty($ids)) { echo "$table: 0
"; continue; }
    Capsule::table($table)->whereIn('id',$ids)->delete();
    echo "$table: deleted " . count($ids) . "
";
}
Capsule::table('customer_risk_logs')->whereIn('customer_id', Capsule::table('customers')->where('nama','Budi Santoso')->pluck('id'))->delete();
Capsule::table('inspections')->whereIn('booking_id', Capsule::table('bookings')->where('no_booking','like','BK-20260805%')->pluck('id'))->delete();
Capsule::table('crm_followups')->whereIn('lead_id', Capsule::table('crm_leads')->where('nama','Dewi Lestari')->pluck('id'))->delete();
Capsule::table('driver_conflicts')->where('deskripsi','like','%Driver dijadwalkan 2 booking%')->delete();
Capsule::table('maintenances')->where('keterangan','like','%Ganti oli%')->delete();
echo "Done!
";
