<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom wadah hasil klasifikasi sentimen & skor prioritas
     * untuk integrasi Multinomial Naive Bayes + TF-IDF (dummy -> Semester 6).
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'sentiment_label')) {
                $table->string('sentiment_label', 50)
                    ->nullable()
                    ->after('complaint')
                    ->comment('Kelas sentimen Naive Bayes: Depresi/Mendesak, Stres Berat, Kecemasan, Umum/Stabil');
            }

            if (!Schema::hasColumn('bookings', 'priority_score')) {
                $table->decimal('priority_score', 4, 2)
                    ->nullable()
                    ->after('sentiment_label')
                    ->comment('Skor prioritas / probabilitas posterior P(c|d) antara 0.00 - 1.00');
            }
        });

        Schema::table('forum_topics', function (Blueprint $table) {
            if (!Schema::hasColumn('forum_topics', 'sentiment_label')) {
                $table->string('sentiment_label', 50)
                    ->nullable()
                    ->after('description')
                    ->comment('Kategori sentimen otomatis topik forum oleh Naive Bayes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['sentiment_label', 'priority_score'],
                fn (string $column): bool => Schema::hasColumn('bookings', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('forum_topics', function (Blueprint $table) {
            if (Schema::hasColumn('forum_topics', 'sentiment_label')) {
                $table->dropColumn('sentiment_label');
            }
        });
    }
};
