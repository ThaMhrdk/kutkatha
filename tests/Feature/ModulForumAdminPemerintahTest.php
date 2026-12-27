<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ForumTopic;
use App\Models\ModerationLog;
use App\Models\Psikolog;
use App\Models\SensorLog;
use App\Models\User;
use Database\Seeders\TyasModulDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulForumAdminPemerintahTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_and_api_can_classify_forum_topic_with_naive_bayes(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $webRes = $this->actingAs($user)->postJson(route('forum.classify-topic'), [
            'title' => 'Cemas panik menghadapi minggu ini',
            'description' => 'Overthinking terus menerus jantung berdebar dan sulit tidur malam.',
        ]);

        $webRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.predicted_category', 'Kecemasan');

        $token = $user->createToken('test')->plainTextToken;
        $apiRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/forum/classify-topic', [
                'title' => 'Tips journaling dan meditasi pagi',
                'description' => 'Kebiasaan mindfulness pernapasan membuat pikiran jauh lebih tenang.',
            ]);

        $apiRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.predicted_category', 'Tips & Motivasi');
    }

    public function test_forum_create_page_shows_standardized_categories_and_naive_bayes_button(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $res = $this->actingAs($user)->get(route('forum.create'));
        $res->assertOk()
            ->assertSee('Deteksi Kategori Otomatis')
            ->assertDontSee('Naive Bayes')
            ->assertSee('Kecemasan')
            ->assertSee('Hubungan')
            ->assertSee('Karir')
            ->assertSee('Keluarga')
            ->assertSee('Tips & Motivasi', false);
    }

    public function test_admin_can_pin_close_reclassify_and_delete_forum_topics_with_audit_logs(): void
    {
        $this->seed(TyasModulDemoSeeder::class);
        $admin = User::where('email', 'admin.tyas@kutkatha.com')->firstOrFail();
        $topic = ForumTopic::where('slug', 'burnout-target-pekerjaan-kantor')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.forum.toggle-pin', $topic))
            ->assertRedirect();
        $this->assertTrue((bool) $topic->fresh()->is_pinned);

        $this->actingAs($admin)
            ->post(route('admin.forum.toggle-close', $topic))
            ->assertRedirect();
        $this->assertTrue((bool) $topic->fresh()->is_closed);

        $this->actingAs($admin)
            ->post(route('admin.forum.reclassify', $topic), [
                'category' => 'Kecemasan',
                'reason' => 'Peninjauan klinis admin',
            ])
            ->assertRedirect();
        $this->assertSame('Kecemasan', $topic->fresh()->category);

        $this->assertDatabaseHas('moderation_logs', [
            'admin_id' => $admin->id,
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => 'reclassify',
            'new_value' => 'Kecemasan',
        ]);

        // Auto reclassification without explicit category invokes ForumTopicClassifierService
        $this->actingAs($admin)
            ->post(route('admin.forum.reclassify', $topic))
            ->assertRedirect();
        $this->assertSame('Karir', $topic->fresh()->category);

        // Admin delete logs audit entry and removes topic
        $this->actingAs($admin)
            ->delete(route('admin.forum.delete-topic', $topic))
            ->assertRedirect();
        $this->assertDatabaseMissing('forum_topics', ['id' => $topic->id]);
        $this->assertDatabaseHas('moderation_logs', [
            'admin_id' => $admin->id,
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => 'delete_topic',
        ]);
    }

    public function test_admin_psikolog_verification_creates_moderation_audit_logs(): void
    {
        $this->seed(TyasModulDemoSeeder::class);
        $admin = User::where('email', 'admin.tyas@kutkatha.com')->firstOrFail();
        $psikolog = Psikolog::where('str_number', 'STR-KUKAR-PENDING-01')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.psikolog.verify', $psikolog))
            ->assertRedirect();

        $this->assertSame('verified', $psikolog->fresh()->verification_status);
        $this->assertDatabaseHas('moderation_logs', [
            'admin_id' => $admin->id,
            'target_type' => 'psikolog',
            'target_id' => $psikolog->id,
            'action' => 'verify_psikolog',
            'new_value' => 'verified',
        ]);
    }

    public function test_admin_and_api_sensor_logs_ingest_dht22_payload_and_compute_thresholds(): void
    {
        $this->seed(TyasModulDemoSeeder::class);
        $admin = User::where('email', 'admin.tyas@kutkatha.com')->firstOrFail();
        $citizen = User::where('email', 'siti.warga@kutkatha.com')->firstOrFail();
        $pemerintah = User::where('email', 'pemerintah@kutkatha.com')->firstOrFail();

        // Role enforcement: non-admin forbidden on admin monitoring
        $this->actingAs($citizen)->get(route('admin.monitoring.index'))->assertForbidden();
        $this->app['auth']->forgetGuards();

        // API ingestion triggers alert when temperature exceeds comfort band (> 32C)
        $adminToken = $admin->createToken('iot')->plainTextToken;
        $apiPost = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson('/api/admin/sensor-logs', [
                'device_id' => 'ESP32-DHT22-LAB',
                'location' => 'Ruang Konseling Utama',
                'temperature_c' => 34.2,
                'humidity_rh' => 81.0,
            ]);

        $apiPost->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'alert');

        $this->assertDatabaseHas('sensor_logs', [
            'device_id' => 'ESP32-DHT22-LAB',
            'status' => 'alert',
        ]);

        // Admin & Pemerintah dashboard + monitoring pages render cleanly and count warning + alert together
        $this->actingAs($admin)->get(route('admin.monitoring.index'))
            ->assertOk()
            ->assertSee('ESP32-DHT22-LAB');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $pemMonitoring = $this->actingAs($pemerintah)->get(route('pemerintah.monitoring.index'));
        $pemMonitoring->assertOk()
            ->assertSee('ESP32-DHT22-LAB')
            ->assertSee('<h2 class="mb-0">2</h2>', false);

        $this->actingAs($pemerintah)->get(route('pemerintah.dashboard'))
            ->assertOk()
            ->assertSee('Distribusi Kategori Forum Komunitas');
    }

    public function test_admin_can_manage_articles_and_toggle_user_activation(): void
    {
        $this->seed(TyasModulDemoSeeder::class);
        $admin = User::where('email', 'admin.tyas@kutkatha.com')->firstOrFail();
        $citizen = User::where('email', 'siti.warga@kutkatha.com')->firstOrFail();
        $author = User::where('email', 'calon.psikolog@kutkatha.com')->firstOrFail();

        $article = Article::create([
            'author_id' => $author->id,
            'title' => 'Panduan Praktis Mengatur Napas',
            'category' => 'Kecemasan',
            'excerpt' => 'Latihan napas untuk meredakan cemas.',
            'content' => 'Langkah latihan pernapasan diafragma yang mudah diterapkan.',
            'status' => 'draft',
        ]);

        $this->actingAs($admin)->get(route('admin.article.index'))
            ->assertOk()
            ->assertSee('Panduan Praktis Mengatur Napas');

        $this->actingAs($admin)
            ->patch(route('admin.article.update-status', $article), ['status' => 'published'])
            ->assertRedirect();
        $this->assertSame('published', $article->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.article.destroy', $article))
            ->assertRedirect(route('admin.article.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->post(route('admin.users.toggle-active', $citizen))
            ->assertRedirect();
        $this->assertFalse((bool) $citizen->fresh()->is_active);
    }

    public function test_tyas_demo_seeder_is_idempotent(): void
    {
        $this->seed(TyasModulDemoSeeder::class);
        $this->seed(TyasModulDemoSeeder::class);

        $this->assertSame(5, ForumTopic::count());
        $this->assertSame(2, SensorLog::count());
        $this->assertGreaterThanOrEqual(1, ModerationLog::count());
    }
}
