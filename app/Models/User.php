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
        'professional_id',
        'department',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'created_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    public function isNurse()
    {
        return $this->role === 'nurse';
    }

    // Relacionamento many-to-many entre usuários e pacientes via pivot patient_shift
    public function patients()
    {
        return $this->belongsToMany(
            Patient::class,
            'patient_shift',
            'user_id',      // FK do usuário na tabela pivot
            'patient_id'    // FK do paciente na tabela pivot
        )->withPivot('shift_id', 'created_at', 'updated_at');
    }
}
