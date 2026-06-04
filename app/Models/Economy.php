<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Economy extends Model
{
    protected $fillable = [
        'inflation', 'recession_level', 'interest_rate', 'oil_price',
        'purchasing_power', 'unemployment_rate', 'global_confidence', 'cycle',
    ];
}
