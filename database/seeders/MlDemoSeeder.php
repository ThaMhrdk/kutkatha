<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Booking;
use App\Models\ForumTopic;
use App\Models\Payment;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MlDemoSeeder extends Seeder
{
    /**
     * Mengisi data demo wadah Naive Bayes (idempoten & aman dijalankan berulang)
     * tanpa menghapus data yang sudah ada di basis data.
     */
    public function run(): void
    {
        $sentimentService = app(NaiveBayesSentimentService::class);

        // 1. Lengkapi sentiment_label pada topik forum eksisting yang masih kosong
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

        // 2. Tambahkan artikel edukasi representatif untuk blok rekomendasi (FR-11)
        $psikolog = Psikolog::with('user')->first();
        $authorId = $psikolog?->user_id ?? User::where('role', 'psikolog')->value('id');

        if ($authorId !== null) {
            $demoArticles = [
                [
                    'title' => 'Cara Mengatasi Overthinking dan Kecemasan Berlebih Sehari-hari',
                    'category' => 'Kecemasan',
                    'excerpt' => 'Langkah praktis menenangkan pikiran saat panik dan overthinking melanda.',
                    'content' => "Kecemasan berlebih dan overthinking sering muncul ketika pikiran terus memprediksi skenario terburuk. Untuk memutus siklus ini, cobalah teknik grounding 5-4-3-2-1, atur napas diafragma selama empat detik, catat kekhawatiran di jurnal sebelum tidur, dan konsultasikan ke psikolog bila gejala berlangsung lebih dari dua minggu.",
                    'views_count' => 420,
                ],
                [
                    'title' => 'Strategi Mengelola Burnout dan Tekanan Kerja Agar Tetap Produktif',
                    'category' => 'Stres Berat',
                    'excerpt' => 'Panduan memulihkan energi mental akibat beban deadline dan lembur berulang.',
                    'content' => "Burnout dan stres berat terjadi ketika tuntutan pekerjaan atau perkuliahan melampaui kapasitas pemulihan diri. Atasi dengan membagi tugas menjadi prioritas kecil, menetapkan batas jam kerja yang sehat, mengambil jeda mikro setiap 90 menit, serta memastikan kualitas istirahat malam tetap terjaga.",
                    'views_count' => 380,
                ],
                [
                    'title' => 'Mengenali Gejala Depresi Berat dan Langkah Mendapatkan Dukungan Klinis',
                    'category' => 'Depresi',
                    'excerpt' => 'Memahami tanda awal kelelahan emosional mendalam dan pentingnya pendampingan profesional.',
                    'content' => "Perasaan hampa berkepanjangan, kehilangan minat terhadap hal yang biasa disukai, dan keputusasaan merupakan sinyal penting untuk segera mencari pendampingan psikolog klinis. Jangan memikul beban emosional sendirian; hubungi tenaga profesional atau orang tepercaya agar penanganan dapat dilakukan sedini mungkin.",
                    'views_count' => 460,
                ],
            ];

            foreach ($demoArticles as $articleData) {
                $slug = Str::slug($articleData['title']);
                Article::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'author_id' => $authorId,
                        'title' => $articleData['title'],
                        'excerpt' => $articleData['excerpt'],
                        'content' => $articleData['content'],
                        'category' => $articleData['category'],
                        'status' => 'published',
                        'published_at' => now(),
                        'views_count' => $articleData['views_count'],
                    ]
                );
            }
        }

        // 3. Jika tabel bookings masih kosong, buat 3 sampel triase sentimen (FR-07 & FR-02)
        if (Booking::count() === 0) {
            $patient = User::where('email', 'dika@kutkatha.com')->first()
                ?? User::where('role', 'user')->first();

            $targetPsikolog = Psikolog::whereHas('user', function ($query): void {
                $query->where('email', 'anantha@kutkatha.com');
            })->first() ?? $psikolog;

            if ($patient !== null && $targetPsikolog !== null) {
                $existingFutureCount = Schedule::where('psikolog_id', $targetPsikolog->id)
                    ->where('is_available', true)
                    ->whereDate('date', '>=', now()->toDateString())
                    ->count();

                if ($existingFutureCount < 6) {
                    $slotTemplates = [
                        ['offset' => 1, 'start' => '09:00', 'end' => '10:00', 'type' => 'chat'],
                        ['offset' => 1, 'start' => '14:00', 'end' => '15:00', 'type' => 'online'],
                        ['offset' => 2, 'start' => '09:00', 'end' => '10:00', 'type' => 'chat'],
                        ['offset' => 2, 'start' => '14:00', 'end' => '15:00', 'type' => 'offline'],
                        ['offset' => 3, 'start' => '09:00', 'end' => '10:00', 'type' => 'chat'],
                        ['offset' => 3, 'start' => '14:00', 'end' => '15:00', 'type' => 'online'],
                    ];

                    foreach ($slotTemplates as $tpl) {
                        Schedule::firstOrCreate(
                            [
                                'psikolog_id' => $targetPsikolog->id,
                                'date' => now()->addDays($tpl['offset'])->toDateString(),
                                'start_time' => $tpl['start'],
                            ],
                            [
                                'end_time' => $tpl['end'],
                                'consultation_type' => $tpl['type'],
                                'is_available' => true,
                            ]
                        );
                    }
                }

                $availableSlots = Schedule::where('psikolog_id', $targetPsikolog->id)
                    ->where('is_available', true)
                    ->whereDate('date', '>=', now()->toDateString())
                    ->orderBy('date')
                    ->orderBy('start_time')
                    ->take(3)
                    ->get();

                $sampleComplaints = [
                    [
                        'complaint' => 'Saya merasa sangat hampa, putus asa, dan kehilangan harapan menjalani aktivitas akhir-akhir ini.',
                        'payment_status' => 'paid',
                    ],
                    [
                        'complaint' => 'Beban deadline dan lembur kerja menumpuk membuat saya mengalami burnout dan kelelahan berat.',
                        'payment_status' => 'paid',
                    ],
                    [
                        'complaint' => 'Saya sering panik, jantung berdebar, overthinking, dan sulit tidur setiap malam.',
                        'payment_status' => 'pending',
                    ],
                ];

                DB::transaction(function () use ($availableSlots, $sampleComplaints, $patient, $targetPsikolog, $sentimentService): void {
                    foreach ($availableSlots as $index => $slot) {
                        if (!isset($sampleComplaints[$index])) {
                            break;
                        }

                        $item = $sampleComplaints[$index];
                        $classification = $sentimentService->classifyComplaint($item['complaint']);

                        $booking = Booking::create([
                            'user_id' => $patient->id,
                            'schedule_id' => $slot->id,
                            'status' => 'pending',
                            'complaint' => $item['complaint'],
                            'sentiment_label' => $classification['sentiment_label'],
                            'priority_score' => $classification['priority_score'],
                            'notes' => 'Sampel demo triase sentimen Naive Bayes (Dummy ML)',
                        ]);

                        Payment::create([
                            'booking_id' => $booking->id,
                            'amount' => $targetPsikolog->consultation_fee,
                            'payment_method' => 'transfer',
                            'status' => $item['payment_status'],
                            'paid_at' => $item['payment_status'] === 'paid' ? now() : null,
                        ]);

                        $slot->update(['is_available' => false]);
                    }
                });
            }
        }
    }
}
