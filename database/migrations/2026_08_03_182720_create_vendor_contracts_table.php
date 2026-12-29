<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->string('nomor_kontrak', 50)->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('tipe_biaya', ['persentase', 'fixed'])->default('persentase');
            $table->decimal('nilai_biaya', 8, 2);
            $table->enum('settlement_cycle', ['per_booking', 'bulanan'])->default('per_booking');
            $table->boolean('with_driver')->default(false);
            $table->decimal('driver_cost_per_day', 10, 2)->nullable();
            $table->enum('status', ['aktif', 'berakhir', 'draft'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_contracts');
    }
};
