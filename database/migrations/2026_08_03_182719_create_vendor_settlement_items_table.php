<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_settlement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('settlement_id')->constrained('vendor_settlements');
            $table->foreignId('booking_id')->constrained('bookings');
            $table->date('tanggal');
            $table->integer('hari');
            $table->decimal('tarif_sewa', 12, 2);
            $table->decimal('vendor_cost', 12, 2);
            $table->decimal('margin', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_settlement_items');
    }
};
