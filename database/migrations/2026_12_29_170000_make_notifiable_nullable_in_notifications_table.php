<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Notifikasi di Remobi bersifat app-wide (bell header), bukan per-entitas.
     * Kolom polymorphic tidak pernah diisi app — jadikan nullable agar
     * kompatibel dengan MySQL strict mode (SQLite dev tidak men-enforce).
     */
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('notifiable_type')->nullable()->change();
            $table->bigInteger('notifiable_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('notifiable_type')->nullable(false)->change();
            $table->bigInteger('notifiable_id')->nullable(false)->change();
        });
    }
};
