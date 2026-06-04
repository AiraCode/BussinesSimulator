<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Market;
use App\Models\Competitor;
use Illuminate\Support\Facades\Auth;

class MarketController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $markets = Market::all();
        $competitors = Competitor::all();
        return view('game.market', compact('markets', 'competitors', 'company'));
    }
}
