<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $products = $company ? $company->products : collect();
        return view('game.products', compact('products', 'company'));
    }

    public function store(Request $request)
    {
        $company = Auth::user()->company;
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'production_cost' => 'required|numeric|min:1',
        ]);

        $launchCost = 10000;
        if ($company->cash < $launchCost) {
            return back()->with('error', 'You need at least $10,000 to launch a new product.');
        }

        Product::create([
            'company_id' => $company->id,
            'name' => $request->name,
            'category' => $request->category,
            'quality' => 50,
            'price' => $request->price,
            'popularity' => 10,
            'production_cost' => $request->production_cost,
            'demand' => 30,
            'lifecycle_stage' => 'launch',
            'technology_level' => 1,
            'brand_strength' => 5,
        ]);

        $company->cash -= $launchCost;
        $company->save();

        return back()->with('event_message', '🚀 New product "' . $request->name . '" launched! ($10,000 launch cost)');
    }

    public function destroy($id)
    {
        $company = Auth::user()->company;
        $product = Product::where('company_id', $company->id)->findOrFail($id);
        $name = $product->name;
        $product->delete();
        return back()->with('event_message', '🗑️ Product "' . $name . '" has been discontinued.');
    }
}
