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
        if (!Schema::hasTable('moderation_logs')) {
            Schema::create('moderation_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
                $table->string('target_type', 50)->index();
                $table->unsignedBigInteger('target_id')->index();
                $table->string('action', 50)->index();
                $table->string('old_value')->nullable();
                $table->string('new_value')->nullable();
                $table->text('reason')->nullable();
                $table->timestamps();

                $table->index(['target_type', 'target_id']);
            });
        }

        if (!Schema::hasTable('sensor_logs')) {
            Schema::create('sensor_logs', function (Blueprint $table) {
                $table->id();
                $table->string('device_id', 64)->index();
                $table->string('location')->default('Ruang Konseling Kutai Kartanegara');
                $table->decimal('temperature_c', 5, 2);
                $table->decimal('humidity_rh', 5, 2);
                $table->enum('status', ['normal', 'warning', 'alert'])->default('normal')->index();
                $table->timestamp('recorded_at')->useCurrent()->index();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
        Schema::dropIfExists('moderation_logs');
    }
};
