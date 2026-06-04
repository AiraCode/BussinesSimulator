<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    use HasFactory;

    protected $fillable = [
        'industry_name',
        'market_size',
        'growth_rate',
        'trend',
        'competition_level',
        'customer_interest',
        'regional_demand',
    ];
}
