@extends('layouts.game')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">{{ $company->name ?? 'Your Company' }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">Executive Overview &middot; Month {{ $company->current_month }}, Year {{ $company->current_year }}</p>
    </div>
    <div class="flex items-center gap-3">
        @if(($company->stability ?? 100) < 50)
        <span class="text-xs bg-red-500/20 text-red-400 px-3 py-1 rounded-full font-bold animate-pulse">⚠ LOW STABILITY</span>
        @endif
        <span class="text-xs bg-slate-700 text-slate-300 px-3 py-1 rounded-full">Innovation: {{ $company->innovation_score ?? 0 }}</span>
    </div>
</div>

<!-- Primary KPIs -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Cash</p>
        <p class="text-lg font-bold {{ ($company->cash ?? 0) >= 0 ? 'text-green-400' : 'text-red-400' }} font-mono">${{ number_format($company->cash ?? 0) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Stock Price</p>
        <p class="text-lg font-bold text-white font-mono">${{ number_format($company->stock_price ?? 0, 2) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Market Share</p>
        <p class="text-lg font-bold text-amber-400">{{ number_format($company->market_share ?? 0, 1) }}%</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Reputation</p>
        <p class="text-lg font-bold text-white">{{ $company->reputation ?? 0 }}/100</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Employees</p>
        <p class="text-lg font-bold text-white">{{ $company->employee_count ?? 0 }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Debt</p>
        <p class="text-lg font-bold {{ ($company->debt ?? 0) > 0 ? 'text-red-400' : 'text-green-400' }} font-mono">${{ number_format($company->debt ?? 0) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <h3 class="text-sm font-semibold text-white mb-5">Revenue History</h3>
        @php
            $financeHistory = $company->finances()->latest()->take(12)->get()->reverse();
            $maxRevenue = max($financeHistory->max('revenue'), 1);
        @endphp
        <div class="h-48 flex items-end justify-between space-x-1.5">
            @forelse($financeHistory as $fh)
            <div class="w-full rounded-sm transition cursor-default relative group {{ $fh->profit >= 0 ? 'bg-amber-500/30 hover:bg-amber-500/50' : 'bg-red-500/30 hover:bg-red-500/50' }}" style="height: {{ max(5, ($fh->revenue / $maxRevenue) * 100) }}%">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 hidden group-hover:block bg-slate-700 text-xs text-white px-1.5 py-0.5 rounded whitespace-nowrap">${{ number_format($fh->revenue) }}</div>
            </div>
            @empty
            @for($i=0; $i<12; $i++)
            <div class="w-full bg-slate-700/30 rounded-sm" style="height: 5%"></div>
            @endfor
            @endforelse
        </div>
        <p class="text-[10px] text-slate-500 text-center mt-3">Hover bars for details &middot; Red = negative profit</p>
    </div>

    <!-- Company Health -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <h3 class="text-sm font-semibold text-white mb-4">Company Health</h3>
        <div class="space-y-3">
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Stability</span><span class="text-white">{{ $company->stability ?? 100 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full {{ ($company->stability ?? 100) > 50 ? 'bg-green-500' : 'bg-red-500' }} rounded-full" style="width: {{ $company->stability ?? 100 }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Public Trust</span><span class="text-white">{{ $company->public_trust ?? 50 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: {{ $company->public_trust ?? 50 }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Innovation</span><span class="text-white">{{ $company->innovation_score ?? 0 }}</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-purple-500 rounded-full" style="width: {{ min(100, $company->innovation_score ?? 0) }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Sustainability</span><span class="text-white">{{ $company->sustainability_score ?? 50 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-green-400 rounded-full" style="width: {{ $company->sustainability_score ?? 50 }}%"></div></div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 pt-4 border-t border-slate-700/50">
            <p class="text-xs text-slate-500 uppercase tracking-wider mb-3">Quick Actions</p>
            <div class="space-y-2">
                <a href="{{ route('game.hr') }}" class="block text-xs text-slate-300 hover:text-amber-400 transition">→ Hire employees</a>
                <a href="{{ route('game.products') }}" class="block text-xs text-slate-300 hover:text-amber-400 transition">→ Launch a product</a>
                <a href="{{ route('game.technology') }}" class="block text-xs text-slate-300 hover:text-amber-400 transition">→ Start R&D research</a>
                <a href="{{ route('game.factory') }}" class="block text-xs text-slate-300 hover:text-amber-400 transition">→ Build a factory</a>
            </div>
        </div>
    </div>
</div>
@endsection