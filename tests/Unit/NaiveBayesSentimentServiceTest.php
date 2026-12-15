<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NaiveBayesSentimentServiceTest extends TestCase
{
    use RefreshDatabase;

    private NaiveBayesSentimentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.ml.enabled' => false]);
        $this->service = new NaiveBayesSentimentService();
    }

    public function test_classifies_all_four_sentiment_classes_with_real_trained_tf_idf_naive_bayes(): void
    {
        $depresi = $this->service->classifyComplaint(
            'Saya merasa sangat hampa, putus asa, kehilangan harapan, dan muncul keinginan menyakiti diri sendiri.'
        );
        $this->assertSame('Depresi/Mendesak', $depresi['sentiment_label']);
        $this->assertGreaterThan(0.30, $depresi['priority_score']);
        $this->assertLessThanOrEqual(1.0, $depresi['priority_score']);
        $this->assertSame('badge bg-danger', $depresi['badge_class']);
        $this->assertFalse($depresi['is_dummy']);
        $this->assertSame('trained_mnb_tfidf_php', $depresi['model_source']);

        $stres = $this->service->classifyComplaint(
            'Beban deadline proyek dan lembur kerja menumpuk membuat saya burnout serta kelelahan berat.'
        );
        $this->assertSame('Stres Berat', $stres['sentiment_label']);
        $this->assertGreaterThan(0.30, $stres['priority_score']);
        $this->assertStringContainsString('#fd7e14', $stres['badge_style']);
        $this->assertFalse($stres['is_dummy']);

        $cemas = $this->service->classifyComplaint(
            'Jantung sering berdebar kencang, overthinking, panik mendadak, dan sulit tidur setiap malam.'
        );
        $this->assertSame('Kecemasan', $cemas['sentiment_label']);
        $this->assertGreaterThan(0.30, $cemas['priority_score']);
        $this->assertSame('badge bg-warning text-dark', $cemas['badge_class']);
        $this->assertFalse($cemas['is_dummy']);

        $umum = $this->service->classifyComplaint(
            'Saya ingin berdiskusi mengenai rencana pengembangan karier jangka panjang dan manajemen waktu harian.'
        );
        $this->assertSame('Umum/Stabil', $umum['sentiment_label']);
        $this->assertGreaterThan(0.30, $umum['priority_score']);
        $this->assertSame('badge bg-success', $umum['badge_class']);
        $this->assertFalse($umum['is_dummy']);
    }

    public function test_categorize_forum_topic_and_render_badge(): void
    {
        $label = $this->service->categorizeForumTopic(
            'Sering panik mendadak dan overthinking',
            'Jantung saya berdebar kencang, gugup, dan sulit tidur saat memikirkan ujian.'
        );

        $this->assertSame('Kecemasan', $label);

        $badgeWithScore = NaiveBayesSentimentService::renderBadge('Depresi/Mendesak', 0.91);
        $this->assertStringContainsString('bg-danger', $badgeWithScore);
        $this->assertStringContainsString('Depresi/Mendesak (91%)', $badgeWithScore);

        $fallbackBadge = NaiveBayesSentimentService::renderBadge(null);
        $this->assertStringContainsString('Belum Diklasifikasi', $fallbackBadge);
    }

    public function test_recommend_articles_for_user_uses_latest_sentiment_and_fallback(): void
    {
        $psikologUser = User::create([
            'name' => 'Psikolog Uji',
            'email' => 'psikolog.unit@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
        ]);

        $psikolog = Psikolog::create([
            'user_id' => $psikologUser->id,
            'str_number' => 'STR-UNIT-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 5,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
        ]);

        $schedule = Schedule::create([
            'psikolog_id' => $psikolog->id,
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'consultation_type' => 'chat',
            'is_available' => false,
        ]);

        $patient = User::create([
            'name' => 'Pasien Uji',
            'email' => 'pasien.unit@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $articleCemas = Article::create([
            'author_id' => $psikologUser->id,
            'title' => 'Mengelola Kecemasan dan Overthinking Malam Hari',
            'slug' => Str::slug('Mengelola Kecemasan dan Overthinking Malam Hari'),
            'excerpt' => 'Panduan menenangkan rasa cemas.',
            'content' => str_repeat('Konten edukasi kesehatan mental untuk mengatasi kecemasan. ', 5),
            'category' => 'Kecemasan',
            'status' => 'published',
            'published_at' => now(),
            'views_count' => 150,
        ]);

        Article::create([
            'author_id' => $psikologUser->id,
            'title' => 'Tips Produktif Tanpa Stres Berat di Kantor',
            'slug' => Str::slug('Tips Produktif Tanpa Stres Berat di Kantor'),
            'excerpt' => 'Cara sehat menjaga ritme kerja.',
            'content' => str_repeat('Konten edukasi kesehatan mental mengenai pengelolaan beban kerja. ', 5),
            'category' => 'Stres Berat',
            'status' => 'published',
            'published_at' => now(),
            'views_count' => 300,
        ]);

        // Fallback untuk user tanpa histori booking/forum
        $fallback = $this->service->recommendArticlesForUser($patient, 3);
        $this->assertTrue($fallback['is_fallback']);
        $this->assertFalse($fallback['is_dummy']);
        $this->assertNull($fallback['sentiment_label']);
        $this->assertCount(2, $fallback['articles']);

        // Setelah user memiliki booking dengan keluhan kecemasan
        Booking::create([
            'user_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'status' => 'pending',
            'complaint' => 'Saya sering panik dan cemas berlebihan.',
            'sentiment_label' => 'Kecemasan',
            'priority_score' => 0.78,
        ]);

        $personalized = $this->service->recommendArticlesForUser($patient, 3);
        $this->assertFalse($personalized['is_fallback']);
        $this->assertFalse($personalized['is_dummy']);
        $this->assertSame('Kecemasan', $personalized['sentiment_label']);
        $this->assertStringNotContainsString('Kecemasan', $personalized['reason']);
        $this->assertStringContainsString('Kecemasan', $personalized['clinical_reason']);
        $this->assertSame($articleCemas->id, $personalized['articles']->first()->id);
    }
}
