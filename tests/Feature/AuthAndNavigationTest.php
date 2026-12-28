<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_and_role_based_redirects_work_without_404(): void
    {
        $this->get(route('login'))->assertStatus(200);

        $roles = [
            'user' => 'user.dashboard',
            'psikolog' => 'psikolog.dashboard',
            'admin' => 'admin.dashboard',
            'pemerintah' => 'pemerintah.dashboard',
        ];

        foreach ($roles as $role => $expectedRoute) {
            $user = User::create([
                'name' => ucfirst($role) . ' Test',
                'email' => "{$role}.auth@kutkatha.test",
                'password' => bcrypt('password'),
                'role' => $role,
            ]);

            if ($role === 'psikolog') {
                Psikolog::create([
                    'user_id' => $user->id,
                    'str_number' => 'STR-AUTH-001',
                    'specialization' => 'Psikologi Klinis',
                    'experience_years' => 4,
                    'consultation_fee' => 150000,
                    'verification_status' => 'verified',
                    'verified_at' => now(),
                ]);
            }

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            $response->assertRedirect(route($expectedRoute));
            $this->actingAs($user)->get(route($expectedRoute))->assertStatus(200);

            // Opening /login or /dashboard while already authenticated must redirect cleanly
            $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
            $this->actingAs($user)->get('/dashboard')->assertRedirect(route($expectedRoute));

            auth()->logout();
        }
    }

    public function test_guest_dashboard_and_home_redirects_never_return_404(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/home')->assertRedirect('/');
    }

    public function test_failed_psikolog_registration_does_not_create_orphan_user(): void
    {
        $response = $this->from(route('register', 'psikolog'))->post(route('register.store'), [
            'name' => 'Calon Psikolog',
            'email' => 'calon.psikolog@kutkatha.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'psikolog',
            // str_number, specialization, etc. intentionally omitted
        ]);

        $response->assertRedirect(route('register', 'psikolog'));
        $response->assertSessionHasErrors('str_number');
        $this->assertSame(0, User::where('email', 'calon.psikolog@kutkatha.test')->count());
    }

    public function test_public_home_and_articles_avoid_broken_assets_and_pro_icons(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertDontSee('default-article.jpg');
        $home->assertDontSee('fa-sparkles');
        $home->assertSee(route('mobile.download'), false);
        $home->assertSee('Unduh Aplikasi Android (APK)');
        $home->assertSee('id="mobileInstallModal"', false);
        $home->assertSee('.footer h5', false);
        $home->assertDontSee('Triase');
        $home->assertDontSee('Naive Bayes');

        $articles = $this->get(route('articles.index'));
        $articles->assertStatus(200);
        $articles->assertDontSee('default-article.jpg');
        $articles->assertDontSee('fa-sparkles');
    }

    public function test_mobile_app_download_route_handles_missing_and_present_apk(): void
    {
        $apkFilename = (string) config('services.mobile_app.apk_filename', 'Kutkatha-Mobile-v1.0.0.apk');
        $apkPath = public_path('downloads/' . $apkFilename);

        if (is_file($apkPath)) {
            $response = $this->get(route('mobile.download'));
            $response->assertStatus(200);
            $response->assertDownload($apkFilename);
        } else {
            config(['services.mobile_app.download_url' => '']);
            $response = $this->get(route('mobile.download'));
            $response->assertRedirect(route('home'));
            $response->assertSessionHas('info');
        }
    }

    public function test_user_booking_index_displays_consultation_type_badge_correctly(): void
    {
        $psikologUser = User::create([
            'name' => 'Dr. Psikolog',
            'email' => 'psi.booking@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
        ]);

        $psikolog = Psikolog::create([
            'user_id' => $psikologUser->id,
            'str_number' => 'STR-BOOK-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 6,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
        ]);

        $schedule = Schedule::create([
            'psikolog_id' => $psikolog->id,
            'date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'consultation_type' => 'online',
            'is_available' => false,
        ]);

        $patient = User::create([
            'name' => 'Pasien Booking',
            'email' => 'pasien.booking@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Booking::create([
            'user_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
            'complaint' => 'Mengalami gangguan tidur dan cemas berat sebelum ujian akhir.',
        ]);

        $response = $this->actingAs($patient)->get(route('user.booking.index'));
        $response->assertStatus(200);
        $response->assertSee('>Online<', false);
    }

    public function test_contact_form_validates_and_flashes_success(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.send'), [
                'name' => 'Warga Kukar',
                'email' => 'warga@kutkatha.test',
                'subject' => 'Pertanyaan Layanan',
                'message' => 'Apakah tersedia layanan konseling tatap muka di Tenggarong?',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');
    }
}
