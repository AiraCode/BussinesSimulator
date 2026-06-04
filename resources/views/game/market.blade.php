@extends('layouts.game')

@section('title', 'Market Intelligence')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-white">Market Intelligence</h2>
    <p class="text-sm text-slate-500 mt-0.5">Analyze market conditions and track competitor activity.</p>
</div>

<!-- Market Overview -->
@foreach($markets as $market)
<div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5 mb-6">
    <h3 class="text-lg font-bold text-white mb-4">{{ $market->industry_name }}</h3>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div><p class="text-[10px] text-slate-500 uppercase mb-1">Market Size</p><p class="text-lg font-bold text-white font-mono">${{ number_format($market->market_size / 1000000, 1) }}M</p></div>
        <div><p class="text-[10px] text-slate-500 uppercase mb-1">Growth Rate</p><p class="text-lg font-bold {{ $market->growth_rate >= 0 ? 'text-green-400' : 'text-red-400' }}">{{ $market->growth_rate > 0 ? '+' : '' }}{{ $market->growth_rate }}%</p></div>
        <div><p class="text-[10px] text-slate-500 uppercase mb-1">Trend</p><p class="text-lg font-bold capitalize {{ $market->trend === 'upward' ? 'text-green-400' : ($market->trend === 'downward' ? 'text-red-400' : 'text-amber-400') }}">{{ $market->trend }}</p></div>
        <div><p class="text-[10px] text-slate-500 uppercase mb-1">Competition</p><p class="text-lg font-bold text-white">{{ $market->competition_level }}/100</p></div>
        <div><p class="text-[10px] text-slate-500 uppercase mb-1">Customer Interest</p><p class="text-lg font-bold text-amber-400">{{ $market->customer_interest }}%</p></div>
    </div>
</div>
@endforeach

<!-- Market Share -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Market Share Breakdown</h3>
        </div>
        <div class="p-5 space-y-3">
            <!-- Player -->
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-amber-400 font-semibold">{{ $company->name ?? 'Your Company' }} (You)</span><span class="font-mono text-amber-400">{{ number_format($company->market_share ?? 0, 1) }}%</span></div>
                <div class="w-full h-2 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-amber-500 rounded-full" style="width: {{ min(100, $company->market_share ?? 0) }}%"></div></div>
            </div>
            <!-- Competitors -->
            @foreach($competitors as $comp)
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-300">{{ $comp->name }}</span><span class="font-mono text-slate-400">{{ number_format($comp->market_share, 1) }}%</span></div>
                <div class="w-full h-2 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-slate-500 rounded-full" style="width: {{ min(100, $comp->market_share) }}%"></div></div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Competitor Intel</h3>
        </div>
        <table class="w-full text-left text-sm">
            <tbody class="divide-y divide-slate-700/30">
                @foreach($competitors as $comp)
                <tr class="hover:bg-slate-700/20 transition">
                    <td class="px-5 py-3">
                        <p class="text-white font-medium">{{ $comp->name }}</p>
                        <p class="text-xs text-slate-500">Aggressiveness: {{ $comp->aggressiveness }}%</p>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <p class="text-xs text-slate-400">Est. Cash</p>
                        <p class="text-sm font-mono text-white">${{ number_format($comp->cash) }}</p>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
