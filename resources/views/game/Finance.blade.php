@extends('layouts.game')

@section('title', 'Finance')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Financial Overview</h2>
        <p class="text-sm text-slate-500 mt-0.5">Track revenue, expenses, profits, and manage debt.</p>
    </div>
    <div class="flex gap-2">
        <button onclick="document.getElementById('loanModal').classList.remove('hidden')" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Take Loan</button>
        <button onclick="document.getElementById('debtModal').classList.remove('hidden')" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Pay Debt</button>
    </div>
</div>

<!-- Loan Modal -->
<div id="loanModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-white mb-2">Take a Loan</h3>
        <p class="text-xs text-slate-400 mb-4">15% interest will be added to the principal.</p>
        <form method="POST" action="{{ route('game.finance.loan') }}">
            @csrf
            <input type="number" name="amount" value="50000" min="5000" max="500000" step="5000" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white mb-4 focus:outline-none focus:border-amber-500">
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-500 text-white py-2 rounded-lg text-sm font-semibold transition">Confirm Loan</button>
                <button type="button" onclick="document.getElementById('loanModal').classList.add('hidden')" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Pay Debt Modal -->
<div id="debtModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-white mb-2">Pay Down Debt</h3>
        <p class="text-xs text-slate-400 mb-4">Current Debt: ${{ number_format($company->debt ?? 0) }}</p>
        <form method="POST" action="{{ route('game.finance.pay-debt') }}">
            @csrf
            <input type="number" name="amount" value="10000" min="1000" step="1000" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white mb-4 focus:outline-none focus:border-amber-500">
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-500 text-white py-2 rounded-lg text-sm font-semibold transition">Pay Debt</button>
                <button type="button" onclick="document.getElementById('debtModal').classList.add('hidden')" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Revenue</p>
        <p class="text-xl font-bold text-green-400 font-mono">${{ number_format($finance->revenue ?? 0) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Expenses</p>
        <p class="text-xl font-bold text-red-400 font-mono">${{ number_format($finance->expense ?? 0) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Profit</p>
        <p class="text-xl font-bold {{ ($finance->profit ?? 0) >= 0 ? 'text-green-400' : 'text-red-400' }} font-mono">${{ number_format($finance->profit ?? 0) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Tax</p>
        <p class="text-xl font-bold text-amber-400 font-mono">${{ number_format($finance->tax ?? 0) }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-4">
        <p class="text-[10px] text-slate-500 uppercase mb-1">Debt</p>
        <p class="text-xl font-bold {{ ($company->debt ?? 0) > 0 ? 'text-red-400' : 'text-green-400' }} font-mono">${{ number_format($company->debt ?? 0) }}</p>
    </div>
</div>

<!-- Financial History -->
<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Financial History (Last 12 Turns)</h3>
    </div>
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-700/50 text-xs text-slate-500">
            <tr>
                <th class="px-5 py-3 font-medium">Turn</th>
                <th class="px-5 py-3 font-medium">Revenue</th>
                <th class="px-5 py-3 font-medium">Expenses</th>
                <th class="px-5 py-3 font-medium">Profit</th>
                <th class="px-5 py-3 font-medium">Net Worth</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/30">
            @foreach($history as $i => $record)
            <tr class="hover:bg-slate-700/20 transition">
                <td class="px-5 py-2 text-slate-400 text-xs">#{{ $i + 1 }}</td>
                <td class="px-5 py-2 text-green-400 font-mono text-xs">${{ number_format($record->revenue) }}</td>
                <td class="px-5 py-2 text-red-400 font-mono text-xs">${{ number_format($record->expense) }}</td>
                <td class="px-5 py-2 {{ $record->profit >= 0 ? 'text-green-400' : 'text-red-400' }} font-mono text-xs">${{ number_format($record->profit) }}</td>
                <td class="px-5 py-2 text-white font-mono text-xs">${{ number_format($record->networth) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
