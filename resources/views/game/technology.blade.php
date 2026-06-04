@extends('layouts.game')

@section('title', 'Technology & R&D')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Technology & R&D</h2>
        <p class="text-sm text-slate-500 mt-0.5">Research innovations to improve products and efficiency.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Active Research -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Active Research</h3>
        </div>
        <div class="p-5">
            @php $activeResearch = $research->where('completed', false); @endphp
            @forelse($activeResearch as $project)
            <div class="mb-4 last:mb-0">
                <div class="flex justify-between items-end mb-2">
                    <div>
                        <h4 class="text-sm font-semibold text-white">{{ $project->technology->technology_name ?? 'Unknown' }}</h4>
                        <p class="text-xs text-slate-500">Budget: ${{ number_format($project->assigned_budget) }}/turn</p>
                    </div>
                    <span class="text-xs font-mono text-amber-400">{{ $project->progress }}%</span>
                </div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full transition-all" style="width: {{ $project->progress }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-500 text-center py-4">No active research. Start a project below!</p>
            @endforelse

            @if($research->where('completed', true)->count() > 0)
            <div class="mt-4 pt-4 border-t border-slate-700/50">
                <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Completed</p>
                @foreach($research->where('completed', true) as $done)
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-green-400 text-xs">✓</span>
                    <span class="text-sm text-slate-300">{{ $done->technology->technology_name ?? 'Unknown' }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Available Technologies -->
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-white">Available Technologies</h3>
        </div>
        <div class="p-0">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-700/30">
                    @forelse($technologies as $tech)
                    <tr class="hover:bg-slate-700/20 transition">
                        <td class="px-5 py-3">
                            <p class="text-white font-medium">{{ $tech->technology_name }}</p>
                            <p class="text-xs text-slate-500">{{ $tech->description }}</p>
                            <p class="text-[10px] text-slate-500 mt-1">+{{ $tech->efficiency_bonus }}% efficiency &middot; {{ $tech->research_time }} turns</p>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <span class="text-amber-400 font-mono text-xs block mb-2">${{ number_format($tech->unlock_cost, 0) }}</span>
                            @if(in_array($tech->id, $completedIds))
                                <span class="text-[10px] text-green-400 font-bold">✓ COMPLETED</span>
                            @elseif(in_array($tech->id, $activeIds))
                                <span class="text-[10px] text-amber-400 font-bold">RESEARCHING...</span>
                            @else
                                <form method="POST" action="{{ route('game.technology.research', $tech->id) }}">
                                    @csrf
                                    <button type="submit" class="text-[10px] border border-amber-500/30 text-amber-400 px-3 py-1.5 rounded hover:bg-amber-500/10 transition">Research</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="px-5 py-6 text-center text-slate-500">No technologies available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
