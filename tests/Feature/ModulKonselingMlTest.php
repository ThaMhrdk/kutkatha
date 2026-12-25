<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Consultation;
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
        config(['services.ml.enabled' => false]);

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
                'complaint' => 'Saya ingin berdiskusi tentang rencana pengembangan karier dan menjaga keseimbangan aktivitas sehari-hari.',
            ])
            ->assertRedirect();

        $this->actingAs($this->patient)
            ->post(route('user.booking.store'), [
                'schedule_id' => $slotCemas->id,
                'complaint' => 'Jantung saya sering berdebar kencang, overthinking, panik, dan sulit tidur setiap malam.',
            ])
            ->assertRedirect();

        $this->actingAs($this->patient)
            ->post(route('user.booking.store'), [
                'schedule_id' => $slotDepresi->id,
                'complaint' => 'Saya merasa sangat hampa, putus asa, kehilangan harapan hidup, dan muncul pikiran menyakiti diri.',
            ])
            ->assertRedirect();

        $bookingDepresi = Booking::where('schedule_id', $slotDepresi->id)->firstOrFail();
        $this->assertSame('Depresi/Mendesak', $bookingDepresi->sentiment_label);
        $this->assertGreaterThan(0.30, $bookingDepresi->priority_score);

        $response = $this->actingAs($this->psikologUser)
            ->get(route('psikolog.booking.index'));

        $response->assertStatus(200);
        $content = $response->getContent();
        $posDepresi = strpos($content, 'Depresi/Mendesak (');
        $posCemas = strpos($content, 'Kecemasan (');
        $posUmum = strpos($content, 'Umum/Stabil (');

        $this->assertNotFalse($posDepresi);
        $this->assertNotFalse($posCemas);
        $this->assertNotFalse($posUmum);
        $this->assertTrue($posDepresi < $posCemas && $posCemas < $posUmum);

        $filtered = $this->actingAs($this->psikologUser)
            ->get(route('psikolog.booking.index', ['sentiment' => 'Depresi/Mendesak']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Depresi/Mendesak (');
        $filtered->assertDontSee('Umum/Stabil (');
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
                'complaint' => 'Saya sering panik, overthinking, gelisah, jantung berdebar, dan sulit tidur setiap malam.',
                'reschedule_reason' => 'Jadwal kuliah digeser dosen',
            ]);

        $rescheduleResponse->assertRedirect(route('user.booking.show', $booking));

        $booking->refresh();
        $this->assertSame($slot2->id, $booking->schedule_id);
        $this->assertSame('rescheduled', $booking->status);
        $this->assertSame('Kecemasan', $booking->sentiment_label);
        $this->assertGreaterThan(0.30, $booking->priority_score);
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
            'complaint' => 'Jantung berdebar kencang, overthinking, panik, dan sulit tidur malam.',
        ]);
        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.sentiment_label', 'Kecemasan');

        $bookingId = $createRes->json('data.id');

        $rescheduleRes = $this->postJson("/api/user/bookings/{$bookingId}/reschedule", [
            'new_schedule_id' => $slot2->id,
            'complaint' => 'Sekarang terasa sangat hampa dan putus asa, muncul pikiran mengakhiri hidup dan menyakiti diri.',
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

        // Endpoint rekomendasi khusus ML (non-dummy)
        $recommendedRes = $this->getJson('/api/user/articles/recommended');
        $recommendedRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.sentiment_label', 'Depresi/Mendesak')
            ->assertJsonPath('data.is_fallback', false)
            ->assertJsonPath('data.is_dummy', false);

        // Web /articles dan /user/dashboard merender blok Rekomendasi Artikel Untuk Anda tanpa label triase klinis
        $this->actingAs($this->patient)
            ->get(route('articles.index'))
            ->assertStatus(200)
            ->assertSee('Rekomendasi Artikel Untuk Anda')
            ->assertDontSee('Depresi/Mendesak')
            ->assertDontSee('Dummy ML');

        $this->actingAs($this->patient)
            ->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('Rekomendasi Artikel Untuk Anda')
            ->assertDontSee('Depresi/Mendesak')
            ->assertDontSee('Dummy ML')
            ->assertDontSee('Sentimen (ML)');
    }

    public function test_forum_web_and_api_auto_categorize_and_filter_by_sentiment(): void
    {
        $this->actingAs($this->patient)
            ->post(route('forum.store'), [
                'title' => 'Kelelahan akibat burnout tugas menumpuk',
                'category' => 'Karir',
                'description' => 'Saya mengalami tekanan kerja dan lembur terus-menerus hingga burnout kelelahan.',
            ])
            ->assertRedirect(route('forum.index'))
            ->assertSessionHas('success', 'Topik forum berhasil dibuat.');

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

        // Pasien tidak melihat dropdown/filter kategori prioritas maupun pengurutan urgensi
        $patientForum = $this->actingAs($this->patient)
            ->get(route('forum.index', ['sentiment' => 'Stres Berat']));
        $patientForum->assertStatus(200)
            ->assertDontSee('Semua Prioritas')
            ->assertDontSee('Prioritas Tertinggi')
            ->assertSee('Kelelahan akibat burnout tugas menumpuk')
            ->assertSee('Tips menjaga rutinitas positif');

        // Psikolog melihat dropdown/filter kategori prioritas dan dapat menyaring
        $psikologForum = $this->actingAs($this->psikologUser)
            ->get(route('forum.index', ['sentiment' => 'Stres Berat']));
        $psikologForum->assertStatus(200)
            ->assertSee('Semua Prioritas')
            ->assertSee('Prioritas Tertinggi')
            ->assertSee('Kelelahan akibat burnout tugas menumpuk')
            ->assertDontSee('Tips menjaga rutinitas positif');

        Sanctum::actingAs($this->patient);
        $apiTopic = $this->postJson('/api/forum/topics', [
            'title' => 'Cemas menghadapi wawancara kerja',
            'category' => 'Kecemasan',
            'description' => 'Saya merasa takut, gelisah, panik, dan overthinking setiap kali memikirkan wawancara.',
        ]);
        $apiTopic->assertStatus(201)
            ->assertJsonMissingPath('data.sentiment_label');

        $this->assertDatabaseHas('forum_topics', [
            'title' => 'Cemas menghadapi wawancara kerja',
            'sentiment_label' => 'Kecemasan',
        ]);

        $topicId = $apiTopic->json('data.id');
        Sanctum::actingAs($this->psikologUser);
        $this->getJson("/api/forum/topics/{$topicId}")
            ->assertStatus(200)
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

    public function test_patient_booking_detail_hides_clinical_sentiment_while_psikolog_detail_shows_it(): void
    {
        $slot = $this->createSchedule(2, '09:00', '10:00');
        $booking = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slot->id,
            'status' => 'pending',
            'complaint' => 'Saya merasa hampa dan putus asa setiap malam.',
            'sentiment_label' => 'Depresi/Mendesak',
            'priority_score' => 0.91,
        ]);

        $this->actingAs($this->patient)
            ->get(route('user.booking.show', $booking))
            ->assertStatus(200)
            ->assertDontSee('Depresi/Mendesak')
            ->assertDontSee('Dummy ML');

        $this->actingAs($this->psikologUser)
            ->get(route('psikolog.booking.show', $booking))
            ->assertStatus(200)
            ->assertSee('Depresi/Mendesak (91%)')
            ->assertDontSee('Dummy ML');
    }

    public function test_consultation_complete_validation_and_api_psikolog_endpoints(): void
    {
        $slotWeb = $this->createSchedule(2, '09:00', '10:00');
        $slotApi = $this->createSchedule(2, '10:00', '11:00');

        $bookingWeb = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slotWeb->id,
            'status' => 'confirmed',
            'complaint' => 'Keluhan pasien untuk uji validasi pengiriman hasil konseling.',
        ]);
        $consultation = Consultation::create([
            'booking_id' => $bookingWeb->id,
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        // Validasi < 20 karakter harus gagal
        $this->actingAs($this->psikologUser)
            ->from(route('psikolog.consultation.chat', $consultation))
            ->post(route('psikolog.consultation.complete', $consultation), [
                'summary' => 'Terlalu singkat',
                'recommendation' => 'Singkat',
            ])
            ->assertRedirect(route('psikolog.consultation.chat', $consultation))
            ->assertSessionHasErrors(['summary', 'recommendation']);

        // Input valid (>= 20 karakter) berhasil menyelesaikan sesi & mengunci chat
        $this->actingAs($this->psikologUser)
            ->post(route('psikolog.consultation.complete', $consultation), [
                'summary' => 'Pasien mengalami kelelahan emosional ringan akibat tuntutan tugas kuliah.',
                'diagnosis' => 'Kelelahan penyesuaian akademik ringan.',
                'recommendation' => 'Lakukan relaksasi pernapasan harian dan atur jadwal tidur teratur.',
                'follow_up_notes' => 'Evaluasi kembali perkembangan pola tidur setelah satu minggu.',
            ])
            ->assertRedirect(route('psikolog.consultation.index'));

        $this->assertSame('completed', $consultation->fresh()->status);
        $this->assertSame('completed', $bookingWeb->fresh()->status);

        $this->actingAs($this->psikologUser)
            ->post(route('psikolog.consultation.send-message', $consultation), [
                'message' => 'Pesan setelah sesi selesai harus ditolak.',
            ])
            ->assertSessionHas('error');

        // API start & psikolog mobile endpoints (/api/psikolog/consultations/{id} & /api/psikolog/articles)
        $bookingApi = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slotApi->id,
            'status' => 'pending',
            'complaint' => 'Keluhan pasien untuk uji API konfirmasi otomatis konsultasi.',
        ]);
        Payment::create([
            'booking_id' => $bookingApi->id,
            'amount' => 150000,
            'status' => 'paid',
        ]);

        Article::create([
            'author_id' => $this->psikologUser->id,
            'title' => 'Draf Edukasi Kesehatan Mental Psikolog',
            'slug' => 'draf-edukasi-kesehatan-mental-psikolog',
            'excerpt' => 'Ringkasan singkat artikel draf.',
            'content' => str_repeat('Konten edukasi kesehatan mental untuk pasien dan masyarakat umum. ', 4),
            'category' => 'Kesehatan Mental',
            'status' => 'draft',
        ]);

        Sanctum::actingAs($this->psikologUser);
        $this->postJson("/api/psikolog/bookings/{$bookingApi->id}/confirm")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.consultation.status', 'ongoing');

        $this->getJson("/api/psikolog/consultations/{$consultation->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');

        $this->getJson('/api/psikolog/articles')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['status' => 'draft']);
    }

    public function test_forum_anonymity_and_closed_topic_guard(): void
    {
        $anonTopic = ForumTopic::create([
            'user_id' => $this->patient->id,
            'title' => 'Curhat anonim di forum',
            'slug' => 'curhat-anonim-di-forum',
            'category' => 'Curhat',
            'description' => 'Ingin berbagi cerita tanpa menampilkan identitas asli saya.',
            'is_anonymous' => true,
            'is_closed' => true,
            'sentiment_label' => 'Umum/Stabil',
        ]);

        $this->actingAs($this->otherPatient)
            ->get(route('forum.topic', $anonTopic))
            ->assertStatus(200)
            ->assertSee('Anonim')
            ->assertDontSee('Dika Pasien')
            ->assertDontSee('Kategori Prioritas');

        $this->actingAs($this->otherPatient)
            ->post(route('forum.store-post', $anonTopic), [
                'content' => 'Mencoba membalas topik yang sudah ditutup.',
            ])
            ->assertSessionHas('error');
    }

    public function test_schedule_adjacent_slots_allowed_and_overlap_blocked_on_update(): void
    {
        $date = now()->addDays(5)->toDateString();

        $this->actingAs($this->psikologUser)
            ->post(route('psikolog.schedule.store'), [
                'date' => $date,
                'start_time' => '09:00',
                'end_time' => '10:00',
                'consultation_type' => 'chat',
            ])
            ->assertRedirect(route('psikolog.schedule.index'));

        // Slot berurutan 10:00 - 11:00 diperbolehkan
        $this->actingAs($this->psikologUser)
            ->post(route('psikolog.schedule.store'), [
                'date' => $date,
                'start_time' => '10:00',
                'end_time' => '11:00',
                'consultation_type' => 'online',
            ])
            ->assertRedirect(route('psikolog.schedule.index'));

        $this->assertSame(2, Schedule::where('psikolog_id', $this->psikolog->id)->whereDate('date', $date)->count());

        // Slot beririsan (09:30 - 10:30) pada store harus ditolak
        $this->actingAs($this->psikologUser)
            ->post(route('psikolog.schedule.store'), [
                'date' => $date,
                'start_time' => '09:30',
                'end_time' => '10:30',
                'consultation_type' => 'chat',
            ])
            ->assertSessionHas('error');

        $secondSlot = Schedule::where('psikolog_id', $this->psikolog->id)
            ->whereDate('date', $date)
            ->where('consultation_type', 'online')
            ->firstOrFail();

        // Update ke jam yang beririsan (09:30 - 10:30) harus ditolak
        $this->actingAs($this->psikologUser)
            ->put(route('psikolog.schedule.update', $secondSlot), [
                'date' => $date,
                'start_time' => '09:30',
                'end_time' => '10:30',
                'consultation_type' => 'online',
            ])
            ->assertSessionHas('error');
    }

    public function test_rescheduled_unpaid_booking_keeps_payment_button_in_user_list(): void
    {
        $slot = $this->createSchedule(4, '11:00', '12:00');
        $booking = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slot->id,
            'status' => 'rescheduled',
            'complaint' => 'Booking hasil reschedule yang belum dibayar.',
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 150000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->patient)
            ->get(route('user.booking.index'))
            ->assertStatus(200)
            ->assertSee(route('user.booking.payment', $booking), false);
    }

    public function test_api_change_password_and_forum_topic_update_delete(): void
    {
        Sanctum::actingAs($this->patient);

        // Wrong current password should return 422
        $badPwd = $this->putJson('/api/user/password', [
            'current_password' => 'wrong-pass',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);
        $badPwd->assertStatus(422);

        // Valid change password returns 200
        $okPwd = $this->putJson('/api/user/password', [
            'current_password' => 'password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);
        $okPwd->assertStatus(200)
            ->assertJsonPath('success', true);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewPassword123!', $this->patient->fresh()->password));

        // Create -> Update -> Delete forum topic via API
        $create = $this->postJson('/api/forum/topics', [
            'title' => 'Sulit tidur sebelum ujian akhir',
            'category' => 'Kecemasan',
            'description' => 'Saya merasa gugup dan jantung berdebar hampir setiap malam minggu ini.',
            'is_anonymous' => false,
        ]);
        $create->assertStatus(201);
        $topicId = $create->json('data.id');

        $upd = $this->putJson("/api/forum/topics/{$topicId}", [
            'title' => 'Kesulitan tidur berkepanjangan sebelum ujian',
            'category' => 'Kecemasan',
            'description' => 'Rasa panik dan overthinking masih muncul walau sudah mencoba latihan napas.',
        ]);
        $upd->assertStatus(200)
            ->assertJsonPath('data.title', 'Kesulitan tidur berkepanjangan sebelum ujian');

        // Other non-owner user cannot delete
        Sanctum::actingAs($this->psikologUser);
        $forbidden = $this->deleteJson("/api/forum/topics/{$topicId}");
        $forbidden->assertStatus(403);

        // Owner can delete
        Sanctum::actingAs($this->patient);
        $del = $this->deleteJson("/api/forum/topics/{$topicId}");
        $del->assertStatus(200)
            ->assertJsonPath('success', true);
        $this->assertDatabaseMissing('forum_topics', ['id' => $topicId]);
    }

    public function test_api_booking_and_consultation_chat_use_ongoing_status_cleanly(): void
    {
        $slot = $this->createSchedule(4, '13:00', '14:00');
        $booking = Booking::create([
            'user_id' => $this->patient->id,
            'schedule_id' => $slot->id,
            'status' => 'confirmed',
            'complaint' => 'Butuh ruang konsultasi chat real-time yang stabil.',
            'sentiment_label' => 'Kecemasan',
            'priority_score' => 0.78,
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 150000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        Sanctum::actingAs($this->patient);

        // Auto-create consultation via /api/user/bookings/{id}/chat must use valid enum 'ongoing'
        $initChat = $this->getJson("/api/user/bookings/{$booking->id}/chat");
        $initChat->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.consultation.status', 'ongoing');

        $consultationId = (int) $initChat->json('data.consultation.id');

        // Sending message via /api/user/consultations/{id}/messages must work on 'ongoing' status
        $sendMsg = $this->postJson("/api/user/consultations/{$consultationId}/messages", [
            'message' => 'Halo Dok, saya siap memulai sesi konsultasi hari ini.',
        ]);
        $sendMsg->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.message.message', 'Halo Dok, saya siap memulai sesi konsultasi hari ini.');

        // Psikolog can also read & reply on the same 'ongoing' consultation
        Sanctum::actingAs($this->psikologUser);
        $psiSend = $this->postJson("/api/psikolog/consultations/{$consultationId}/messages", [
            'message' => 'Selamat datang, silakan ceritakan keluhan yang Anda rasakan.',
        ]);
        $psiSend->assertStatus(201)
            ->assertJsonPath('success', true);
    }
}
