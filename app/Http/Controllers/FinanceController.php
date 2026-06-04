<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Finance;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $finance = $company ? $company->finances()->latest()->first() : null;
        $history = $company ? $company->finances()->latest()->take(12)->get()->reverse() : collect();
        return view('game.finance', compact('finance', 'company', 'history'));
    }

    public function takeLoan(Request $request)
    {
        $company = Auth::user()->company;
        $request->validate(['amount' => 'required|numeric|min:5000|max:500000']);
        $amount = $request->amount;

        $company->cash += $amount;
        $company->debt += $amount * 1.15; // 15% interest
        $company->save();

        return back()->with('event_message', '🏦 Loan of $' . number_format($amount) . ' received. Debt increased by $' . number_format($amount * 1.15) . '.');
    }

    public function payDebt(Request $request)
    {
        $company = Auth::user()->company;
        $request->validate(['amount' => 'required|numeric|min:1000']);
        $amount = min($request->amount, $company->debt);

        if ($company->cash < $amount) {
            return back()->with('error', 'Not enough cash to pay this amount.');
        }

        $company->cash -= $amount;
        $company->debt = max(0, $company->debt - $amount);
        $company->save();

        return back()->with('event_message', '💰 Paid $' . number_format($amount) . ' towards debt. Remaining: $' . number_format($company->debt));
    }
}
