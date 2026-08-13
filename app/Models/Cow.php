<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cow extends Model
{
    use HasFactory;

    protected $fillable = [
        'gaushala_id',
        'tag_number',
        'name',
        'breed',
        'age',
        'gender',
        'health_status',
        'photo',
        'adopted',
    ];

    protected function casts(): array
    {
        return [
            'adopted' => 'boolean',
        ];
    }

    // ------- Relationships -------

    public function gaushala()
    {
        return $this->belongsTo(Gaushala::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }
}