@extends('layouts.guest')

@section('content')
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white">Confirm Access</h2>
        <p class="text-xs text-gray-500 mt-1">This is a secure area. Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1.5">Security Key</label>
            <input type="password" name="password" required autocomplete="current-password"
                class="w-full bg-[#0B1120] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-500 text-black font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-900/20">
            Confirm
        </button>
    </form>
@endsection
