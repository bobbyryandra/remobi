<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 7); // format: 2026-07
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->date('tgl_bayar')->nullable();
            $table->decimal('total_gaji', 14, 2)->default(0);
            $table->decimal('total_tunjangan', 14, 2)->default(0);
            $table->decimal('total_bpjs', 14, 2)->default(0);
            $table->decimal('total_pph', 14, 2)->default(0);
            $table->decimal('total_thr', 14, 2)->default(0);
            $table->decimal('total_diterima', 14, 2)->default(0);
            $table->enum('status', ['draft', 'approved', 'paid'])->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_periods');
    }
};
