<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $table = 'cards';

    protected $fillable = [
        'number',
        'pin',
        'user_id',
        'expires',
        'activated_at',
        'activated',
        'balance',
    ];

    protected $casts = [
        'expires' => 'date',
        'activated_at' => 'datetime',
        'balance' => 'float',
    ];

}
