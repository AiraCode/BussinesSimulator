<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'category',
        'quality',
        'price',
        'popularity',
        'production_cost',
        'demand',
        'lifecycle_stage',
        'technology_level',
        'brand_strength',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
