<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Authentication | Corpora Simulator</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>

    <body class="bg-slate-900 text-slate-300 antialiased">

        <div class="min-h-screen flex flex-col justify-center items-center p-6">

            <div class="mb-8 text-center">
                <div class="w-14 h-14 bg-amber-500/15 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-amber-500/25">
                    <svg class="w-7 h-7 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-white tracking-wide">Corpora Simulator</h1>
                <p class="text-xs text-slate-500 mt-1">Build your business empire</p>
            </div>

            <div class="w-full max-w-sm bg-slate-800/70 border border-slate-700/50 p-8 rounded-2xl shadow-xl">
                @yield('content')
            </div>

            <p class="mt-8 text-[10px] text-slate-600">
                &copy; 2026 Corpora Simulator. All rights reserved.
            </p>
        </div>

    </body>

</html>