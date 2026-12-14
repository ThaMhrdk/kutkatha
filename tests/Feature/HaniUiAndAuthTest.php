<?php

namespace Tests\Feature;

use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HaniUiAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_hani_authenticated_pages_render_cleanly_without_triase_or_nb_labels(): void
    {
        $this->seed();

        foreach (['/', '/about', '/contact', '/login', '/register', '/register/user', '/articles'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertDontSee('Triase');
            $res->assertDontSee('Naive Bayes');
        }

        // Guest accessing /dashboard redirects to /login
        $this->get('/dashboard')->assertRedirect(route('login'));

        // Login as Hani Nadia Hendra (nadia@kutkatha.com)
        $hani = User::where('email', 'nadia@kutkatha.com')->firstOrFail();

        $loginRes = $this->post('/login', [
            'email' => 'nadia@kutkatha.com',
            'password' => 'password',
        ]);
        $loginRes->assertRedirect(route('user.dashboard'));

        $userPages = [
            '/user/dashboard',
            '/user/psikolog',
            '/user/psikolog/recommendations?pref_specialization=Psikologi+Klinis&pref_consultation_type=online&k=3',
            '/user/booking',
            '/settings',
            '/articles',
            '/forum',
        ];
        foreach ($userPages as $uri) {
            $res = $this->actingAs($hani)->get($uri);
            $res->assertOk();
            $res->assertDontSee('Triase');
            $res->assertDontSee('Naive Bayes');
        }

        // Psikolog detail page
        $psikolog = Psikolog::where('verification_status', 'verified')->firstOrFail();
        $this->actingAs($hani)
            ->get(route('user.psikolog.show', $psikolog))
            ->assertOk()
            ->assertDontSee('Triase');

        // Admin dashboard & forum management
        $admin = User::where('email', 'admin@kutkatha.com')->firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/forum')->assertOk();
    }
}
