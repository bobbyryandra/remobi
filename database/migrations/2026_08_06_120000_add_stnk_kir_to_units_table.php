<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->date('stnk_expired_date')->nullable()->after('km_sekarang');
            $table->date('kir_expired_date')->nullable()->after('stnk_expired_date');
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn(['stnk_expired_date', 'kir_expired_date']);
        });
    }
};
