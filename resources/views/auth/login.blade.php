@extends('layouts.guest')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-bold text-white">Sign In</h2>
        <p class="text-xs text-slate-500 mt-1">Enter your credentials to access your company.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-amber-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="ceo@company.com">
            @error('email')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
            <input type="password" name="password" required
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center">
                <input type="checkbox" name="remember"
                    class="rounded border-slate-600 bg-slate-900/60 text-amber-500 focus:ring-amber-500/40">
                <span class="ml-2 text-xs text-slate-500">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-slate-500 hover:text-amber-400 transition">Forgot password?</a>
            @endif
        </div>

        <button type="submit"
            class="w-full bg-amber-600 hover:bg-amber-500 text-white font-semibold py-2.5 rounded-lg text-sm transition shadow-lg shadow-amber-900/20">
            Sign In
        </button>
    </form>

    <div class="mt-6 text-center border-t border-slate-700/50 pt-5">
        <p class="text-xs text-slate-500">Don't have an account?</p>
        <a href="{{ route('register') }}" class="text-sm font-semibold text-amber-400 hover:text-amber-300 transition">Create Account</a>
    </div>
@endsection