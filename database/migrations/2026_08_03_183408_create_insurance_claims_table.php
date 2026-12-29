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
        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('policy_id')->nullable()->constrained('insurance_policies');
            $table->date('tgl_kejadian');
            $table->text('deskripsi');
            $table->string('lokasi', 255)->nullable();
            $table->enum('status', ['draft', 'submitted', 'survey', 'approved', 'rejected', 'paid'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_claims');
    }
};
