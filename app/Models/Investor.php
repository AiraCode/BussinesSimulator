<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    protected $fillable = [
        'investor_name', 'confidence', 'shares_owned',
        'risk_tolerance', 'investment_value',
    ];
}
