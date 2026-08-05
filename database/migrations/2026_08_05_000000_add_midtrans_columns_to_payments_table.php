<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_transaction_id', 100)->nullable()->after('catatan');
            $table->string('midtrans_payment_url')->nullable()->after('midtrans_transaction_id');
            $table->string('midtrans_status', 50)->nullable()->after('midtrans_payment_url');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['midtrans_transaction_id', 'midtrans_payment_url', 'midtrans_status']);
        });
    }
};
