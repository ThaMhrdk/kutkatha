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
        $this->service = new NaiveBayesSentimentService();
    }

    public function test_classifies_all_four_sentiment_classes_with_expected_scores_and_badges(): void
    {
        $depresi = $this->service->classifyComplaint('Saya merasa sangat hampa dan putus asa setiap hari.');
        $this->assertSame('Depresi/Mendesak', $depresi['sentiment_label']);
        $this->assertSame(0.91, $depresi['priority_score']);
        $this->assertSame(91, $depresi['confidence_percent']);
        $this->assertSame('badge bg-danger', $depresi['badge_class']);
        $this->assertTrue($depresi['is_dummy']);

        $stres = $this->service->classifyComplaint('Beban deadline dan burnout lembur kerja membuat saya kelelahan.');
        $this->assertSame('Stres Berat', $stres['sentiment_label']);
        $this->assertSame(0.82, $stres['priority_score']);
        $this->assertSame(82, $stres['confidence_percent']);
        $this->assertStringContainsString('#fd7e14', $stres['badge_style']);

        $cemas = $this->service->classifyComplaint('Saya sering panik, overthinking, dan sulit tidur malam.');
        $this->assertSame('Kecemasan', $cemas['sentiment_label']);
        $this->assertSame(0.78, $cemas['priority_score']);
        $this->assertSame(78, $cemas['confidence_percent']);
        $this->assertSame('badge bg-warning text-dark', $cemas['badge_class']);

        $umum = $this->service->classifyComplaint('Saya ingin berdiskusi tentang rencana pengembangan diri.');
        $this->assertSame('Umum/Stabil', $umum['sentiment_label']);
        $this->assertSame(0.60, $umum['priority_score']);
        $this->assertSame(60, $umum['confidence_percent']);
        $this->assertSame('badge bg-success', $umum['badge_class']);
    }

    public function test_categorize_forum_topic_and_render_badge(): void
    {
        $label = $this->service->categorizeForumTopic(
            'Sering panik mendadak',
            'Jantung saya berdebar dan sulit tidur saat memikirkan ujian.'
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
        $this->assertSame('Kecemasan', $personalized['sentiment_label']);
        $this->assertStringNotContainsString('Kecemasan', $personalized['reason']);
        $this->assertStringContainsString('Kecemasan', $personalized['clinical_reason']);
        $this->assertSame($articleCemas->id, $personalized['articles']->first()->id);
    }
}
