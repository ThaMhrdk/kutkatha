<?php

namespace Tests\Unit;

use App\Models\Psikolog;
use App\Models\Schedule;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    private RecommendationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RecommendationService();
    }

    public function test_encode_preferences_normalizes_inputs_and_adjusts_active_weights(): void
    {
        $both = $this->service->encodePreferences([
            'specialization' => '  Psikologi Klinis ',
            'consultation_type' => 'ONLINE',
            'k' => 3,
        ]);

        $this->assertSame('Psikologi Klinis', $both['specialization']);
        $this->assertSame('psikologi klinis', $both['specialization_normalized']);
        $this->assertSame('online', $both['consultation_type']);
        $this->assertTrue($both['has_preferences']);
        $this->assertSame(['specialization' => 0.65, 'consultation_type' => 0.35], $both['active_weights']);

        $onlySpec = $this->service->encodePreferences([
            'specialization' => 'Psikologi Keluarga',
            'consultation_type' => 'invalid-type',
        ]);

        $this->assertNull($onlySpec['consultation_type']);
        $this->assertSame(['specialization' => 1.0, 'consultation_type' => 0.0], $onlySpec['active_weights']);

        $onlyType = $this->service->encodePreferences([
            'consultation_type' => 'chat',
        ]);

        $this->assertNull($onlyType['specialization']);
        $this->assertSame(['specialization' => 0.0, 'consultation_type' => 1.0], $onlyType['active_weights']);
    }

    public function test_calculate_distance_computes_exact_weighted_categorical_mismatch(): void
    {
        $psikolog = $this->createVerifiedPsikolog(
            name: 'Anantha Klinis',
            email: 'anantha.unit@test.com',
            str: 'STR-UNIT-001',
            specialization: 'Psikologi Klinis',
            experienceYears: 8,
            rating: 4.9,
            types: ['online', 'chat']
        );

        $encodedExact = $this->service->encodePreferences([
            'specialization' => 'Psikologi Klinis',
            'consultation_type' => 'online',
        ]);
        $this->assertSame(0.0, $this->service->calculateDistance($encodedExact, $psikolog));

        $encodedSpecOnlyMatch = $this->service->encodePreferences([
            'specialization' => 'Psikologi Klinis',
            'consultation_type' => 'offline',
        ]);
        $this->assertSame(0.35, $this->service->calculateDistance($encodedSpecOnlyMatch, $psikolog));

        $encodedTypeOnlyMatch = $this->service->encodePreferences([
            'specialization' => 'Psikologi Keluarga',
            'consultation_type' => 'online',
        ]);
        $this->assertSame(0.65, $this->service->calculateDistance($encodedTypeOnlyMatch, $psikolog));

        $encodedMismatchAll = $this->service->encodePreferences([
            'specialization' => 'Psikologi Keluarga',
            'consultation_type' => 'offline',
        ]);
        $this->assertSame(1.0, $this->service->calculateDistance($encodedMismatchAll, $psikolog));
    }

    public function test_get_top_k_ranks_verified_psychologists_with_deterministic_tie_breakers(): void
    {
        $exactMatch = $this->createVerifiedPsikolog(
            name: 'Psikolog Exact',
            email: 'exact@test.com',
            str: 'STR-RANK-001',
            specialization: 'Psikologi Klinis',
            experienceYears: 8,
            rating: 4.9,
            types: ['online', 'chat']
        );

        $specMatchOnly = $this->createVerifiedPsikolog(
            name: 'Psikolog Spec Only',
            email: 'spec@test.com',
            str: 'STR-RANK-002',
            specialization: 'Psikologi Klinis',
            experienceYears: 6,
            rating: 4.7,
            types: ['offline']
        );

        $typeMatchHighRating = $this->createVerifiedPsikolog(
            name: 'Psikolog Type High',
            email: 'typehigh@test.com',
            str: 'STR-RANK-003',
            specialization: 'Psikologi Anak & Remaja',
            experienceYears: 5,
            rating: 4.8,
            types: ['online']
        );

        $typeMatchLowerRating = $this->createVerifiedPsikolog(
            name: 'Psikolog Type Low',
            email: 'typelow@test.com',
            str: 'STR-RANK-004',
            specialization: 'Psikologi Keluarga',
            experienceYears: 10,
            rating: 4.5,
            types: ['online']
        );

        // Kandidat pending tidak boleh masuk rekomendasi meskipun jaraknya 0
        $pendingUser = User::create([
            'name' => 'Psikolog Pending',
            'email' => 'pending@test.com',
            'password' => bcrypt('password'),
            'role' => 'psikolog',
            'is_active' => true,
        ]);
        Psikolog::create([
            'user_id' => $pendingUser->id,
            'str_number' => 'STR-RANK-PENDING',
            'specialization' => 'Psikologi Klinis',
            'experience_years' => 12,
            'consultation_fee' => 120000,
            'verification_status' => 'pending',
            'average_rating' => 5.0,
        ]);

        $top3 = $this->service->getTopK([
            'specialization' => 'Psikologi Klinis',
            'consultation_type' => 'online',
        ], 3);

        $this->assertCount(3, $top3);
        $this->assertSame($exactMatch->id, $top3[0]['psikolog']->id);
        $this->assertSame(0.0, $top3[0]['distance']);
        $this->assertSame(100.0, $top3[0]['similarity_score']);
        $this->assertSame('Sangat Cocok', $top3[0]['match_label']);

        $this->assertSame($specMatchOnly->id, $top3[1]['psikolog']->id);
        $this->assertSame(0.35, $top3[1]['distance']);
        $this->assertSame('Cukup Cocok', $top3[1]['match_label']);

        // Jarak sama-sama 0.65 -> tie-breaker average_rating memenangkan rating 4.8 dibanding 4.5
        $this->assertSame($typeMatchHighRating->id, $top3[2]['psikolog']->id);
        $this->assertSame(0.65, $top3[2]['distance']);
        $this->assertSame('Alternatif Terdekat', $top3[2]['match_label']);

        $this->assertNotContains($typeMatchLowerRating->id, $top3->pluck('psikolog.id')->all());
    }

    /**
     * @param array<int, string> $types
     */
    private function createVerifiedPsikolog(
        string $name,
        string $email,
        string $str,
        string $specialization,
        int $experienceYears,
        float $rating,
        array $types
    ): Psikolog {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => 'psikolog',
            'is_active' => true,
        ]);

        $psikolog = Psikolog::create([
            'user_id' => $user->id,
            'str_number' => $str,
            'specialization' => $specialization,
            'experience_years' => $experienceYears,
            'consultation_fee' => 150000,
            'verification_status' => 'verified',
            'verified_at' => now(),
            'average_rating' => $rating,
        ]);

        foreach ($types as $idx => $type) {
            Schedule::create([
                'psikolog_id' => $psikolog->id,
                'date' => now()->addDays(2 + $idx)->toDateString(),
                'start_time' => sprintf('%02d:00:00', 9 + $idx),
                'end_time' => sprintf('%02d:00:00', 10 + $idx),
                'consultation_type' => $type,
                'location' => $type === 'offline' ? 'Tenggarong' : null,
                'is_available' => true,
            ]);
        }

        return $psikolog;
    }
}
