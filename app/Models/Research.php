<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Research extends Model
{
    protected $table = 'research';

    protected $fillable = [
        'company_id', 'technology_id', 'progress', 'assigned_budget', 'completed',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class);
    }
}
