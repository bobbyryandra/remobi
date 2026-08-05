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
        Schema::create('booking_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->decimal('base_rate', 12, 2);
            $table->decimal('seasonal_multiplier', 5, 2)->default(1.00);
            $table->decimal('promo_discount', 12, 2)->default(0);
            $table->decimal('corporate_rate', 12, 2)->nullable();
            $table->decimal('final_rate', 12, 2);
            $table->decimal('ppn', 12, 2);
            $table->decimal('total', 12, 2);
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_pricing');
    }
};
