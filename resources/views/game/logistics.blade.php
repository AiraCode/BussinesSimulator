@extends('layouts.game')

@section('title', 'Logistics')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Logistics & Supply Chain</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage distribution, warehousing, and shipping.</p>
    </div>
    <form method="POST" action="{{ route('game.logistics.expand') }}">
        @csrf
        <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">+ Expand Warehouse ($20K)</button>
    </form>
</div>

@php
    $avgShipping = $logistics->avg('shipping_cost') ?? 0;
    $avgSpeed = $logistics->avg('delivery_speed') ?? 0;
    $totalCapacity = $logistics->sum('warehouse_capacity');
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Avg. Shipping Cost</p>
        <p class="text-2xl font-bold text-red-400 font-mono">${{ number_format($avgShipping, 2) }} / unit</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Delivery Speed</p>
        <p class="text-2xl font-bold text-white">{{ number_format($avgSpeed, 1) }} Days</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Total Warehouse Capacity</p>
        <p class="text-2xl font-bold text-amber-400">{{ number_format($totalCapacity) }} <span class="text-sm font-normal text-slate-500 ml-1">units</span></p>
    </div>
</div>

<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Logistics Routes</h3>
    </div>
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-700/50 text-xs text-slate-500">
            <tr>
                <th class="px-5 py-3 font-medium">Route ID</th>
                <th class="px-5 py-3 font-medium">Transport Efficiency</th>
                <th class="px-5 py-3 font-medium">Shipping Cost</th>
                <th class="px-5 py-3 font-medium">Warehouse Cap.</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/30">
            @forelse($logistics as $log)
            <tr class="hover:bg-slate-700/20 transition">
                <td class="px-5 py-3 text-white font-medium">RT-{{ str_pad($log->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center">
                        <div class="w-16 h-1.5 bg-slate-700 rounded-full mr-2 overflow-hidden"><div class="h-full bg-green-400 rounded-full" style="width: {{ $log->transportation_efficiency }}%"></div></div>
                        <span class="text-xs text-slate-400">{{ $log->transportation_efficiency }}%</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-red-400 font-mono">${{ number_format($log->shipping_cost, 2) }}</td>
                <td class="px-5 py-3 text-slate-300">{{ number_format($log->warehouse_capacity) }} units</td>
                <td class="px-5 py-3 text-right">
                    <form method="POST" action="{{ route('game.logistics.upgrade', $log->id) }}">
                        @csrf
                        <button type="submit" class="text-xs border border-amber-500/30 text-amber-400 px-3 py-1 rounded hover:bg-amber-500/10 transition">Upgrade ($10K)</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No logistics routes configured.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
