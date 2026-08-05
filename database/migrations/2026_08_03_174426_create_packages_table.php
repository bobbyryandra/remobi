<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->enum('tipe', ['harian', 'mingguan', 'bulanan', 'tahunan'])->default('harian');
            $table->enum('jenis', ['lepas_kunci', 'dengan_supir'])->default('lepas_kunci');
            $table->decimal('tarif', 12, 2);
            $table->integer('min_hari')->default(1);
            $table->integer('max_km')->nullable();
            $table->decimal('denda_km_lebih', 10, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
