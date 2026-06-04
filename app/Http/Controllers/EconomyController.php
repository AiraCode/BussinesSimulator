<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Economy;
use App\Models\Event;

class EconomyController extends Controller
{
    public function index()
    {
        $economy = Economy::latest()->first() ?? new Economy([
            'inflation' => 2.5,
            'recession_level' => 10,
            'interest_rate' => 5.0,
            'oil_price' => 75.0,
            'purchasing_power' => 80,
            'unemployment_rate' => 4.5,
            'global_confidence' => 60
        ]);
        
        $macroEvents = Event::where('impact_type', 'economy')->get();
        return view('game.economy', compact('economy', 'macroEvents'));
    }
}
