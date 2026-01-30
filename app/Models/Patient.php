<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'birth_date',
        'gender',
        'document_number',
        'phone',
        'email',
        'address',
        'emergency_contact',
        'allergies',
        'medical_history',
        'admission_date',
        'discharge_date',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'datetime',
        'discharge_date' => 'datetime',
        'allergies' => 'array',
    ];

    public function qrCode()
    {
        return $this->hasOne(QRCode::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    // Remove o método user() pois não existe relação direta de belongsTo User
    // Relação many-to-many com Shift pela pivot patient_shift (corrigido nome da tabela se for diferente, ajuste conforme)

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'patient_shift')
            ->withPivot('user_id') // se quiser, para acessar o user_id na pivot
            ->withTimestamps();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
