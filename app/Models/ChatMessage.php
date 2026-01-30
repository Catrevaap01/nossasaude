<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_room_id',
        'sender_type',
        'sender_id',
        'message',
        'message_type',
        'is_read',
        'read_at',
        'attachments',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'attachments' => 'array',
    ];

    public function chatRoom()
    {
        return $this->belongsTo(ChatRoom::class);
    }

    public function sender()
    {
        if ($this->sender_type === 'staff') {
            return $this->belongsTo(User::class, 'sender_id');
        }
        return $this->belongsTo(Patient::class, 'sender_id');
    }

    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getSenderNameAttribute()
    {
        if ($this->sender_type === 'staff') {
            $user = User::find($this->sender_id);
            return $user ? $user->name : 'Staff';
        } else {
            $patient = Patient::find($this->sender_id);
            return $patient ? $patient->name : 'Paciente';
        }
    }
}
