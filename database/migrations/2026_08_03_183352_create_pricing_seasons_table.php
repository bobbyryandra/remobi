<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pricing_seasons', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->decimal('multiplier', 5, 2)->default(1.00);
            $table->foreignId('unit_type_id')->nullable()->constrained('units');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_seasons');
    }
};
