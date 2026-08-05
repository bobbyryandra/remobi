<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_leads', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->string('telepon', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('perusahaan', 255)->nullable();
            $table->enum('sumber', ['walk_in', 'referral', 'telepon', 'whatsapp', 'instagram', 'website', 'lainnya'])->default('walk_in');
            $table->enum('status', ['baru', 'dihubungi', 'negosiasi', 'deal', 'batal'])->default('baru');
            $table->text('kebutuhan')->nullable();
            $table->decimal('estimasi_nilai', 12, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_leads');
    }
};
