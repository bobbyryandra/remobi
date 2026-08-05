<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('no_booking', 20)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('driver_id')->nullable()->constrained('drivers');
            $table->foreignId('package_id')->nullable()->constrained('packages');
            $table->enum('tipe', ['short_term', 'long_term'])->default('short_term');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('durasi_hari');
            $table->decimal('tarif_per_hari', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('ppn_rate', 5, 2)->default(11.00);
            $table->decimal('ppn_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->decimal('dp', 12, 2)->default(0);
            $table->decimal('denda', 12, 2)->default(0);
            $table->decimal('extra_charge', 12, 2)->default(0);
            $table->decimal('vendor_cost', 12, 2)->nullable();
            $table->decimal('vendor_margin', 12, 2)->nullable();
            $table->boolean('is_vendor_unit')->default(false);
            $table->unsignedBigInteger('vendor_settlement_id')->nullable();
            // NOTE: FK vendor_settlements akan aktif setelah Phase 5 migration dijalankan
            $table->enum('status', ['inquiry', 'booked', 'active', 'completed', 'cancelled'])->default('inquiry');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
