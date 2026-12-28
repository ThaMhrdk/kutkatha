<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ChatMessage;
use App\Models\Consultation;
use App\Models\Feedback;
use App\Models\ForumTopic;
use App\Models\Payment;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MlDemoSeeder extends Seeder
{
    /**
     * Mengisi skenario lengkap lintas status & kelas triase Multinomial Naive Bayes
     * menggunakan data realistis masyarakat & psikolog Kutai Kartanegara (idempoten).
     */
    public function run(): void
    {
        $sentimentService = app(NaiveBayesSentimentService::class);

        // Pastikan topik forum yang belum terklasifikasi segera diproses oleh model ML
        ForumTopic::whereNull('sentiment_label')
            ->orWhere('sentiment_label', '')
            ->get()
            ->each(function (ForumTopic $topic) use ($sentimentService): void {
                $topic->update([
                    'sentiment_label' => $sentimentService->categorizeForumTopic(
                        $topic->title,
                        $topic->description
                    ),
                ]);
            });

        $dika = User::where('email', 'dika@kutkatha.com')->first() ?? User::where('role', 'user')->first();
        $nadia = User::where('email', 'nadia@kutkatha.com')->first() ?? $dika;
        $rizky = User::where('email', 'rizky@kutkatha.com')->first() ?? $dika;
        $putri = User::where('email', 'putri@kutkatha.com')->first() ?? $dika;
        $budi = User::where('email', 'budi@kutkatha.com')->first() ?? $dika;

        $anantha = Psikolog::whereHas('user', fn ($q) => $q->where('email', 'anantha@kutkatha.com'))->first()
            ?? Psikolog::first();

        if ($dika === null || $anantha === null) {
            return;
        }

        // Jika belum ada booking sama sekali, siapkan 7 booking realistis mencakup semua kebutuhan demo & pengujian
        if (Booking::count() === 0) {
            $slots = Schedule::where('psikolog_id', $anantha->id)
                ->where('is_available', true)
                ->whereDate('date', '>=', now()->toDateString())
                ->orderBy('date')
                ->orderBy('start_time')
                ->take(8)
                ->get();

            $scenarios = [
                // 0. Dika: pending + paid (siap uji Cancel / Reschedule / Konfirmasi)
                [
                    'user' => $dika,
                    'status' => 'pending',
                    'payment_status' => 'paid',
                    'complaint' => 'Beban deadline tugas akhir kuliah dan pekerjaan paruh waktu membuat saya burnout serta sering merasa kelelahan.',
                    'notes' => 'Mohon jadwal konseling via chat sesuai ketersediaan sore.',
                ],
                // 1. Dika: pending + paid kedua (untuk uji Reschedule via Web UI setelah #0 mungkin dibatalkan saat Selenium!)
                [
                    'user' => $dika,
                    'status' => 'pending',
                    'payment_status' => 'paid',
                    'complaint' => 'Saya ingin menata ulang jadwal istirahat, target studi semester lima, dan keseimbangan aktivitas harian.',
                    'notes' => 'Sesi evaluasi rutinitas mahasiswa di Tenggarong.',
                ],
                // 2. Nadia: pending + paid berprioritas tertinggi (Depresi/Mendesak -> urutan #1 antrian Psikolog & siap Konfirmasi!)
                [
                    'user' => $nadia,
                    'status' => 'pending',
                    'payment_status' => 'paid',
                    'complaint' => 'Saya merasa sangat hampa, putus asa, menangis setiap malam, dan sempat muncul pikiran untuk menyakiti diri sendiri.',
                    'notes' => 'Membutuhkan prioritas pendampingan klinis segera.',
                ],
                // 3. Rizky: pending + UNPAID (Kecemasan -> untuk uji penolakan konfirmasi belum lunas!)
                [
                    'user' => $rizky,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'complaint' => 'Jantung saya sering berdebar kencang, overthinking, panik mendadak, dan sulit tidur setiap malam menjelang ujian.',
                    'notes' => 'Menunggu verifikasi transfer pembayaran.',
                ],
                // 4. Dika: confirmed + ONGOING consultation (untuk uji Chat User/Psikolog & modal Selesaikan Konsultasi!)
                [
                    'user' => $dika,
                    'status' => 'confirmed',
                    'payment_status' => 'paid',
                    'complaint' => 'Akhir-akhir ini sering kewalahan menghadapi tenggat proyek lapangan dan jam tidur kurang teratur.',
                    'notes' => 'Sesi chat berlangsung bersama Psikolog Anantha.',
                    'consultation' => 'ongoing',
                ],
                // 5. Dika: completed WITHOUT feedback (untuk uji Menerima Hasil Konseling & Memberi Feedback Bintang!)
                [
                    'user' => $dika,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'complaint' => 'Sulit berkonsentrasi dan merasa cemas berlebihan sebelum berbicara di seminar kampus.',
                    'notes' => 'Konsultasi sesi pertama telah rampung.',
                    'consultation' => 'completed_no_feedback',
                ],
                // 6. Budi: completed WITH feedback (memperkaya statistik riwayat selesai & rating psikolog!)
                [
                    'user' => $budi,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'complaint' => 'Mengalami kelelahan kerja lembur di Muara Badak sehingga emosi mudah meledak saat pulang ke rumah.',
                    'notes' => 'Konsultasi manajemen stres pekerja industri.',
                    'consultation' => 'completed_with_feedback',
                ],
            ];

            DB::transaction(function () use ($slots, $scenarios, $anantha, $sentimentService): void {
                foreach ($scenarios as $idx => $item) {
                    if (!isset($slots[$idx])) {
                        break;
                    }
                    $slot = $slots[$idx];
                    $classification = $sentimentService->classifyComplaint($item['complaint']);

                    $booking = Booking::create([
                        'user_id' => $item['user']->id,
                        'schedule_id' => $slot->id,
                        'status' => $item['status'],
                        'confirmed_at' => in_array($item['status'], ['confirmed', 'completed']) ? now()->subHours(6) : null,
                        'complaint' => $item['complaint'],
                        'sentiment_label' => $classification['sentiment_label'],
                        'priority_score' => $classification['priority_score'],
                        'notes' => $item['notes'],
                    ]);

                    Payment::create([
                        'booking_id' => $booking->id,
                        'amount' => $anantha->consultation_fee,
                        'payment_method' => 'transfer',
                        'status' => $item['payment_status'],
                        'paid_at' => $item['payment_status'] === 'paid' ? now()->subHours(7) : null,
                    ]);

                    $slot->update(['is_available' => false]);

                    $cMode = $item['consultation'] ?? null;
                    if ($cMode === 'ongoing') {
                        $consultation = Consultation::create([
                            'booking_id' => $booking->id,
                            'status' => 'ongoing',
                            'started_at' => now()->subMinutes(20),
                        ]);
                        ChatMessage::create([
                            'consultation_id' => $consultation->id,
                            'sender_id' => $item['user']->id,
                            'message' => 'Selamat siang Dok, seminggu ini jam tidur saya masih kurang teratur karena beban proyek.',
                        ]);
                        ChatMessage::create([
                            'consultation_id' => $consultation->id,
                            'sender_id' => $anantha->user_id,
                            'message' => 'Selamat siang Anantha, terima kasih sudah melapor. Mari kita telaah pemicu beban harian dan pola istirahat Anda.',
                        ]);
                    } elseif (in_array($cMode, ['completed_no_feedback', 'completed_with_feedback'])) {
                        $consultation = Consultation::create([
                            'booking_id' => $booking->id,
                            'status' => 'completed',
                            'summary' => 'Pasien menunjukkan indikasi kecemasan ringan dan kelelahan penyesuaian aktivitas kerja/kuliah selama dua pekan terakhir.',
                            'diagnosis' => 'Stres penyesuaian ringan dengan ketegangan situasional.',
                            'recommendation' => 'Terapkan latihan pernapasan diafragma 4-7-8 dua kali sehari, kurangi paparan gawai satu jam sebelum tidur, dan susun jadwal blok waktu realistis.',
                            'follow_up_notes' => 'Evaluasi perkembangan kualitas tidur setelah 7 hari.',
                            'next_session_date' => now()->addDays(7)->toDateString(),
                            'started_at' => now()->subDays(2),
                            'ended_at' => now()->subDays(2)->addMinutes(45),
                        ]);

                        ChatMessage::create([
                            'consultation_id' => $consultation->id,
                            'sender_id' => $item['user']->id,
                            'message' => 'Terima kasih atas sesi konseling hari ini Dok, sarannya sangat jelas.',
                        ]);

                        if ($cMode === 'completed_with_feedback') {
                            Feedback::create([
                                'consultation_id' => $consultation->id,
                                'user_id' => $item['user']->id,
                                'rating' => 5,
                                'comment' => 'Penjelasan psikolog sangat empatik, terstruktur, dan rekomendasi manajemen stres langsung bisa diterapkan.',
                                'is_anonymous' => false,
                            ]);
                        }
                    }
                }
            });
        }

        // Skenario 8..15 untuk meramaikan jadwal psikolog Hani, Mumpuni, & Siti dengan nama Kelas 01 (tanpa mengubah antrean #1..#7 Selenium!)
        $hani = Psikolog::whereHas('user', fn ($q) => $q->where('email', 'hani@kutkatha.com'))->first();
        $mumpuni = Psikolog::whereHas('user', fn ($q) => $q->where('email', 'mumpuni@kutkatha.com'))->first();
        $siti = Psikolog::whereHas('user', fn ($q) => $q->where('email', 'siti.rahma@kutkatha.com'))->first();

        $salsabila = User::where('email', 'salsabila.r@kutkatha.com')->first() ?? $putri;
        $azhar = User::where('email', 'azhar@kutkatha.com')->first() ?? $nadia;
        $michael = User::where('email', 'michael@kutkatha.com')->first() ?? $rizky;
        $nadine = User::where('email', 'nadine@kutkatha.com')->first() ?? $putri;
        $fikri = User::where('email', 'fikri@kutkatha.com')->first() ?? $budi;
        $vidia = User::where('email', 'vidia@kutkatha.com')->first() ?? $nadia;
        $alvin = User::where('email', 'alvin@kutkatha.com')->first() ?? $rizky;
        $riris = User::where('email', 'riris@kutkatha.com')->first() ?? $putri;

        if (Booking::count() <= 7 && ($hani || $mumpuni || $siti)) {
            $extraSpecs = [
                ['psi' => $hani, 'user' => $salsabila, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Sering mengalami kecemasan akademik menjelang responsi praktikum.', 'rating' => 5, 'fb' => 'Ibu Hani sangat sabar mendengarkan cerita saya dan memberi panduan pernapasan praktis.'],
                ['psi' => $hani, 'user' => $azhar, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Kesulitan membagi waktu belajar kelompok dan istirahat malam.', 'rating' => 5, 'fb' => 'Rekomendasi manajemen jadwal konseling langsung bisa saya terapkan di minggu yang sama.'],
                ['psi' => $hani, 'user' => $michael, 'status' => 'confirmed', 'payment' => 'paid', 'complaint' => 'Lelah berkepanjangan dan stres berat menyusun laporan proyek.', 'rating' => null, 'fb' => null],
                ['psi' => $mumpuni, 'user' => $nadine, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Ingin memperbaiki pola komunikasi hangat bersama keluarga di rumah.', 'rating' => 5, 'fb' => 'Konseling bersama Ibu Mumpuni terasa hangat dan penuh perspektif menenangkan.'],
                ['psi' => $mumpuni, 'user' => $fikri, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Menjaga ketenangan pikiran saat adaptasi lingkungan baru.', 'rating' => 5, 'fb' => 'Penjelasan sangat terstruktur dan mudah dipahami.'],
                ['psi' => $mumpuni, 'user' => $vidia, 'status' => 'pending', 'payment' => 'paid', 'complaint' => 'Overthinking saat malam hari dan sulit memulai tidur nyenyak.', 'rating' => null, 'fb' => null],
                ['psi' => $siti, 'user' => $alvin, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Burnout pekerjaan lapangan dan membutuhkan teknik relaksasi harian.', 'rating' => 5, 'fb' => 'Terima kasih Ibu Siti atas panduan peregangan dan batas kerja sehatnya.'],
                ['psi' => $siti, 'user' => $riris, 'status' => 'confirmed', 'payment' => 'paid', 'complaint' => 'Manajemen energi harian dan kestabilan fokus selama proyek.', 'rating' => null, 'fb' => null],
                ['psi' => $anantha, 'user' => $nadia, 'status' => 'confirmed', 'payment' => 'paid', 'complaint' => 'Butuh pendampingan manajemen kecemasan dan keseimbangan jadwal studi akhir.', 'rating' => null, 'fb' => null],
                ['psi' => $mumpuni, 'user' => $nadia, 'status' => 'completed', 'payment' => 'paid', 'complaint' => 'Konsultasi rutin pengelolaan stres akademik dan pola tidur berkualitas.', 'rating' => 5, 'fb' => 'Sesi konseling sangat membantu dan komunikatif dalam menyusun langkah pemulihan harian.'],
            ];

            DB::transaction(function () use ($extraSpecs, $sentimentService): void {
                $usedSlots = [];
                foreach ($extraSpecs as $item) {
                    $psi = $item['psi'];
                    if ($psi === null) {
                        continue;
                    }
                    $slot = Schedule::where('psikolog_id', $psi->id)
                        ->where('is_available', true)
                        ->whereDate('date', '>=', now()->toDateString())
                        ->whereNotIn('id', $usedSlots)
                        ->orderBy('date')
                        ->orderBy('start_time')
                        ->first();
                    if ($slot === null) {
                        continue;
                    }
                    $usedSlots[] = $slot->id;
                    $cls = $sentimentService->classifyComplaint($item['complaint']);

                    $b = Booking::create([
                        'user_id' => $item['user']->id,
                        'schedule_id' => $slot->id,
                        'status' => $item['status'],
                        'confirmed_at' => in_array($item['status'], ['confirmed', 'completed']) ? now()->subDays(1) : null,
                        'complaint' => $item['complaint'],
                        'sentiment_label' => $cls['sentiment_label'],
                        'priority_score' => $cls['priority_score'],
                        'notes' => 'Sesi konseling masyarakat Kutai Kartanegara.',
                    ]);

                    Payment::create([
                        'booking_id' => $b->id,
                        'amount' => $psi->consultation_fee,
                        'payment_method' => 'transfer',
                        'status' => $item['payment'],
                        'paid_at' => $item['payment'] === 'paid' ? now()->subDays(1) : null,
                    ]);

                    $slot->update(['is_available' => false]);

                    if ($item['status'] === 'confirmed') {
                        $c = Consultation::create([
                            'booking_id' => $b->id,
                            'status' => 'ongoing',
                            'started_at' => now()->subMinutes(15),
                        ]);
                        ChatMessage::create([
                            'consultation_id' => $c->id,
                            'sender_id' => $item['user']->id,
                            'message' => 'Selamat siang Dok, terima kasih sudah mengonfirmasi jadwal sesi hari ini.',
                        ]);
                    } elseif ($item['status'] === 'completed') {
                        $c = Consultation::create([
                            'booking_id' => $b->id,
                            'status' => 'completed',
                            'summary' => 'Sesi evaluasi klinis berjalan baik dan pasien memahami strategi regulasi emosi harian.',
                            'diagnosis' => 'Penyesuaian stres aktivitas rutin.',
                            'recommendation' => 'Lanjutkan latihan relaksasi harian dan evaluasi kemajuan tidur dalam 7 hari.',
                            'follow_up_notes' => 'Kontrol mandiri terjadwal bila diperlukan.',
                            'started_at' => now()->subDays(3),
                            'ended_at' => now()->subDays(3)->addMinutes(45),
                        ]);
                        if ($item['rating'] !== null) {
                            Feedback::create([
                                'consultation_id' => $c->id,
                                'user_id' => $item['user']->id,
                                'rating' => $item['rating'],
                                'comment' => $item['fb'],
                                'is_anonymous' => false,
                            ]);
                        }
                    }
                }
            });
        }
    }
}
