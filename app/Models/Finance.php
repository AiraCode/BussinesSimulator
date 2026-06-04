<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'revenue',
        'expense',
        'profit',
        'tax',
        'investment',
        'loan',
        'cashflow',
        'operating_cost',
        'networth',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
