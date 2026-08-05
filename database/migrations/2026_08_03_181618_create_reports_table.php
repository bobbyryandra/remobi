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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->enum('type', ['laba_rugi', 'cashflow', 'profit_unit', 'piutang', 'ppn', 'vendor_payable', 'custom']);
            $table->json('parameters')->nullable();
            $table->string('file_url', 255)->nullable();
            $table->enum('status', ['draft', 'generated', 'failed']);
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
