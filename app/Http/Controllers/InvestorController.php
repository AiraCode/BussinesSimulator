<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Investor;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;

class InvestorController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $investors = Investor::all();
        $stock = Stock::where('company_id', $company->id ?? 0)->first();
        return view('game.investors', compact('investors', 'stock', 'company'));
    }
}
