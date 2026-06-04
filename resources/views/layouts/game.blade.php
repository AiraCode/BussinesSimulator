<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corpora Simulator - @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-300 antialiased flex h-screen overflow-hidden">

    <!-- Left Sidebar -->
    <aside class="w-60 bg-slate-800 border-r border-slate-700/50 flex flex-col h-full">
        <!-- Logo Area -->
        <div class="h-16 flex items-center px-5 border-b border-slate-700/50 shrink-0">
            <div class="w-8 h-8 bg-amber-500/15 rounded-lg flex items-center justify-center mr-3 border border-amber-500/25">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-sm font-bold text-white">Corpora</h1>
                <p class="text-[10px] text-slate-500">Business Simulator</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">
            <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-2 mt-3">Management</p>
            <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('game.finance') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.finance') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Finance
            </a>
            <a href="{{ route('game.hr') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.hr') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Human Resources
            </a>

            <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-2 mt-5">Operations</p>
            <a href="{{ route('game.products') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.products') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>
            <a href="{{ route('game.market') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.market') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Market
            </a>
            <a href="{{ route('game.technology') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.technology') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                Technology
            </a>
            <a href="{{ route('game.factory') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.factory') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Factories
            </a>
            <a href="{{ route('game.logistics') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.logistics') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Logistics
            </a>

            <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-2 mt-5">Corporate Affairs</p>
            <a href="{{ route('game.investors') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.investors') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path></svg>
                Investors
            </a>
            <a href="{{ route('game.media') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.media') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20a2 2 0 012 2v9a2 2 0 01-2 2z"></path></svg>
                Media & PR
            </a>
            <a href="{{ route('game.legal') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.legal') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                Legal
            </a>
            <a href="{{ route('game.economy') }}" class="flex items-center px-3 py-2 text-sm rounded-lg transition {{ request()->routeIs('game.economy') ? 'bg-amber-500/15 text-amber-400 font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-700/50' }}">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Economy
            </a>
        </nav>

        <!-- User Area -->
        <div class="p-3 border-t border-slate-700/50 shrink-0">
            <div class="flex items-center px-2 py-2">
                <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-300 mr-3">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden flex-1">
                    <p class="text-xs font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate">CEO</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-slate-500 hover:text-white rounded-lg hover:bg-slate-700/50 transition">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">

        <!-- Flash Messages -->
        @if(session('event_message'))
        <div class="bg-amber-500/10 border-b border-amber-500/20 text-amber-300 px-6 py-3 flex items-center justify-between shrink-0">
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-sm">{{ session('event_message') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-amber-400 hover:text-amber-200 ml-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-500/10 border-b border-red-500/20 text-red-300 px-6 py-3 flex items-center justify-between shrink-0">
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-200 ml-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif

        <!-- Top Bar -->
        <header class="h-14 bg-slate-800/80 backdrop-blur-sm border-b border-slate-700/50 flex items-center justify-between px-6 shrink-0">
            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <span class="text-xs text-slate-500 mr-2">Cash</span>
                    <span class="text-sm font-semibold text-white font-mono">${{ number_format($company->cash ?? 0, 0) }}</span>
                </div>
                <div class="w-px h-5 bg-slate-700"></div>
                <div class="flex items-center">
                    <span class="text-xs text-slate-500 mr-2">Stock</span>
                    <span class="text-sm font-semibold text-white font-mono">${{ number_format($company->stock_price ?? 0, 2) }}</span>
                </div>
                <div class="w-px h-5 bg-slate-700"></div>
                <div class="flex items-center">
                    <span class="text-xs text-slate-500 mr-2">Reputation</span>
                    <span class="text-sm font-semibold text-white">{{ $company->reputation ?? 0 }}/100</span>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <span class="text-sm font-medium text-white">Month {{ $company->current_month ?? 1 }}, Year {{ $company->current_year ?? 1 }}</span>
                </div>
                <form method="POST" action="{{ route('game.next-turn') }}">
                    @csrf
                    <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition flex items-center">
                        Next Turn
                        <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Scrollable Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-slate-900">
            @yield('content')
        </main>
    </div>

</body>
</html>