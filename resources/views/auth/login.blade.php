@extends('layouts.guest')

@section('content')
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white">System Access</h2>
        <p class="text-xs text-gray-500 mt-1">Enter your credentials to manage company.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">Email Terminal</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="ceo@company.com">
            @error('email')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">Security Key</label>
            <input type="password" name="password" required
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-2">
            <label class="flex items-center">
                <input type="checkbox" name="remember"
                    class="rounded border-white/10 bg-[#0B1120] text-emerald-500 focus:ring-emerald-500">
                <span class="ml-2 text-[10px] text-gray-500 uppercase tracking-wider">Remember Me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[10px] text-emerald-500 hover:underline">Forgot?</a>
            @endif
        </div>

        <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-500 text-black font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-900/20">
            Sign In
        </button>
    </form>
@endsection