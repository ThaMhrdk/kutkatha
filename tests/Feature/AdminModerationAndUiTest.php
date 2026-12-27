<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumTopic;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminModerationAndUiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $patient;
    private User $psikologUser;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.ml.enabled' => false]);

        $this->admin = User::create([
            'name' => 'Admin Kutkatha',
            'email' => 'admin.mod@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->patient = User::create([
            'name' => 'Pasien Forum',
            'email' => 'pasien.mod@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->psikologUser = User::create([
            'name' => 'Anantha Psikolog, M.Psi',
            'email' => 'psi.mod@kutkatha.test',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
            'is_active' => true,
        ]);

        Psikolog::create([
            'user_id' => $this->psikologUser->id,
            'str_number' => 'STR-MOD-001',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 6,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);
    }

    private function createArticle(string $status = 'published', string $title = 'Mengelola Stres Kerja Sehari-Hari'): Article
    {
        return Article::create([
            'author_id' => $this->psikologUser->id,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(4),
            'excerpt' => 'Ringkasan panduan praktis mengelola tekanan pekerjaan.',
            'content' => str_repeat('Konten edukasi manajemen stres dan kesehatan mental. ', 4),
            'category' => 'Kecemasan',
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
            'views_count' => 12,
        ]);
    }

    public function test_admin_can_moderate_status_preview_and_delete_articles(): void
    {
        $article = $this->createArticle('published', 'Artikel Uji Moderasi Admin');
        $draft = $this->createArticle('draft', 'Artikel Draft Uji Admin');

        // Policy check: admin can delete any article, normal user cannot
        $this->assertTrue($this->admin->can('delete', $article));
        $this->assertTrue($this->psikologUser->can('delete', $article));
        $this->assertFalse($this->patient->can('delete', $article));

        // Admin index renders cleanly
        $this->actingAs($this->admin)
            ->get(route('admin.article.index'))
            ->assertStatus(200)
            ->assertSee($article->title);

        // Guest cannot view draft, Admin can preview draft
        auth()->logout();
        $this->get(route('articles.show', $draft->slug))->assertStatus(404);
        $this->actingAs($this->admin)
            ->get(route('articles.show', $draft->slug))
            ->assertStatus(200)
            ->assertSee('Moderasi Admin');

        // Admin can unpublish (draft) and publish article
        $this->actingAs($this->admin)
            ->patch(route('admin.article.update-status', $article), ['status' => 'draft'])
            ->assertRedirect();
        $this->assertSame('draft', $article->fresh()->status);

        $this->actingAs($this->admin)
            ->patch(route('admin.article.update-status', $draft), ['status' => 'published'])
            ->assertRedirect();
        $this->assertSame('published', $draft->fresh()->status);
        $this->assertNotNull($draft->fresh()->published_at);

        // Admin can delete article
        $this->actingAs($this->admin)
            ->delete(route('admin.article.destroy', $article))
            ->assertRedirect(route('admin.article.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);

        // Non-admin blocked from admin.article routes
        $this->actingAs($this->patient)
            ->delete(route('admin.article.destroy', $draft))
            ->assertStatus(403);
    }

    public function test_admin_forum_moderation_controls_and_missing_views_work(): void
    {
        $topic = ForumTopic::create([
            'user_id' => $this->patient->id,
            'title' => 'Diskusi Moderasi Forum Admin',
            'slug' => 'diskusi-moderasi-forum-admin',
            'category' => 'Kecemasan',
            'description' => 'Mencari saran mengelola cemas saat presentasi kerja.',
            'sentiment_label' => 'Umum/Stabil',
            'is_pinned' => false,
            'is_closed' => false,
        ]);

        $post = ForumPost::create([
            'topic_id' => $topic->id,
            'user_id' => $this->psikologUser->id,
            'content' => 'Coba latihan pernapasan 4-7-8 sebelum berbicara di depan umum.',
        ]);

        // Previously missing Admin views now return HTTP 200
        $this->actingAs($this->admin)->get(route('admin.forum.posts'))->assertStatus(200)->assertSee('latihan pernapasan');
        $this->actingAs($this->admin)->get(route('admin.forum.create-topic'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.report.create'))->assertStatus(200);

        // Admin can toggle pin & close
        $this->actingAs($this->admin)->post(route('admin.forum.toggle-pin', $topic))->assertRedirect();
        $this->assertTrue($topic->fresh()->is_pinned);

        $this->actingAs($this->admin)->post(route('admin.forum.toggle-close', $topic))->assertRedirect();
        $this->assertTrue($topic->fresh()->is_closed);

        // Closed topic blocks both new posts and new comments
        $this->actingAs($this->patient)
            ->post(route('forum.store-post', $topic), ['content' => 'Balasan saat topik ditutup'])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('forum_posts', 1);

        $this->actingAs($this->patient)
            ->post(route('forum.store-comment', $post), ['content' => 'Komentar saat topik ditutup'])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('forum_comments', 0);

        // Admin deleting topic while previous URL was /forum/topic/{id} redirects to admin.forum.index cleanly
        $this->actingAs($this->admin)
            ->from(route('forum.topic', $topic))
            ->delete(route('admin.forum.delete-topic', $topic))
            ->assertRedirect(route('admin.forum.index'));
        $this->assertDatabaseMissing('forum_topics', ['id' => $topic->id]);
    }

    public function test_admin_user_management_and_inactive_login_block(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee($this->patient->email);

        // Admin cannot deactivate self
        $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-active', $this->admin))
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);

        // Admin deactivates patient
        $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-active', $this->patient))
            ->assertSessionHas('success');
        $this->assertFalse($this->patient->fresh()->is_active);

        // Deactivated user cannot login
        auth()->logout();
        $this->from(route('login'))
            ->post('/login', [
                'email' => $this->patient->email,
                'password' => 'password',
            ])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin reactivates patient
        $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-active', $this->patient))
            ->assertSessionHas('success');
        $this->assertTrue($this->patient->fresh()->is_active);
    }

    public function test_authenticated_forum_and_articles_keep_collapsible_sidebar_while_guests_stay_public(): void
    {
        $article = $this->createArticle('published', 'Artikel Uji Sidebar');
        $topic = ForumTopic::create([
            'user_id' => $this->patient->id,
            'title' => 'Topik Uji Sidebar dan Dashboard',
            'slug' => 'topik-uji-sidebar-dashboard',
            'category' => 'Curhat',
            'description' => 'Merasa sangat tertekan dan putus asa menghadapi akhir semester.',
            'sentiment_label' => 'Depresi/Mendesak',
        ]);

        // Guest on /articles uses public navbar layout without dashboard sidebar
        $guestArticles = $this->get(route('articles.index'));
        $guestArticles->assertStatus(200);
        $guestArticles->assertDontSee('<aside class="sidebar">', false);

        // Authenticated user on /articles and /forum keeps role sidebar + collapsible #sidebarToggle
        foreach ([$this->patient, $this->admin] as $actor) {
            $resArticles = $this->actingAs($actor)->get(route('articles.index'));
            $resArticles->assertStatus(200);
            $resArticles->assertSee('<aside class="sidebar">', false);
            $resArticles->assertSee('id="sidebarToggle"', false);
            $resArticles->assertDontSee('fa-wand-magic-sparkles');

            $resForum = $this->actingAs($actor)->get(route('forum.index'));
            $resForum->assertStatus(200);
            $resForum->assertSee('<aside class="sidebar">', false);
            $resForum->assertSee('id="sidebarToggle"', false);
        }

        // User dashboard shows prominent recommendation heading without magic wand, shows Forum widget, hides triage label
        $userDash = $this->actingAs($this->patient)->get(route('user.dashboard'));
        $userDash->assertStatus(200);
        $userDash->assertSee('Rekomendasi Artikel Untuk Anda');
        $userDash->assertDontSee('fa-wand-magic-sparkles');
        $userDash->assertSee('Percakapan Forum Terbaru');
        $userDash->assertSee($topic->title);
        $userDash->assertDontSee('Depresi/Mendesak');
        $userDash->assertSee('stretched-link');

        // Public home for logged-in user renders 1-click return to dashboard, Pengaturan in dropdown, clickable cards, and no hardcoded placeholder color
        $homeAuth = $this->actingAs($this->patient)->get(route('home'));
        $homeAuth->assertStatus(200);
        $homeAuth->assertSee('Kembali ke Dashboard');
        $homeAuth->assertSee('Pengaturan');
        $homeAuth->assertSee('stretched-link');
        $homeAuth->assertDontSee('background-color: #EDF5F7;');
    }

    public function test_hd_hero_seeded_article_image_preservation_and_null_published_at_guard(): void
    {
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('hero-kutkatha-hd.png')
            ->assertDontSee('hero-mental-health.svg');

        $heroPath = public_path('images/hero-kutkatha-hd.png');
        $this->assertFileExists($heroPath);
        if (function_exists('imagecreatefrompng')) {
            $img = imagecreatefrompng($heroPath);
            $this->assertNotFalse($img);
            $rgba = imagecolorsforindex($img, imagecolorat($img, 0, 0));
            $this->assertSame(127, $rgba['alpha'], 'Hero PNG corner must be fully transparent');
            imagedestroy($img);
        }

        $seededStyleArticle = Article::create([
            'author_id' => $this->psikologUser->id,
            'title' => 'Artikel dengan Aset Lokal Publik',
            'slug' => 'artikel-aset-lokal-' . Str::random(5),
            'featured_image' => 'images/articles/bantuan-profesional-psikolog.svg',
            'excerpt' => 'Ringkasan singkat.',
            'content' => str_repeat('Konten edukasi kesehatan mental untuk menguji keamanan penghapusan gambar. ', 3),
            'category' => 'Kesehatan Mental',
            'status' => 'published',
            'published_at' => null,
            'views_count' => 15,
        ]);

        $this->assertStringEndsWith('/images/articles/bantuan-profesional-psikolog.svg', $seededStyleArticle->image_url);

        // User dashboard must not crash if published_at is null on a published article
        $this->actingAs($this->patient)
            ->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('Booking Mendatang')
            ->assertSee('Rekomendasi Artikel Untuk Anda');

        // Deleting an article referencing public/images/articles/... must NOT delete the shared asset file
        $this->actingAs($this->admin)
            ->delete(route('admin.article.destroy', $seededStyleArticle))
            ->assertRedirect(route('admin.article.index'));

        $this->assertFileExists(public_path('images/articles/bantuan-profesional-psikolog.svg'));
        $this->assertDatabaseMissing('articles', ['id' => $seededStyleArticle->id]);
    }
}
