@extends('layouts.guest')

@section('content')
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white">Reset Security Key</h2>
        <p class="text-xs text-gray-500 mt-1">Set your new password below.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">Email Terminal</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="ceo@company.com">
            @error('email')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">New Security Key</label>
            <input type="password" name="password" required autocomplete="new-password"
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">Confirm Security Key</label>
            <input type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="••••••••">
            @error('password_confirmation')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-500 text-black font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-900/20">
            Reset Password
        </button>
    </form>
@endsection
