<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cow_id',
        'gaushala_id',
        'monthly_amount',
        'status',
        'start_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'monthly_amount' => 'decimal:2',
        ];
    }

    // ------- Relationships -------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }

    public function gaushala()
    {
        return $this->belongsTo(Gaushala::class);
    }
}