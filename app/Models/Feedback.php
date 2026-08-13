<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback'; // Laravel by default "feedbacks" dhundta hai, isliye explicitly batana zaroori hai

    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'rating',
        'status',
    ];

    // ------- Relationships -------

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}