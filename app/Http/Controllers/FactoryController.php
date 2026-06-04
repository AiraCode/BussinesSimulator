<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factory;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;

class FactoryController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $factories = Factory::where('company_id', $company->id ?? 0)->get();
        $suppliers = Supplier::all();
        return view('game.factory', compact('factories', 'suppliers', 'company'));
    }

    public function build(Request $request)
    {
        $company = Auth::user()->company;
        $request->validate([
            'factory_name' => 'required|string|max:255',
        ]);

        $buildCost = 50000;
        if ($company->cash < $buildCost) {
            return back()->with('error', 'Building a factory costs $50,000. You don\'t have enough cash.');
        }

        Factory::create([
            'company_id' => $company->id,
            'factory_name' => $request->factory_name,
            'production_speed' => 1,
            'efficiency' => 90,
            'maintenance_cost' => 5000,
            'worker_capacity' => 50,
            'energy_usage' => 150,
        ]);

        $company->cash -= $buildCost;
        $company->save();

        return back()->with('event_message', '🏭 New factory "' . $request->factory_name . '" built! ($50,000)');
    }

    public function upgrade($id)
    {
        $company = Auth::user()->company;
        $factory = Factory::where('company_id', $company->id)->findOrFail($id);

        $upgradeCost = 15000;
        if ($company->cash < $upgradeCost) {
            return back()->with('error', 'Factory upgrade costs $15,000.');
        }

        $factory->efficiency = min(100, $factory->efficiency + 10);
        $factory->production_speed = min(5, $factory->production_speed + 1);
        $factory->worker_capacity += 25;
        $factory->save();

        $company->cash -= $upgradeCost;
        $company->save();

        return back()->with('event_message', '⬆️ Factory "' . $factory->factory_name . '" upgraded!');
    }
}
