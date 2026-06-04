<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logistic;
use Illuminate\Support\Facades\Auth;

class LogisticController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $logistics = Logistic::where('company_id', $company->id ?? 0)->get();
        return view('game.logistics', compact('logistics', 'company'));
    }

    public function upgrade($id)
    {
        $company = Auth::user()->company;
        $logistic = Logistic::where('company_id', $company->id)->findOrFail($id);

        $upgradeCost = 10000;
        if ($company->cash < $upgradeCost) {
            return back()->with('error', 'Logistics upgrade costs $10,000.');
        }

        $logistic->transportation_efficiency = min(100, $logistic->transportation_efficiency + 8);
        $logistic->shipping_cost = max(3, $logistic->shipping_cost - 1.50);
        $logistic->warehouse_capacity += 1000;
        $logistic->delivery_speed = max(0.5, $logistic->delivery_speed - 0.3);
        $logistic->save();

        $company->cash -= $upgradeCost;
        $company->save();

        return back()->with('event_message', '🚚 Logistics upgraded! Faster delivery and lower costs.');
    }

    public function expand(Request $request)
    {
        $company = Auth::user()->company;

        $cost = 20000;
        if ($company->cash < $cost) {
            return back()->with('error', 'Warehouse expansion costs $20,000.');
        }

        Logistic::create([
            'company_id' => $company->id,
            'shipping_cost' => 10.00,
            'delivery_speed' => 2.5,
            'warehouse_capacity' => 8000,
            'transportation_efficiency' => 80,
        ]);

        $company->cash -= $cost;
        $company->save();

        return back()->with('event_message', '📦 New warehouse built! Capacity expanded.');
    }
}
