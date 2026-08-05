<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->string('no_sim', 32)->unique();
            $table->string('telp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('shift', ['pagi', 'malam', 'flexible'])->default('flexible');
            $table->decimal('tarif_harian', 10, 2)->default(0);
            $table->decimal('tarif_overtime', 10, 2)->default(0);
            $table->enum('status', ['aktif', 'cuti', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
