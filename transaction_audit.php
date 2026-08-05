#!/usr/bin/env php
<?php
// Remobi Transaction Audit — standalone script
require __DIR__.'/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__.'/database/database.sqlite',
    'prefix' => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "=== REMOBI TRANSACTION AUDIT ===\n";
echo "Time: " . date('Y-m-d H:i:s') . "\n\n";

// 1. INITIAL STATE
echo "--- INITIAL STATE ---\n";
$tables = ['customers','units','drivers','packages','bookings','payments','invoices',
          'contracts','inspections','crm_leads','crm_followups','crm_campaigns',
          'vendors','maintenances','driver_conflicts','documents','quotations',
          'tax_reports','pricing_seasons','promo_codes','insurance_policies',
          'insurance_claims','gps_devices','gps_tracks','employees','payroll_periods',
          'payroll_items','blacklist_references','customer_risk_logs','corporate_rates',
          'utilization_reports','reports','daily_analytics','advanced_analytics',
          'audit_logs','revenue_analytics','report_schedules','notification_channels',
          'notification_templates','notification_logs'];
foreach($tables as $t) {
    $c = Capsule::table($t)->count();
    echo sprintf("%-35s %d\n", $t, $c);
}

echo "\n--- SIMULATION PLAN ---\n";
$steps = [
    '1. Create customer + risk score',
    '2. Blacklist check',
    '3. Select available unit',
    '4. Select package',
    '5. Create booking (inquiry)',
    '6. Update unit status (available -> rented)',
    '7. Record DP payment',
    '8. Create invoice',
    '9. Create contract PDF',
    '10. Create inspection (awal/serah terima)',
    '11. Update booking status -> active',
    '12. Return unit: inspection akhir (kerusakan)',
    '13. Record settlement pelunasan',
    '14. Update customer risk score (damage -> flagged)',
    '15. Create maintenance (service rutin)',
    '16. Create driver conflict (double booking)',
    '17. Create CRM lead (prospect)',
    '18. CRM followup -> qualified',
    '19. Create quotation',
    '20. Link quotation to lead -> quotation_sent',
    '21. Advance to negotiation',
    '22. Create vendor',
    '23. Create vendor settlement',
    '24. Verify all endpoint URLs return 200',
];
foreach($steps as $s) echo "  $s\n";

echo "\n--- END REPORT ---\n";
