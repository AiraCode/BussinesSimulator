@extends('layouts.game')

@section('title', 'Legal & Compliance')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Legal & Compliance</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage lawsuits, regulatory compliance, and corporate ethics.</p>
    </div>
    <button class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Hire Legal Counsel</button>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-2 uppercase tracking-wider">Compliance Score</p>
        <div class="flex items-center gap-3">
            <p class="text-3xl font-bold text-white">92<span class="text-sm text-slate-500 font-normal">/100</span></p>
            <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full font-bold">EXCELLENT</span>
        </div>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-2 uppercase tracking-wider">Corruption Risk</p>
        <div class="flex items-center gap-3">
            <p class="text-3xl font-bold {{ ($company->corruption_level ?? 0) > 30 ? 'text-red-400' : 'text-green-400' }}">{{ $company->corruption_level ?? 0 }}%</p>
            @if(($company->corruption_level ?? 0) > 30)
            <span class="text-[10px] bg-red-500/20 text-red-400 px-2 py-0.5 rounded-full font-bold">HIGH</span>
            @endif
        </div>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1 uppercase tracking-wider">Sustainability</p>
        <p class="text-3xl font-bold text-amber-400">{{ $company->sustainability_score ?? 50 }}<span class="text-sm text-slate-500 font-normal">/100</span></p>
    </div>
</div>

<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Active Legal Cases</h3>
    </div>
    <div class="p-0">
        <table class="w-full text-left text-sm">
            <tbody class="divide-y divide-slate-700/30">
                @forelse($legals as $case)
                <tr class="hover:bg-slate-700/20 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-2 h-2 rounded-full {{ $case->legal_risk > 50 ? 'bg-red-500' : 'bg-amber-500' }}"></span>
                            <p class="text-white font-medium">{{ $case->lawsuit ?? 'Regulatory Investigation' }}</p>
                        </div>
                        <p class="text-xs text-slate-500 ml-4">Risk Level: {{ $case->legal_risk }}%</p>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <button class="text-xs border border-amber-500/30 text-amber-400 px-3 py-1.5 rounded hover:bg-amber-500/10 transition">Settle Out of Court</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-5 py-8 text-center text-slate-500">Your company currently has no active lawsuits or legal issues.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
