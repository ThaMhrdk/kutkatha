<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Feedback;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumTopic;
use App\Models\Payment;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed basis data bersih khusus Modul Hani Nadia Hendra (Akun, Pencarian Psikolog KNN, & Booking)
     * tanpa skema maupun ketergantungan modul Naive Bayes / IoT anggota lain.
     */
    public function run(): void
    {
        // 1. Admin Platform
        User::create([
            'name' => 'Admin Kutkatha',
            'email' => 'admin@kutkatha.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081254100001',
            'address' => 'Jl. KH. Ahmad Dahlan No. 12, Tenggarong, Kutai Kartanegara',
            'email_verified_at' => now(),
        ]);

        // 2. Pemerintah Daerah (Dinas Kesehatan Kab. Kutai Kartanegara)
        User::create([
            'name' => 'Dinas Kesehatan Kab. Kutai Kartanegara',
            'email' => 'dinkes@kutkatha.com',
            'password' => Hash::make('password'),
            'role' => 'pemerintah',
            'phone' => '0541661234',
            'address' => 'Jl. Wolter Monginsidi No. 1, Timbau, Tenggarong, Kutai Kartanegara',
            'email_verified_at' => now(),
        ]);

        // 3. Empat Psikolog Klinis Terverifikasi di Kutai Kartanegara
        $psikologData = [
            [
                'name' => 'Muhammad Anantha Mahardika, M.Psi',
                'email' => 'anantha@kutkatha.com',
                'phone' => '081254101001',
                'address' => 'Jl. Robert Wolter Monginsidi, Timbau, Tenggarong, Kutai Kartanegara',
                'specialization' => 'Psikologi Klinis',
                'str_number' => 'STR-PSI-2024001',
                'experience_years' => 8,
                'consultation_fee' => 150000,
                'average_rating' => 4.90,
                'total_reviews' => 24,
                'bio' => 'Psikolog klinis dengan pengalaman 8 tahun menangani gangguan mood, depresi, stres kerja, dan kecemasan di Kutai Kartanegara menggunakan Cognitive Behavioral Therapy (CBT).',
                'education' => 'S2 Psikologi Klinis - Universitas Indonesia',
                'certifications' => 'CBT Practitioner Certificate, HIMPSI Klinis Aktif',
            ],
            [
                'name' => 'Hani Nadia Hendra, M.Psi',
                'email' => 'hani@kutkatha.com',
                'phone' => '081254101002',
                'address' => 'Jl. Patin No. 18, Melayu, Tenggarong, Kutai Kartanegara',
                'specialization' => 'Psikologi Anak & Remaja',
                'str_number' => 'STR-PSI-2024002',
                'experience_years' => 5,
                'consultation_fee' => 125000,
                'average_rating' => 4.80,
                'total_reviews' => 18,
                'bio' => 'Berfokus pada perkembangan anak dan remaja, kesiapan belajar siswa, serta penanganan kecemasan akademik bekerja sama dengan sekolah-sekolah di Kutai Kartanegara.',
                'education' => 'S2 Psikologi Perkembangan - Universitas Airlangga',
                'certifications' => 'Certified Child & Adolescent Counselor',
            ],
            [
                'name' => 'Mumpuni Nur Idzati, M.Psi',
                'email' => 'mumpuni@kutkatha.com',
                'phone' => '081254101003',
                'address' => 'Jl. Kartini No. 7, Loa Ipuh, Tenggarong, Kutai Kartanegara',
                'specialization' => 'Psikologi Keluarga',
                'str_number' => 'STR-PSI-2024003',
                'experience_years' => 10,
                'consultation_fee' => 175000,
                'average_rating' => 4.85,
                'total_reviews' => 31,
                'bio' => 'Pakar konseling keluarga, pranikah, dan pengasuhan anak untuk membantu keluarga muda membangun komunikasi yang sehat dan suportif.',
                'education' => 'S3 Psikologi Keluarga - Universitas Gadjah Mada',
                'certifications' => 'Family Therapy Specialist',
            ],
            [
                'name' => 'Siti Rahmawati, M.Psi',
                'email' => 'siti.rahma@kutkatha.com',
                'phone' => '081254101004',
                'address' => 'Jl. Mulawarman No. 45, Tenggarong Seberang, Kutai Kartanegara',
                'specialization' => 'Psikologi Industri & Organisasi',
                'str_number' => 'STR-PSI-2024006',
                'experience_years' => 6,
                'consultation_fee' => 135000,
                'average_rating' => 4.75,
                'total_reviews' => 15,
                'bio' => 'Menangani burnout pekerja sektor industri, pertambangan, dan pegawai layanan publik di wilayah Kutai Kartanegara serta pembinaan resiliensi karier.',
                'education' => 'S2 Psikologi Profesi - Universitas Padjadjaran',
                'certifications' => 'Workplace Mental Health Counselor',
            ],
        ];

        $psikologs = [];
        $allSchedules = [];
        foreach ($psikologData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'psikolog',
                'phone' => $data['phone'],
                'address' => $data['address'],
                'email_verified_at' => now(),
            ]);

            $psikolog = Psikolog::create([
                'user_id' => $user->id,
                'str_number' => $data['str_number'],
                'specialization' => $data['specialization'],
                'bio' => $data['bio'],
                'education' => $data['education'],
                'certifications' => $data['certifications'],
                'experience_years' => $data['experience_years'],
                'consultation_fee' => $data['consultation_fee'],
                'average_rating' => $data['average_rating'],
                'total_reviews' => $data['total_reviews'],
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);

            $psikologs[] = $psikolog;
            $allSchedules[] = $this->createSchedules($psikolog);
        }

        // 4. Akun Masyarakat Kabupaten Kutai Kartanegara (Hani Nadia Hendra + Anantha + Kelas 01)
        $patients = [
            ['name' => 'Anantha Mahardika', 'email' => 'dika@kutkatha.com', 'phone' => '081254200001', 'address' => 'Kelurahan Timbau, Kec. Tenggarong, Kutai Kartanegara'],
            ['name' => 'Hani Nadia Hendra', 'email' => 'nadia@kutkatha.com', 'phone' => '081254200002', 'address' => 'Desa Loa Janan Ulu, Kec. Loa Janan, Kutai Kartanegara'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky@kutkatha.com', 'phone' => '081254200003', 'address' => 'Desa Manunggal Jaya, Kec. Tenggarong Seberang, Kutai Kartanegara'],
            ['name' => 'Putri Wulandari', 'email' => 'putri@kutkatha.com', 'phone' => '081254200004', 'address' => 'Kelurahan Kuala Samboja, Kec. Samboja, Kutai Kartanegara'],
            ['name' => 'Budi Santoso', 'email' => 'budi@kutkatha.com', 'phone' => '081254200005', 'address' => 'Desa Badak Baru, Kec. Muara Badak, Kutai Kartanegara'],
            ['name' => 'Aisyah Maharani', 'email' => 'aisyah@kutkatha.com', 'phone' => '081254200006', 'address' => 'Kelurahan Sangasanga Dalam, Kec. Sangasanga, Kutai Kartanegara'],
            ['name' => 'Azhar Khairu Hafidz', 'email' => 'azhar@kutkatha.com', 'phone' => '081254200007', 'address' => 'Kec. Tenggarong, Kutai Kartanegara'],
            ['name' => 'Nashrullah Al Himni Rusydi', 'email' => 'nashrullah@kutkatha.com', 'phone' => '081254200008', 'address' => 'Kec. Loa Janan, Kutai Kartanegara'],
            ['name' => 'Aziz Faturrahman Anwar', 'email' => 'aziz@kutkatha.com', 'phone' => '081254200009', 'address' => 'Kec. Tenggarong Seberang, Kutai Kartanegara'],
            ['name' => 'Muhammad Arkan Farrel Rizky', 'email' => 'arkan@kutkatha.com', 'phone' => '081254200010', 'address' => 'Kec. Samboja, Kutai Kartanegara'],
            ['name' => 'Salsabila Rahmadina', 'email' => 'salsabila.r@kutkatha.com', 'phone' => '081254200011', 'address' => 'Kec. Muara Badak, Kutai Kartanegara'],
            ['name' => 'Edliza Belvaedria Annoor', 'email' => 'edliza@kutkatha.com', 'phone' => '081254200012', 'address' => 'Kec. Sangasanga, Kutai Kartanegara'],
            ['name' => 'Reifa Dhea Safitri', 'email' => 'reifa@kutkatha.com', 'phone' => '081254200013', 'address' => 'Kec. Loa Kulu, Kutai Kartanegara'],
            ['name' => 'Salwa Nafisah', 'email' => 'salwa@kutkatha.com', 'phone' => '081254200014', 'address' => 'Kec. Anggana, Kutai Kartanegara'],
            ['name' => 'Nabillah Nuraini Putri', 'email' => 'nabillah@kutkatha.com', 'phone' => '081254200015', 'address' => 'Kec. Sebulu, Kutai Kartanegara'],
            ['name' => 'Michael Eluzai Situmorang', 'email' => 'michael@kutkatha.com', 'phone' => '081254200016', 'address' => 'Kec. Marangkayu, Kutai Kartanegara'],
            ['name' => 'M. Afif Khadafi', 'email' => 'afif@kutkatha.com', 'phone' => '081254200017', 'address' => 'Kec. Tenggarong, Kutai Kartanegara'],
            ['name' => 'Alvin Estu Ananta', 'email' => 'alvin@kutkatha.com', 'phone' => '081254200018', 'address' => 'Kec. Loa Janan, Kutai Kartanegara'],
            ['name' => 'Salsabila Putri', 'email' => 'salsabila.p@kutkatha.com', 'phone' => '081254200019', 'address' => 'Kec. Tenggarong Seberang, Kutai Kartanegara'],
            ['name' => 'Ahmad Ammar Salas', 'email' => 'ammar@kutkatha.com', 'phone' => '081254200020', 'address' => 'Kec. Samboja, Kutai Kartanegara'],
            ['name' => 'Muhammad Fikri Putra Siswoyo', 'email' => 'fikri@kutkatha.com', 'phone' => '081254200021', 'address' => 'Kec. Muara Badak, Kutai Kartanegara'],
            ['name' => 'Agri Pratama', 'email' => 'agri@kutkatha.com', 'phone' => '081254200022', 'address' => 'Kec. Sangasanga, Kutai Kartanegara'],
            ['name' => 'Vidia Ayu Syakila', 'email' => 'vidia@kutkatha.com', 'phone' => '081254200023', 'address' => 'Kec. Loa Kulu, Kutai Kartanegara'],
            ['name' => 'Muhammad Fadhil Athallah', 'email' => 'fadhil@kutkatha.com', 'phone' => '081254200024', 'address' => 'Kec. Anggana, Kutai Kartanegara'],
            ['name' => 'H. Eben Haezer Thonak', 'email' => 'eben@kutkatha.com', 'phone' => '081254200025', 'address' => 'Kec. Sebulu, Kutai Kartanegara'],
            ['name' => 'Riris Margaretha Nainggolan', 'email' => 'riris@kutkatha.com', 'phone' => '081254200026', 'address' => 'Kec. Marangkayu, Kutai Kartanegara'],
            ['name' => 'Sabit Mugni', 'email' => 'sabit@kutkatha.com', 'phone' => '081254200027', 'address' => 'Kec. Tenggarong, Kutai Kartanegara'],
            ['name' => 'Muhammad Sheva Dithrie Fayyadh', 'email' => 'sheva@kutkatha.com', 'phone' => '081254200028', 'address' => 'Kec. Loa Janan, Kutai Kartanegara'],
            ['name' => 'Nadine Korintia Situngkir', 'email' => 'nadine@kutkatha.com', 'phone' => '081254200029', 'address' => 'Kec. Tenggarong Seberang, Kutai Kartanegara'],
            ['name' => 'Nazma Nabilla Taufik', 'email' => 'nazma@kutkatha.com', 'phone' => '081254200030', 'address' => 'Kec. Samboja, Kutai Kartanegara'],
        ];

        $patientModels = [];
        foreach ($patients as $p) {
            $patientModels[] = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => $p['phone'],
                'address' => $p['address'],
                'email_verified_at' => now(),
            ]);
        }

        // 5. Forum Diskusi Realistis
        $this->createForumTopics($patientModels, $psikologs);

        // 6. Artikel Edukasi Kesehatan Mental Realistis
        $this->createArticles($psikologs);

        // 7. Data Riwayat Booking & Pembayaran Contoh untuk Hani Nadia Hendra & Anantha
        $this->createSampleBookings($patientModels, $psikologs, $allSchedules);

        $this->command->info('Database Kutkatha (Modul Hani) seeded successfully!');
    }

    private function createSchedules(Psikolog $psikolog): array
    {
        $slotConfigs = [
            ['start' => '09:00', 'end' => '10:00', 'type' => 'chat', 'location' => null],
            ['start' => '11:00', 'end' => '12:00', 'type' => 'online', 'location' => null],
            ['start' => '14:00', 'end' => '15:00', 'type' => 'offline', 'location' => 'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong'],
        ];

        $schedules = [];
        $createdDays = 0;
        for ($day = 1; $day <= 21 && $createdDays < 10; $day++) {
            $date = now()->addDays($day);
            if ($date->isWeekend()) {
                continue;
            }
            $createdDays++;
            foreach ($slotConfigs as $cfg) {
                $schedules[] = Schedule::create([
                    'psikolog_id' => $psikolog->id,
                    'date' => $date->toDateString(),
                    'start_time' => $cfg['start'],
                    'end_time' => $cfg['end'],
                    'consultation_type' => $cfg['type'],
                    'location' => $cfg['location'],
                    'is_available' => true,
                ]);
            }
        }

        return $schedules;
    }

    private function createForumTopics(array $patients, array $psikologs): void
    {
        $ananthaPsi = $psikologs[0]->user;
        $haniPsi = $psikologs[1]->user;
        $mumpuniPsi = $psikologs[2]->user;

        $byEmail = [];
        foreach ($patients as $u) {
            $byEmail[$u->email] = $u;
        }

        $topics = [
            [
                'user' => $patients[0],
                'psikolog' => $ananthaPsi,
                'peer' => $byEmail['reifa@kutkatha.com'] ?? $patients[1],
                'title' => 'Bagaimana cara mengatasi jantung berdebar dan kecemasan saat presentasi?',
                'category' => 'Kecemasan',
                'description' => 'Saya sering merasa cemas berlebihan, overthinking, dan tangan berkeringat dingin ketika harus presentasi di depan kelas atau rapat kantor.',
                'is_pinned' => true,
                'reply' => 'Halo, respons cemas menjelang presentasi adalah sinyal alami tubuh. Coba teknik pernapasan 4-7-8 tiga menit sebelum tampil dan latihan grounding 5-4-3-2-1 agar sistem saraf lebih tenang.',
                'peer_reply' => 'Saya juga pernah mengalami hal serupa saat presentasi proyek semester. Latihan simulasi 2 kali dengan teman kelompok sangat membantu mengurangi gugup!',
            ],
            [
                'user' => $patients[1],
                'psikolog' => $ananthaPsi,
                'peer' => $byEmail['alvin@kutkatha.com'] ?? $patients[2],
                'title' => 'Cara memulihkan burnout akibat shift kerja panjang dan lembur proyek',
                'category' => 'Karir',
                'description' => 'Belakangan beban kerja menumpuk dan lembur terus-menerus di Muara Badak membuat fisik kelelahan serta emosi mudah tersulut di rumah.',
                'reply' => 'Penting untuk menetapkan batasan jeda mikro setiap 90 menit kerja serta menyepakati waktu bebas gawai setelah jam kerja agar energi mental dapat pulih bertahap.',
                'peer_reply' => 'Setuju, mematikan notifikasi pekerjaan setelah jam 8 malam terbukti bikin tidur lebih nyenyak.',
            ],
            [
                'user' => $patients[2],
                'psikolog' => $ananthaPsi,
                'peer' => $byEmail['vidia@kutkatha.com'] ?? $patients[3],
                'title' => 'Mengatur jadwal harian agar kuliah dan organisasi mahasiswa tetap seimbang',
                'category' => 'Pendidikan',
                'description' => 'Saya ingin menata rutinitas belajar harian, olahraga ringan pagi hari, dan manajemen waktu supaya perkembangan diri tetap optimal semester ini.',
                'reply' => 'Langkah yang bagus! Anda dapat menerapkan blok waktu Pomodoro 25/5 dan evaluasi mingguan ringan setiap Minggu sore agar target akademik serta istirahat tetap seimbang.',
                'peer_reply' => 'Saya biasa menaruh jadwal deadline mingguan di kalender Minggu malam supaya tugas tidak menumpuk di akhir pekan.',
            ],
            [
                'user' => $patients[1],
                'psikolog' => $haniPsi,
                'peer' => $byEmail['reifa@kutkatha.com'] ?? $patients[0],
                'title' => 'Mengatasi rasa khawatir berlebihan menghadapi minggu responsi dan tugas besar',
                'category' => 'Kecemasan',
                'description' => 'Menjelang evaluasi tugas besar, pikiran saya terus berputar memikirkan kemungkinan gagal hingga susah fokus membaca materi.',
                'reply' => 'Pecah target responsi menjadi bagian kecil 30 menit lalu beri jeda hidrasi dan peregangan otot bahu agar fokus kembali stabil tanpa terjebak overthinking.',
                'peer_reply' => 'Semangat! Membuat checklist per sub-bab biasanya bikin target terlihat lebih realistis dan tenang.',
            ],
            [
                'user' => $byEmail['azhar@kutkatha.com'] ?? $patients[0],
                'psikolog' => $mumpuniPsi,
                'peer' => $byEmail['alvin@kutkatha.com'] ?? $patients[2],
                'title' => 'Menjaga motivasi belajar konsisten bersama teman satu kelompok kuliah',
                'category' => 'Tips & Motivasi',
                'description' => 'Kami sedang menyusun rutinitas belajar mingguan dan olahraga sore ringan agar seluruh anggota kelompok tetap bugar selama semester berjalan.',
                'reply' => 'Kolaborasi positif seperti sesi belajar berpasangan 45 menit dan berjalan kaki 20 menit sore hari sangat baik menjaga hormon endorfin dan kebersamaan tim.',
                'peer_reply' => 'Di kelas kami biasanya jadwalkan diskusi singkat 20 menit setelah kelas selesai agar progres tetap kompak.',
            ],
            [
                'user' => $byEmail['nadine@kutkatha.com'] ?? $patients[2],
                'psikolog' => $mumpuniPsi,
                'peer' => $byEmail['riris@kutkatha.com'] ?? $patients[4],
                'title' => 'Tips membangun komunikasi sehat saat berdiskusi dengan keluarga di rumah',
                'category' => 'Hubungan',
                'description' => 'Sering terjadi salah paham kecil ketika menjelaskan kesibukan kuliah kepada orang tua di rumah, adakah cara komunikasi yang tenang?',
                'reply' => 'Gunakan teknik kalimat berbasis perasaan ("Saya merasa...", bukan menyalahkan) serta pilih waktu berbicara santai setelah makan malam bersama.',
                'peer_reply' => 'Sangat membantu! Menjelaskan agenda mingguan di awal pekan cukup membantu orang tua memahami kesibukan kita.',
            ],
        ];

        foreach ($topics as $t) {
            $topic = ForumTopic::create([
                'user_id' => $t['user']->id,
                'title' => $t['title'],
                'slug' => Str::slug($t['title']),
                'category' => $t['category'],
                'description' => $t['description'],
                'is_pinned' => $t['is_pinned'] ?? false,
                'views_count' => rand(25, 180),
            ]);

            $post = ForumPost::create([
                'topic_id' => $topic->id,
                'user_id' => $t['psikolog']->id,
                'content' => $t['reply'],
                'is_best_answer' => true,
            ]);

            if (!empty($t['peer_reply'])) {
                ForumComment::create([
                    'post_id' => $post->id,
                    'user_id' => $t['peer']->id,
                    'content' => $t['peer_reply'],
                    'is_psikolog_answer' => false,
                ]);
            }
        }
    }

    private function createArticles(array $psikologs): void
    {
        $ananthaUserId = $psikologs[0]->user_id;
        $haniUserId = $psikologs[1]->user_id;
        $mumpuniUserId = $psikologs[2]->user_id;

        $articles = [
            [
                'author_id' => $ananthaUserId,
                'title' => '5 Tanda Anda Membutuhkan Bantuan Profesional untuk Kesehatan Mental',
                'category' => 'Kesehatan Mental',
                'featured_image' => 'images/articles/bantuan-profesional-psikolog.svg',
                'published_at' => now()->subDays(1),
                'excerpt' => 'Mengenali tanda-tanda kapan konsultasi dengan psikolog klinis diperlukan demi menjaga kesejahteraan jiwa.',
                'content' => "Kesehatan mental sama pentingnya dengan kesehatan fisik dalam menunjang kualitas hidup masyarakat Kutai Kartanegara.\n\nPerhatikan lima tanda berikut: perubahan suasana hati ekstrem berkepanjangan, menurunnya fungsi akademik atau pekerjaan, gangguan tidur serta nafsu makan menetap, penarikan diri dari lingkungan sosial, serta munculnya dorongan membahayakan diri.\n\nBerkonsultasi lebih dini bersama tenaga psikolog klinis terverifikasi membantu mempercepat proses pemulihan.",
                'views_count' => 315,
            ],
            [
                'author_id' => $mumpuniUserId,
                'title' => 'Menjaga Keseimbangan Hidup dengan Teknik Mindfulness dan Journaling',
                'category' => 'Tips & Trik',
                'featured_image' => 'images/articles/mindfulness-journaling.svg',
                'published_at' => now()->subDays(2),
                'excerpt' => 'Rutinitas harian sederhana untuk menjaga fokus, ketenangan pikiran, dan perkembangan diri berkelanjutan.',
                'content' => "Mindfulness dan penulisan jurnal syukur membantu melatih kesadaran penuh tanpa menghakimi pikiran yang muncul sehari-hari.\n\nMulailah dengan lima menit pernapasan sadar setiap pagi, evaluasi prioritas harian secara wajar, dan catat tiga hal baik yang patut disyukuri menjelang tidur malam.",
                'views_count' => 275,
            ],
            [
                'author_id' => $haniUserId,
                'title' => 'Cara Mengatasi Overthinking dan Kecemasan Berlebih Sehari-hari',
                'category' => 'Kecemasan',
                'featured_image' => 'images/articles/overthinking-kecemasan.svg',
                'published_at' => now()->subDays(3),
                'excerpt' => 'Langkah praktis menenangkan pikiran saat panik, jantung berdebar, dan overthinking malam hari melanda.',
                'content' => "Kecemasan berlebih dan overthinking sering muncul ketika pikiran berulang kali memprediksi skenario terburuk sebelum kejadian berlangsung.\n\n1. Teknik Grounding 5-4-3-2-1\nAlihkan perhatian ke momen kini dengan menyebut lima benda terlihat, empat terasa, tiga terdengar, dua tercium, dan satu dikecap.\n\n2. Pernapasan Diafragma 4-7-8\nTarik napas empat detik, tahan tujuh detik, dan hembuskan perlahan delapan detik untuk menurunkan laju detak jantung.",
                'views_count' => 420,
            ],
            [
                'author_id' => $ananthaUserId,
                'title' => 'Strategi Mengelola Burnout dan Tekanan Kerja Agar Tetap Sehat',
                'category' => 'Stres Berat',
                'featured_image' => 'images/articles/burnout-kerja-sehat.svg',
                'published_at' => now()->subDays(4),
                'excerpt' => 'Panduan memulihkan energi mental akibat beban deadline, lembur, dan tuntutan pekerjaan berulang.',
                'content' => "Burnout dan stres kerja terjadi ketika tuntutan pekerjaan atau perkuliahan terus melampaui kapasitas pemulihan fisik dan psikologis seseorang.\n\nPecah target besar menjadi daftar harian terukur, ambil jeda 5-10 menit setiap 90 menit bekerja, dan jaga durasi tidur 7-8 jam setiap malam.",
                'views_count' => 380,
            ],
            [
                'author_id' => $ananthaUserId,
                'title' => 'Mengenali Gejala Depresi Berat dan Langkah Mendapatkan Dukungan Klinis',
                'category' => 'Depresi',
                'featured_image' => 'images/articles/depresi-dukungan-klinis.svg',
                'published_at' => now()->subDays(5),
                'excerpt' => 'Memahami tanda awal kelelahan emosional mendalam, rasa hampa berkepanjangan, dan pentingnya pendampingan psikolog klinis.',
                'content' => "Perasaan hampa yang menetap berminggu-minggu, kehilangan minat terhadap aktivitas yang biasa disukai, serta gangguan tidur merupakan sinyal penting untuk segera berkonsultasi dengan psikolog klinis.\n\nJadwalkan asesmen psikologis terarah agar langkah pemulihan dapat disusun secara bertahap dan aman.",
                'views_count' => 460,
            ],
        ];

        foreach ($articles as $a) {
            Article::create([
                'author_id' => $a['author_id'],
                'title' => $a['title'],
                'slug' => Str::slug($a['title']),
                'featured_image' => $a['featured_image'],
                'excerpt' => $a['excerpt'],
                'content' => $a['content'],
                'category' => $a['category'],
                'status' => 'published',
                'published_at' => $a['published_at'],
                'views_count' => $a['views_count'],
            ]);
        }
    }

    private function createSampleBookings(array $patients, array $psikologs, array $allSchedules): void
    {
        $dika = $patients[0];
        $hani = $patients[1];

        // Booking 1: Anantha Mahardika (pending + paid)
        $s0 = $allSchedules[0][0];
        $b1 = Booking::create([
            'user_id' => $dika->id,
            'schedule_id' => $s0->id,
            'complaint' => 'Beban deadline tugas akhir dan jam tidur tidak teratur membuat saya sulit berkonsentrasi.',
            'notes' => 'Mohon sesi online/chat yang kondusif.',
            'status' => 'pending',
        ]);
        $s0->update(['is_available' => false]);
        Payment::create([
            'booking_id' => $b1->id,
            'amount' => $psikologs[0]->consultation_fee,
            'payment_method' => 'transfer',
            'status' => 'paid',
            'paid_at' => now()->subHours(5),
        ]);

        // Booking 2: Hani Nadia Hendra (pending + pending payment)
        $s1 = $allSchedules[0][1];
        $b2 = Booking::create([
            'user_id' => $hani->id,
            'schedule_id' => $s1->id,
            'complaint' => 'Akhir-akhir ini saya sulit tidur dan merasa cemas memikirkan persiapan presentasi proyek akhir.',
            'notes' => 'Lebih nyaman konsultasi secara online.',
            'status' => 'pending',
        ]);
        $s1->update(['is_available' => false]);
        Payment::create([
            'booking_id' => $b2->id,
            'amount' => $psikologs[0]->consultation_fee,
            'status' => 'pending',
        ]);

        // Booking 3: Hani Nadia Hendra (confirmed + paid)
        $s2 = $allSchedules[1][1];
        $b3 = Booking::create([
            'user_id' => $hani->id,
            'schedule_id' => $s2->id,
            'complaint' => 'Ingin berkonsultasi mengenai manajemen stres perkuliahan dan keseimbangan jadwal harian.',
            'notes' => null,
            'status' => 'confirmed',
            'confirmed_at' => now()->subDay(),
        ]);
        $s2->update(['is_available' => false]);
        Payment::create([
            'booking_id' => $b3->id,
            'amount' => $psikologs[1]->consultation_fee,
            'payment_method' => 'ewallet',
            'status' => 'paid',
            'paid_at' => now()->subDay(),
        ]);

        // Booking 4: Hani Nadia Hendra (completed + consultation + feedback)
        $s3 = $allSchedules[2][0];
        $b4 = Booking::create([
            'user_id' => $hani->id,
            'schedule_id' => $s3->id,
            'complaint' => 'Evaluasi komunikasi keluarga dan adaptasi lingkungan studi selama semester berjalan.',
            'notes' => 'Terima kasih atas sesi konsultasinya.',
            'status' => 'completed',
            'confirmed_at' => now()->subDays(4),
        ]);
        $s3->update(['is_available' => false]);
        Payment::create([
            'booking_id' => $b4->id,
            'amount' => $psikologs[2]->consultation_fee,
            'payment_method' => 'transfer',
            'status' => 'paid',
            'paid_at' => now()->subDays(4),
        ]);
        $cons = Consultation::create([
            'booking_id' => $b4->id,
            'summary' => 'Pasien menunjukkan progres adaptasi dan regulasi emosi yang positif.',
            'diagnosis' => 'Stres situasional ringan terkendali',
            'recommendation' => 'Lanjutkan rutinitas journaling harian dan latihan pernapasan 4-7-8.',
            'status' => 'completed',
            'started_at' => now()->subDays(3),
            'ended_at' => now()->subDays(3)->addHour(),
        ]);
        Feedback::create([
            'consultation_id' => $cons->id,
            'user_id' => $hani->id,
            'rating' => 5,
            'comment' => 'Penjelasan psikolog sangat tenang, mudah dipahami, dan membantu sekali.',
            'is_anonymous' => false,
        ]);
    }
}
