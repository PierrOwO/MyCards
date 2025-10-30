<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardHistory extends Model
{
    use HasFactory;

    protected $table = 'cards_history';

    protected $fillable = [
        'card_id',
        'user_id',
        'value',
    ];

    protected $casts = [
        'value' => 'float',
    ];
}
