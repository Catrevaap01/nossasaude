<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_time',
        'end_time',
        'department',
        'notes',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relação many-to-many com pacientes via pivot patient_shift
    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'patient_shift')
            ->withPivot('user_id')  // para acessar usuário na pivot, se quiser
            ->withTimestamps();
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function getDurationAttribute()
    {
        if ($this->end_time) {
            return $this->start_time->diffInHours($this->end_time);
        }

        return $this->start_time->diffInHours(now());
    }
}
