<?php

namespace App\Services;

use App\Models\Psikolog;
use Illuminate\Support\Collection;

/**
 * Service Layer untuk sistem rekomendasi psikolog berbasis algoritma
 * K-Nearest Neighbors (KNN) menggunakan Weighted Categorical Mismatch Distance.
 *
 * Referensi rancangan (Modul Akun, Pencarian, dan Booking - Hani Nadia Hendra):
 * - Rumus jarak: D(q, p) = sum(w_j * delta(q_j, p_j)), dengan delta = 0 jika cocok dan 1 jika berbeda.
 * - Atribut utama: spesialisasi psikolog (w1 = 0.65) dan tipe konsultasi tersedia (w2 = 0.35).
 * - Tie-breaker saat jarak sama: ketersediaan slot, average_rating, experience_years, dan id.
 * - Ruang lingkup: murni pemeringkatan kemiripan profil (bukan diagnosis klinis).
 */
class RecommendationService
{
    public const DEFAULT_K = 3;
    public const DEFAULT_SPECIALIZATION_WEIGHT = 0.65;
    public const DEFAULT_CONSULTATION_TYPE_WEIGHT = 0.35;

    /**
     * Tipe konsultasi yang didukung oleh tabel schedules.
     *
     * @var array<int, string>
     */
    public const ALLOWED_CONSULTATION_TYPES = ['online', 'offline', 'chat'];

    /**
     * Status booking aktif yang mengunci slot jadwal (termasuk status rescheduled).
     *
     * @var array<int, string>
     */
    private const ACTIVE_BOOKING_STATUSES = ['pending', 'confirmed', 'rescheduled', 'completed'];

    private int $k;
    private float $specializationWeight;
    private float $consultationTypeWeight;

    public function __construct(
        int $k = self::DEFAULT_K,
        float $specializationWeight = self::DEFAULT_SPECIALIZATION_WEIGHT,
        float $consultationTypeWeight = self::DEFAULT_CONSULTATION_TYPE_WEIGHT
    ) {
        $this->k = max(1, min(20, $k));

        $wSpec = max(0.0, $specializationWeight);
        $wType = max(0.0, $consultationTypeWeight);
        $totalWeight = $wSpec + $wType;

        if ($totalWeight <= 0.0) {
            $this->specializationWeight = self::DEFAULT_SPECIALIZATION_WEIGHT;
            $this->consultationTypeWeight = self::DEFAULT_CONSULTATION_TYPE_WEIGHT;
        } else {
            $this->specializationWeight = round($wSpec / $totalWeight, 4);
            $this->consultationTypeWeight = round($wType / $totalWeight, 4);
        }
    }

    public function getK(): int
    {
        return $this->k;
    }

    /**
     * @return array{specialization: float, consultation_type: float}
     */
    public function getWeights(): array
    {
        return [
            'specialization' => $this->specializationWeight,
            'consultation_type' => $this->consultationTypeWeight,
        ];
    }

    /**
     * Ringkasan konfigurasi algoritma KNN untuk respons API, view, dan pengujian.
     *
     * @return array<string, mixed>
     */
    public function getModelMetadata(): array
    {
        return [
            'algorithm' => 'K-Nearest Neighbors (Weighted Categorical Distance)',
            'default_k' => $this->k,
            'weights' => $this->getWeights(),
            'attributes' => ['specialization', 'consultation_type'],
            'tie_breakers' => ['available_slots_count', 'average_rating', 'experience_years'],
            'scope_note' => 'Pemeringkatan kemiripan profil psikolog berbasis preferensi (non-diagnostik).',
        ];
    }

    /**
     * Menormalisasi input preferensi pengguna menjadi vektor fitur terstruktur + bobot aktif.
     *
     * @param array<string, mixed> $preferences
     * @return array<string, mixed>
     */
    public function encodePreferences(array $preferences): array
    {
        $rawSpecialization = $preferences['specialization']
            ?? $preferences['pref_specialization']
            ?? null;
        $specialization = is_string($rawSpecialization) ? trim($rawSpecialization) : '';
        $specialization = $specialization !== '' ? $specialization : null;
        $specializationNormalized = $specialization !== null ? mb_strtolower($specialization) : null;

        $rawType = $preferences['consultation_type']
            ?? $preferences['pref_consultation_type']
            ?? null;
        $typeNormalized = is_string($rawType) ? mb_strtolower(trim($rawType)) : null;
        $consultationType = ($typeNormalized !== null && in_array($typeNormalized, self::ALLOWED_CONSULTATION_TYPES, true))
            ? $typeNormalized
            : null;

        $requestedK = isset($preferences['k']) && is_numeric($preferences['k'])
            ? (int) $preferences['k']
            : $this->k;
        $k = max(1, min(20, $requestedK));

        if ($specializationNormalized !== null && $consultationType !== null) {
            $activeWeights = [
                'specialization' => $this->specializationWeight,
                'consultation_type' => $this->consultationTypeWeight,
            ];
        } elseif ($specializationNormalized !== null) {
            $activeWeights = [
                'specialization' => 1.0,
                'consultation_type' => 0.0,
            ];
        } elseif ($consultationType !== null) {
            $activeWeights = [
                'specialization' => 0.0,
                'consultation_type' => 1.0,
            ];
        } else {
            $activeWeights = [
                'specialization' => 0.0,
                'consultation_type' => 0.0,
            ];
        }

        return [
            'specialization' => $specialization,
            'specialization_normalized' => $specializationNormalized,
            'consultation_type' => $consultationType,
            'k' => $k,
            'has_preferences' => $specializationNormalized !== null || $consultationType !== null,
            'active_weights' => $activeWeights,
        ];
    }

    /**
     * Mengambil daftar tipe konsultasi unik yang masih memiliki slot mendatang tersedia.
     *
     * @return array<int, string>
     */
    public function extractAvailableConsultationTypes(Psikolog $psychologist): array
    {
        return $this->getAvailableScheduleSummary($psychologist)['types'];
    }

    /**
     * Menghitung jarak Weighted Categorical Mismatch D(q, p) pada rentang [0.0, 1.0].
     * Nilai 0.0 menunjukkan seluruh preferensi cocok sempurna.
     *
     * @param array<string, mixed> $encodedPreferences
     * @param array<int, string>|null $availableTypes
     */
    public function calculateDistance(
        array $encodedPreferences,
        Psikolog $psychologist,
        ?array $availableTypes = null
    ): float {
        $encoded = $this->ensureEncodedPreferences($encodedPreferences);
        $types = $availableTypes ?? $this->extractAvailableConsultationTypes($psychologist);

        $wSpec = (float) ($encoded['active_weights']['specialization'] ?? 0.0);
        $wType = (float) ($encoded['active_weights']['consultation_type'] ?? 0.0);

        $deltaSpec = 0.0;
        if ($wSpec > 0.0) {
            $deltaSpec = $this->isSpecializationMatched(
                $encoded['specialization_normalized'],
                $psychologist->specialization
            ) ? 0.0 : 1.0;
        }

        $deltaType = 0.0;
        if ($wType > 0.0) {
            $requestedType = $encoded['consultation_type'];
            $deltaType = ($requestedType !== null && in_array($requestedType, $types, true)) ? 0.0 : 1.0;
        }

        return round(($wSpec * $deltaSpec) + ($wType * $deltaType), 4);
    }

    /**
     * Menghasilkan penjelasan lengkap kemiripan profil psikolog untuk ditampilkan di UI/API.
     *
     * @param array<string, mixed> $encodedPreferences
     * @param array<int, string>|null $availableTypes
     * @return array<string, mixed>
     */
    public function explainMatch(
        array $encodedPreferences,
        Psikolog $psychologist,
        ?array $availableTypes = null,
        ?int $availableSlotsCount = null
    ): array {
        $encoded = $this->ensureEncodedPreferences($encodedPreferences);

        if ($availableTypes === null || $availableSlotsCount === null) {
            $summary = $this->getAvailableScheduleSummary($psychologist);
            $availableTypes = $availableTypes ?? $summary['types'];
            $availableSlotsCount = $availableSlotsCount ?? $summary['slots_count'];
        }

        $distance = $this->calculateDistance($encoded, $psychologist, $availableTypes);
        $similarityScore = round((1.0 - $distance) * 100, 1);

        $matchedSpecialization = $encoded['specialization_normalized'] !== null
            ? $this->isSpecializationMatched($encoded['specialization_normalized'], $psychologist->specialization)
            : null;

        $matchedConsultationType = $encoded['consultation_type'] !== null
            ? in_array($encoded['consultation_type'], $availableTypes, true)
            : null;

        $matchLabel = match (true) {
            $distance <= 0.2 => 'Sangat Cocok',
            $distance <= 0.5 => 'Cukup Cocok',
            default => 'Alternatif Terdekat',
        };

        $matchReasons = [];
        if ($matchedSpecialization === true) {
            $matchReasons[] = 'Spesialisasi sesuai (' . ($psychologist->specialization ?? '-') . ')';
        } elseif ($matchedSpecialization === false) {
            $matchReasons[] = 'Spesialisasi alternatif (' . ($psychologist->specialization ?? '-') . ')';
        }

        if ($matchedConsultationType === true) {
            $matchReasons[] = 'Tersedia tipe ' . ucfirst((string) $encoded['consultation_type']);
        } elseif ($matchedConsultationType === false) {
            $matchReasons[] = $availableSlotsCount > 0
                ? 'Tipe tersedia: ' . implode(', ', array_map('ucfirst', $availableTypes))
                : 'Belum ada slot jadwal tersedia untuk tipe pilihan';
        }

        if (!$encoded['has_preferences']) {
            $matchReasons[] = 'Peringkat berdasarkan ketersediaan jadwal, rating, dan pengalaman';
        }

        return [
            'distance' => $distance,
            'similarity_score' => $similarityScore,
            'matched_specialization' => $matchedSpecialization,
            'matched_consultation_type' => $matchedConsultationType,
            'available_consultation_types' => $availableTypes,
            'available_slots_count' => $availableSlotsCount,
            'match_label' => $matchLabel,
            'match_reasons' => $matchReasons,
        ];
    }

    /**
     * Memeringkatkan seluruh kandidat psikolog terverifikasi dari jarak terdekat hingga terjauh.
     *
     * @param Collection<int, Psikolog> $profiles
     * @param array<string, mixed> $preferences
     * @return Collection<int, array<string, mixed>>
     */
    public function rankCandidates(Collection $profiles, array $preferences): Collection
    {
        $encoded = $this->encodePreferences($preferences);

        $evaluated = $profiles
            ->filter(fn ($profile) => $profile instanceof Psikolog && $profile->verification_status === 'verified')
            ->map(function (Psikolog $psikolog) use ($encoded): array {
                $summary = $this->getAvailableScheduleSummary($psikolog);
                $explanation = $this->explainMatch(
                    $encoded,
                    $psikolog,
                    $summary['types'],
                    $summary['slots_count']
                );

                return array_merge([
                    'psikolog' => $psikolog,
                ], $explanation);
            })
            ->values()
            ->all();

        usort($evaluated, function (array $a, array $b): int {
            // 1. Jarak KNN terkecil lebih diutamakan
            $distanceCmp = $a['distance'] <=> $b['distance'];
            if ($distanceCmp !== 0) {
                return $distanceCmp;
            }

            // 2. Kandidat yang memiliki slot jadwal aktif lebih diutamakan
            $hasSlotA = $a['available_slots_count'] > 0 ? 1 : 0;
            $hasSlotB = $b['available_slots_count'] > 0 ? 1 : 0;
            if ($hasSlotA !== $hasSlotB) {
                return $hasSlotB <=> $hasSlotA;
            }

            // 3. Average rating tertinggi (mendukung nilai DB atau rating feedback nyata)
            $ratingA = (float) $a['psikolog']->average_rating;
            $ratingB = (float) $b['psikolog']->average_rating;
            $ratingCmp = $ratingB <=> $ratingA;
            if ($ratingCmp !== 0) {
                return $ratingCmp;
            }

            // 4. Pengalaman praktik terlama
            $expCmp = (int) $b['psikolog']->experience_years <=> (int) $a['psikolog']->experience_years;
            if ($expCmp !== 0) {
                return $expCmp;
            }

            // 5. Tie-breaker deterministik berdasarkan ID terendah
            return (int) $a['psikolog']->id <=> (int) $b['psikolog']->id;
        });

        $ranked = [];
        foreach ($evaluated as $index => $item) {
            $item['rank'] = $index + 1;
            $ranked[] = $item;
        }

        return collect($ranked);
    }

    /**
     * Mengambil Top-K rekomendasi psikolog terbaik berdasarkan preferensi pengguna.
     *
     * @param array<string, mixed> $preferences
     * @param Collection<int, Psikolog>|null $candidates
     * @return Collection<int, array<string, mixed>>
     */
    public function getTopK(array $preferences, ?int $k = null, ?Collection $candidates = null): Collection
    {
        $encoded = $this->encodePreferences($preferences);
        $limit = max(1, min(20, $k ?? (int) $encoded['k']));

        if ($candidates === null) {
            $today = now()->toDateString();
            $candidates = Psikolog::with([
                'user',
                'schedules' => function ($query) use ($today) {
                    $query->whereDate('date', '>=', $today)
                        ->where('is_available', true)
                        ->whereDoesntHave('bookings', function ($bookingQuery) {
                            $bookingQuery->whereIn('status', self::ACTIVE_BOOKING_STATUSES);
                        })
                        ->orderBy('date')
                        ->orderBy('start_time');
                },
            ])
                ->where('verification_status', 'verified')
                ->get();
        }

        return $this->rankCandidates($candidates, $encoded)
            ->take($limit)
            ->values();
    }

    /**
     * Memastikan parameter preferensi sudah melewati encodePreferences().
     *
     * @param array<string, mixed> $preferences
     * @return array<string, mixed>
     */
    private function ensureEncodedPreferences(array $preferences): array
    {
        if (array_key_exists('active_weights', $preferences) && array_key_exists('specialization_normalized', $preferences)) {
            return $preferences;
        }

        return $this->encodePreferences($preferences);
    }

    private function isSpecializationMatched(?string $preferredNormalized, ?string $candidateSpecialization): bool
    {
        if ($preferredNormalized === null || $preferredNormalized === '') {
            return true;
        }

        $candidateNormalized = mb_strtolower(trim((string) $candidateSpecialization));
        if ($candidateNormalized === '') {
            return false;
        }

        return $candidateNormalized === $preferredNormalized
            || str_contains($candidateNormalized, $preferredNormalized)
            || str_contains($preferredNormalized, $candidateNormalized);
    }

    /**
     * Mengumpulkan tipe konsultasi unik dan jumlah slot mendatang yang belum ter-booking.
     *
     * @return array{types: array<int, string>, slots_count: int}
     */
    private function getAvailableScheduleSummary(Psikolog $psychologist): array
    {
        $today = now()->toDateString();

        if ($psychologist->relationLoaded('schedules')) {
            $schedules = $psychologist->schedules->filter(function ($schedule) use ($today) {
                $scheduleDate = $schedule->date instanceof \Carbon\CarbonInterface
                    ? $schedule->date->toDateString()
                    : substr((string) $schedule->date, 0, 10);

                if ($scheduleDate < $today || !$schedule->is_available) {
                    return false;
                }

                if ($schedule->relationLoaded('bookings')) {
                    return !$schedule->bookings->contains(
                        fn ($booking) => in_array($booking->status, self::ACTIVE_BOOKING_STATUSES, true)
                    );
                }

                return !$schedule->bookings()
                    ->whereIn('status', self::ACTIVE_BOOKING_STATUSES)
                    ->exists();
            });
        } else {
            $schedules = $psychologist->schedules()
                ->whereDate('date', '>=', $today)
                ->where('is_available', true)
                ->whereDoesntHave('bookings', function ($bookingQuery) {
                    $bookingQuery->whereIn('status', self::ACTIVE_BOOKING_STATUSES);
                })
                ->get();
        }

        $types = $schedules
            ->pluck('consultation_type')
            ->filter(fn ($type) => is_string($type) && in_array($type, self::ALLOWED_CONSULTATION_TYPES, true))
            ->unique()
            ->sort()
            ->values()
            ->all();

        return [
            'types' => $types,
            'slots_count' => $schedules->count(),
        ];
    }
}
