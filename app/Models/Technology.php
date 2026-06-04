<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $fillable = [
        'technology_name', 'level', 'unlock_cost', 'efficiency_bonus',
        'automation_bonus', 'research_time', 'description',
    ];

    public function researches()
    {
        return $this->hasMany(Research::class);
    }
}
