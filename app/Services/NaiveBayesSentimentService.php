<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Booking;
use App\Models\ForumTopic;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Service Layer untuk klasifikasi sentimen dan rekomendasi berbasis Machine Learning
 * (Multinomial Naive Bayes + Pembobotan TF-IDF).
 *
 * Arsitektur Inferensi 2-Lapis Terlatih (Non-Dummy):
 * 1. Primary: Memanggil layanan inferensi Python Flask (ml/app.py) menggunakan pipeline
 *    scikit-learn TfidfVectorizer (n-gram 1..2) + MultinomialNB(alpha=1.0) & Sastrawi.
 * 2. Fallback Matematis: Menghitung langsung vektor TF-IDF + posterior log-likelihood
 *    Multinomial Naive Bayes di PHP berdasarkan parameter model terlatih pada
 *    storage/app/ml/naive_bayes_model.json yang diekspor dari scikit-learn.
 */
class NaiveBayesSentimentService
{
    public const CLASS_DEPRESI = 'Depresi/Mendesak';
    public const CLASS_STRES = 'Stres Berat';
    public const CLASS_KECEMASAN = 'Kecemasan';
    public const CLASS_UMUM = 'Umum/Stabil';

    /**
     * Metadata kelas sentimen dan tampilan badge Bootstrap 5.
     *
     * @var array<string, array{priority_score: float, badge_class: string, badge_style: string, color_name: string}>
     */
    private const CLASS_METADATA = [
        self::CLASS_DEPRESI => [
            'priority_score' => 0.91,
            'badge_class' => 'badge bg-danger',
            'badge_style' => '',
            'color_name' => 'Merah',
        ],
        self::CLASS_STRES => [
            'priority_score' => 0.82,
            'badge_class' => 'badge text-white',
            'badge_style' => 'background-color: #fd7e14;',
            'color_name' => 'Oranye',
        ],
        self::CLASS_KECEMASAN => [
            'priority_score' => 0.78,
            'badge_class' => 'badge bg-warning text-dark',
            'badge_style' => '',
            'color_name' => 'Kuning',
        ],
        self::CLASS_UMUM => [
            'priority_score' => 0.60,
            'badge_class' => 'badge bg-success',
            'badge_style' => '',
            'color_name' => 'Hijau',
        ],
    ];

    /**
     * Cache parameter model terlatih yang dimuat dari JSON agar hemat I/O per proses PHP.
     *
     * @var array<string, mixed>|null
     */
    private static ?array $cachedModelParams = null;

    /**
     * Daftar urutan kelas sentimen resmi dari urgensi tertinggi ke terendah.
     *
     * @return array<int, string>
     */
    public static function classes(): array
    {
        return [
            self::CLASS_DEPRESI,
            self::CLASS_STRES,
            self::CLASS_KECEMASAN,
            self::CLASS_UMUM,
        ];
    }

    /**
     * Mengambil metadata badge untuk suatu label sentimen.
     *
     * @return array{label: string, priority_score: float, badge_class: string, badge_style: string, color_name: string}
     */
    public static function badgeMeta(?string $label): array
    {
        if ($label !== null && isset(self::CLASS_METADATA[$label])) {
            return array_merge(['label' => $label], self::CLASS_METADATA[$label]);
        }

        return [
            'label' => $label ?: 'Belum Diklasifikasi',
            'priority_score' => 0.0,
            'badge_class' => 'badge bg-secondary',
            'badge_style' => '',
            'color_name' => 'Abu-abu',
        ];
    }

    /**
     * Merender HTML badge Bootstrap 5 untuk label sentimen dan opsional skor prioritas.
     */
    public static function renderBadge(?string $label, ?float $score = null): string
    {
        if ($label === null || trim($label) === '') {
            return '<span class="badge bg-secondary">Belum Diklasifikasi</span>';
        }

        $meta = self::badgeMeta($label);
        $styleAttr = $meta['badge_style'] !== ''
            ? ' style="' . e($meta['badge_style']) . '"'
            : '';

        $scoreText = $score !== null
            ? ' (' . (int) round($score * 100) . '%)'
            : '';

        return '<span class="' . e($meta['badge_class']) . '"' . $styleAttr . '>'
            . e($label) . $scoreText
            . '</span>';
    }

    /**
     * Menghasilkan ekspresi SQL standar (kompatibel MySQL & SQLite) untuk mengurutkan
     * tingkat urgensi sentimen dari tertinggi (Depresi/Mendesak) ke terendah.
     */
    public static function sentimentOrderSql(string $column = 'sentiment_label'): string
    {
        $safeColumn = preg_replace('/[^a-zA-Z0-9_.]/', '', $column) ?: 'sentiment_label';

        return "CASE {$safeColumn} "
            . "WHEN '" . self::CLASS_DEPRESI . "' THEN 4 "
            . "WHEN '" . self::CLASS_STRES . "' THEN 3 "
            . "WHEN '" . self::CLASS_KECEMASAN . "' THEN 2 "
            . "WHEN '" . self::CLASS_UMUM . "' THEN 1 "
            . 'ELSE 0 END DESC';
    }

    /**
     * Mengklasifikasikan teks keluhan booking atau topik forum menggunakan model terlatih
     * Multinomial Naive Bayes + TF-IDF.
     *
     * @return array{
     *     sentiment_label: string,
     *     priority_score: float,
     *     confidence_percent: int,
     *     probabilities?: array<string, float>,
     *     badge_class: string,
     *     badge_style: string,
     *     is_dummy: bool,
     *     model_source: string
     * }
     */
    public function classifyComplaint(?string $text): array
    {
        $cleanInput = trim((string) $text);

        if ($cleanInput === '') {
            return $this->formatPredictionResult(
                self::CLASS_UMUM,
                0.50,
                'trained_mnb_tfidf_empty'
            );
        }

        // Lapis 1: Layanan inferensi Python Flask (Sastrawi + scikit-learn Pipeline)
        if ((bool) config('services.ml.enabled', true)) {
            $mlUrl = rtrim((string) config('services.ml.url', 'http://127.0.0.1:5000'), '/');
            try {
                $response = Http::connectTimeout(1)
                    ->timeout(2)
                    ->acceptJson()
                    ->post("{$mlUrl}/predict", ['text' => $cleanInput]);

                if ($response->successful()) {
                    $payload = $response->json();
                    $label = $payload['sentiment_label'] ?? null;
                    $score = isset($payload['priority_score']) ? (float) $payload['priority_score'] : null;

                    if ($label !== null && isset(self::CLASS_METADATA[$label]) && $score !== null) {
                        return $this->formatPredictionResult(
                            $label,
                            $score,
                            (string) ($payload['model_source'] ?? 'python_flask_mnb_tfidf'),
                            is_array($payload['probabilities'] ?? null) ? $payload['probabilities'] : []
                        );
                    }
                }
            } catch (\Throwable $e) {
                // Jika server Flask belum menyala atau dalam mode test terisolasi, lanjut ke model JSON terlatih di PHP
            }
        }

        // Lapis 2: Perhitungan matematis TF-IDF + Multinomial Naive Bayes di PHP dari bobot terlatih
        return $this->classifyWithTrainedJson($cleanInput);
    }

    /**
     * Mengkategorikan topik diskusi forum secara otomatis dari judul dan isi pertanyaan.
     */
    public function categorizeForumTopic(string $title, ?string $description = null): string
    {
        $combinedText = trim($title . ' ' . ($description ?? ''));
        $result = $this->classifyComplaint($combinedText);

        return $result['sentiment_label'];
    }

    /**
     * Merekomendasikan artikel edukasi kesehatan mental untuk pengguna berdasarkan
     * histori label sentimen keluhan booking atau topik forum terakhir.
     *
     * @return array{
     *     articles: Collection<int, Article>,
     *     sentiment_label: ?string,
     *     reason: string,
     *     clinical_reason: ?string,
     *     is_fallback: bool,
     *     is_dummy: bool
     * }
     */
    public function recommendArticlesForUser(?User $user, int $limit = 3): array
    {
        $label = $this->resolveUserLatestSentiment($user);

        if ($label !== null) {
            [$categories, $keywords] = $this->articleMappingForSentiment($label);

            $articles = Article::with('author')
                ->published()
                ->where(function ($query) use ($categories, $keywords) {
                    $query->whereIn('category', $categories);
                    foreach ($keywords as $keyword) {
                        $like = '%' . $keyword . '%';
                        $query->orWhere('title', 'like', $like)
                            ->orWhere('excerpt', 'like', $like)
                            ->orWhere('content', 'like', $like);
                    }
                })
                ->orderByDesc('views_count')
                ->orderByDesc('published_at')
                ->take($limit)
                ->get();

            if ($articles->count() < $limit) {
                $existingIds = $articles->pluck('id')->all();
                $supplement = Article::with('author')
                    ->published()
                    ->when($existingIds !== [], fn ($q) => $q->whereNotIn('id', $existingIds))
                    ->orderByDesc('views_count')
                    ->orderByDesc('published_at')
                    ->take($limit - $articles->count())
                    ->get();

                $articles = $articles->concat($supplement);
            }

            return [
                'articles' => $articles,
                'sentiment_label' => $label,
                'reason' => 'Bacaan pilihan yang disesuaikan dengan kebutuhan Anda saat ini',
                'clinical_reason' => "Berdasarkan keluhan terakhir Anda \u{2192} {$label}",
                'is_fallback' => false,
                'is_dummy' => false,
            ];
        }

        $fallbackArticles = Article::with('author')
            ->published()
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->take($limit)
            ->get();

        return [
            'articles' => $fallbackArticles,
            'sentiment_label' => null,
            'reason' => 'Rekomendasi Populer untuk Menjaga Keseimbangan Mental',
            'clinical_reason' => null,
            'is_fallback' => true,
            'is_dummy' => false,
        ];
    }

    /**
     * Menghitung klasifikasi teks secara matematis (Sublinear TF-IDF unigram/bigram +
     * Log Prior + MultinomialNB Posterior Softmax) menggunakan artefak model terlatih.
     */
    private function classifyWithTrainedJson(string $text): array
    {
        $model = $this->loadModelParams();
        if ($model === null) {
            return $this->formatPredictionResult(self::CLASS_UMUM, 0.50, 'trained_mnb_tfidf_missing');
        }

        $lowered = mb_strtolower(trim($text), 'UTF-8');
        $cleaned = preg_replace('/[^a-z0-9\s]/', ' ', $lowered) ?? '';
        $rawTokens = preg_split('/\s+/', trim($cleaned), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $stopwords = array_flip($model['stopwords'] ?? []);
        $stemCache = $model['stem_cache'] ?? [];

        $stems = [];
        foreach ($rawTokens as $tok) {
            if (strlen($tok) <= 1 || isset($stopwords[$tok])) {
                continue;
            }
            $stemmed = $stemCache[$tok] ?? $this->fallbackStem($tok, $model['vocabulary'] ?? []);
            if ($stemmed !== '' && !isset($stopwords[$stemmed])) {
                $stems[] = $stemmed;
            }
        }

        if ($stems === []) {
            return $this->formatPredictionResult(self::CLASS_UMUM, 0.50, 'trained_mnb_tfidf_php');
        }

        $ngrams = $stems;
        $stemCount = count($stems);
        for ($i = 0; $i < $stemCount - 1; $i++) {
            $ngrams[] = $stems[$i] . ' ' . $stems[$i + 1];
        }

        $vocabulary = $model['vocabulary'] ?? [];
        $tf = [];
        foreach ($ngrams as $gram) {
            if (isset($vocabulary[$gram])) {
                $idx = (int) $vocabulary[$gram];
                $tf[$idx] = ($tf[$idx] ?? 0) + 1;
            }
        }

        if ($tf === []) {
            return $this->formatPredictionResult(self::CLASS_UMUM, 0.50, 'trained_mnb_tfidf_php');
        }

        $idf = $model['idf'] ?? [];
        $tfidfVec = [];
        $normSq = 0.0;
        foreach ($tf as $idx => $count) {
            $weight = (1.0 + log((float) $count)) * (float) ($idf[$idx] ?? 1.0);
            $tfidfVec[$idx] = $weight;
            $normSq += $weight * $weight;
        }

        $norm = sqrt($normSq);
        if ($norm > 0.0) {
            foreach ($tfidfVec as $idx => $w) {
                $tfidfVec[$idx] = $w / $norm;
            }
        }

        $classes = $model['classes'] ?? [];
        $classLogPrior = $model['class_log_prior'] ?? [];
        $featureLogProb = $model['feature_log_prob'] ?? [];

        $jointLogLikelihood = [];
        foreach ($classes as $cIdx => $className) {
            $score = (float) ($classLogPrior[$cIdx] ?? 0.0);
            $rowProb = $featureLogProb[$cIdx] ?? [];
            foreach ($tfidfVec as $featIdx => $val) {
                $score += $val * (float) ($rowProb[$featIdx] ?? 0.0);
            }
            $jointLogLikelihood[$cIdx] = $score;
        }

        $maxLog = max($jointLogLikelihood);
        $expSum = 0.0;
        $exps = [];
        foreach ($jointLogLikelihood as $cIdx => $val) {
            $e = exp($val - $maxLog);
            $exps[$cIdx] = $e;
            $expSum += $e;
        }

        $probabilities = [];
        $bestClass = self::CLASS_UMUM;
        $bestProb = 0.0;
        foreach ($classes as $cIdx => $className) {
            $prob = $expSum > 0.0 ? ($exps[$cIdx] / $expSum) : 0.25;
            $probabilities[$className] = round($prob, 4);
            if ($prob > $bestProb) {
                $bestProb = $prob;
                $bestClass = $className;
            }
        }

        return $this->formatPredictionResult(
            $bestClass,
            round($bestProb, 4),
            'trained_mnb_tfidf_php',
            $probabilities
        );
    }

    /**
     * Fallback stemming ringan untuk token baru di luar kamus latih agar tetap cocok dengan kosakata TF-IDF.
     *
     * @param array<string, int> $vocabulary
     */
    private function fallbackStem(string $token, array $vocabulary): string
    {
        if (isset($vocabulary[$token])) {
            return $token;
        }

        foreach (['lah', 'kah', 'pun', 'nya', 'ku', 'mu'] as $suffix) {
            if (str_ends_with($token, $suffix) && strlen($token) > strlen($suffix) + 3) {
                $cand = substr($token, 0, -strlen($suffix));
                if (isset($vocabulary[$cand])) {
                    return $cand;
                }
            }
        }

        foreach (['meng', 'meny', 'mem', 'men', 'ber', 'ter', 'per', 'pe', 'di', 'ke', 'se'] as $prefix) {
            if (str_starts_with($token, $prefix) && strlen($token) > strlen($prefix) + 3) {
                $cand = substr($token, strlen($prefix));
                if (isset($vocabulary[$cand])) {
                    return $cand;
                }
            }
        }

        return $token;
    }

    /**
     * Memuat parameter model Naive Bayes + TF-IDF dari storage/app/ml/naive_bayes_model.json.
     *
     * @return array<string, mixed>|null
     */
    private function loadModelParams(): ?array
    {
        if (self::$cachedModelParams !== null) {
            return self::$cachedModelParams;
        }

        $candidates = [
            storage_path('app/ml/naive_bayes_model.json'),
            base_path('ml/models/naive_bayes_model.json'),
        ];

        $path = null;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $path = $candidate;
                break;
            }
        }

        if ($path === null) {
            return null;
        }

        $raw = file_get_contents($path);
        if ($raw === false) {
            return null;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return null;
        }

        self::$cachedModelParams = $decoded;

        return self::$cachedModelParams;
    }

    /**
     * Menyusun payload hasil klasifikasi yang konsisten di seluruh controller dan view.
     *
     * @param array<string, float> $probabilities
     * @return array{
     *     sentiment_label: string,
     *     priority_score: float,
     *     confidence_percent: int,
     *     probabilities: array<string, float>,
     *     badge_class: string,
     *     badge_style: string,
     *     is_dummy: bool,
     *     model_source: string
     * }
     */
    private function formatPredictionResult(
        string $label,
        float $score,
        string $source,
        array $probabilities = []
    ): array {
        $meta = self::badgeMeta($label);
        $clamped = max(0.0, min(1.0, round($score, 4)));

        return [
            'sentiment_label' => $label,
            'priority_score' => $clamped,
            'confidence_percent' => (int) round($clamped * 100),
            'probabilities' => $probabilities,
            'badge_class' => $meta['badge_class'],
            'badge_style' => $meta['badge_style'],
            'is_dummy' => false,
            'model_source' => $source,
        ];
    }

    /**
     * Menentukan label sentimen terakhir milik pengguna dari booking atau forum.
     */
    private function resolveUserLatestSentiment(?User $user): ?string
    {
        if ($user === null) {
            return null;
        }

        $bookingLabel = Booking::where('user_id', $user->id)
            ->whereNotNull('sentiment_label')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->value('sentiment_label');

        if ($bookingLabel !== null && trim($bookingLabel) !== '') {
            return $bookingLabel;
        }

        $forumLabel = ForumTopic::where('user_id', $user->id)
            ->whereNotNull('sentiment_label')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->value('sentiment_label');

        return ($forumLabel !== null && trim($forumLabel) !== '') ? $forumLabel : null;
    }

    /**
     * Memetakan kelas sentimen Naive Bayes ke kategori dan kata kunci artikel relevan.
     *
     * @return array{0: array<int, string>, 1: array<int, string>}
     */
    private function articleMappingForSentiment(string $label): array
    {
        return match ($label) {
            self::CLASS_DEPRESI => [
                ['Depresi', 'Kesehatan Mental'],
                ['depresi', 'profesional', 'bantuan', 'mood', 'dukungan'],
            ],
            self::CLASS_STRES => [
                ['Stres Berat', 'Tips & Trik', 'Karir'],
                ['stres', 'stress', 'burnout', 'mindfulness', 'kerja', 'relaksasi'],
            ],
            self::CLASS_KECEMASAN => [
                ['Kecemasan', 'Tips & Trik', 'Kesehatan Mental'],
                ['cemas', 'kecemasan', 'overthinking', 'panik', 'napas', 'tidur'],
            ],
            default => [
                ['Kesehatan Mental', 'Tips & Trik', 'Hubungan', 'Pendidikan'],
                ['kesehatan mental', 'mindfulness', 'keseimbangan'],
            ],
        };
    }
}
