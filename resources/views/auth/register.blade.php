@extends('layouts.guest')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-bold text-white">Create Account</h2>
        <p class="text-xs text-slate-500 mt-1">Register to start building your company.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="John Doe">
            @error('name')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="ceo@company.com">
            @error('email')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
            <input type="password" name="password" required autocomplete="new-password"
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1.5">Confirm Password</label>
            <input type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-slate-900/60 border border-slate-600/50 rounded-lg px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-500/60 focus:ring-1 focus:ring-amber-500/40 outline-none transition"
                placeholder="••••••••">
            @error('password_confirmation')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-amber-600 hover:bg-amber-500 text-white font-semibold py-2.5 rounded-lg text-sm transition shadow-lg shadow-amber-900/20">
            Register
        </button>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-xs text-slate-500 hover:text-amber-400 transition">Already have an account? Sign In</a>
        </div>
    </form>
@endsection