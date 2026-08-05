<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->enum('tipe', ['dp', 'pelunasan', 'denda', 'extra', 'refund'])->default('dp');
            $table->decimal('jumlah', 12, 2);
            $table->decimal('ppn_amount', 12, 2)->default(0);
            $table->decimal('dasar_pengenaan_pajak', 12, 2)->nullable();
            $table->enum('metode', ['tunai', 'transfer', 'kartu', 'qris'])->default('tunai');
            $table->date('tgl_bayar');
            $table->string('referensi', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
