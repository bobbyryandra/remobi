<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->enum('periode_type', ['booking', 'bulanan']);
            $table->foreignId('booking_id')->nullable()->constrained('bookings');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->integer('total_hari');
            $table->decimal('total_revenue', 12, 2);
            $table->decimal('total_vendor_cost', 12, 2);
            $table->decimal('total_margin', 12, 2);
            $table->enum('status', ['outstanding', 'paid', 'partial'])->default('outstanding');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_settlements');
    }
};
