<?php

namespace Database\Seeders;

use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder idempoten khusus demo & pengujian modul Akun, Pencarian, dan Booking (KNN).
 * Aman dijalankan berulang kali dan tidak mengubah DatabaseSeeder bawaan tim.
 */
class KnnPsikologDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'dika@kutkatha.com'],
            [
                'name' => 'Dika',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081234567891',
                'address' => 'Kutai Kartanegara, Kalimantan Timur',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $psikologProfiles = [
            [
                'name' => 'Muhammad Anantha Mahardika, M.Psi',
                'email' => 'anantha@kutkatha.com',
                'str_number' => 'STR-PSI-2024001',
                'specialization' => 'Psikologi Klinis',
                'experience_years' => 8,
                'consultation_fee' => 150000,
                'average_rating' => 4.90,
                'bio' => 'Psikolog klinis dengan pengalaman 8 tahun menangani depresi, kecemasan, dan gangguan mood.',
                'education' => 'S2 Psikologi Klinis - Universitas Indonesia',
                'certifications' => 'CBT Practitioner Certificate, HIMPSI Klinis Aktif',
                'schedule_types' => ['online', 'chat'],
            ],
            [
                'name' => 'Hani Nadia Hendra, M.Psi',
                'email' => 'hani@kutkatha.com',
                'str_number' => 'STR-PSI-2024002',
                'specialization' => 'Psikologi Anak & Remaja',
                'experience_years' => 5,
                'consultation_fee' => 125000,
                'average_rating' => 4.80,
                'bio' => 'Fokus pada perkembangan anak dan remaja, termasuk masalah belajar, perilaku, dan emosional.',
                'education' => 'S2 Psikologi Perkembangan - Universitas Airlangga',
                'certifications' => 'Certified Child & Adolescent Counselor',
                'schedule_types' => ['online', 'offline'],
            ],
            [
                'name' => 'Mumpuni Nur Idzati, M.Psi',
                'email' => 'mumpuni@kutkatha.com',
                'str_number' => 'STR-PSI-2024003',
                'specialization' => 'Psikologi Keluarga',
                'experience_years' => 10,
                'consultation_fee' => 175000,
                'average_rating' => 4.70,
                'bio' => 'Pakar konseling keluarga dan pernikahan untuk membantu komunikasi dan resolusi konflik.',
                'education' => 'S3 Psikologi Keluarga - Universitas Gadjah Mada',
                'certifications' => 'Certified Marriage & Family Therapist',
                'schedule_types' => ['offline'],
            ],
            [
                'name' => 'Dr. Sari Wijaya, M.Psi',
                'email' => 'sari.klinis@kutkatha.com',
                'str_number' => 'STR-PSI-2024004',
                'specialization' => 'Psikologi Klinis',
                'experience_years' => 6,
                'consultation_fee' => 140000,
                'average_rating' => 4.70,
                'bio' => 'Menangani kecemasan dewasa, manajemen stres kerja, dan pemulihan burnout.',
                'education' => 'S2 Psikologi Klinis - Universitas Padjadjaran',
                'certifications' => 'Mindfulness-Based Stress Reduction Facilitator',
                'schedule_types' => ['offline', 'chat'],
            ],
            [
                'name' => 'Budi Santoso, M.Psi',
                'email' => 'budi.industri@kutkatha.com',
                'str_number' => 'STR-PSI-2024005',
                'specialization' => 'Psikologi Industri & Organisasi',
                'experience_years' => 7,
                'consultation_fee' => 135000,
                'average_rating' => 4.60,
                'bio' => 'Konseling karier, kesiapan kerja, serta keseimbangan kehidupan profesional.',
                'education' => 'S2 Psikologi Profesi - Universitas Airlangga',
                'certifications' => 'Industrial Organizational Assessment Specialist',
                'schedule_types' => ['online'],
            ],
        ];

        $baseDate = now()->addDays(2);

        foreach ($psikologProfiles as $profileIndex => $profile) {
            $user = User::firstOrCreate(
                ['email' => $profile['email']],
                [
                    'name' => $profile['name'],
                    'password' => Hash::make('password'),
                    'role' => 'psikolog',
                    'phone' => '0812555000' . ($profileIndex + 1),
                    'address' => 'Kutai Kartanegara, Kalimantan Timur',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $psikolog = Psikolog::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'str_number' => $profile['str_number'],
                    'specialization' => $profile['specialization'],
                    'bio' => $profile['bio'],
                    'education' => $profile['education'],
                    'certifications' => $profile['certifications'],
                    'experience_years' => $profile['experience_years'],
                    'consultation_fee' => $profile['consultation_fee'],
                    'verification_status' => 'verified',
                    'verified_at' => now(),
                    'average_rating' => $profile['average_rating'],
                ]
            );

            $psikolog->update([
                'specialization' => $profile['specialization'],
                'education' => $profile['education'],
                'certifications' => $profile['certifications'],
                'verification_status' => 'verified',
                'verified_at' => $psikolog->verified_at ?? now(),
                'average_rating' => (float) $psikolog->getRawOriginal('average_rating') > 0
                    ? $psikolog->getRawOriginal('average_rating')
                    : $profile['average_rating'],
            ]);

            foreach ($profile['schedule_types'] as $slotIndex => $consultationType) {
                $slotDate = $baseDate->copy()->addDays($slotIndex)->toDateString();
                $startHour = 9 + ($slotIndex * 2);
                $startTime = sprintf('%02d:00:00', $startHour);
                $endTime = sprintf('%02d:00:00', $startHour + 1);

                Schedule::firstOrCreate(
                    [
                        'psikolog_id' => $psikolog->id,
                        'date' => $slotDate,
                        'start_time' => $startTime,
                    ],
                    [
                        'end_time' => $endTime,
                        'consultation_type' => $consultationType,
                        'location' => $consultationType === 'offline' ? 'RSUD AM Parikesit Tenggarong' : null,
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}
