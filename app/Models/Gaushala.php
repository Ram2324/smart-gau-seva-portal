<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaushala extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'registration_no',
        'address',
        'city',
        'latitude',
        'longitude',
        'contact_number',
        'capacity',
        'description',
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

    public function cows()
    {
        return $this->hasMany(Cow::class);
    }

    public function veterinarians()
    {
        return $this->hasMany(Veterinarian::class, 'assigned_gaushala_id');
    }

    public function rescueRequests()
    {
        return $this->hasMany(RescueRequest::class, 'assigned_gaushala_id');
    }

    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}