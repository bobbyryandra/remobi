<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 50)->unique();
            $table->string('nama', 255);
            $table->string('jabatan', 100)->nullable();
            $table->enum('tipe', ['staff', 'supir', 'mekanik'])->default('staff');
            $table->decimal('gaji_pokok', 12, 2)->default(0);
            $table->decimal('tunjangan', 12, 2)->default(0);
            $table->decimal('bpjs_kesehatan', 12, 2)->default(0);
            $table->decimal('bpjs_ketenagakerjaan', 12, 2)->default(0);
            $table->decimal('pph_per_bulan', 12, 2)->default(0);
            $table->string('npwp', 30)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->date('tgl_masuk');
            $table->date('tgl_keluar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
