<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GachaLog extends Model
{
    protected $fillable = [
        'user_id',
        'card_id',
        'cost',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}