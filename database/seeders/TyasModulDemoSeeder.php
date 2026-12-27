<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\ForumTopic;
use App\Models\ModerationLog;
use App\Models\Psikolog;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TyasModulDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin.tyas@kutkatha.com'],
            [
                'name' => 'Mumpuni Nur Idzati (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $pemerintah = User::updateOrCreate(
            ['email' => 'pemerintah@kutkatha.com'],
            [
                'name' => 'Dinas Kesehatan Kutai Kartanegara',
                'password' => Hash::make('password'),
                'role' => 'pemerintah',
                'is_active' => true,
            ]
        );

        $citizen = User::updateOrCreate(
            ['email' => 'siti.warga@kutkatha.com'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $pendingPsikologUser = User::updateOrCreate(
            ['email' => 'calon.psikolog@kutkatha.com'],
            [
                'name' => 'dr. Bagus Pratama, M.Psi',
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'is_active' => true,
            ]
        );

        Psikolog::updateOrCreate(
            ['str_number' => 'STR-KUKAR-PENDING-01'],
            [
                'user_id' => $pendingPsikologUser->id,
                'specialization' => 'Psikologi Klinis',
                'experience_years' => 4,
                'consultation_fee' => 125000,
                'verification_status' => 'pending',
            ]
        );

        $topics = [
            [
                'slug' => 'mengatasi-overthinking-cemas-malam',
                'title' => 'Sering merasa cemas berlebihan dan sulit tidur di malam hari',
                'category' => 'Kecemasan',
                'description' => 'Akhir-akhir ini jantung terasa berdebar dan pikiran terus khawatir menjelang tidur malam.',
                'is_anonymous' => true,
            ],
            [
                'slug' => 'komunikasi-hubungan-sering-bertengkar',
                'title' => 'Sulit menjaga komunikasi sehat dengan pasangan jarak jauh',
                'category' => 'Hubungan',
                'description' => 'Setiap kali ada salah paham kami mudah bertengkar dan cemburu berlebihan sehingga hubungan terasa melelahkan.',
                'is_anonymous' => false,
            ],
            [
                'slug' => 'burnout-target-pekerjaan-kantor',
                'title' => 'Mengalami burnout karena tekanan target pekerjaan kantor dan lembur',
                'category' => 'Karir',
                'description' => 'Beban kerja menumpuk membuat fokus menurun dan sempat terpikir ingin resign karena kelelahan mental.',
                'is_anonymous' => true,
            ],
            [
                'slug' => 'konflik-tuntutan-orang-tua-keluarga',
                'title' => 'Tekanan tuntutan orang tua yang sering membandingkan dengan saudara',
                'category' => 'Keluarga',
                'description' => 'Situasi di rumah terasa kaku saat berbicara dengan ayah dan ibu terkait pilihan hidup keluarga.',
                'is_anonymous' => true,
            ],
            [
                'slug' => 'tips-journaling-meditasi-pagi',
                'title' => 'Berbagi tips menjaga kesehatan mental lewat journaling dan mindfulness pagi',
                'category' => 'Tips & Motivasi',
                'description' => 'Rutinitas menulis jurnal syukur serta latihan pernapasan selama sepuluh menit setiap pagi membantu menenangkan pikiran.',
                'is_anonymous' => false,
            ],
        ];

        $firstTopic = null;
        foreach ($topics as $item) {
            $t = ForumTopic::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $citizen->id,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'is_anonymous' => $item['is_anonymous'],
                ]
            );
            $firstTopic ??= $t;
        }

        if ($firstTopic) {
            ModerationLog::firstOrCreate(
                [
                    'admin_id' => $admin->id,
                    'target_type' => 'forum_topic',
                    'target_id' => $firstTopic->id,
                    'action' => 'reclassify',
                ],
                [
                    'old_value' => 'Lainnya',
                    'new_value' => 'Kecemasan',
                    'reason' => 'Klasifikasi baseline Multinomial Naive Bayes terverifikasi admin',
                ]
            );
        }

        SensorLog::firstOrCreate(
            ['device_id' => 'ESP32-DHT22-R1', 'location' => 'Ruang Konseling 1 Klinik Kukar'],
            [
                'temperature_c' => 24.4,
                'humidity_rh' => 54.0,
                'status' => 'normal',
                'recorded_at' => now()->subMinutes(15),
            ]
        );

        SensorLog::firstOrCreate(
            ['device_id' => 'ESP32-DHT22-R2', 'location' => 'Ruang Konseling 2 Klinik Kukar'],
            [
                'temperature_c' => 30.8,
                'humidity_rh' => 70.5,
                'status' => 'warning',
                'recorded_at' => now()->subMinutes(5),
            ]
        );

        Campaign::updateOrCreate(
            ['slug' => 'kukar-peduli-kesehatan-mental-2026'],
            [
                'created_by' => $pemerintah->id,
                'title' => 'Gerakan Kutai Kartanegara Peduli Kesehatan Mental 2026',
                'description' => 'Kampanye edukasi pencegahan stres kerja dan dukungan sebaya di komunitas lokal.',
                'content' => 'Program layanan informasi kesehatan mental terpadu bagi pelajar, pekerja, dan keluarga di Kutai Kartanegara.',
                'category' => 'mental_health_awareness',
                'target_audience' => 'all',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(2)->toDateString(),
                'status' => 'active',
                'is_featured' => true,
            ]
        );
    }
}
