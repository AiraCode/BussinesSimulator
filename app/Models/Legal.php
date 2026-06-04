<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Legal extends Model
{
    protected $fillable = [
        'company_id', 'lawsuit', 'compliance_level', 'corruption_case',
        'legal_risk', 'patent_issue', 'government_pressure', 'status',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
