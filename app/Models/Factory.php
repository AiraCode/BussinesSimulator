<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected $fillable = [
        'company_id', 'factory_name', 'production_speed', 'efficiency',
        'maintenance_cost', 'worker_capacity', 'energy_usage',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
