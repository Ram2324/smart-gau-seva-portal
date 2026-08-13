<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'area_covered',
        'availability',
        'skills',
        'total_rescues_completed',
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

    public function rescueRequests()
    {
        return $this->hasMany(RescueRequest::class, 'assigned_volunteer_id');
    }
}