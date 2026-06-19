<div class="h-full w-full bg-[#0e0e0e] flex flex-col overflow-y-auto font-sans">
    
    <!-- Hero / Ringkasan Pasar Section -->
    <div class="p-6">
        <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
            Ringkasan pasar <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </h2>
        
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
            
            <!-- Left Chart Placeholder (Like IHSG in TV) -->
            <div class="xl:col-span-2 border border-[#2a2e39] rounded-xl bg-[#131722] p-4 flex flex-col min-h-[350px]">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-900 flex items-center justify-center mr-3 shrink-0">
                            <span class="text-blue-300 font-bold">IDX</span>
                        </div>
                        <div>
                            <div class="text-gray-300 text-sm font-medium">TarungIsu Index <span class="bg-[#2a2e39] text-gray-400 text-[10px] px-1 rounded ml-1">COMPOSITE</span></div>
                            <div class="flex items-end gap-2">
                                <span class="text-white text-2xl font-bold">{{ number_format($volumeLeaders->sum('pool_yes') + $volumeLeaders->sum('pool_no')) }} <span class="text-xs text-gray-400 font-normal">VOL</span></span>
                                <span class="text-[var(--color-degen-bull)] text-sm font-medium mb-1">+2,07%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Simulated Chart Area -->
                <div class="flex-grow w-full relative">
                    <svg class="absolute inset-0 w-full h-full text-[var(--color-degen-bull)]" preserveAspectRatio="none" viewBox="0 0 100 100">
                        <path d="M0,80 L5,70 L10,75 L15,50 L20,60 L25,30 L30,45 L35,20 L40,35 L45,10 L50,25 L55,15 L60,30 L65,5 L70,25 L75,10 L80,35 L85,20 L90,40 L95,25 L100,50 L100,100 L0,100 Z" fill="rgba(38, 166, 154, 0.1)" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>

            <!-- Right Indices List (Like Indeks Mayor) -->
            <div class="border border-[#2a2e39] rounded-xl bg-[#131722] p-4 flex flex-col">
                <h3 class="text-gray-200 font-medium mb-4">Volume tertinggi</h3>
                <div class="flex-grow flex flex-col space-y-3">
                    @forelse($volumeLeaders->take(5) as $market)
                        <div class="flex justify-between items-center group cursor-pointer" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                            <div class="flex items-center gap-3 w-2/3">
                                @if($market->image_url)
                                    <img src="{{ $market->image_url }}" alt="" class="w-8 h-8 rounded-full object-cover border border-[#2a2e39]">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-[#2a2e39] flex items-center justify-center text-[10px] text-gray-400">M{{$market->id}}</div>
                                @endif
                                <div class="min-w-0">
                                    <div class="text-gray-300 text-xs font-medium truncate group-hover:text-blue-400 transition">{{ $market->title }} <span class="bg-[#2a2e39] text-gray-500 text-[9px] px-1 rounded ml-1">M</span></div>
                                    <div class="text-[#2a2e39] text-[10px] truncate bg-[#2a2e39]/50 w-fit px-1 rounded mt-0.5 text-gray-500 uppercase">{{ $market->category }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-white text-xs font-medium">{{ number_format($market->pool_yes + $market->pool_no) }} <span class="text-[9px] text-gray-500">HC</span></div>
                                <div class="text-[var(--color-degen-bull)] text-[10px]">+{{ rand(1, 15) }},{{ rand(10, 99) }}%</div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
                <div class="mt-4 pt-4 border-t border-[#2a2e39]">
                    <a href="#" class="text-blue-500 hover:text-blue-400 text-xs font-medium flex items-center">
                        Lihat seluruh pasar <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Baru Ditambahkan Section -->
    <div class="px-6 py-4">
        <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
            Baru ditambahkan <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-2">
            @forelse($newMarkets as $market)
                <div class="flex justify-between items-center py-2.5 px-2 hover:bg-[#131722] transition rounded cursor-pointer group" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                    <div class="flex items-center gap-4 w-3/4">
                        @if($market->image_url)
                            <img src="{{ $market->image_url }}" alt="" class="w-8 h-8 rounded-full object-cover">
                        @else
                            <div class="w-8 h-8 rounded-full bg-[#2a2e39] flex items-center justify-center text-[10px] text-gray-400">M{{$market->id}}</div>
                        @endif
                        <div class="min-w-0">
                            <div class="text-gray-200 text-sm font-medium truncate group-hover:text-blue-400">{{ $market->title }}</div>
                            <div class="text-gray-600 text-[10px] mt-0.5">{{ $market->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="px-2 py-1 text-[10px] font-bold rounded uppercase bg-[#2a2e39] text-gray-400 border border-[#2a2e39]">
                            NEW
                        </span>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>

    <!-- Ide Trade Section (Horizontal Scroll Cards) -->
    <div class="px-6 py-4">
        <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
            Ide trade <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </h2>
        
        <div class="flex gap-4 overflow-x-auto pb-4 hide-scrollbar snap-x">
            @forelse($volumeLeaders as $market)
                <div class="min-w-[280px] sm:min-w-[320px] w-[280px] sm:w-[320px] shrink-0 border border-[#2a2e39] rounded-xl bg-[#131722] hover:border-gray-600 transition cursor-pointer overflow-hidden snap-start flex flex-col group" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                    <!-- Fake Chart Image -->
                    <div class="h-40 w-full relative">
                        <img src="{{ $market->image_url }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-80">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#131722] to-transparent"></div>
                        <div class="absolute bottom-2 right-2 px-2 py-1 bg-black/60 backdrop-blur rounded text-[10px] text-white font-mono">{{ $market->current_price_yes }}¢</div>
                        <div class="absolute top-2 left-2 px-2 py-1 bg-blue-600/90 rounded flex items-center">
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                        </div>
                    </div>
                    <!-- Details -->
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-white font-medium text-sm leading-snug line-clamp-2 mb-2">{{ $market->title }}</h3>
                        <p class="text-gray-400 text-xs line-clamp-3 mb-4">{{ $market->description }}</p>
                        
                        <div class="mt-auto flex justify-between items-center text-gray-500 text-xs">
                            <div class="flex items-center">
                                <span>oleh </span> <span class="text-white ml-1">bandar_{{ rand(10,99) }}</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="flex items-center"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg> {{ rand(0, 50) }}</span>
                                <span class="flex items-center"><svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> {{ rand(10, 200) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>

    <!-- Gainers & Losers Grid -->
    <div class="px-6 py-4 grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Saham pelaba (Top Gainers / YES side) -->
        <div>
            <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
                Pasar pelaba <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </h2>
            <div class="flex flex-col gap-1">
                @forelse($topGainers as $market)
                    <div class="flex justify-between items-center py-2.5 px-2 hover:bg-[#131722] transition rounded cursor-pointer group" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                        <div class="flex items-center gap-4 w-2/3">
                            @if($market->image_url)
                                <img src="{{ $market->image_url }}" alt="" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-[#2a2e39] flex items-center justify-center text-[10px] text-gray-400">M{{$market->id}}</div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-gray-200 text-sm font-medium truncate group-hover:text-blue-400">{{ $market->title }} <span class="bg-[#2a2e39] text-gray-400 text-[9px] px-1 rounded ml-1">M</span></div>
                                <div class="text-[#2a2e39] text-[10px] bg-[#2a2e39]/50 w-fit px-1 rounded mt-1 text-gray-500 uppercase">{{ $market->category }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 shrink-0">
                            <div class="text-white text-sm">{{ $market->current_price_yes }}¢</div>
                            <div class="bg-[var(--color-degen-bull)] text-white text-xs font-bold px-2 py-1 rounded w-16 text-center">+{{ rand(10, 45) }},{{ rand(10, 99) }}%</div>
                        </div>
                    </div>
                @empty
                @endforelse
                <a href="#" class="text-blue-500 hover:text-blue-400 text-xs font-medium flex items-center mt-4">
                    Lihat seluruh pasar dengan pertumbuhan harian terbesar <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Saham perugi (Top Losers / NO side) -->
        <div>
            <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
                Pasar perugi <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </h2>
            <div class="flex flex-col gap-1">
                @forelse($topLosers as $market)
                    <div class="flex justify-between items-center py-2.5 px-2 hover:bg-[#131722] transition rounded cursor-pointer group" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                        <div class="flex items-center gap-4 w-2/3">
                            @if($market->image_url)
                                <img src="{{ $market->image_url }}" alt="" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-[#2a2e39] flex items-center justify-center text-[10px] text-gray-400">M{{$market->id}}</div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-gray-200 text-sm font-medium truncate group-hover:text-blue-400">{{ $market->title }} <span class="bg-[#2a2e39] text-gray-400 text-[9px] px-1 rounded ml-1">M</span></div>
                                <div class="text-[#2a2e39] text-[10px] bg-[#2a2e39]/50 w-fit px-1 rounded mt-1 text-gray-500 uppercase">{{ $market->category }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 shrink-0">
                            <div class="text-white text-sm">{{ $market->current_price_yes }}¢</div>
                            <div class="bg-[var(--color-degen-bear)] text-white text-xs font-bold px-2 py-1 rounded w-16 text-center">-{{ rand(10, 45) }},{{ rand(10, 99) }}%</div>
                        </div>
                    </div>
                @empty
                @endforelse
                <a href="#" class="text-blue-500 hover:text-blue-400 text-xs font-medium flex items-center mt-4">
                    Lihat seluruh pasar dengan penurunan harian terbesar <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

    </div>

    <!-- Kalender Perolehan / Baru Saja Berakhir -->
    <div class="px-6 py-8 mt-4 border-t border-[#2a2e39]">
        <h2 class="text-[1.35rem] font-bold text-white mb-6 flex items-center hover:text-gray-300 cursor-pointer transition">
            Baru saja berakhir <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2">
            @forelse($resolvedMarkets as $market)
                <div class="flex justify-between items-center py-2.5 px-2 hover:bg-[#131722] transition rounded cursor-pointer group" onclick="window.Livewire.navigate('{{ route('market.show', $market) }}')">
                    <div class="flex items-center gap-4 w-3/4">
                        @if($market->image_url)
                            <img src="{{ $market->image_url }}" alt="" class="w-8 h-8 rounded-full object-cover opacity-50 grayscale">
                        @endif
                        <div class="min-w-0">
                            <div class="text-gray-400 text-sm font-medium line-clamp-1 group-hover:text-blue-400 line-through">{{ $market->title }}</div>
                            <div class="text-gray-600 text-[10px] mt-0.5">{{ $market->updated_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="px-2 py-1 text-[10px] font-bold rounded uppercase {{ $market->resolved_outcome === 'yes' ? 'bg-[var(--color-degen-bull)]/20 text-[var(--color-degen-bull)] border border-[var(--color-degen-bull)]/30' : 'bg-[var(--color-degen-bear)]/20 text-[var(--color-degen-bear)] border border-[var(--color-degen-bear)]/30' }}">
                            {{ $market->resolved_outcome }} WINS
                        </span>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>

</div>