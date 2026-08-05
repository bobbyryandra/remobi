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
        Schema::create('fuel_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->enum('fuel_level_start', ['full', 'three_quarters', 'half', 'quarter', 'empty']);
            $table->enum('fuel_level_end', ['full', 'three_quarters', 'half', 'quarter', 'empty']);
            $table->decimal('fuel_charge', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_policies');
    }
};
