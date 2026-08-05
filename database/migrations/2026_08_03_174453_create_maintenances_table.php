<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units');
            $table->enum('tipe', ['service_rutin', 'perbaikan', 'ganti_ban', 'ganti_accu', 'pajak', 'asuransi', 'lainnya'])->default('service_rutin');
            $table->integer('km_saat_ini')->nullable();
            $table->decimal('biaya', 12, 2);
            $table->date('tgl_service');
            $table->text('keterangan')->nullable();
            $table->string('bengkel', 255)->nullable();
            $table->string('nota_url', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
