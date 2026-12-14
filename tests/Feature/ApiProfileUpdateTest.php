<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_profile_post_uploads_photo_and_preserves_user_fields(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Anantha Mahardika',
            'email' => 'dika.profile@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone' => '081254200001',
            'address' => 'Tenggarong, Kutai Kartanegara',
        ]);

        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $res = $this->post('/api/user/profile', [
            'name' => 'Anantha Mahardika Ridwan',
            'email' => 'dika.profile@kutkatha.test',
            'phone' => '081254200099',
            'address' => 'Timbau, Tenggarong',
            'photo' => $file,
        ], ['Accept' => 'application/json']);

        $res->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Anantha Mahardika Ridwan')
            ->assertJsonPath('data.email', 'dika.profile@kutkatha.test');

        $storedPhoto = $res->json('data.photo');
        $this->assertNotEmpty($storedPhoto);
        Storage::disk('public')->assertExists($storedPhoto);

        $fresh = $user->fresh();
        $this->assertSame('Anantha Mahardika Ridwan', $fresh->name);
        $this->assertSame($storedPhoto, $fresh->photo);
    }

    public function test_api_profile_invalid_photo_returns_422_without_wiping_user_data(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Anantha Mahardika',
            'email' => 'dika.fail@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone' => '081254200001',
            'address' => 'Tenggarong',
        ]);

        Sanctum::actingAs($user);

        $badFile = UploadedFile::fake()->create('document.pdf', 120, 'application/pdf');

        $res = $this->post('/api/user/profile', [
            'name' => 'Anantha Mahardika',
            'email' => 'dika.fail@kutkatha.test',
            'photo' => $badFile,
        ], ['Accept' => 'application/json']);

        $res->assertStatus(422)
            ->assertJsonPath('success', false);

        $fresh = $user->fresh();
        $this->assertSame('Anantha Mahardika', $fresh->name);
        $this->assertSame('dika.fail@kutkatha.test', $fresh->email);
        $this->assertNull($fresh->photo);
    }
}
