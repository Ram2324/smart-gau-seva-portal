<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'cow_id',
        'vet_id',
        'diagnosis',
        'treatment',
        'medicines_given',
        'vaccination_name',
        'next_vaccination_date',
        'record_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'next_vaccination_date' => 'date',
            'record_date' => 'date',
        ];
    }

    // ------- Relationships -------

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }

    public function veterinarian()
    {
        return $this->belongsTo(Veterinarian::class, 'vet_id');
    }
}