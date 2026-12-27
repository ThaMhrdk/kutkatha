<?php

namespace Tests\Unit;

use App\Services\ForumTopicClassifierService;
use Tests\TestCase;

class ForumTopicClassifierServiceTest extends TestCase
{
    public function test_classifies_all_five_standardized_kutkatha_forum_categories(): void
    {
        $service = new ForumTopicClassifierService();

        $cases = [
            'Kecemasan' => [
                'Serangan panik dan cemas berlebihan malam hari',
                'Saya sering overthinking jantung berdebar takut dan sulit tidur gelisah.',
            ],
            'Hubungan' => [
                'Bertengkar terus dengan pasangan jarak jauh',
                'Komunikasi dengan pacar renggang dan cemburu toxic membuat kecewa.',
            ],
            'Karir' => [
                'Stres pekerjaan menumpuk dan burnout kantor',
                'Tekanan atasan dan target kerja lembur membuat fokus pekerjaan menurun ingin resign.',
            ],
            'Keluarga' => [
                'Konflik komunikasi dengan orang tua di rumah',
                'Tuntutan ayah ibu sering membandingkan dengan saudara menimbulkan masalah keluarga.',
            ],
            'Tips & Motivasi' => [
                'Tips menjaga kesehatan mental dengan journaling pagi',
                'Berbagi panduan meditasi mindfulness pernapasan dan afirmasi positif untuk bangkit.',
            ],
        ];

        foreach ($cases as $expectedCategory => [$title, $description]) {
            $result = $service->classify($title, $description);

            $this->assertSame($expectedCategory, $result['predicted_category']);
            $this->assertGreaterThan(0.25, $result['confidence']);
            $this->assertCount(5, $result['scores']);
            $this->assertNotEmpty($result['matched_terms']);
            $this->assertSame('Multinomial Naive Bayes + TF-IDF', $result['model_info']['algorithm']);
        }
    }

    public function test_handles_empty_or_unknown_tokens_gracefully_with_normalized_probabilities(): void
    {
        $service = new ForumTopicClassifierService();

        $result = $service->classify('...', '123 45');

        $this->assertContains($result['predicted_category'], ForumTopicClassifierService::CATEGORIES);
        $this->assertEqualsWithDelta(1.0, array_sum($result['scores']), 0.01);
        $this->assertSame(0, $result['token_count']);
    }
}
