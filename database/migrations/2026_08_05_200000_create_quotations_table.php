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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('no_quotation', 50)->unique();

            // Customer snapshot (flexible - can quote without an existing customer record)
            $table->string('nama_customer')->nullable();
            $table->string('perusahaan')->nullable();
            $table->string('telp_customer')->nullable();
            $table->string('email_customer')->nullable();

            // Rental details
            $table->string('nama_unit')->nullable();
            $table->string('plat_nomor')->nullable();
            $table->enum('tipe', ['short_term', 'long_term'])->default('short_term');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('durasi_hari')->default(1);

            // Pricing
            $table->decimal('tarif_per_hari', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('ppn_rate', 5, 2)->default(11.00);
            $table->decimal('ppn_amount', 12, 2)->default(0);
            $table->decimal('extra_charge', 12, 2)->default(0);
            $table->text('extra_charge_desc')->nullable();
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // Lifecycle
            $table->enum('status', ['draft', 'sent', 'accepted', 'rejected', 'expired'])->default('draft');
            $table->date('valid_until')->nullable();
            $table->text('catatan')->nullable();
            $table->text('syarat_ketentuan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
