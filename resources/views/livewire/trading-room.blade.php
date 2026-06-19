<div class="flex h-full w-full bg-[var(--color-tv-bg)] flex-col md:flex-row overflow-y-auto md:overflow-hidden">
    
    <!-- Left Area: Main Content -->
    <div class="flex-grow flex flex-col min-w-0 border-r border-[var(--color-tv-border)] shrink-0 md:shrink">
        
        <!-- Top Bar: Asset Info -->
        <div class="h-14 border-b border-[var(--color-tv-border)] flex items-center px-4 shrink-0 bg-[var(--color-tv-bg)]">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] flex items-center justify-center text-xs mr-3 font-bold shrink-0">
                    M{{ $market->id }}
                </div>
                <div>
                    <h1 class="text-sm font-bold text-white truncate max-w-[150px] sm:max-w-md" title="{{ $market->title }}">{{ $market->title }}</h1>
                    <div class="text-xs text-[var(--color-tv-text-muted)] flex space-x-3">
                        <span>End: {{ \Carbon\Carbon::parse($market->end_time)->format('Y-m-d') }}</span>
                        <span class="hidden sm:inline">Vol: {{ number_format($market->pool_yes + $market->pool_no) }} HC</span>
                    </div>
                </div>
            </div>
            
            <div class="ml-auto flex space-x-3 sm:space-x-6">
                <div class="text-right" wire:ignore>
                    <div class="text-[10px] sm:text-xs text-[var(--color-tv-text-muted)] uppercase">Yes</div>
                    <div class="text-sm sm:text-lg font-bold text-[var(--color-tv-bull)]" id="header-price-yes">{{ $market->current_price_yes }}¢</div>
                </div>
                <div class="text-right" wire:ignore>
                    <div class="text-[10px] sm:text-xs text-[var(--color-tv-text-muted)] uppercase">No</div>
                    <div class="text-sm sm:text-lg font-bold text-[var(--color-tv-bear)]" id="header-price-no">{{ $market->current_price_no }}¢</div>
                </div>
            </div>
        </div>

        <!-- Chart Area -->
        <div class="flex-grow bg-[var(--color-tv-bg)] relative w-full min-h-[300px]" wire:ignore>
            <div id="tvchart" class="absolute inset-0"></div>
        </div>
        
        <!-- Bottom Panel: User Position -->
        <div class="h-48 border-t border-[var(--color-tv-border)] bg-[var(--color-tv-panel)] shrink-0 flex flex-col">
            <div class="flex border-b border-[var(--color-tv-border)]">
                <div class="px-4 py-2 border-b-2 border-[var(--color-tv-accent)] text-white text-xs font-bold cursor-pointer">Positions</div>
            </div>
            <div class="p-4 text-xs flex-grow overflow-y-auto">
                @if($userPosition && $userPosition->shares > 0)
                    <table class="w-full">
                        <thead>
                            <tr class="text-[var(--color-tv-text-muted)] border-b border-[var(--color-tv-border)]">
                                <th class="text-left py-1">Market</th>
                                <th class="text-right py-1">Shares</th>
                                <th class="text-right py-1">Avg Price</th>
                                <th class="text-right py-1">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-white">
                                <td class="py-2">{{ Str::limit($market->title, 30) }}</td>
                                <td class="text-right py-2">{{ number_format($userPosition->shares, 2) }}</td>
                                <td class="text-right py-2">{{ number_format($userPosition->avg_price, 2) }}¢</td>
                                <td class="text-right py-2 text-[var(--color-tv-bull)]">{{ number_format($userPosition->shares * $market->current_price_yes, 2) }} HC</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <div class="text-[var(--color-tv-text-muted)] text-center flex items-center justify-center h-full">
                        No open positions for this market.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Area: Order Entry & Trollbox -->
    <div class="w-full md:w-80 flex flex-col shrink-0 bg-[var(--color-tv-panel)]">
        
        <!-- Order Entry / Resolution Details -->
        <div class="p-4 border-b border-[var(--color-tv-border)]">
            @if($market->reference_url)
                <div class="mb-4 bg-[#1e293b] border border-blue-500/30 rounded p-2 flex items-center justify-between text-xs">
                    <div class="flex items-center text-blue-400">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="font-semibold text-white">Sumber Berita Resmi:</span>
                    </div>
                    <a href="{{ $market->reference_url }}" target="_blank" class="text-blue-400 hover:text-blue-300 hover:underline font-bold max-w-[120px] truncate text-right">
                        {{ $market->reference_name ?? 'Buka Tautan' }} &nearr;
                    </a>
                </div>
            @endif

            @if($market->status === 'resolved')
                <div class="mb-4 text-sm font-bold text-white border-b border-[var(--color-tv-border)] pb-2 text-center">
                    Market Resolved: <span class="uppercase {{ $market->resolved_outcome === 'yes' ? 'text-[var(--color-degen-bull)]' : 'text-[var(--color-degen-bear)]' }}">{{ $market->resolved_outcome }}</span>
                </div>
                
                <div class="bg-[var(--color-tv-bg)] border border-[var(--color-tv-border)] rounded p-4 text-center">
                    <div class="text-xs text-[var(--color-tv-text-muted)] uppercase tracking-wide mb-1">Your Total P/L</div>
                    <div class="text-2xl font-bold {{ $profitOrLoss > 0 ? 'text-[var(--color-degen-bull)]' : ($profitOrLoss < 0 ? 'text-[var(--color-degen-bear)]' : 'text-white') }}">
                        {{ $profitOrLoss > 0 ? '+' : '' }}{{ number_format($profitOrLoss, 2) }} HC
                    </div>
                </div>
            @else
                <div class="mb-4 text-sm font-bold text-white border-b border-[var(--color-tv-border)] pb-2">
                    Order Entry (Market)
                </div>
                
            <div class="mb-3">
                <div class="flex justify-between text-xs mb-1">
                    <span class="text-[var(--color-tv-text-muted)]">Amount</span>
                    <span class="text-[var(--color-tv-text-muted)]">HC</span>
                </div>
                <input type="number" wire:model.live="tradeAmount" class="w-full bg-[var(--color-tv-bg)] border border-[var(--color-tv-border)] rounded p-2 text-white focus:outline-none focus:border-[var(--color-tv-accent)] text-sm" min="1" max="100000">
            </div>

                <div class="flex justify-between text-xs mb-4">
                    <span class="text-[var(--color-tv-text-muted)]">Est. Shares</span>
                    <span class="text-white font-bold">~ {{ $tradeAmount > 0 ? number_format($tradeAmount / max(1, $market->current_price_yes), 2) : 0 }}</span>
                </div>

                <div class="flex space-x-2 mb-2">
                    <button type="button" wire:click="buy('yes')" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="w-full py-2 bg-[var(--color-tv-bull)] hover:bg-[#2bbbad] text-white text-sm font-bold rounded transition">
                        Buy YES
                    </button>
                    <button type="button" wire:click="buy('no')" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="w-full py-2 bg-[var(--color-tv-bear)] hover:bg-[#ef6666] text-white text-sm font-bold rounded transition">
                        Buy NO
                    </button>
                </div>

                @if($userPosition && $userPosition->shares > 0)
                    <button type="button" wire:click="sell('yes')" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="w-full py-1.5 bg-transparent border border-[var(--color-tv-border)] hover:border-yellow-500 text-yellow-500 text-xs font-bold rounded transition">
                        Sell Position ({{ number_format($userPosition->shares, 2) }} shares)
                    </button>
                @endif
            @endif
        </div>

        <!-- Trollbox Header -->
        <div class="px-4 py-2 border-b border-[var(--color-tv-border)] flex justify-between items-center bg-[#1a1e29]">
            <span class="text-xs font-bold text-white flex items-center">
                <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span> Trollbox
            </span>
        </div>
        
        <!-- Trollbox Messages -->
        <div class="flex-grow overflow-y-auto p-3 space-y-2 text-xs" id="chat-container"
             x-data x-init="$nextTick(() => $el.scrollTop = $el.scrollHeight)"
             x-effect="$el.scrollTop = $el.scrollHeight">
            @forelse($chats as $chat)
                <div class="leading-relaxed">
                    <span class="font-bold text-[var(--color-tv-text)]">{{ $chat->user->name }}:</span> 
                    <span class="text-[var(--color-tv-text-muted)]">{{ $chat->message }}</span>
                </div>
            @empty
                <div class="text-[var(--color-tv-text-muted)] italic text-center mt-4">No messages yet.</div>
            @endforelse
        </div>
        
        <!-- Trollbox Input -->
        <div class="p-3 border-t border-[var(--color-tv-border)] bg-[#1a1e29]">
            <form wire:submit.prevent="sendMessage" class="flex relative">
                <input type="text" wire:model="message" wire:keydown.enter.prevent="sendMessage" placeholder="Send message..." maxlength="500" class="w-full bg-[var(--color-tv-bg)] border border-[var(--color-tv-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-tv-accent)] pr-10 text-xs">
                <button type="submit" class="absolute right-1 top-1 bottom-1 text-[var(--color-tv-accent)] hover:text-blue-400 font-bold px-2 rounded flex items-center justify-center">
                    <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Chart data passed via application/json scripts to prevent HTML attribute parsing errors --}}
    <script id="chart-data-yes" type="application/json">{!! json_encode($chartDataYes) !!}</script>
    <script id="chart-data-no" type="application/json">{!! json_encode($chartDataNo) !!}</script>
    <div id="chart-initial-data" class="hidden"
         data-price-yes="{{ $market->current_price_yes }}"
         data-price-no="{{ $market->current_price_no }}">
    </div>
</div>

@script
<script>
    const chartContainer = document.getElementById('tvchart');
    const dataEl = document.getElementById('chart-initial-data');
    const dataYesEl = document.getElementById('chart-data-yes');
    const dataNoEl = document.getElementById('chart-data-no');
    
    if (chartContainer && dataEl && dataYesEl && dataNoEl) {
        chartContainer.innerHTML = '';
        
        const initChart = () => {
            if (!window.createChart || !window.AreaSeries) {
                setTimeout(initChart, 100);
                return;
            }
            
            const chart = window.createChart(chartContainer, {
                autoSize: true,
                layout: {
                    background: { type: 'solid', color: '#131722' },
                    textColor: '#d1d4dc',
                },
                grid: {
                    vertLines: { color: '#2a2e39' },
                    horzLines: { color: '#2a2e39' },
                },
                crosshair: {
                    mode: 1,
                },
                rightPriceScale: {
                    borderColor: '#2a2e39',
                },
                timeScale: {
                    borderColor: '#2a2e39',
                    timeVisible: true,
                    secondsVisible: false,
                },
            });

            const yesSeries = chart.addSeries(window.AreaSeries, {
                lineColor: '#26a69a',
                topColor: 'rgba(38, 166, 154, 0.4)',
                bottomColor: 'rgba(38, 166, 154, 0.0)',
                lineWidth: 2,
            });

            const noSeries = chart.addSeries(window.AreaSeries, {
                lineColor: '#ef5350',
                topColor: 'rgba(239, 83, 80, 0.4)',
                bottomColor: 'rgba(239, 83, 80, 0.0)',
                lineWidth: 2,
            });

            // Read chart data from application/json scripts
            let chartDataYes = JSON.parse(dataYesEl.textContent || '[]');
            let chartDataNo = JSON.parse(dataNoEl.textContent || '[]');
            const defaultPriceYes = parseFloat(dataEl.dataset.priceYes || '50');
            const defaultPriceNo = parseFloat(dataEl.dataset.priceNo || '50');
            
            if (chartDataYes.length === 0) {
                const now = Math.floor(Date.now() / 1000);
                const yesterday = now - 86400;
                
                chartDataYes = [
                    { time: yesterday, value: defaultPriceYes },
                    { time: now, value: defaultPriceYes }
                ];
                chartDataNo = [
                    { time: yesterday, value: defaultPriceNo },
                    { time: now, value: defaultPriceNo }
                ];
            }

            try {
                yesSeries.setData(chartDataYes);
                noSeries.setData(chartDataNo);
                chart.timeScale().fitContent();
            } catch (e) {
                console.error('Chart SetData Error:', e);
            }

            // Listen for native browser events (dispatched by Livewire $this->js())
            window.addEventListener('chart-price-update', (e) => {
                const priceYes = parseFloat(e.detail.priceYes);
                const priceNo = parseFloat(e.detail.priceNo);
                
                if (isNaN(priceYes) || isNaN(priceNo)) return;
                
                const time = Math.floor(Date.now() / 1000);
                let lastTime = chartDataYes.length > 0 ? chartDataYes[chartDataYes.length - 1].time : 0;
                let newTime = Math.max(time, lastTime + 1);
                
                chartDataYes.push({ time: newTime, value: priceYes });
                chartDataNo.push({ time: newTime, value: priceNo });
                
                try {
                    yesSeries.update({ time: newTime, value: priceYes });
                    noSeries.update({ time: newTime, value: priceNo });
                } catch (err) {
                    console.error('Chart update error:', err);
                }
                
                // Update header values
                const yesEl = document.getElementById('header-price-yes');
                const noEl = document.getElementById('header-price-no');
                if (yesEl) yesEl.innerText = priceYes + '¢';
                if (noEl) noEl.innerText = priceNo + '¢';
            });
        };

        initChart();
    }
</script>
@endscript