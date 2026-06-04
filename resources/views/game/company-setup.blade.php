@extends('layouts.guest')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-bold text-white">Company Setup</h2>
        <p class="text-xs text-slate-500 mt-1">Name your company to begin the simulation.</p>
    </div>

    <form method="POST" action="{{ route('company.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name') }}" required autofocus
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="e.g. Quantum Industries">
            @error('company_name')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-slate-700/30 rounded-lg p-4 border border-slate-700/50">
            <h3 class="text-xs font-semibold text-slate-300 mb-2">Starting Conditions</h3>
            <div class="space-y-1 text-xs text-slate-500">
                <div class="flex justify-between"><span>Starting Capital</span><span class="text-white font-mono">$150,000</span></div>
                <div class="flex justify-between"><span>Reputation</span><span class="text-white font-mono">50/100</span></div>
                <div class="flex justify-between"><span>Stock Price</span><span class="text-white font-mono">$10.00</span></div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-amber-600 hover:bg-amber-500 text-white font-semibold py-2.5 rounded-lg text-sm transition shadow-lg shadow-amber-900/20">
            Establish Company
        </button>
    </form>
@endsection
