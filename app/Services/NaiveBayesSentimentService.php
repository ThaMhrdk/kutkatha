<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Booking;
use App\Models\ForumTopic;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Service Layer untuk klasifikasi sentimen dan rekomendasi berbasis Machine Learning
 * (Multinomial Naive Bayes + TF-IDF).
 *
 * Arsitektur Architectural Scaffolding (Semester 5 -> Semester 6):
 * - Saat ini (Semester 5): seluruh method memakai rule/keyword dummy bahasa Indonesia
 *   dengan kontrak input/output yang identik terhadap model produksi.
 * - Pada Semester 6: cukup ganti logika internal pada classifyComplaint() (misalnya
 *   memanggil layanan inferensi Python via Http::post('http://127.0.0.1:5000/predict', ['text' => $text])
 *   atau model TF-IDF + Multinomial Naive Bayes terlatih) tanpa mengubah skema DB,
 *   Controller, Route, maupun Blade Template.
 */
class NaiveBayesSentimentService
{
    public const CLASS_DEPRESI = 'Depresi/Mendesak';
    public const CLASS_STRES = 'Stres Berat';
    public const CLASS_KECEMASAN = 'Kecemasan';
    public const CLASS_UMUM = 'Umum/Stabil';

    /**
     * Metadata kelas sentimen, skor prioritas awal, dan tampilan badge Bootstrap 5.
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
     * Kamus kata kunci dummy per kelas sesuai urutan tingkat urgensi.
     *
     * @var array<string, array<int, string>>
     */
    private const DUMMY_KEYWORDS = [
        self::CLASS_DEPRESI => [
            'depresi',
            'putus asa',
            'hampa',
            'bunuh diri',
            'menyakiti diri',
            'tidak berguna',
            'ingin mati',
            'menyerah',
            'mati rasa',
            'menangis terus',
            'kehilangan harapan',
            'terpuruk',
            'mendesak',
            'darurat',
        ],
        self::CLASS_STRES => [
            'stres',
            'stress',
            'burnout',
            'lembur',
            'beban',
            'kelelahan',
            'tertekan',
            'kewalahan',
            'deadline',
            'tugas menumpuk',
            'tekanan kerja',
            'tekanan kuliah',
            'pusing berat',
            'emosi meledak',
        ],
        self::CLASS_KECEMASAN => [
            'cemas',
            'kecemasan',
            'panik',
            'takut',
            'overthinking',
            'gelisah',
            'khawatir',
            'berdebar',
            'insomnia',
            'sulit tidur',
            'sesak',
            'fobia',
            'grogi',
            'was-was',
            'anxiety',
        ],
    ];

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
     * Mengklasifikasikan teks keluhan booking menjadi label sentimen dan skor prioritas.
     *
     * Catatan Semester 6:
     * Ganti isi method ini dengan pemanggilan model TF-IDF + Multinomial Naive Bayes
     * (misalnya `Http::post('http://127.0.0.1:5000/predict', ['text' => $text])`)
     * dengan tetap menjaga key array kembalian berikut.
     *
     * @return array{
     *     sentiment_label: string,
     *     priority_score: float,
     *     confidence_percent: int,
     *     badge_class: string,
     *     badge_style: string,
     *     is_dummy: bool
     * }
     */
    public function classifyComplaint(?string $text): array
    {
        $normalized = Str::lower(trim((string) $text));
        $detectedLabel = self::CLASS_UMUM;

        if ($normalized !== '') {
            foreach (self::DUMMY_KEYWORDS as $label => $keywords) {
                foreach ($keywords as $keyword) {
                    if (str_contains($normalized, $keyword)) {
                        $detectedLabel = $label;
                        break 2;
                    }
                }
            }
        }

        $meta = self::badgeMeta($detectedLabel);

        return [
            'sentiment_label' => $detectedLabel,
            'priority_score' => $meta['priority_score'],
            'confidence_percent' => (int) round($meta['priority_score'] * 100),
            'badge_class' => $meta['badge_class'],
            'badge_style' => $meta['badge_style'],
            'is_dummy' => true,
        ];
    }

    /**
     * Mengkategorikan topik diskusi forum secara otomatis dari judul dan isi pertanyaan.
     *
     * Catatan Semester 6:
     * Dapat langsung memanggil endpoint inferensi Naive Bayes yang sama dengan classifyComplaint().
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
                'is_dummy' => true,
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
            'is_dummy' => true,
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
