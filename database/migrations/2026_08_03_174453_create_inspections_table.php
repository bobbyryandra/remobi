<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->enum('tipe', ['awal', 'akhir'])->default('awal');
            $table->integer('km');
            $table->integer('bbm_liter')->nullable();
            $table->enum('fuel_policy', ['full_to_full', 'bayar_pemakaian'])->default('full_to_full');
            $table->decimal('fuel_denda', 10, 2)->nullable();
            $table->text('kondisi_notes')->nullable();
            $table->string('foto_url', 255)->nullable();
            $table->foreignId('checked_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
