@extends('layouts.game')

@section('title', 'Investors & Stocks')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Investors & Stock Market</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage shareholders, dividends, and company valuation.</p>
    </div>
    <div class="flex gap-2">
        <button class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Issue Shares</button>
        <button class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Pay Dividends</button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Stock Info -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5 flex flex-col justify-center">
        <p class="text-xs text-slate-500 font-medium mb-1 uppercase tracking-wider">Current Stock Price</p>
        <div class="flex items-end gap-3 mb-2">
            <p class="text-4xl font-bold text-white font-mono">${{ number_format($stock->stock_price ?? $company->stock_price ?? 10, 2) }}</p>
            <p class="text-sm font-semibold text-green-400 mb-1">+1.25%</p>
        </div>
        <p class="text-xs text-slate-500">Market Sentiment: <span class="text-amber-400">Cautiously Optimistic</span></p>
    </div>

    <!-- Company Valuation -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5 flex flex-col justify-center">
        <p class="text-xs text-slate-500 font-medium mb-1 uppercase tracking-wider">Company Valuation</p>
        <p class="text-3xl font-bold text-amber-400 font-mono mb-2">${{ number_format($company->company_value ?? 0, 0) }}</p>
        <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
            <div class="h-full bg-amber-500 rounded-full" style="width: 35%"></div>
        </div>
        <p class="text-[10px] text-slate-500 mt-2 text-right">35% to next valuation milestone</p>
    </div>

    <!-- Shareholder Ownership -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-3 uppercase tracking-wider">Ownership Breakdown</p>
        <div class="space-y-2">
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-white">You (Founder)</span><span class="font-mono text-amber-400">60%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-amber-500 rounded-full" style="width: 60%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-white">Venture Capitalists</span><span class="font-mono text-blue-400">25%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 25%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-white">Public Float</span><span class="font-mono text-green-400">15%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: 15%"></div></div>
            </div>
        </div>
    </div>
</div>

<!-- Major Investors -->
<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Major Shareholders & VCs</h3>
    </div>
    <div class="p-0">
        <table class="w-full text-left text-sm">
            <tbody class="divide-y divide-slate-700/30">
                @forelse($investors as $investor)
                <tr class="hover:bg-slate-700/20 transition">
                    <td class="px-5 py-4">
                        <p class="text-white font-medium">{{ $investor->investor_name }}</p>
                        <p class="text-xs text-slate-500">Risk Tolerance: {{ ucfirst($investor->risk_tolerance ?? 'Medium') }}</p>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <p class="text-[10px] text-slate-500 uppercase">Confidence</p>
                        <p class="text-sm font-semibold {{ ($investor->confidence ?? 50) >= 70 ? 'text-green-400' : 'text-amber-400' }}">{{ $investor->confidence ?? 50 }}%</p>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <button class="text-[10px] border border-slate-600/50 px-3 py-1.5 rounded hover:bg-slate-700/50 transition text-slate-300">Negotiate Funding</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-5 py-8 text-center text-slate-500">No external major investors yet. Your company is fully self-funded.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
