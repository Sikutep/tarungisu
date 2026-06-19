<div class="h-full w-full bg-[var(--color-tv-bg)] p-8 overflow-y-auto flex flex-col items-center">
    <div class="max-w-3xl w-full">
        <h1 class="text-3xl font-bold text-white mb-2">Top Up HypeCoins</h1>
        <p class="text-[var(--color-tv-text-muted)] mb-8">Fuel your degenerate trading strategies. (Dev Mode: Free Money!)</p>

        @if ($successMessage)
            <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 text-green-500 rounded font-bold">
                {{ $successMessage }}
            </div>
        @endif
        @if ($errorMessage)
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-500 rounded font-bold">
                {{ $errorMessage }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Package 1 -->
            <div class="bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg p-6 flex flex-col items-center hover:border-[var(--color-tv-accent)] transition cursor-pointer">
                <div class="text-[var(--color-tv-accent)] mb-4">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-white mb-2">Starter Pack</h2>
                <div class="text-2xl font-bold text-green-400 mb-6">1,000 HC</div>
                <button wire:click="buy(1000)" wire:loading.attr="disabled" class="w-full py-2 bg-[var(--color-tv-accent)] hover:bg-blue-600 text-white font-bold rounded transition">
                    Get 1,000 HC
                </button>
            </div>

            <!-- Package 2 -->
            <div class="relative bg-[var(--color-tv-panel)] border border-[var(--color-tv-accent)] rounded-lg p-6 flex flex-col items-center transform scale-105 shadow-lg shadow-blue-500/10">
                <div class="absolute -top-3 bg-[var(--color-tv-accent)] text-white text-xs font-bold px-3 py-1 rounded-full">POPULAR</div>
                <div class="text-[var(--color-tv-bull)] mb-4 mt-2">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-white mb-2">Degen Pack</h2>
                <div class="text-2xl font-bold text-green-400 mb-6">5,000 HC</div>
                <button wire:click="buy(5000)" wire:loading.attr="disabled" class="w-full py-2 bg-[var(--color-tv-bull)] hover:bg-[#2bbbaf] text-white font-bold rounded transition">
                    Get 5,000 HC
                </button>
            </div>

            <!-- Package 3 -->
            <div class="bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg p-6 flex flex-col items-center hover:border-yellow-500 transition cursor-pointer">
                <div class="text-yellow-500 mb-4">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-white mb-2">Whale Pack</h2>
                <div class="text-2xl font-bold text-green-400 mb-6">100,000 HC</div>
                <button wire:click="buy(100000)" wire:loading.attr="disabled" class="w-full py-2 bg-yellow-600 hover:bg-yellow-500 text-white font-bold rounded transition">
                    Get 100,000 HC
                </button>
            </div>
        </div>
    </div>
</div>
