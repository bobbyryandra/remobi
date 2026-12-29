<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('crm_leads');
            $table->enum('tipe', ['telepon', 'whatsapp', 'email', 'visit', 'lainnya'])->default('telepon');
            $table->text('catatan');
            $table->enum('hasil', ['positif', 'negatif', 'followup_lagi', 'deal'])->default('followup_lagi');
            $table->date('tgl_followup');
            $table->date('tgl_followup_berikutnya')->nullable();
            $table->foreignId('followed_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_followups');
    }
};
