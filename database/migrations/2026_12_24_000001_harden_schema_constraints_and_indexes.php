<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Harden 1-to-1 foreign key uniqueness and drop redundant index.
     */
    public function up(): void
    {
        $uniquePairs = [
            ['psikologs', 'user_id', 'psikologs_user_id_unique'],
            ['payments', 'booking_id', 'payments_booking_id_unique'],
            ['consultations', 'booking_id', 'consultations_booking_id_unique'],
            ['feedbacks', 'consultation_id', 'feedbacks_consultation_id_unique'],
        ];

        foreach ($uniquePairs as [$tableName, $column, $indexName]) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, $column)) {
                continue;
            }
            try {
                Schema::table($tableName, function (Blueprint $table) use ($column, $indexName): void {
                    $table->unique($column, $indexName);
                });
            } catch (\Throwable) {
                // Skip if constraint already exists
            }
        }

        if (Schema::hasTable('moderation_logs')) {
            try {
                Schema::table('moderation_logs', function (Blueprint $table): void {
                    $table->dropIndex('moderation_logs_target_type_index');
                });
            } catch (\Throwable) {
                // Skip if index does not exist or is required by driver
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $uniquePairs = [
            ['psikologs', 'psikologs_user_id_unique'],
            ['payments', 'payments_booking_id_unique'],
            ['consultations', 'consultations_booking_id_unique'],
            ['feedbacks', 'feedbacks_consultation_id_unique'],
        ];

        foreach ($uniquePairs as [$tableName, $indexName]) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            try {
                Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
                    $table->dropUnique($indexName);
                });
            } catch (\Throwable) {
                // Skip if absent
            }
        }

        if (Schema::hasTable('moderation_logs')) {
            try {
                Schema::table('moderation_logs', function (Blueprint $table): void {
                    $table->index('target_type', 'moderation_logs_target_type_index');
                });
            } catch (\Throwable) {
                // Skip if already present
            }
        }
    }
};
