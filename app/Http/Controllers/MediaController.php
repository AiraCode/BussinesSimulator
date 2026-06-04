<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;

class MediaController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $news = News::latest()->take(20)->get();
        $reputation = $company ? $company->reputations()->latest()->first() : null;
        return view('game.media', compact('news', 'company', 'reputation'));
    }

    public function launchCampaign(Request $request)
    {
        $company = Auth::user()->company;
        $cost = 15000;

        if ($company->cash < $cost) {
            return back()->with('error', 'PR Campaign costs $15,000.');
        }

        $company->cash -= $cost;
        $company->reputation = min(100, $company->reputation + rand(5, 15));
        $company->public_trust = min(100, $company->public_trust + rand(3, 8));
        $company->save();

        $reputation = $company->reputations()->latest()->first();
        if ($reputation) {
            $reputation->brand_strength = min(100, $reputation->brand_strength + 5);
            $reputation->media_sentiment = 'positive';
            $reputation->save();
        }

        News::create([
            'headline' => $company->name . ' Launches Major PR Campaign',
            'content' => 'The company invested heavily in brand awareness, boosting public perception.',
            'category' => 'media', 'popularity' => 70, 'impact' => 'positive',
            'turn_number' => ($company->current_year - 1) * 12 + $company->current_month,
        ]);

        return back()->with('event_message', '📢 PR Campaign launched! Reputation boosted. ($15,000)');
    }
}
