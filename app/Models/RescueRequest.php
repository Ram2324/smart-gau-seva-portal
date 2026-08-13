<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RescueRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reported_by',
        'type',
        'photo',
        'description',
        'latitude',
        'longitude',
        'address',
        'status',
        'assigned_volunteer_id',
        'assigned_gaushala_id',
        'priority',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    // ------- Relationships -------

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class, 'assigned_volunteer_id');
    }

    public function gaushala()
    {
        return $this->belongsTo(Gaushala::class, 'assigned_gaushala_id');
    }
}