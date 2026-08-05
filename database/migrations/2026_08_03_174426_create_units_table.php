<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor', 20)->unique();
            $table->string('merk', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->year('tahun')->nullable();
            $table->string('warna', 50)->nullable();
            $table->decimal('harga_perolehan', 12, 2)->nullable();
            $table->enum('metode_beli', ['cash', 'kredit'])->nullable();
            $table->enum('ownership_type', ['owned', 'vendor'])->default('owned');
            $table->unsignedBigInteger('vendor_contract_id')->nullable();
            // NOTE: FK vendor_contracts akan aktif setelah Phase 5 migration dijalankan
            $table->enum('status', ['available', 'rented', 'maintenance', 'retired', 'sold'])->default('available');
            $table->integer('km_sekarang')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
