<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logistic extends Model
{
    protected $fillable = [
        'company_id', 'shipping_cost', 'delivery_speed',
        'warehouse_capacity', 'transportation_efficiency',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
