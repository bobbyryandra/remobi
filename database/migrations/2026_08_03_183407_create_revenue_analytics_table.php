<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('revenue_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('period', 7); // Format: YYYY-MM
            $table->decimal('gross_revenue', 14, 2);
            $table->decimal('ppn_total', 14, 2);
            $table->decimal('vendor_costs', 14, 2);
            $table->decimal('payroll_costs', 14, 2);
            $table->decimal('maintenance_costs', 14, 2);
            $table->decimal('net_revenue', 14, 2);
            $table->decimal('margin_percent', 5, 2);
            $table->timestamps();

            $table->unique('period');
            $table->index('period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenue_analytics');
    }
};
