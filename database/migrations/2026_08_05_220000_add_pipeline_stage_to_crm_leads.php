<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crm_leads', function (Blueprint $table) {
            $table->enum('pipeline_stage', ['prospect', 'qualified', 'quotation_sent', 'negotiation', 'deal', 'lost'])
                ->default('prospect')
                ->after('status');
            $table->timestamp('won_at')->nullable()->after('pipeline_stage');
            $table->text('lost_reason')->nullable()->after('won_at');
            $table->foreignId('quotation_id')->nullable()->after('lost_reason');
            $table->foreignId('booking_id')->nullable()->after('quotation_id');
            $table->integer('satisfaction_score')->nullable()->after('booking_id');
            $table->text('satisfaction_notes')->nullable()->after('satisfaction_score');
        });
    }

    public function down(): void
    {
        Schema::table('crm_leads', function (Blueprint $table) {
            $table->dropColumn([
                'pipeline_stage',
                'won_at',
                'lost_reason',
                'quotation_id',
                'booking_id',
                'satisfaction_score',
                'satisfaction_notes',
            ]);
        });
    }
};
