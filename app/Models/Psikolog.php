<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Psikolog extends Model
{
    use HasFactory;

    protected ?float $resolvedAverageRating = null;

    protected $fillable = [
        'user_id',
        'str_number',
        'specialization',
        'bio',
        'education',
        'certifications',
        'experience_years',
        'consultation_fee',
        'verification_status',
        'verified_at',
        'str_document',
        'certificate_document',
        'average_rating',
        'total_reviews',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'experience_years' => 'integer',
        'total_reviews' => 'integer',
        'verified_at' => 'datetime',
        'consultation_fee' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Helper methods
    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    public function isPending()
    {
        return $this->verification_status === 'pending';
    }

    public function recalculateRatingStats(): void
    {
        if (!$this->exists) {
            return;
        }

        $stats = DB::table('feedbacks')
            ->join('consultations', 'consultations.id', '=', 'feedbacks.consultation_id')
            ->join('bookings', 'bookings.id', '=', 'consultations.booking_id')
            ->join('schedules', 'schedules.id', '=', 'bookings.schedule_id')
            ->where('schedules.psikolog_id', $this->id)
            ->selectRaw('COUNT(feedbacks.id) as total_reviews, AVG(feedbacks.rating) as average_rating')
            ->first();

        $totalReviews = (int) ($stats->total_reviews ?? 0);
        $avgRating = $totalReviews > 0 ? round((float) $stats->average_rating, 1) : 0.0;

        $this->resolvedAverageRating = $avgRating;
        $this->forceFill([
            'average_rating' => $avgRating,
            'total_reviews' => $totalReviews,
        ])->saveQuietly();
    }

    public function getAverageRatingAttribute($value = null)
    {
        if ($this->resolvedAverageRating !== null) {
            return $this->resolvedAverageRating;
        }

        if ($value !== null && (float) $value > 0 && (int) ($this->attributes['total_reviews'] ?? 0) > 0) {
            return $this->resolvedAverageRating = round((float) $value, 1);
        }

        if ($this->exists) {
            $avg = DB::table('feedbacks')
                ->join('consultations', 'consultations.id', '=', 'feedbacks.consultation_id')
                ->join('bookings', 'bookings.id', '=', 'consultations.booking_id')
                ->join('schedules', 'schedules.id', '=', 'bookings.schedule_id')
                ->where('schedules.psikolog_id', $this->id)
                ->avg('feedbacks.rating');

            if ($avg !== null) {
                return $this->resolvedAverageRating = round((float) $avg, 1);
            }
        }

        if ($value !== null && (float) $value > 0) {
            return $this->resolvedAverageRating = round((float) $value, 1);
        }

        return $this->resolvedAverageRating = 0;
    }

    public function getTotalConsultationsAttribute()
    {
        return $this->schedules()
            ->withCount(['bookings' => function($q) {
                $q->where('status', 'completed');
            }])
            ->get()
            ->sum('bookings_count');
    }
}
