<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'company_id', 'stock_price', 'volatility', 'market_sentiment',
        'total_shares', 'buy_volume', 'sell_volume',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
