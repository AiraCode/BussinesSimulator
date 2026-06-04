<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competitor extends Model
{
    protected $fillable = [
        'name', 'market_share', 'aggressiveness', 'cash',
        'reputation', 'innovation_level', 'strategy_type',
    ];
}
