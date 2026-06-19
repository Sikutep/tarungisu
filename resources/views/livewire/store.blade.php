<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" style="background-color: var(--color-tv-bg);">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold" style="color: var(--color-tv-text);">Rewards Store</h1>
        <div class="text-xl font-semibold px-4 py-2 rounded-lg" style="background-color: var(--color-tv-panel); color: var(--color-degen-bull);">
            Balance: {{ number_format(Auth::user()->hype_coins, 2) }} HC
        </div>
    </div>



    @error('redeem')
        <div class="mb-4 px-4 py-3 rounded-lg" style="background-color: var(--color-degen-bear); color: var(--color-tv-bg);">
            {{ $message }}
        </div>
    @enderror
    
    @error('withdraw')
        <div class="mb-4 px-4 py-3 rounded-lg" style="background-color: var(--color-degen-bear); color: var(--color-tv-bg);">
            {{ $message }}
        </div>
    @enderror

    <div class="grid grid-cols-1 gap-8">
        <!-- Rewards Catalog -->
        <div class="w-full">
            <h2 class="text-2xl font-bold mb-4" style="color: var(--color-tv-text);">Redeem Items</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($rewards as $reward)
                    <div class="rounded-xl overflow-hidden shadow-lg border transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl" style="background-color: var(--color-tv-panel); border-color: var(--color-tv-border);">
                        @if($reward->image_url)
                            <img src="{{ $reward->image_url }}" alt="{{ $reward->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 flex items-center justify-center" style="background-color: var(--color-tv-bg);">
                                <span style="color: var(--color-tv-border);">No Image</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="text-lg font-bold" style="color: var(--color-tv-text);">{{ $reward->name }}</h3>
                            <p class="mt-1 text-sm" style="color: var(--color-tv-border);">{{ Str::limit($reward->description, 100) }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-bold text-lg" style="color: var(--color-degen-bull);">{{ number_format($reward->price_hc, 2) }} HC</span>
                                <span class="text-sm" style="color: var(--color-tv-text);">Stock: {{ $reward->stock }}</span>
                            </div>
                            <button wire:click="redeem({{ $reward->id }})" class="mt-4 w-full py-2 rounded-lg font-bold transition-colors hover:opacity-80" style="background-color: var(--color-tv-bull); color: var(--color-tv-bg);" {{ $reward->stock <= 0 ? 'disabled' : '' }}>
                                {{ $reward->stock > 0 ? 'Redeem' : 'Out of Stock' }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 sm:col-span-2 md:col-span-3 py-8 text-center rounded-lg border" style="border-color: var(--color-tv-border); color: var(--color-tv-border);">
                        No rewards available at the moment.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
