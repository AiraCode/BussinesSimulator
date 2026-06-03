<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Corpora - @yield('title')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>

    <body class="bg-[#0B1120] text-gray-100 antialiased overflow-hidden font-sans">

        <div x-data="{ sidebarOpen: true }" class="flex h-screen w-screen overflow-hidden">

            <aside :class="sidebarOpen ? 'w-64' : 'w-20'"
                class="transition-all duration-300 bg-[#111827]/95 backdrop-blur border-r border-white/5 flex flex-col justify-between z-20 shrink-0">
                <div>
                    <div class="h-16 flex items-center border-b border-white/5 px-4 justify-between">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 font-bold shrink-0">
                                C
                            </div>
                            <div x-show="sidebarOpen" x-transition.opacity class="min-w-[100px]">
                                <h1 class="text-xs tracking-[0.2em] font-bold text-white uppercase">CORPORA</h1>
                                <p class="text-[10px] text-gray-500">Business Simulator</p>
                            </div>
                        </div>
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="text-gray-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>

                    <nav class="p-3 space-y-1 mt-2 overflow-y-auto max-h-[calc(100vh-180px)]">
                        <a href="/dashboard" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl {{ Request::is('dashboard') ? 'bg-emerald-500/10 text-emerald-400 font-medium' : 'hover:bg-white/5 text-gray-400 hover:text-white transition' }}">
                            <span class="text-lg shrink-0">📊</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Dashboard</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">💰</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Finance</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">👥</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Human Resource</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">📦</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Products</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">🏢</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Operations</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">🎯</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Market</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">📢</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Media & PR</span>
                        </a>

                        <a href="#" :class="sidebarOpen ? 'px-4 justify-start' : 'justify-center px-0'"
                            class="flex items-center gap-3 py-3 rounded-2xl hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <span class="text-lg shrink-0">⚖️</span>
                            <span x-show="sidebarOpen" x-transition.opacity class="text-sm">Legal</span>
                        </a>
                    </nav>
                </div>

                <div class="p-3 border-t border-white/5 bg-[#0F172A]/40 flex flex-col items-center">
                    <div class="flex items-center gap-3 w-full overflow-hidden justify-center"
                        :class="sidebarOpen ? 'px-2' : 'px-0'">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 font-bold shrink-0 text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div x-show="sidebarOpen" x-transition.opacity class="flex-1 min-w-0">
                            <p class="text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-gray-500 truncate">CEO</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3 w-full">
                        @csrf
                        <button
                            class="w-full rounded-xl bg-red-500/5 hover:bg-red-500/10 text-red-400 py-1.5 text-xs transition border border-red-500/10 flex items-center justify-center">
                            <span x-show="sidebarOpen">Exit Company</span>
                            <span x-show="!sidebarOpen">❌</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

                <header
                    class="h-16 border-b border-white/5 bg-[#0F172A]/60 backdrop-blur px-6 flex items-center justify-between shrink-0 z-10">
                    <div>
                        <h2 class="text-md font-semibold text-white">@yield('page_title')</h2>
                        <p class="text-[11px] text-gray-500 mt-0.5">@yield('page_subtitle')</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden lg:flex items-center gap-2">
                            <div class="bg-white/5 border border-white/5 rounded-2xl px-4 py-1.5 min-w-[120px]">
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">Cash Flow</p>
                                <p class="text-md font-bold text-emerald-400">$1.5M</p>
                            </div>
                            <div class="bg-white/5 border border-white/5 rounded-2xl px-4 py-1.5 min-w-[120px]">
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">Stock</p>
                                <p class="text-md font-bold text-blue-400">$24.50</p>
                            </div>
                            <div class="bg-white/5 border border-white/5 rounded-2xl px-4 py-1.5 min-w-[120px]">
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">Business Day</p>
                                <p class="text-md font-bold text-white">Day 1</p>
                            </div>
                        </div>

                        <button
                            class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-xs font-bold text-black transition shadow-lg shadow-emerald-500/10 shrink-0">
                            Advance Day
                        </button>
                    </div>
                </header>

                <div class="flex-1 overflow-hidden">
                    @yield('content')
                </div>

            </div>
        </div>

    </body>

</html>