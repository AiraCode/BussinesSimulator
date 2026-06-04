@extends('layouts.game')

@section('title', 'Macro Economy')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-white">Macro Economy & Global Markets</h2>
    <p class="text-sm text-slate-500 mt-0.5">Monitor external economic factors affecting your business.</p>
</div>

<!-- Economic Indicators -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">Inflation Rate</p>
        <p class="text-xl font-bold {{ $economy->inflation > 5 ? 'text-red-400' : 'text-white' }}">{{ $economy->inflation }}%</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">Interest Rate</p>
        <p class="text-xl font-bold text-white">{{ $economy->interest_rate }}%</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">Purchasing Power</p>
        <p class="text-xl font-bold {{ $economy->purchasing_power < 50 ? 'text-red-400' : 'text-green-400' }}">{{ $economy->purchasing_power }}/100</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">Oil Price</p>
        <p class="text-xl font-bold text-amber-400 font-mono">${{ number_format($economy->oil_price, 2) }}/bbl</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Economic Cycle -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Current Economic Cycle</h3>
        </div>
        <div class="p-6 flex items-center justify-center flex-col text-center">
            @if($economy->recession_level > 50)
                <div class="w-16 h-16 rounded-full bg-red-500/20 border border-red-500/50 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-red-400">Recession</h4>
                <p class="text-sm text-slate-400 mt-2">Consumers are holding back on spending. Demand for non-essential products is heavily reduced.</p>
            @else
                <div class="w-16 h-16 rounded-full bg-green-500/20 border border-green-500/50 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-green-400">Economic Growth</h4>
                <p class="text-sm text-slate-400 mt-2">The economy is stable and growing. Purchasing power is high, driving market demand.</p>
            @endif
            
            <div class="mt-6 w-full text-left">
                <p class="text-[10px] text-slate-500 uppercase mb-1">Global Confidence</p>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full {{ $economy->global_confidence >= 50 ? 'bg-green-500' : 'bg-red-500' }} rounded-full" style="width: {{ $economy->global_confidence }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Macro Events -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Active Global Events</h3>
        </div>
        <div class="p-0">
            <ul class="divide-y divide-slate-700/30">
                @forelse($macroEvents as $event)
                <li class="px-5 py-4 hover:bg-slate-700/20 transition">
                    <p class="text-sm font-semibold text-amber-400">{{ $event->title }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $event->description }}</p>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-slate-500 text-sm">No major global events currently affecting the market.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
