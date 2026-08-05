<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->string('no_ktp', 32)->unique();
            $table->string('no_sim', 32)->nullable();
            $table->text('alamat')->nullable();
            $table->string('telp', 20)->nullable();
            $table->enum('tipe', ['individual', 'perusahaan'])->default('individual');
            $table->string('perusahaan', 255)->nullable();
            $table->enum('risk_score', ['good', 'flagged', 'blacklist'])->default('good');
            $table->text('risk_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
