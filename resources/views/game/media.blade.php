@extends('layouts.game')

@section('title', 'Media & PR')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Media & Public Relations</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage corporate image, press releases, and public trust.</p>
    </div>
    <form method="POST" action="{{ route('game.media.campaign') }}">
        @csrf
        <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Launch PR Campaign ($15K)</button>
    </form>
</div>

<div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 mb-6">
    <div class="flex flex-col md:flex-row items-center gap-8">
        <div class="text-center shrink-0">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-bold mb-2">Reputation</p>
            <div class="relative w-28 h-28 flex items-center justify-center mx-auto">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <path class="text-slate-700" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="100, 100" />
                    <path class="text-amber-500" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="{{ $company->reputation ?? 50 }}, 100" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl font-bold text-white">{{ $company->reputation ?? 50 }}</span>
                </div>
            </div>
        </div>
        <div class="flex-1 w-full space-y-3">
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Public Trust</span><span class="text-white">{{ $company->public_trust ?? 50 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-blue-400 rounded-full" style="width: {{ $company->public_trust ?? 50 }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Brand Strength</span><span class="text-white">{{ $reputation->brand_strength ?? 30 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-purple-400 rounded-full" style="width: {{ $reputation->brand_strength ?? 30 }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Customer Satisfaction</span><span class="text-white">{{ $reputation->customer_satisfaction ?? 50 }}%</span></div>
                <div class="w-full h-1.5 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-green-400 rounded-full" style="width: {{ $reputation->customer_satisfaction ?? 50 }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-1"><span class="text-slate-400">Media Sentiment</span><span class="text-white capitalize">{{ $reputation->media_sentiment ?? 'Neutral' }}</span></div>
            </div>
        </div>
    </div>
</div>

<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Live News Feed</h3>
    </div>
    <ul class="divide-y divide-slate-700/30">
        @forelse($news as $article)
        <li class="px-5 py-4 hover:bg-slate-700/20 transition flex gap-4">
            <div class="shrink-0 mt-1">
                <span class="w-2 h-2 rounded-full block {{ $article->impact === 'positive' ? 'bg-green-400' : ($article->impact === 'negative' ? 'bg-red-400' : 'bg-slate-400') }}"></span>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-white">{{ $article->headline }}</h4>
                <p class="text-xs text-slate-400 mt-1">{{ $article->content }}</p>
                <span class="text-[10px] text-slate-500 mt-1 block">Turn {{ $article->turn_number }} &middot; {{ ucfirst($article->category) }}</span>
            </div>
        </li>
        @empty
        <li class="px-5 py-8 text-center text-slate-500 text-sm">No recent news stories.</li>
        @endforelse
    </ul>
</div>
@endsection
