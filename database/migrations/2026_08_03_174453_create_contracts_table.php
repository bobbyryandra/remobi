<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->string('no_kontrak', 50)->unique();
            $table->date('tgl_mulai');
            $table->date('tgl_akhir');
            $table->enum('jenis_jaminan', ['ktp', 'bpkb', 'deposit_tunai'])->default('ktp');
            $table->string('nomor_jaminan', 100)->nullable();
            $table->text('syarat')->nullable();
            $table->string('file_url', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
