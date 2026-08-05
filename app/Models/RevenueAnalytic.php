<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevenueAnalytic extends Model
{
    protected $fillable = [
        'period',
        'gross_revenue',
        'ppn_total',
        'vendor_costs',
        'payroll_costs',
        'maintenance_costs',
        'net_revenue',
        'margin_percent',
    ];
}
