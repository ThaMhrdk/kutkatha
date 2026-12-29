<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\KnnPsikologDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModulAkunPencarianKnnTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_knn_recommendations_displays_top_k_ranked_cards(): void
    {
        $this->seed(KnnPsikologDemoSeeder::class);

        $user = User::where('email', 'dika@kutkatha.com')->firstOrFail();

        $response = $this->actingAs($user)->get(route('user.psikolog.recommendations', [
            'pref_specialization' => 'Psikologi Klinis',
            'pref_consultation_type' => 'online',
            'k' => 3,
        ]));

        $response->assertOk();
        $response->assertSee('Rekomendasi Psikolog Untuk Anda');
        $response->assertSee('Hasil Top-3 Psikolog Terdekat');
        $response->assertSee('Sangat Cocok');
        $response->assertSee('100%');
        $response->assertSee('Jarak D = 0.00');
        $response->assertSee('Muhammad Anantha Mahardika, M.Psi');
        $response->assertSee('Dr. Sari Wijaya, M.Psi');

        $queryAliasResponse = $this->actingAs($user)->get('/user/psikolog?recommend=1&pref_specialization=Psikologi+Klinis&pref_consultation_type=online&k=2');
        $queryAliasResponse->assertOk();
        $queryAliasResponse->assertSee('Hasil Top-2 Psikolog Terdekat');
    }

    public function test_api_psikologs_remains_flutter_compatible_and_recommended_endpoint_works(): void
    {
        $this->seed(KnnPsikologDemoSeeder::class);

        // Endpoint lama untuk Flutter kutkatha_mobile harus mempertahankan struktur paginasi & field inti
        $listResponse = $this->getJson('/api/psikologs');
        $listResponse->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'str_number',
                        'specialization',
                        'experience_years',
                        'consultation_fee',
                        'verification_status',
                        'average_rating',
                        'user' => ['id', 'name', 'role', 'photo', 'photo_url'],
                    ],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
                'links' => ['first', 'last', 'prev', 'next'],
            ])
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonMissingPath('data.0.user.email')
            ->assertJsonMissingPath('data.0.user.phone');

        // Endpoint baru KNN /api/psikologs/recommended
        $knnResponse = $this->getJson('/api/psikologs/recommended?specialization=Psikologi+Klinis&consultation_type=online&k=3');
        $knnResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.k', 3)
            ->assertJsonPath('data.total_candidates', 5)
            ->assertJsonPath('data.recommendations.0.rank', 1)
            ->assertJsonPath('data.recommendations.0.distance', 0)
            ->assertJsonPath('data.recommendations.0.similarity_score', 100)
            ->assertJsonPath('data.recommendations.0.psikolog.user.name', 'Muhammad Anantha Mahardika, M.Psi')
            ->assertJsonPath('data.recommendations.1.distance', 0.35)
            ->assertJsonPath('data.recommendations.1.psikolog.user.name', 'Dr. Sari Wijaya, M.Psi')
            ->assertJsonMissingPath('data.recommendations.0.psikolog.user.email');
    }

    public function test_unverified_psychologist_returns_404_on_web_and_api_endpoints(): void
    {
        $patient = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $pendingUser = User::factory()->create(['role' => 'psikolog', 'is_active' => true]);
        $pendingPsikolog = Psikolog::create([
            'user_id' => $pendingUser->id,
            'str_number' => 'STR-PENDING-404',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 3,
            'consultation_fee' => 110000,
            'verification_status' => 'pending',
        ]);

        $this->actingAs($patient)
            ->get(route('user.psikolog.show', $pendingPsikolog))
            ->assertNotFound();

        $this->actingAs($patient)
            ->getJson(route('user.psikolog.schedules', $pendingPsikolog))
            ->assertNotFound();

        $this->getJson('/api/psikologs/' . $pendingPsikolog->id)
            ->assertNotFound();

        $this->getJson('/api/psikologs/' . $pendingPsikolog->id . '/schedules')
            ->assertNotFound();
    }

    public function test_rescheduled_booking_slot_is_excluded_from_web_and_api_available_schedules(): void
    {
        $patient = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $otherUser = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $psikologUser = User::factory()->create(['role' => 'psikolog', 'is_active' => true]);
        $psikolog = Psikolog::create([
            'user_id' => $psikologUser->id,
            'str_number' => 'STR-RESCHED-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 6,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        $rescheduledSlot = Schedule::create([
            'psikolog_id' => $psikolog->id,
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'consultation_type' => 'online',
            'is_available' => true,
        ]);

        $openSlot = Schedule::create([
            'psikolog_id' => $psikolog->id,
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '13:00:00',
            'end_time' => '14:00:00',
            'consultation_type' => 'online',
            'is_available' => true,
        ]);

        Booking::create([
            'user_id' => $otherUser->id,
            'schedule_id' => $rescheduledSlot->id,
            'booking_code' => 'KT-RESCHED-01',
            'status' => 'rescheduled',
            'complaint' => 'Butuh jadwal baru',
        ]);

        // Web JSON schedules endpoint hanya mengembalikan slot yang benar-benar bebas
        $webSchedules = $this->actingAs($patient)
            ->getJson(route('user.psikolog.schedules', $psikolog));
        $webSchedules->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $openSlot->id])
            ->assertJsonMissing(['id' => $rescheduledSlot->id]);

        // Web detail psikolog menampilkan label "Terisi" untuk slot rescheduled
        $showResponse = $this->actingAs($patient)
            ->get(route('user.psikolog.show', $psikolog));
        $showResponse->assertOk()
            ->assertSee('Terisi');

        // API public schedules endpoint hanya mengembalikan slot bebas
        $apiSchedules = $this->getJson('/api/psikologs/' . $psikolog->id . '/schedules');
        $apiSchedules->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $openSlot->id);
    }

    public function test_failed_psikolog_registration_does_not_create_orphan_user_record(): void
    {
        $existingUser = User::factory()->create(['role' => 'psikolog']);
        Psikolog::create([
            'user_id' => $existingUser->id,
            'str_number' => 'STR-DUP-999',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 4,
            'consultation_fee' => 100000,
            'verification_status' => 'verified',
        ]);

        // Gagal karena STR duplikat
        $response = $this->from('/register/psikolog')->post('/register', [
            'name' => 'Calon Psikolog Gagal',
            'email' => 'calon.gagal@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '081234567899',
            'role' => 'psikolog',
            'str_number' => 'STR-DUP-999',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 3,
            'consultation_fee' => 120000,
        ]);

        $response->assertRedirect('/register/psikolog');
        $response->assertSessionHasErrors('str_number');
        $this->assertDatabaseMissing('users', ['email' => 'calon.gagal@test.com']);

        // Registrasi valid berhasil secara atomik
        $successResponse = $this->post('/register', [
            'name' => 'Calon Psikolog Sukses',
            'email' => 'calon.sukses@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '081234567800',
            'role' => 'psikolog',
            'str_number' => 'STR-NEW-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 3,
            'consultation_fee' => 120000,
        ]);

        $successResponse->assertRedirect(route('psikolog.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'calon.sukses@test.com',
            'role' => 'psikolog',
        ]);
        $this->assertDatabaseHas('psikologs', [
            'str_number' => 'STR-NEW-001',
            'verification_status' => 'pending',
        ]);
    }

    public function test_inactive_user_cannot_login_via_web(): void
    {
        $inactive = User::create([
            'name' => 'User Nonaktif',
            'email' => 'nonaktif@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $inactive->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_knn_psikolog_demo_seeder_is_idempotent(): void
    {
        $this->seed(KnnPsikologDemoSeeder::class);
        $this->seed(KnnPsikologDemoSeeder::class);

        $this->assertSame(
            5,
            Psikolog::where('verification_status', 'verified')->count()
        );
        $this->assertDatabaseHas('users', [
            'email' => 'dika@kutkatha.com',
            'role' => 'user',
        ]);
    }
}
