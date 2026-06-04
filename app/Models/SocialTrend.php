<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialTrend extends Model
{
    protected $fillable = [
        'trend_name', 'popularity', 'industry_effect', 'duration',
    ];
}
