<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'consultation_id',
        'user_id',
        'rating',
        'comment',
        'is_anonymous',
    ];

    protected $casts = [
        'id' => 'integer',
        'consultation_id' => 'integer',
        'user_id' => 'integer',
        'rating' => 'integer',
        'is_anonymous' => 'boolean',
    ];

    protected static function booted(): void
    {
        $syncPsikologRating = function (self $feedback): void {
            $feedback->consultation?->booking?->schedule?->psikolog?->recalculateRatingStats();
        };

        static::saved($syncPsikologRating);
        static::deleted($syncPsikologRating);
    }

    // Relationships
    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getStarsHtmlAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->rating
                ? '<i class="fas fa-star text-warning"></i>'
                : '<i class="far fa-star text-warning"></i>';
        }
        return $stars;
    }
}
