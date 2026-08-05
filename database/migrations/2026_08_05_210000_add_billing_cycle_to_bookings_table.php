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
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'annual'])->default('monthly')->after('catatan');
            $table->integer('billing_day')->default(1)->after('billing_cycle');
            $table->timestamp('contract_signed_at')->nullable()->after('billing_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['billing_cycle', 'billing_day', 'contract_signed_at']);
        });
    }
};
