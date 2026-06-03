<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Authentication | Corpora Simulator</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-[#0B1120] text-gray-200 antialiased font-sans selection:bg-emerald-500/30">

        <div class="min-h-screen flex flex-col justify-center items-center p-6">

            <div class="mb-8 text-center animate-in fade-in zoom-in duration-500">
                <div
                    class="w-16 h-16 bg-emerald-500/10 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-emerald-500/20">
                    <span class="text-2xl font-black text-emerald-400">C</span>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-[0.2em] uppercase">CORPORA</h1>
                <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-widest">Business Management Terminal</p>
            </div>

            <div class="w-full max-w-sm bg-[#111827] border border-white/5 p-8 rounded-3xl shadow-2xl">
                @yield('content')
            </div>

            <p class="mt-8 text-[10px] text-gray-600">
                © 2026 Corpora Simulator. All access monitored.
            </p>
        </div>

    </body>

</html>