<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Feedback;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumTopic;
use App\Models\Psikolog;
use App\Models\Report;
use App\Models\Schedule;
use App\Models\User;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed basis data realistis Platform Kutai Kathana (KUTKATHA)
     * mencakup 4 Psikolog Klinis Kutai Kartanegara, Masyarakat inti & 24 mahasiswa Kelas 01 (BD4SC-48-01),
     * akun Admin & Dinas Kesehatan, jadwal praktik, forum diskusi, dan artikel edukasi.
     */
    public function run(): void
    {
        $sentimentService = app(NaiveBayesSentimentService::class);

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

        // 3. Empat Psikolog Klinis Terverifikasi di Kutai Kartanegara (selaras Tabel 3.7)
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
                'bio' => 'Psikolog klinis dengan pengalaman 8 tahun menangani gangguan mood, depresi, stres kerja, dan kecemasan di Kutai Kartanegara menggunakan Cognitive Behavioral Therapy (CBT).',
                'education' => 'S2 Psikologi Klinis - Universitas Indonesia',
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
                'bio' => 'Berfokus pada perkembangan anak dan remaja, kesiapan belajar siswa, serta penanganan kecemasan akademik bekerja sama dengan sekolah-sekolah di Kutai Kartanegara.',
                'education' => 'S2 Psikologi Perkembangan - Universitas Airlangga',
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
                'bio' => 'Pakar konseling keluarga, pranikah, dan pengasuhan anak untuk membantu keluarga muda membangun komunikasi yang sehat dan suportif.',
                'education' => 'S3 Psikologi Keluarga - Universitas Gadjah Mada',
            ],
            [
                'name' => 'Siti Rahmawati, M.Psi',
                'email' => 'siti.rahma@kutkatha.com',
                'phone' => '081254101004',
                'address' => 'Jl. Mulawarman No. 45, Tenggarong Seberang, Kutai Kartanegara',
                'specialization' => 'Psikologi Industri & Organisasi',
                'str_number' => 'STR-PSI-2024004',
                'experience_years' => 6,
                'consultation_fee' => 135000,
                'bio' => 'Menangani burnout pekerja sektor industri, pertambangan, dan pegawai layanan publik di wilayah Kutai Kartanegara serta pembinaan resiliensi karier.',
                'education' => 'S2 Psikologi Profesi - Universitas Padjadjaran',
            ],
        ];

        $psikologs = [];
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
                'experience_years' => $data['experience_years'],
                'consultation_fee' => $data['consultation_fee'],
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);

            $psikologs[] = $psikolog;
            $this->createSchedules($psikolog);
        }

        // 4. Akun Masyarakat Kabupaten Kutai Kartanegara (Akun Uji Inti + 24 Mahasiswa Kelas 01 BD4SC-48-01)
        $patients = [
            [
                'name' => 'Anantha Mahardika',
                'email' => 'dika@kutkatha.com',
                'phone' => '081254200001',
                'address' => 'Kelurahan Timbau, Kec. Tenggarong, Kutai Kartanegara',
            ],
            [
                'name' => 'Hani Nadia Hendra',
                'email' => 'nadia@kutkatha.com',
                'phone' => '081254200002',
                'address' => 'Desa Loa Janan Ulu, Kec. Loa Janan, Kutai Kartanegara',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky@kutkatha.com',
                'phone' => '081254200003',
                'address' => 'Desa Manunggal Jaya, Kec. Tenggarong Seberang, Kutai Kartanegara',
            ],
            [
                'name' => 'Putri Wulandari',
                'email' => 'putri@kutkatha.com',
                'phone' => '081254200004',
                'address' => 'Kelurahan Kuala Samboja, Kec. Samboja, Kutai Kartanegara',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@kutkatha.com',
                'phone' => '081254200005',
                'address' => 'Desa Badak Baru, Kec. Muara Badak, Kutai Kartanegara',
            ],
            [
                'name' => 'Aisyah Maharani',
                'email' => 'aisyah@kutkatha.com',
                'phone' => '081254200006',
                'address' => 'Kelurahan Sangasanga Dalam, Kec. Sangasanga, Kutai Kartanegara',
            ],
            // 24 Mahasiswa Kelas 01 (BD4SC-48-01)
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

        // 5. Topik Forum Diskusi Realistis (diklasifikasikan otomatis oleh model Naive Bayes)
        $this->createForumTopics($patientModels, $psikologs, $sentimentService);

        // 6. Artikel Edukasi Kesehatan Mental Realistis
        $this->createArticles($psikologs);

        // 7. Skenario Demo Terintegrasi Tiga Modul (Anantha ML + Hani KNN + Tyas Forum/Admin/IoT)
        foreach ([MlDemoSeeder::class, KnnPsikologDemoSeeder::class, TyasModulDemoSeeder::class] as $seederClass) {
            if (class_exists($seederClass)) {
                $this->call($seederClass);
            }
        }

        // 8. Seed komentar forum contoh (termasuk 1 anonim), 1 laporan terkirim, & sinkronisasi rating/ulasan psikolog
        $samplePost = ForumPost::first();
        if ($samplePost && ForumComment::count() === 0) {
            ForumComment::create([
                'post_id' => $samplePost->id,
                'user_id' => $patientModels[1]->id,
                'content' => 'Terima kasih penjelasannya Dok, teknik pernapasannya sangat membantu saat presentasi.',
                'is_anonymous' => false,
                'is_psikolog_answer' => false,
            ]);
            ForumComment::create([
                'post_id' => $samplePost->id,
                'user_id' => $patientModels[2]->id,
                'content' => 'Saya juga merasakan hal serupa dan merasa lebih tenang setelah membaca diskusi ini.',
                'is_anonymous' => true,
                'is_psikolog_answer' => false,
            ]);
        }

        $adminUser = User::where('email', 'admin@kutkatha.com')->first();
        if ($adminUser && Report::count() === 0) {
            Report::create([
                'created_by' => $adminUser->id,
                'title' => 'Laporan Ringkas Layanan Kesehatan Mental Desember 2026',
                'report_type' => 'monthly',
                'period_start' => now()->startOfMonth()->toDateString(),
                'period_end' => now()->toDateString(),
                'total_consultations' => Consultation::where('status', 'completed')->count(),
                'total_users' => User::where('role', 'user')->count(),
                'total_psikologs' => Psikolog::where('verification_status', 'verified')->count(),
                'statistics' => [
                    'consultations_by_type' => Booking::join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                        ->where('bookings.status', 'completed')
                        ->selectRaw('schedules.consultation_type, COUNT(*) as count')
                        ->groupBy('schedules.consultation_type')
                        ->pluck('count', 'consultation_type')
                        ->toArray(),
                    'average_rating' => round(Feedback::avg('rating') ?? 0, 2),
                ],
                'summary' => 'Rekap awal integrasi layanan konseling, rekomendasi psikolog, dan komunitas Kutai Kathana.',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }

        Psikolog::all()->each(function (Psikolog $psikolog): void {
            $ratings = Feedback::join('consultations', 'feedbacks.consultation_id', '=', 'consultations.id')
                ->join('bookings', 'consultations.booking_id', '=', 'bookings.id')
                ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                ->where('schedules.psikolog_id', $psikolog->id)
                ->pluck('feedbacks.rating');

            if ($ratings->isNotEmpty()) {
                $psikolog->update([
                    'total_reviews' => $ratings->count(),
                    'average_rating' => round((float) $ratings->avg(), 2),
                ]);
            }
        });

        $this->command->info('Database Kutai Kathana seeded successfully!');
        $this->command->info('Login credentials (password = "password"):');
        $this->command->info('  Admin      : admin@kutkatha.com, admin.tyas@kutkatha.com');
        $this->command->info('  Pemerintah : dinkes@kutkatha.com, pemerintah@kutkatha.com');
        $this->command->info('  Psikolog   : anantha@kutkatha.com, hani@kutkatha.com, mumpuni@kutkatha.com, siti.rahma@kutkatha.com');
        $this->command->info('  Masyarakat : dika@kutkatha.com, nadia@kutkatha.com, siti.warga@kutkatha.com (+ mahasiswa Kelas 01)');
    }

    private function createSchedules(Psikolog $psikolog): void
    {
        $slotConfigs = [
            ['start' => '09:00', 'end' => '10:00', 'type' => 'chat', 'location' => null],
            ['start' => '11:00', 'end' => '12:00', 'type' => 'online', 'location' => null],
            ['start' => '14:00', 'end' => '15:00', 'type' => 'offline', 'location' => 'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong'],
        ];

        $createdDays = 0;
        for ($day = 1; $day <= 21 && $createdDays < 10; $day++) {
            $date = now()->addDays($day);
            if ($date->isWeekend()) {
                continue;
            }
            $createdDays++;
            foreach ($slotConfigs as $cfg) {
                Schedule::create([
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
    }

    private function createForumTopics(array $patients, array $psikologs, NaiveBayesSentimentService $sentimentService): void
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
                'user' => $patients[3],
                'psikolog' => $ananthaPsi,
                'peer' => $byEmail['riris@kutkatha.com'] ?? $patients[4],
                'title' => 'Kapan perasaan sedih berkepanjangan dan hampa perlu dikonsultasikan segera?',
                'category' => 'Depresi',
                'description' => 'Teman dekat saya hampir sebulan terakhir mengurung diri, kehilangan minat beraktivitas, menangis tiap malam, dan merasa putus asa terhadap masa depan.',
                'reply' => 'Apabila rasa hampa dan hilangnya minat berlangsung lebih dari dua minggu hingga mengganggu aktivitas harian, segera ajak untuk berkonsultasi langsung dengan psikolog klinis guna asesmen dan pendampingan aman.',
                'peer_reply' => 'Terima kasih penjelasannya Dok, sangat membantu agar kami tahu kapan harus segera mendampingi teman ke konseling.',
            ],
            [
                'user' => $byEmail['salsabila.r@kutkatha.com'] ?? $patients[0],
                'psikolog' => $haniPsi,
                'peer' => $byEmail['reifa@kutkatha.com'] ?? $patients[1],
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
                'user' => $byEmail['michael@kutkatha.com'] ?? $patients[1],
                'psikolog' => $haniPsi,
                'peer' => $byEmail['vidia@kutkatha.com'] ?? $patients[3],
                'title' => 'Kelelahan fisik dan mental akibat kurang tidur menjelang tenggat laporan',
                'category' => 'Stres Berat',
                'description' => 'Sudah hampir seminggu tidur di bawah empat jam karena mengerjakan laporan dan praktikum bertumpuk hingga kepala terasa berat.',
                'reply' => 'Kurang tidur kronis menurunkan ambang regulasi stres secara drastis. Prioritaskan tidur inti minimal 6-7 jam malam ini dan kurangi kafein setelah pukul 15.00.',
                'peer_reply' => 'Jangan paksakan begadang terus menerus, tidur cukup justru bikin debugging dan penulisan jauh lebih cepat esok pagi.',
            ],
            [
                'user' => $byEmail['nadine@kutkatha.com'] ?? $patients[2],
                'psikolog' => $mumpuniPsi,
                'peer' => $byEmail['riris@kutkatha.com'] ?? $patients[4],
                'title' => 'Tips membangun komunikasi sehat saat berdiskusi dengan keluarga di rumah',
                'category' => 'Hubungan',
                'description' => 'Sering terjadi salah paham kecil ketika menjelaskan kesibukan kuliah kepada orang tua di rumah, adakah cara komunikasi yang tenang?',
                'reply' => 'Gunakan teknik kalimat berbasis perasaan ("Saya merasa...", bukan menyalahkan) serta pilih waktu berbicara santai setelah makan malam bersama.',
                'peer_reply' => 'Sangat relate! Menjelaskan agenda mingguan di awal pekan cukup membantu orang tua memahami kesibukan kita.',
            ],
        ];

        foreach ($topics as $t) {
            $classification = $sentimentService->classifyComplaint($t['title'] . ' ' . $t['description']);
            $topic = ForumTopic::create([
                'user_id' => $t['user']->id,
                'title' => $t['title'],
                'slug' => Str::slug($t['title']),
                'category' => $t['category'],
                'description' => $t['description'],
                'sentiment_label' => $classification['sentiment_label'],
                'is_pinned' => $t['is_pinned'] ?? false,
                'views_count' => rand(25, 180),
            ]);

            ForumPost::create([
                'topic_id' => $topic->id,
                'user_id' => $t['psikolog']->id,
                'content' => $t['reply'],
                'is_best_answer' => true,
            ]);

            if (!empty($t['peer_reply'])) {
                ForumPost::create([
                    'topic_id' => $topic->id,
                    'user_id' => $t['peer']->id,
                    'content' => $t['peer_reply'],
                    'is_best_answer' => false,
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
                'content' => "Mindfulness dan penulisan jurnal syukur membantu melatih kesadaran penuh tanpa menghakimi pikiran yang muncul sehari-hari.\n\nMulailah dengan lima menit pernapasan sadar setiap pagi, evaluasi prioritas harian secara wajar, dan catat tiga hal baik yang patut disyukuri menjelang tidur malam guna memperkuat ketangguhan mental jangka panjang.",
                'views_count' => 275,
            ],
            [
                'author_id' => $haniUserId,
                'title' => 'Cara Mengatasi Overthinking dan Kecemasan Berlebih Sehari-hari',
                'category' => 'Kecemasan',
                'featured_image' => 'images/articles/overthinking-kecemasan.svg',
                'published_at' => now()->subDays(3),
                'excerpt' => 'Langkah praktis menenangkan pikiran saat panik, jantung berdebar, dan overthinking malam hari melanda.',
                'content' => "Kecemasan berlebih dan overthinking sering muncul ketika pikiran berulang kali memprediksi skenario terburuk sebelum kejadian berlangsung.\n\n1. **Teknik Grounding 5-4-3-2-1**\nAlihkan perhatian ke momen kini dengan menyebut lima benda terlihat, empat terasa, tiga terdengar, dua tercium, dan satu dikecap.\n\n2. **Pernapasan Diafragma 4-7-8**\nTarik napas empat detik, tahan tujuh detik, dan hembuskan perlahan delapan detik untuk menurunkan laju detak jantung.\n\n3. **Jurnal Kekhawatiran Terjadwal**\nCatat hal-hal yang dicemaskan 1 jam sebelum tidur sehingga kepala lebih tenang saat beristirahat.",
                'views_count' => 420,
            ],
            [
                'author_id' => $ananthaUserId,
                'title' => 'Strategi Mengelola Burnout dan Tekanan Kerja Agar Tetap Sehat',
                'category' => 'Stres Berat',
                'featured_image' => 'images/articles/burnout-kerja-sehat.svg',
                'published_at' => now()->subDays(4),
                'excerpt' => 'Panduan memulihkan energi mental akibat beban deadline, lembur, dan tuntutan pekerjaan berulang.',
                'content' => "Burnout dan stres kerja terjadi ketika tuntutan pekerjaan atau perkuliahan terus melampaui kapasitas pemulihan fisik dan psikologis seseorang.\n\n1. **Prioritas tugas realistis**\nPecah target besar menjadi daftar harian terukur dan komunikasikan tenggat dengan tim.\n\n2. **Jeda pemulihan berkala**\nAmbil istirahat singkat 5-10 menit setiap 90 menit bekerja guna menurunkan ketegangan otot leher dan pikiran.\n\n3. **Batasan waktu istirahat**\nJaga durasi tidur 7-8 jam agar regulasi emosi tidak mudah meledak keesokan hari.",
                'views_count' => 380,
            ],
            [
                'author_id' => $ananthaUserId,
                'title' => 'Mengenali Gejala Depresi Berat dan Langkah Mendapatkan Dukungan Klinis',
                'category' => 'Depresi',
                'featured_image' => 'images/articles/depresi-dukungan-klinis.svg',
                'published_at' => now()->subDays(5),
                'excerpt' => 'Memahami tanda awal kelelahan emosional mendalam, rasa hampa berkepanjangan, dan pentingnya pendampingan psikolog klinis.',
                'content' => "Perasaan hampa yang menetap berminggu-minggu, kehilangan minat terhadap aktivitas yang biasa disukai, gangguan tidur drastis, serta keputusasaan merupakan sinyal penting untuk segera mencari pendampingan psikolog klinis.\n\n1. **Akui kondisi secara jujur tanpa menyalahkan diri**\nDepresi bukan tanda kelemahan pribadi, melainkan kondisi psikologis yang dapat ditangani secara profesional.\n\n2. **Bangun komunikasi dengan orang tepercaya**\nBeri tahu anggota keluarga atau sahabat terdekat agar Anda tidak menanggung beban emosional sendirian.\n\n3. **Jadwalkan asesmen psikologis**\nKonseling terarah membantu menyusun langkah pemulihan bertahap sesuai kebutuhan pribadi.",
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
}
