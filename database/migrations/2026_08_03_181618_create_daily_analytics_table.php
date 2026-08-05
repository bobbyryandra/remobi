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
        Schema::create('daily_analytics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->decimal('total_revenue', 14, 2)->default(0);
            $table->integer('total_bookings')->default(0);
            $table->integer('total_units_rented')->default(0);
            $table->integer('total_new_customers')->default(0);
            $table->decimal('total_expenses', 14, 2)->default(0);
            $table->decimal('total_vendor_cost', 14, 2)->default(0);
            $table->decimal('net_profit', 14, 2)->default(0);
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_analytics');
    }
};
