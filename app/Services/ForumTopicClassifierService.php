<?php

namespace App\Services;

/**
 * Klasifikator kategori topik forum komunitas KutKatha menggunakan
 * pembobotan TF-IDF dan Multinomial Naive Bayes dengan Laplace Smoothing (alpha = 1.0).
 *
 * Baseline Semester 5 menggunakan korpus terkurasi berlabel untuk 5 kategori baku platform.
 */
class ForumTopicClassifierService
{
    public const CATEGORIES = [
        'Kecemasan',
        'Hubungan',
        'Karir',
        'Keluarga',
        'Tips & Motivasi',
    ];

    private const ALPHA = 1.0;

    private const STOPWORDS = [
        'dan', 'yang', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'ini', 'itu',
        'atau', 'juga', 'karena', 'sebagai', 'adalah', 'dalam', 'saya', 'aku', 'kamu',
        'anda', 'kita', 'mereka', 'sudah', 'telah', 'akan', 'bisa', 'dapat', 'tidak',
        'bukan', 'sangat', 'lebih', 'masih', 'saat', 'ketika', 'tentang', 'secara',
        'ada', 'oleh', 'agar', 'supaya', 'kalau', 'jika', 'namun', 'tetapi', 'sering',
        'merasa', 'rasa', 'hal', 'cara', 'apa', 'bagaimana', 'mengapa', 'kenapa',
    ];

    /**
     * Curated domain training snippets per standardized KutKatha forum category.
     *
     * @var array<string, array<int, string>>
     */
    private const TRAINING_CORPUS = [
        'Kecemasan' => [
            'cemas berlebihan jantung berdebar panik overthinking takut gelisah malam sulit tidur',
            'serangan panik sesak dada khawatir masa depan pikiran negatif insomnia cemas',
            'stres berat cemas sosial gugup gemetar menghadapi keramaian takut gagal',
            'overthinking setiap malam gelisah tidak tenang pikiran bercabang panik',
        ],
        'Hubungan' => [
            'pasangan pacar komunikasi bertengkar cemburu hubungan toxic putus cinta',
            'sulit percaya pasangan selingkuh konflik asmara jarak jauh ldr kecewa',
            'kesepian mencari pasangan pertemanan renggang sahabat menjauh tersinggung',
            'batasan sehat relationship konflik dengan teman dekat pasangan posesif',
        ],
        'Karir' => [
            'pekerjaan kantor atasan tekanan target kerja burnout resign gaji lembur',
            'bingung pilih karir wawancara kerja pengangguran skripsi kuliah semester akhir',
            'stres pekerjaan menumpuk konflik rekan kerja promosi karir tidak dihargai',
            'kelelahan kerja burnout kehilangan fokus produktivitas tugas kuliah magang',
        ],
        'Keluarga' => [
            'orang tua ayah ibu konflik keluarga kakak adik rumah tangga kurang harmonis',
            'tuntutan orang tua dibandingkan saudara masalah keluarga tekanan ekonomi rumah',
            'perceraian orang tua anak kurang perhatian pola asuh konflik mertua keluarga',
            'komunikasi dengan orang tua kaku pertengkaran di rumah tanggung jawab keluarga',
        ],
        'Tips & Motivasi' => [
            'tips menjaga kesehatan mental journaling meditasi pernapasan relaksasi rutin',
            'semangat bangkit motivasi diri kebiasaan positif bersyukur olahraga pagi',
            'panduan mengelola emosi teknik grounding mindfulness manajemen waktu sehat',
            'berbagi pengalaman sembuh tips self care afirmasi positif dukungan komunitas',
        ],
    ];

    /**
     * Classify a forum topic title and description into one of 5 standardized categories.
     *
     * @return array{
     *   predicted_category: string,
     *   confidence: float,
     *   scores: array<string, float>,
     *   matched_terms: array<int, string>,
     *   token_count: int,
     *   model_info: array<string, mixed>
     * }
     */
    public function classify(string $title, string $description): array
    {
        $combinedText = trim($title . ' ' . $title . ' ' . $description);
        $tokens = $this->tokenize($combinedText);

        $model = $this->buildModel();
        $vocabSize = max(1, count($model['vocab']));
        $logScores = [];

        foreach (self::CATEGORIES as $category) {
            $logProb = log($model['priors'][$category]);
            $denom = $model['total_tfidf'][$category] + (self::ALPHA * $vocabSize);

            foreach ($tokens as $token) {
                if (isset($model['idf'][$token])) {
                    $tf = $model['class_tfidf'][$category][$token] ?? 0.0;
                    $likelihood = ($tf + self::ALPHA) / $denom;
                    $logProb += log($likelihood);
                }
            }

            $logScores[$category] = $logProb;
        }

        // Fallback prior distribution when no known tokens matched
        if (empty($tokens)) {
            $logScores = [];
            foreach (self::CATEGORIES as $category) {
                $logScores[$category] = log(1.0 / count(self::CATEGORIES));
            }
        }

        $probabilities = $this->softmax($logScores);
        arsort($probabilities);

        $predictedCategory = (string) array_key_first($probabilities);
        $confidence = round((float) ($probabilities[$predictedCategory] ?? 0.2), 4);

        $matchedTerms = [];
        $topClassWeights = $model['class_tfidf'][$predictedCategory] ?? [];
        foreach (array_unique($tokens) as $tok) {
            if (($topClassWeights[$tok] ?? 0.0) > 0.0) {
                $matchedTerms[] = $tok;
            }
        }

        return [
            'predicted_category' => $predictedCategory,
            'confidence' => $confidence,
            'scores' => array_map(fn ($v) => round($v, 4), $probabilities),
            'matched_terms' => array_slice($matchedTerms, 0, 6),
            'token_count' => count($tokens),
            'model_info' => [
                'algorithm' => 'Multinomial Naive Bayes + TF-IDF',
                'smoothing_alpha' => self::ALPHA,
                'vocab_size' => count($model['vocab']),
                'categories' => self::CATEGORIES,
                'stage' => 'Semester 5 baseline (curated in-app corpus)',
            ],
        ];
    }

    /**
     * Preprocess and tokenize Indonesian input text into normalized keywords.
     *
     * @return array<int, string>
     */
    public function tokenize(string $text): array
    {
        $lower = mb_strtolower($text, 'UTF-8');
        $clean = preg_replace('/[^a-z0-9\s]/u', ' ', $lower) ?? '';
        $parts = preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $stopLookup = array_flip(self::STOPWORDS);
        $tokens = [];
        foreach ($parts as $word) {
            if (mb_strlen($word, 'UTF-8') < 3 || ctype_digit($word) || isset($stopLookup[$word])) {
                continue;
            }
            $tokens[] = $word;
        }

        return $tokens;
    }

    /**
     * Build in-memory TF-IDF weighted Naive Bayes counts from curated baseline corpus.
     *
     * @return array{
     *   priors: array<string, float>,
     *   vocab: array<string, int>,
     *   idf: array<string, float>,
     *   class_tfidf: array<string, array<string, float>>,
     *   total_tfidf: array<string, float>
     * }
     */
    private function buildModel(): array
    {
        $totalDocs = 0;
        $docTokensByClass = [];
        $docFreq = [];
        $vocab = [];

        foreach (self::TRAINING_CORPUS as $category => $docs) {
            $docTokensByClass[$category] = [];
            foreach ($docs as $docText) {
                $totalDocs++;
                $toks = $this->tokenize($docText);
                $docTokensByClass[$category][] = $toks;
                foreach (array_unique($toks) as $t) {
                    $vocab[$t] = 1;
                    $docFreq[$t] = ($docFreq[$t] ?? 0) + 1;
                }
            }
        }

        $idf = [];
        foreach ($vocab as $term => $_) {
            $df = $docFreq[$term] ?? 1;
            $idf[$term] = log((1.0 + $totalDocs) / (1.0 + $df)) + 1.0;
        }

        $priors = [];
        $classTfidf = [];
        $totalTfidf = [];

        foreach (self::CATEGORIES as $category) {
            $docs = $docTokensByClass[$category] ?? [];
            $priors[$category] = max(1, count($docs)) / max(1, $totalDocs);
            $classTfidf[$category] = [];
            $classSum = 0.0;

            foreach ($docs as $toks) {
                $docLen = max(1, count($toks));
                $counts = array_count_values($toks);
                foreach ($counts as $term => $cnt) {
                    $tf = $cnt / $docLen;
                    $w = $tf * ($idf[$term] ?? 1.0);
                    $classTfidf[$category][$term] = ($classTfidf[$category][$term] ?? 0.0) + $w;
                    $classSum += $w;
                }
            }

            $totalTfidf[$category] = $classSum;
        }

        return [
            'priors' => $priors,
            'vocab' => $vocab,
            'idf' => $idf,
            'class_tfidf' => $classTfidf,
            'total_tfidf' => $totalTfidf,
        ];
    }

    /**
     * Convert log-likelihood scores to normalized probabilities via log-sum-exp trick.
     *
     * @param  array<string, float>  $logScores
     * @return array<string, float>
     */
    private function softmax(array $logScores): array
    {
        $maxLog = max($logScores);
        $expScores = [];
        $sumExp = 0.0;

        foreach ($logScores as $cat => $val) {
            $e = exp($val - $maxLog);
            $expScores[$cat] = $e;
            $sumExp += $e;
        }

        $probs = [];
        foreach ($expScores as $cat => $e) {
            $probs[$cat] = $sumExp > 0.0 ? $e / $sumExp : 0.2;
        }

        return $probs;
    }
}
