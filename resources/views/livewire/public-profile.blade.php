<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- Profile Header -->
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 shadow-xl flex flex-col md:flex-row items-center md:items-start gap-6">
            <div class="flex-shrink-0">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full border-4 border-indigo-500 object-cover">
                @else
                    <div class="w-32 h-32 rounded-full border-4 border-indigo-500 bg-gray-700 flex items-center justify-center text-4xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl font-bold text-white mb-2">{{ $user->name }}</h1>
                <p class="text-indigo-400 mb-4">{{ '@' . ($user->username ?? 'user'.$user->id) }}</p>
                @if($user->bio)
                    <p class="text-gray-300 mb-6">{{ $user->bio }}</p>
                @endif
                
                @error('copy') <span class="text-red-500 block mb-2">{{ $message }}</span> @enderror
                
                @if(Auth::id() !== $user->id)
                    <div class="flex flex-col md:flex-row items-center gap-4">
                        <button wire:click="toggleCopyTrade" class="px-6 py-2 rounded-xl font-bold transition-all {{ $isCopying ? 'bg-red-500 hover:bg-red-600 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white' }}">
                            {{ $isCopying ? 'Stop Copying' : 'Copy Trade' }}
                        </button>
                        
                        @if(!$isCopying)
                            <div class="flex items-center gap-2 text-sm text-gray-400">
                                <label for="max_amount">Max HC per trade:</label>
                                <input type="number" wire:model="maxAmountPerTrade" id="max_amount" class="w-24 bg-gray-900 border border-gray-700 rounded px-2 py-1 text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 shadow-xl text-center">
                <div class="text-gray-400 text-sm mb-1">Total Balance</div>
                <div class="text-3xl font-bold text-yellow-400">{{ number_format($totalHC) }} HC</div>
            </div>
            
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 shadow-xl text-center">
                <div class="text-gray-400 text-sm mb-1">Win Rate</div>
                <div class="text-3xl font-bold {{ $winRate >= 50 ? 'text-green-400' : 'text-red-400' }}">{{ $winRate }}%</div>
            </div>
            
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 shadow-xl text-center">
                <div class="text-gray-400 text-sm mb-1">Active Positions</div>
                <div class="text-3xl font-bold text-indigo-400">{{ $activePositions }}</div>
            </div>
        </div>

    </div>
</div>
