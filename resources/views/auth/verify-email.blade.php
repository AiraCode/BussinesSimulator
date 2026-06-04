@extends('layouts.guest')

@section('content')
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white">Email Verification</h2>
        <p class="text-xs text-gray-500 mt-1">Please verify your email address by clicking the link we just sent to you.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm text-emerald-400">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-500 text-black font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-900/20">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full border border-white/10 hover:border-white/20 text-gray-400 hover:text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition">
                Log Out
            </button>
        </form>
    </div>
@endsection
