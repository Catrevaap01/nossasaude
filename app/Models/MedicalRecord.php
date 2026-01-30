<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'created_by',
        'type',
        'title',
        'description',
        'vital_signs',
        'medications',
        'procedures',
        'observations',
        'attachments',
        'recorded_at',
    ];

    protected $casts = [
        'vital_signs' => 'array',
        'medications' => 'array',
        'procedures' => 'array',
        'attachments' => 'array',
        'recorded_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
