<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'supplier_name', 'reliability', 'material_cost', 'shipping_time',
        'quality_level', 'disruption_risk',
    ];
}
