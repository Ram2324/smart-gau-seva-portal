<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'latitude',
        'longitude',
        'profile_image',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ------- Relationships -------

    public function gaushala()
    {
        return $this->hasOne(Gaushala::class);
    }

    public function veterinarian()
    {
        return $this->hasOne(Veterinarian::class);
    }

    public function volunteer()
    {
        return $this->hasOne(Volunteer::class);
    }

    public function rescueReports()
    {
        return $this->hasMany(RescueRequest::class, 'reported_by');
    }

    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    // ------- Helper methods (role check) -------

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCitizen()
    {
        return $this->role === 'citizen';
    }

    public function isGaushala()
    {
        return $this->role === 'gaushala';
    }

    public function isVet()
    {
        return $this->role === 'vet';
    }

    public function isVolunteer()
    {
        return $this->role === 'volunteer';
    }
}