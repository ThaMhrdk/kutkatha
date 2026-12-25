<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'user_id',
        'content',
        'is_anonymous',
        'is_best_answer',
    ];

    protected $casts = [
        'id' => 'integer',
        'topic_id' => 'integer',
        'user_id' => 'integer',
        'is_anonymous' => 'boolean',
        'is_best_answer' => 'boolean',
    ];

    // Relationships
    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(ForumComment::class, 'post_id');
    }

    // Helper methods
    public function getAuthorNameAttribute()
    {
        return $this->is_anonymous ? 'Anonim' : $this->user->name;
    }

    public function incrementViews(): void
    {
        $this->topic?->increment('views_count');
    }
}
