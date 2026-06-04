<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Company;
use App\Models\Finance;

class CompanyController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;

        if (!$company) {
            return redirect()->route('company.create');
        }

        return view('game.dashboard', compact('company'));
    }

    public function create()
    {
        // If user already has a company, redirect to dashboard
        if (Auth::user()->company) {
            return redirect()->route('dashboard');
        }

        return view('game.company-setup');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
        ]);

        $company = Company::create([
            'user_id' => Auth::id(),
            'name' => $request->company_name,
            'cash' => 150000.00,
            'debt' => 0,
            'reputation' => 50,
            'stock_price' => 10.00,
            'market_share' => 1.00,
            'public_trust' => 50,
            'innovation_score' => 10,
            'company_value' => 150000.00,
        ]);

        // Create initial finance record
        Finance::create([
            'company_id' => $company->id,
            'revenue' => 0,
            'expense' => 0,
            'profit' => 0,
            'networth' => 150000.00,
        ]);

        return redirect()->route('dashboard')->with('event_message', 'Welcome, CEO! Your company "' . $company->name . '" has been established.');
    }

    public function edit()
    {
        $company = Auth::user()->company;
        return view('game.company-settings', compact('company'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $company = Auth::user()->company;
        $company->update($request->only('name'));

        return redirect()->route('dashboard')->with('event_message', 'Company settings updated.');
    }
}
