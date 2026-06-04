<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Legal;
use Illuminate\Support\Facades\Auth;

class LegalController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $legals = Legal::where('company_id', $company->id ?? 0)->get();
        return view('game.legal', compact('legals', 'company'));
    }
}
