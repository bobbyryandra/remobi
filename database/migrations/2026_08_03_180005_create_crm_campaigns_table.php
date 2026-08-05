<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->enum('tipe', ['promo', 'event', 'email', 'whatsapp', 'telepon', 'lainnya'])->default('promo');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->decimal('anggaran', 12, 2)->nullable();
            $table->integer('target_leads')->nullable();
            $table->integer('leads_terkumpul')->default(0);
            $table->integer('leads_deal')->default(0);
            $table->enum('status', ['draft', 'aktif', 'selesai', 'dibatalkan'])->default('draft');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_campaigns');
    }
};
