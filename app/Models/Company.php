<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'cash', 'debt', 'reputation', 'stock_price',
        'market_share', 'public_trust', 'innovation_score', 'corruption_level',
        'sustainability_score', 'employee_count', 'company_value', 'stability',
        'current_month', 'current_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function finances()
    {
        return $this->hasMany(Finance::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function factories()
    {
        return $this->hasMany(Factory::class);
    }

    public function researches()
    {
        return $this->hasMany(Research::class);
    }

    public function logistics()
    {
        return $this->hasMany(Logistic::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function legals()
    {
        return $this->hasMany(Legal::class);
    }

    public function reputations()
    {
        return $this->hasMany(Reputation::class);
    }
}
