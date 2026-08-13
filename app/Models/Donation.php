<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'gaushala_id',
        'amount',
        'payment_status',
        'transaction_id',
        'purpose',
        'donated_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donated_at' => 'datetime',
        ];
    }

    // ------- Relationships -------

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function gaushala()
    {
        return $this->belongsTo(Gaushala::class);
    }
}