<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Booking;
use App\Models\ForumTopic;
use App\Models\Payment;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ModulKonselingMlTest extends TestCase
{
    use RefreshDatabase;

    private User $patient;
    private User $otherPatient;
    private User $psikologUser;
    private Psikolog $psikolog;

    protected function setUp(): void
    {
        parent::setUp();

        $this->patient = User::create([
            'name' => 'Dika Pasien',
            'email' => 'dika.test@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $this->otherPatient = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'other.test@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $this->psikologUser = User::create([
            'name' => 'Anantha Psikolog, M.Psi',
            'email' => 'anantha.test@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
        ]);

        $this->psikolog = Psikolog::create([
            'user_id' => $this->psikologUser->id,
            'str_number' => 'STR-TEST-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 8,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);
    }

    private function createSchedule(int $daysAhead = 2, string $start = '09:00', string $end = '10:00'): Schedule
    {
        return Schedule::create([
            'psikolog_id' => $this->psikolog->id,
            'date' => now()->addDays($daysAhead)->toDateString(),
            'start_time' => $start,
            'end_time' => $end,
            'consultation_type' => 'chat',
            'is_available' => true,
        ]);
    }

    public function test_booking_store_classifies_complaint_and_psikolog_queue_sorts_by_priority(): void
    {
        $slotUmum = $this->createSchedule(2, '09:00', '10:00');
        $slotCemas = $this->createSchedule(3, '09:00', '10:00');
        $slotDepresi = $this->createSchedule(4, '09:00', '10:00');

        $this->actingAs($this->patient)
            ->post(route('user.booking.store'), [
                'schedule_id' => $slotUmum->id,
                'complaint' => 'Ingin berkonsultasi mengenai manajemen waktu belajar semester ini.',
            ])
            ->assertRedirect();

        $this->actingAs($this->patient)
            ->post(route('user.booking.store'), [
                'schedule_id' => $slotCemas->id,
                'complaint' => 'Saya sering panik, overthinking, dan sulit tidur setiap malam.',
            ])
            ->assertRedirect();

        $this->actingAs($this->patient)
            ->post(route('user.booking.store'), [
                'schedule_id' => $slotDepresi->id,
                'complaint' => 'Saya merasa sangat hampa, putus asa, dan kehilangan harapan hidup.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'schedule_id' => $slotDepresi->id,
            'sentiment_label' => 'Depresi/Mendesak',
            'priority_score' => 0.91,
        ]);

        $response = $this->actingAs($this->psikologUser)
            ->get(route('psikolog.booking.index'));

        $response->assertStatus(200);
        $content = $response->getContent();
        $posDepresi = strpos($content, 'Depresi/Mendesak (91%)');
        $posCemas = strpos($content, 'Kecemasan (78%)');
        $posUmum = strpos($content, 'Umum/Stabil (60%)');

        $this->assertNotFalse($posDepresi);
        $this->assertNotFalse($posCemas);
        $this->assertNotFalse($posUmum);
        $this->assertTrue($posDepresi < $posCemas && $posCemas < $posUmum);

        $filtered = $this->actingAs($this->psikologUser)
            ->get(route('psikolog.booking.index', ['sentiment' => 'Depresi/Mendesak']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Depresi/Mendesak (91%)');
        $filtered->assertDontSee('Umum/Stabil (60%)');
    }

    public function test_web_reschedule_moves_slot_atomically_and_reclassifies_complaint(): void
    {
        $slot1 = $this->createSchedule(2, '09:00', '10:00');
        $slot2 = $this->createSchedule(3, '14:00', '15:00');

        $booking = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slot1->id,
            'status' => 'pending',
            'complaint' => 'Ingin diskusi pengembangan diri rutin.',
            'sentiment_label' => 'Umum/Stabil',
            'priority_score' => 0.60,
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 150000,
            'status' => 'pending',
        ]);
        $slot1->update(['is_available' => false]);

        $showResponse = $this->actingAs($this->patient)
            ->get(route('user.booking.show', $booking));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('id="rescheduleModal"', false);
        $showResponse->assertSee('Undur Jadwal');

        $rescheduleResponse = $this->actingAs($this->patient)
            ->post(route('user.booking.reschedule', $booking), [
                'new_schedule_id' => $slot2->id,
                'complaint' => 'Kondisi memburuk, saya sering panik, gelisah, dan sulit tidur.',
                'reschedule_reason' => 'Jadwal kuliah digeser dosen',
            ]);

        $rescheduleResponse->assertRedirect(route('user.booking.show', $booking));

        $booking->refresh();
        $this->assertSame($slot2->id, $booking->schedule_id);
        $this->assertSame('rescheduled', $booking->status);
        $this->assertSame('Kecemasan', $booking->sentiment_label);
        $this->assertSame(0.78, $booking->priority_score);
        $this->assertTrue($slot1->fresh()->is_available);
        $this->assertFalse($slot2->fresh()->is_available);
    }

    public function test_api_booking_reschedule_and_articles_keep_mobile_compatibility(): void
    {
        $slot1 = $this->createSchedule(2, '09:00', '10:00');
        $slot2 = $this->createSchedule(4, '14:00', '15:00');

        Article::create([
            'author_id' => $this->psikologUser->id,
            'title' => 'Teknik Grounding Mengatasi Kecemasan',
            'slug' => Str::slug('Teknik Grounding Mengatasi Kecemasan'),
            'excerpt' => 'Latihan fokus saat panik.',
            'content' => str_repeat('Materi edukasi penanganan kecemasan dan panik secara bertahap. ', 4),
            'category' => 'Kecemasan',
            'status' => 'published',
            'published_at' => now(),
            'views_count' => 100,
        ]);

        Sanctum::actingAs($this->patient);

        $createRes = $this->postJson('/api/user/bookings', [
            'schedule_id' => $slot1->id,
            'complaint' => 'Saya merasa panik, cemas, dan jantung berdebar kencang.',
        ]);
        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.sentiment_label', 'Kecemasan');

        $bookingId = $createRes->json('data.id');

        $rescheduleRes = $this->postJson("/api/user/bookings/{$bookingId}/reschedule", [
            'new_schedule_id' => $slot2->id,
            'complaint' => 'Sekarang terasa makin hampa dan putus asa, butuh penanganan segera.',
        ]);
        $rescheduleRes->assertStatus(200)
            ->assertJsonPath('data.status', 'rescheduled')
            ->assertJsonPath('data.schedule_id', $slot2->id)
            ->assertJsonPath('data.sentiment_label', 'Depresi/Mendesak');

        $this->assertTrue($slot1->fresh()->is_available);
        $this->assertFalse($slot2->fresh()->is_available);

        // Pastikan endpoint /api/articles tetap mempertahankan struktur paginated untuk kutkatha_mobile
        $articlesRes = $this->getJson('/api/articles');
        $articlesRes->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data', 'meta', 'links']);
        $this->assertIsList($articlesRes->json('data'));

        // Endpoint rekomendasi khusus ML
        $recommendedRes = $this->getJson('/api/user/articles/recommended');
        $recommendedRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.sentiment_label', 'Depresi/Mendesak')
            ->assertJsonPath('data.is_fallback', false);

        // Web /articles dan /user/dashboard merender blok Rekomendasi Artikel Untuk Anda
        $this->actingAs($this->patient)
            ->get(route('articles.index'))
            ->assertStatus(200)
            ->assertSee('Rekomendasi Artikel Untuk Anda');

        $this->actingAs($this->patient)
            ->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('Rekomendasi Artikel Untuk Anda');
    }

    public function test_forum_web_and_api_auto_categorize_and_filter_by_sentiment(): void
    {
        $this->actingAs($this->patient)
            ->post(route('forum.store'), [
                'title' => 'Kelelahan akibat burnout tugas menumpuk',
                'category' => 'Karir',
                'description' => 'Saya mengalami tekanan kerja dan lembur terus-menerus hingga kelelahan.',
            ])
            ->assertRedirect(route('forum.index'));

        $this->assertDatabaseHas('forum_topics', [
            'title' => 'Kelelahan akibat burnout tugas menumpuk',
            'sentiment_label' => 'Stres Berat',
        ]);

        ForumTopic::create([
            'user_id' => $this->patient->id,
            'title' => 'Tips menjaga rutinitas positif',
            'slug' => 'tips-menjaga-rutinitas-positif',
            'category' => 'Tips & Motivasi',
            'description' => 'Berbagi kebiasaan kecil agar suasana hati tetap terjaga setiap hari.',
            'sentiment_label' => 'Umum/Stabil',
        ]);

        $filteredWeb = $this->actingAs($this->patient)
            ->get(route('forum.index', ['sentiment' => 'Stres Berat']));
        $filteredWeb->assertStatus(200);
        $filteredWeb->assertSee('Kelelahan akibat burnout tugas menumpuk');
        $filteredWeb->assertDontSee('Tips menjaga rutinitas positif');

        Sanctum::actingAs($this->patient);
        $apiTopic = $this->postJson('/api/forum/topics', [
            'title' => 'Cemas menghadapi wawancara kerja',
            'category' => 'Kecemasan',
            'description' => 'Saya merasa takut, gelisah, dan overthinking setiap kali memikirkan wawancara.',
        ]);
        $apiTopic->assertStatus(201)
            ->assertJsonPath('data.sentiment_label', 'Kecemasan');
    }

    public function test_rbac_forbids_cross_role_and_non_owner_reschedule(): void
    {
        $slot = $this->createSchedule(2, '09:00', '10:00');
        $slotAlt = $this->createSchedule(3, '09:00', '10:00');

        $booking = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slot->id,
            'status' => 'pending',
            'complaint' => 'Keluhan awal untuk uji proteksi otorisasi pengguna.',
        ]);

        $this->actingAs($this->patient)
            ->get(route('psikolog.booking.index'))
            ->assertStatus(403);

        $this->actingAs($this->otherPatient)
            ->post(route('user.booking.reschedule', $booking), [
                'new_schedule_id' => $slotAlt->id,
            ])
            ->assertStatus(403);
    }
}
