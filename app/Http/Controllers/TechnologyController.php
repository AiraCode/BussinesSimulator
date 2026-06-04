<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technology;
use App\Models\Research;
use Illuminate\Support\Facades\Auth;

class TechnologyController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $technologies = Technology::all();
        $research = Research::where('company_id', $company->id ?? 0)->with('technology')->get();
        $completedIds = $research->where('completed', true)->pluck('technology_id')->toArray();
        $activeIds = $research->where('completed', false)->pluck('technology_id')->toArray();

        return view('game.technology', compact('technologies', 'research', 'completedIds', 'activeIds', 'company'));
    }

    public function startResearch($id)
    {
        $company = Auth::user()->company;
        $tech = Technology::findOrFail($id);

        // Check if already researching or completed
        $existing = Research::where('company_id', $company->id)
            ->where('technology_id', $tech->id)->first();
        if ($existing) {
            return back()->with('error', 'This technology is already being researched or completed.');
        }

        if ($company->cash < $tech->unlock_cost) {
            return back()->with('error', 'Not enough cash. You need $' . number_format($tech->unlock_cost) . '.');
        }

        $company->cash -= $tech->unlock_cost;
        $company->save();

        Research::create([
            'company_id' => $company->id,
            'technology_id' => $tech->id,
            'progress' => 0,
            'assigned_budget' => $tech->unlock_cost / $tech->research_time,
        ]);

        return back()->with('event_message', '🔬 Started researching: ' . $tech->technology_name);
    }
}
