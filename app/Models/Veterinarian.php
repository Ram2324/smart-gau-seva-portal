<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veterinarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'qualification',
        'license_no',
        'assigned_gaushala_id',
        'experience_years',
        'verified',
    ];

    protected function casts(): array
    {
        return [
            'verified' => 'boolean',
        ];
    }

    // ------- Relationships -------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gaushala()
    {
        return $this->belongsTo(Gaushala::class, 'assigned_gaushala_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'vet_id');
    }
}