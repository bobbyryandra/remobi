<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Units: add proper FK for vendor_contract_id
        Schema::table('units', function (Blueprint $table) {
            $table->foreign('vendor_contract_id')->references('id')->on('vendor_contracts')->nullOnDelete();
        });

        // Bookings: add proper FK for vendor_settlement_id
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('vendor_settlement_id')->references('id')->on('vendor_settlements')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropForeign(['vendor_contract_id']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['vendor_settlement_id']);
        });
    }
};
