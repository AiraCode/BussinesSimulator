<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'headline', 'content', 'category', 'popularity', 'impact', 'turn_number',
    ];
}
