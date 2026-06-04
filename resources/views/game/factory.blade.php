@extends('layouts.game')

@section('title', 'Factories & Production')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Factories & Production</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage manufacturing facilities and suppliers.</p>
    </div>
    <button onclick="document.getElementById('buildModal').classList.remove('hidden')" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">+ Build Factory ($50,000)</button>
</div>

<!-- Build Factory Modal -->
<div id="buildModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-white mb-4">Build New Factory</h3>
        <form method="POST" action="{{ route('game.factory.build') }}">
            @csrf
            <div>
                <label class="text-xs text-slate-400 block mb-1">Factory Name</label>
                <input type="text" name="factory_name" required placeholder="e.g. East Wing Assembly" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>
            <div class="flex gap-3 mt-5">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-500 text-white py-2 rounded-lg text-sm font-semibold transition">Build ($50,000)</button>
                <button type="button" onclick="document.getElementById('buildModal').classList.add('hidden')" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-4">
        <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Your Facilities</h3>
        @forelse($factories as $factory)
        <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h4 class="text-base font-semibold text-white">{{ $factory->factory_name }}</h4>
                <p class="text-xs text-slate-500 mt-0.5">Capacity: {{ $factory->worker_capacity }} workers &middot; Energy: {{ $factory->energy_usage }} kW</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-center">
                    <p class="text-[10px] text-slate-500 mb-1">Efficiency</p>
                    <div class="flex items-center">
                        <div class="w-16 h-1.5 bg-slate-700 rounded-full mr-2 overflow-hidden"><div class="h-full bg-green-400 rounded-full" style="width: {{ $factory->efficiency }}%"></div></div>
                        <span class="text-xs font-semibold text-white">{{ $factory->efficiency }}%</span>
                    </div>
                </div>
                <div class="text-center">
                    <p class="text-[10px] text-slate-500">Speed</p>
                    <p class="text-sm font-semibold text-white">{{ $factory->production_speed }}x</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] text-slate-500">Maintenance</p>
                    <p class="text-sm font-semibold text-red-400 font-mono">${{ number_format($factory->maintenance_cost, 0) }}</p>
                </div>
                <form method="POST" action="{{ route('game.factory.upgrade', $factory->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 border border-amber-500/30 text-amber-400 rounded-lg hover:bg-amber-500/10 text-xs transition">Upgrade ($15K)</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-8 text-center">
            <p class="text-slate-500">No factories built yet. Build your first factory to start manufacturing!</p>
        </div>
        @endforelse
    </div>

    <div class="space-y-4">
        <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Suppliers</h3>
        <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-700/30">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-700/20 transition">
                        <td class="px-5 py-4">
                            <div class="flex justify-between items-start mb-1">
                                <p class="text-white font-medium">{{ $supplier->supplier_name }}</p>
                                <span class="text-xs font-mono text-amber-400">${{ number_format($supplier->material_cost, 0) }}/unit</span>
                            </div>
                            <div class="flex justify-between text-[10px] text-slate-500">
                                <span>Quality: Lv {{ $supplier->quality_level }}</span>
                                <span>Reliability: {{ $supplier->reliability }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td class="px-5 py-8 text-center text-slate-500">No suppliers.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
