<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'medical_staff_id',
        'status',
        'priority',
        'subject',
        'started_at',
        'ended_at',
        'session_token',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalStaff()
    {
        return $this->belongsTo(User::class, 'medical_staff_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->orderBy('created_at');
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function getLastMessageAttribute()
    {
        return $this->messages()->latest()->first();
    }

    public function getUnreadCountForStaffAttribute()
    {
        return $this->messages()
            ->where('sender_type', 'patient')
            ->where('is_read', false)
            ->count();
    }

    public function getUnreadCountForPatientAttribute()
    {
        return $this->messages()
            ->where('sender_type', 'staff')
            ->where('is_read', false)
            ->count();
    }
}
