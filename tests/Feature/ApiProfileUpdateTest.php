<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ForumPost;
use App\Models\ForumTopic;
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

    public function test_api_user_endpoint_and_role_middleware_json_responses(): void
    {
        $user = User::create([
            'name' => 'Pasien API',
            'email' => 'pasien.api@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'pasien.api@kutkatha.test');

        $this->getJson('/api/psikolog/bookings')
            ->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthorized access.');
    }

    public function test_api_profile_stores_in_profile_photos_and_appends_photo_url_and_serves_via_fallback_route(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Anantha Mahardika',
            'email' => 'dika.fallback@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $res = $this->post('/api/user/profile', [
            'name' => 'Anantha Mahardika',
            'email' => 'dika.fallback@kutkatha.test',
            'photo' => $file,
        ], ['Accept' => 'application/json']);

        $res->assertStatus(200)
            ->assertJsonPath('success', true);

        $storedPhoto = $res->json('data.photo');
        $photoUrl = $res->json('data.photo_url');

        $this->assertStringStartsWith('profile-photos/', $storedPhoto);
        $this->assertStringEndsWith('/storage/' . $storedPhoto, $photoUrl);
        Storage::disk('public')->assertExists($storedPhoto);

        $this->get('/storage/' . $storedPhoto)->assertStatus(200);
        $this->get('/storage/.gitignore')->assertStatus(404);
        $this->get('/storage/../.env')->assertStatus(404);
        $this->get('/storage/profile-photos/x.php')->assertStatus(404);
    }

    public function test_web_settings_photo_replaces_old_photo_and_stores_in_profile_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profiles/old.jpg', 'old-bytes');

        $user = User::create([
            'name' => 'Hani Web',
            'email' => 'hani.webphoto@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
            'photo' => 'profiles/old.jpg',
        ]);

        $newFile = UploadedFile::fake()->image('pic.png', 200, 200);

        $res = $this->actingAs($user)->put('/settings/photo', [
            'photo' => $newFile,
        ]);

        $res->assertRedirect();
        $fresh = $user->fresh();
        $this->assertNotNull($fresh->photo);
        $this->assertStringStartsWith('profile-photos/', $fresh->photo);
        Storage::disk('public')->assertMissing('profiles/old.jpg');
        Storage::disk('public')->assertExists($fresh->photo);
    }

    public function test_article_show_renders_markdown_bold_safely_and_appends_image_url(): void
    {
        $author = User::create([
            'name' => 'Dr. Penulis',
            'email' => 'penulis.md@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
        ]);

        $article = Article::create([
            'author_id' => $author->id,
            'title' => 'Panduan Markdown Artikel',
            'slug' => 'panduan-markdown-artikel',
            'excerpt' => 'Ringkasan artikel.',
            'content' => "1. **Tes Bold**\n<script>alert(1)</script>",
            'featured_image' => 'images/articles/depresi-dukungan-klinis.svg',
            'category' => 'Depresi',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $serialized = $article->toArray();
        $this->assertArrayHasKey('image_url', $serialized);
        $this->assertStringEndsWith('/images/articles/depresi-dukungan-klinis.svg', $serialized['image_url']);

        $res = $this->get('/articles/' . $article->slug);
        $res->assertStatus(200);
        $res->assertSee('<strong>Tes Bold</strong>', false);
        $res->assertDontSee('**Tes Bold**', false);
        $res->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $res->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_forum_masks_anonymous_topic_and_post_authors(): void
    {
        $author = User::create([
            'name' => 'Nama Rahasia Penulis',
            'email' => 'rahasia.forum@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
            'photo' => 'profile-photos/secret.jpg',
        ]);

        $viewer = User::create([
            'name' => 'Viewer Forum',
            'email' => 'viewer.forum@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $topic = ForumTopic::create([
            'user_id' => $author->id,
            'title' => 'Curhat Anonim Pengujian',
            'slug' => 'curhat-anonim-pengujian',
            'category' => 'Kecemasan',
            'description' => 'Isi curhat rahasia.',
            'is_anonymous' => true,
        ]);

        ForumPost::create([
            'topic_id' => $topic->id,
            'user_id' => $author->id,
            'content' => 'Balasan anonim terenkapsulasi.',
            'is_anonymous' => true,
        ]);

        $indexRes = $this->actingAs($viewer)->get('/forum');
        $indexRes->assertStatus(200)
            ->assertSee('Curhat Anonim Pengujian')
            ->assertDontSee('profile-photos/secret.jpg', false)
            ->assertDontSee('Nama Rahasia Penulis');

        $topicRes = $this->actingAs($viewer)->get('/forum/topic/' . $topic->id);
        $topicRes->assertStatus(200)
            ->assertSee('Balasan anonim terenkapsulasi.')
            ->assertDontSee('profile-photos/secret.jpg', false)
            ->assertDontSee('Nama Rahasia Penulis');
    }

    public function test_api_forum_masks_anonymous_author_and_hides_pii_from_other_users(): void
    {
        $owner = User::create([
            'name' => 'Pemilik Rahasia Forum',
            'email' => 'pemilik.rahasia@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
            'phone' => '081299998888',
            'photo' => 'profile-photos/owner-secret.jpg',
        ]);

        $other = User::create([
            'name' => 'Pengguna Lain Forum',
            'email' => 'pengguna.lain@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $anonTopic = ForumTopic::create([
            'user_id' => $owner->id,
            'title' => 'Topik Anonim API Terproteksi',
            'slug' => 'topik-anonim-api-terproteksi',
            'category' => 'Kecemasan',
            'description' => 'Deskripsi diskusi anonim minimal dua puluh karakter.',
            'is_anonymous' => true,
        ]);

        ForumPost::create([
            'topic_id' => $anonTopic->id,
            'user_id' => $owner->id,
            'content' => 'Tanggapan anonim pada API forum.',
            'is_anonymous' => true,
        ]);

        ForumTopic::create([
            'user_id' => $owner->id,
            'title' => 'Topik Terbuka Tanpa PII',
            'slug' => 'topik-terbuka-tanpa-pii',
            'category' => 'Hubungan',
            'description' => 'Topik publik biasa dengan nama tanpa membocorkan email.',
            'is_anonymous' => false,
        ]);

        Sanctum::actingAs($other);

        $listRes = $this->getJson('/api/forum/topics');
        $listRes->assertStatus(200)
            ->assertDontSee('pemilik.rahasia@kutkatha.test')
            ->assertDontSee('081299998888')
            ->assertDontSee('profile-photos/owner-secret.jpg');

        $detailRes = $this->getJson('/api/forum/topics/' . $anonTopic->id);
        $detailRes->assertStatus(200)
            ->assertJsonPath('data.user_id', null)
            ->assertJsonPath('data.user.name', 'Anonim')
            ->assertJsonPath('data.user.photo', null)
            ->assertJsonPath('data.posts.0.user_id', null)
            ->assertJsonPath('data.posts.0.user.name', 'Anonim')
            ->assertJsonPath('data.posts.0.user.photo', null)
            ->assertDontSee('Pemilik Rahasia Forum')
            ->assertDontSee('pemilik.rahasia@kutkatha.test')
            ->assertDontSee('081299998888');

        // Pemilik asli tetap melihat user_id miliknya sendiri agar kontrol edit/hapus mobile tetap aktif
        Sanctum::actingAs($owner);
        $this->getJson('/api/forum/topics/' . $anonTopic->id)
            ->assertStatus(200)
            ->assertJsonPath('data.user_id', $owner->id)
            ->assertJsonPath('data.user.name', 'Anonim');
    }

    public function test_storage_fallback_sets_security_headers_and_serves_pdf(): void
    {
        Storage::fake('public');

        $jpgFile = UploadedFile::fake()->image('photo.jpg', 80, 80);
        $jpgPath = Storage::disk('public')->putFileAs('profile-photos', $jpgFile, 'photo-header-test.jpg');
        $svgPath = 'articles/safe-vector.svg';
        Storage::disk('public')->put($svgPath, '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
        $pdfPath = 'articles/panduan-relaksasi.pdf';
        Storage::disk('public')->put($pdfPath, "%PDF-1.4\n%%EOF\n");

        $jpgRes = $this->get('/storage/' . $jpgPath);
        $jpgRes->assertStatus(200);
        $this->assertSame('nosniff', $jpgRes->headers->get('X-Content-Type-Options'));

        $svgRes = $this->get('/storage/' . $svgPath);
        $svgRes->assertStatus(200);
        $this->assertSame('nosniff', $svgRes->headers->get('X-Content-Type-Options'));
        $this->assertStringContainsString('sandbox', (string) $svgRes->headers->get('Content-Security-Policy'));

        $pdfRes = $this->get('/storage/' . $pdfPath);
        $pdfRes->assertStatus(200);
        $this->assertSame('application/pdf', $pdfRes->headers->get('Content-Type'));
    }
}
