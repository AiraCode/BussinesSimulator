<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reputation extends Model
{
    protected $fillable = [
        'company_id', 'public_trust', 'customer_satisfaction',
        'media_sentiment', 'brand_strength', 'controversy_level',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
