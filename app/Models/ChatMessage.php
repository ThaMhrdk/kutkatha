<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'sender_id',
        'message',
        'attachment',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'consultation_id' => 'integer',
        'sender_id' => 'integer',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationships
    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getAttachmentUrlAttribute()
    {
        return $this->attachment ? route('private.chat.attachment', $this) : null;
    }
}
