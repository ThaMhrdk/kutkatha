<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Psikolog extends Model
{
    use HasFactory;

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

    public function getAverageRatingAttribute($value = null)
    {
        $bookings = $this->schedules()
            ->with('bookings.consultation.feedback')
            ->get()
            ->pluck('bookings')
            ->flatten();

        $ratings = $bookings->map(function($booking) {
            return $booking->consultation?->feedback?->rating;
        })->filter();

        if ($ratings->count() > 0) {
            return round($ratings->avg(), 1);
        }

        if ($value !== null && (float) $value > 0) {
            return round((float) $value, 1);
        }

        return 0;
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
