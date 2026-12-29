<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'photo',
        'preferences',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'photo_url',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'preferences' => 'array',
        ];
    }

    // Relationships
    public function psikolog()
    {
        return $this->hasOne(Psikolog::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function forumPosts()
    {
        return $this->hasMany(ForumPost::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function forumComments()
    {
        return $this->hasMany(ForumComment::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    // Helper methods
    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isPsikolog()
    {
        return $this->role === 'psikolog';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPemerintah()
    {
        return $this->role === 'pemerintah';
    }

    public function getPhotoUrlAttribute()
    {
        if (empty($this->photo)) {
            return asset('images/default-avatar.svg');
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        $normalized = ltrim($this->photo, '/');
        if (str_starts_with($normalized, 'images/') || str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }
}
