@extends('layouts.game')

@section('title', 'Products')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Products & Portfolio</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage your product lineup, pricing, and lifecycle.</p>
    </div>
    <button onclick="document.getElementById('productModal').classList.remove('hidden')" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">+ Launch Product</button>
</div>

<!-- Launch Product Modal -->
<div id="productModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-white mb-4">Launch New Product</h3>
        <p class="text-xs text-slate-400 mb-4">Launch cost: $10,000</p>
        <form method="POST" action="{{ route('game.products.store') }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <label class="text-xs text-slate-400 block mb-1">Product Name</label>
                    <input type="text" name="name" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="text-xs text-slate-400 block mb-1">Category</label>
                    <select name="category" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                        <option value="Electronics">Electronics</option>
                        <option value="Software">Software</option>
                        <option value="Services">Services</option>
                        <option value="Hardware">Hardware</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-slate-400 block mb-1">Selling Price ($)</label>
                        <input type="number" name="price" value="499" min="10" step="1" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                    <div>
                        <label class="text-xs text-slate-400 block mb-1">Production Cost ($)</label>
                        <input type="number" name="production_cost" value="250" min="5" step="1" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-5">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-500 text-white py-2 rounded-lg text-sm font-semibold transition">Launch ($10,000)</button>
                <button type="button" onclick="document.getElementById('productModal').classList.add('hidden')" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Product Cards -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    @forelse($products as $product)
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <div class="flex justify-between items-start mb-3">
            <div>
                <h4 class="text-base font-semibold text-white">{{ $product->name }}</h4>
                <p class="text-xs text-slate-500">{{ $product->category }} &middot; <span class="capitalize {{ $product->lifecycle_stage === 'growth' ? 'text-green-400' : ($product->lifecycle_stage === 'decline' ? 'text-red-400' : 'text-amber-400') }}">{{ $product->lifecycle_stage }}</span></p>
            </div>
            <form method="POST" action="{{ route('game.products.destroy', $product->id) }}" onsubmit="return confirm('Discontinue {{ $product->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-[10px] border border-red-500/30 text-red-400 px-2 py-1 rounded hover:bg-red-500/10 transition">Discontinue</button>
            </form>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-3">
            <div><p class="text-[10px] text-slate-500 mb-0.5">Price</p><p class="text-sm font-semibold text-white font-mono">${{ number_format($product->price, 0) }}</p></div>
            <div><p class="text-[10px] text-slate-500 mb-0.5">Cost</p><p class="text-sm font-semibold text-red-400 font-mono">${{ number_format($product->production_cost, 0) }}</p></div>
            <div><p class="text-[10px] text-slate-500 mb-0.5">Margin</p><p class="text-sm font-semibold text-green-400 font-mono">{{ number_format((($product->price - $product->production_cost) / max(1, $product->price)) * 100, 0) }}%</p></div>
        </div>
        <div class="space-y-2">
            <div>
                <div class="flex justify-between text-xs mb-0.5"><span class="text-slate-500">Quality</span><span class="text-white">{{ $product->quality }}%</span></div>
                <div class="w-full h-1 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-blue-400 rounded-full" style="width: {{ $product->quality }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-0.5"><span class="text-slate-500">Demand</span><span class="text-white">{{ $product->demand }}%</span></div>
                <div class="w-full h-1 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-amber-400 rounded-full" style="width: {{ $product->demand }}%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-xs mb-0.5"><span class="text-slate-500">Popularity</span><span class="text-white">{{ $product->popularity }}%</span></div>
                <div class="w-full h-1 bg-slate-700 rounded-full overflow-hidden"><div class="h-full bg-green-400 rounded-full" style="width: {{ $product->popularity }}%"></div></div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-2 bg-slate-800 border border-slate-700/50 rounded-xl p-8 text-center">
        <p class="text-slate-500">No products in your portfolio yet. Launch your first product!</p>
    </div>
    @endforelse
</div>
@endsection
