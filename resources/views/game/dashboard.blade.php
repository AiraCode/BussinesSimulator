@extends('layouts.game')

@section('title', 'Dashboard')
@section('page_title', 'Executive Overview')
@section('page_subtitle', 'Corporate management and operational analytics.')

@section('content')
    <div class="h-full overflow-y-auto p-6 space-y-6">

        <div>
            <h3 class="text-xl font-bold text-white">Selamat Datang, CEO</h3>
            <p class="text-xs text-gray-400 mt-0.5">Ini adalah pusat kendali operasional perusahaan Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                    <span>Reputasi Perusahaan</span>
                    <span class="text-emerald-400">+4.2%</span>
                </div>
                <h4 class="text-xl font-bold text-white">75%</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-2.5 overflow-hidden">
                    <div class="bg-emerald-400 h-full w-[75%]"></div>
                </div>
            </div>

            <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                    <span>Morale Karyawan</span>
                    <span class="text-gray-400">Stable</span>
                </div>
                <h4 class="text-xl font-bold text-white">60%</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-2.5 overflow-hidden">
                    <div class="bg-yellow-400 h-full w-[60%]"></div>
                </div>
            </div>

            <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                    <span>Market Share</span>
                    <span class="text-red-400">-1.1%</span>
                </div>
                <h4 class="text-xl font-bold text-white">5%</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-2.5 overflow-hidden">
                    <div class="bg-blue-400 h-full w-[5%]"></div>
                </div>
            </div>

            <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                    <span>Tingkat Stabilitas</span>
                    <span class="text-emerald-400">Normal</span>
                </div>
                <h4 class="text-xl font-bold text-white">Stabil</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-2.5 overflow-hidden">
                    <div class="bg-emerald-400 h-full w-full"></div>
                </div>
            </div>
        </div>

        <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
            <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-3">Aksi Cepat (Quick Actions)</p>
            <div class="flex flex-wrap gap-2">
                <button
                    class="px-4 py-2 text-xs font-medium bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 transition">
                    🚀 Rilis Produk Baru
                </button>
                <button
                    class="px-4 py-2 text-xs font-medium bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 transition">
                    🤝 Rekrut Karyawan
                </button>
                <button
                    class="px-4 py-2 text-xs font-medium bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 transition">
                    📊 Ajukan Pinjaman
                </button>
                <button
                    class="px-4 py-2 text-xs font-medium bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 transition">
                    🛡️ Kampanye PR
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

            <div
                class="xl:col-span-8 bg-white/5 border border-white/5 rounded-3xl p-5 h-[380px] flex flex-col justify-between">
                <div>
                    <h4 class="text-sm font-semibold text-white">Financial Performance</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Revenue, expenses, and stock asset trends</p>
                </div>
                <div
                    class="w-full flex-1 mt-4 rounded-xl bg-[#0F172A]/60 border border-white/5 flex items-center justify-center text-gray-600 text-xs">
                    Analytics Graph Performance Area
                </div>
            </div>

            <div class="xl:col-span-4 space-y-4">

                <div class="bg-white/5 border border-white/5 rounded-3xl p-5 h-[220px] flex flex-col">
                    <div class="flex items-center justify-between mb-3 shrink-0">
                        <h4 class="text-xs font-semibold text-white uppercase tracking-wider text-gray-300">Live Business
                            Feed</h4>
                        <span class="text-[9px] text-emerald-400 font-bold tracking-widest animate-pulse">● LIVE</span>
                    </div>
                    <div class="space-y-3 overflow-y-auto flex-1 pr-1 text-xs">
                        <div class="border-l-2 border-yellow-500 pl-3">
                            <p class="text-[10px] text-gray-500">Day 1</p>
                            <p class="text-gray-300">New CEO officially appointed to restructure the company after severe
                                financial decline.</p>
                        </div>
                        <div class="border-l-2 border-blue-500 pl-3">
                            <p class="text-[10px] text-gray-500">Global Economy</p>
                            <p class="text-gray-300">Global market remains stable with moderate inflation and steady
                                consumer demand.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/5 border border-white/5 rounded-3xl p-5 space-y-3">
                    <h4 class="text-xs font-semibold text-white uppercase tracking-wider text-gray-300">Company Status</h4>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-400">Market Confidence</span>
                            <span class="text-white">72%</span>
                        </div>
                        <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full w-[72%] bg-emerald-400"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-400">Operational Efficiency</span>
                            <span class="text-white">64%</span>
                        </div>
                        <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full w-[64%] bg-blue-400"></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection