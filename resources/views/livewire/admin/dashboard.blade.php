<div class="h-full w-full bg-[var(--color-degen-bg)] flex flex-col p-4 overflow-y-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
            <div class="flex space-x-4 mt-2">
                <button wire:click="$set('activeTab', 'overview')" class="text-sm font-bold {{ $activeTab === 'overview' ? 'text-[var(--color-degen-accent)] border-b-2 border-[var(--color-degen-accent)]' : 'text-[var(--color-degen-text-muted)] hover:text-white transition' }} pb-1">Overview</button>
                <button wire:click="$set('activeTab', 'markets')" class="text-sm font-bold {{ $activeTab === 'markets' ? 'text-[var(--color-degen-accent)] border-b-2 border-[var(--color-degen-accent)]' : 'text-[var(--color-degen-text-muted)] hover:text-white transition' }} pb-1">Markets</button>
            </div>
        </div>
        @if($activeTab === 'markets')
        <button wire:click="$toggle('showCreateForm')" class="px-4 py-2 bg-[var(--color-degen-accent)] text-white font-bold rounded hover:bg-blue-600 transition text-sm">
            {{ $showCreateForm ? 'Cancel' : '+ New Market' }}
        </button>
        @endif
    </div>



    @if($activeTab === 'overview')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm p-4">
                <div class="text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Total Users</div>
                <div class="text-2xl font-bold text-white">{{ number_format($stats['total_users']) }}</div>
            </div>
            <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm p-4">
                <div class="text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Active Markets</div>
                <div class="text-2xl font-bold text-[var(--color-degen-accent)]">{{ number_format($stats['active_markets']) }}</div>
            </div>
            <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm p-4">
                <div class="text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Total Top-Ups</div>
                <div class="text-2xl font-bold text-[var(--color-degen-bull)]">{{ number_format($stats['total_deposits']) }} <span class="text-xs">HC</span></div>
            </div>
        </div>

        <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm p-4 mb-6"
            x-data="{ 
                chartData: {{ $chartData }},
                initChart() {
                    if (!window.LightweightCharts) return;
                    
                    const chart = window.LightweightCharts.createChart(this.$refs.chartContainer, {
                        width: this.$refs.chartContainer.clientWidth,
                        height: 300,
                        layout: { background: { type: 'solid', color: 'transparent' }, textColor: '#D1D4DC' },
                        grid: { vertLines: { color: '#2A2E39' }, horzLines: { color: '#2A2E39' } },
                        rightPriceScale: { borderVisible: false },
                        timeScale: { borderVisible: false }
                    });

                    const areaSeries = chart.addAreaSeries({
                        lineColor: '#26A69A',
                        topColor: 'rgba(38, 166, 154, 0.4)',
                        bottomColor: 'rgba(38, 166, 154, 0.0)',
                        lineWidth: 2,
                    });

                    areaSeries.setData(this.chartData);

                    window.addEventListener('resize', () => {
                        chart.applyOptions({ width: this.$refs.chartContainer.clientWidth });
                    });
                }
            }"
            x-init="initChart()"
        >
            <h2 class="text-lg font-bold text-white mb-4">Daily Deposits (Last 7 Days)</h2>
            <div x-ref="chartContainer" wire:ignore class="w-full"></div>
        </div>
    @elseif($activeTab === 'markets')
    @if($showCreateForm)
        <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm p-6 mb-6">
            <h2 class="text-xl font-bold text-white mb-4">Create New Market</h2>
            <form wire:submit.prevent="createMarket" class="space-y-4">
                <div>
                    <label class="block text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Title</label>
                    <input type="text" wire:model="title" class="w-full bg-[var(--color-degen-bg)] border border-[var(--color-degen-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-degen-accent)]" required placeholder="e.g. Will Bitcoin hit 100k?">
                    @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Category</label>
                        <select wire:model="category" class="w-full bg-[var(--color-degen-bg)] border border-[var(--color-degen-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-degen-accent)]">
                            <option value="">Select Category</option>
                            <option value="Politik">Politik</option>
                            <option value="Crypto">Crypto</option>
                            <option value="Ekonomi">Ekonomi</option>
                        </select>
                        @error('category') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">End Time</label>
                        <input type="datetime-local" wire:model="end_time" class="w-full bg-[var(--color-degen-bg)] border border-[var(--color-degen-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-degen-accent)]" required>
                        @error('end_time') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Image URL (Optional)</label>
                    <input type="url" wire:model="image_url" class="w-full bg-[var(--color-degen-bg)] border border-[var(--color-degen-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-degen-accent)]" placeholder="https://example.com/image.jpg">
                    @error('image_url') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs text-[var(--color-degen-text-muted)] uppercase tracking-wider mb-1">Description</label>
                    <textarea wire:model="description" rows="3" class="w-full bg-[var(--color-degen-bg)] border border-[var(--color-degen-border)] rounded px-3 py-2 text-white focus:outline-none focus:border-[var(--color-degen-accent)]" placeholder="Details about this market..."></textarea>
                    @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2 bg-[var(--color-degen-accent)] text-white font-bold rounded hover:bg-blue-600 transition">
                        Launch Market
                    </button>
                </div>
            </form>
        </div>
    @endif

    <div class="bg-[var(--color-degen-panel)] border border-[var(--color-degen-border)] rounded shadow-sm flex-grow flex flex-col">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="border-b border-[var(--color-degen-border)] text-[var(--color-degen-text-muted)] text-xs uppercase tracking-wider bg-[#1a1e29]">
                        <th class="p-3 font-medium w-12 text-center">ID</th>
                        <th class="p-3 font-medium w-1/3">Title</th>
                        <th class="p-3 font-medium text-center">Status</th>
                        <th class="p-3 font-medium text-center">Outcome</th>
                        <th class="p-3 font-medium text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($markets as $market)
                        <tr class="border-b border-[var(--color-degen-border)] hover:bg-[#232835] transition">
                            <td class="p-3 text-center text-[var(--color-degen-text-muted)]">
                                #{{ $market->id }}
                            </td>
                            <td class="p-3 font-medium text-white whitespace-normal">
                                {{ $market->title }}
                            </td>
                            <td class="p-3 text-center">
                                @if($market->status === 'active')
                                    <span class="px-2 py-1 text-xs rounded bg-blue-500/20 text-blue-400">Active</span>
                                @elseif($market->status === 'resolved')
                                    <span class="px-2 py-1 text-xs rounded bg-green-500/20 text-green-400">Resolved</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-gray-500/20 text-gray-400">{{ ucfirst($market->status) }}</span>
                                @endif
                            </td>
                            <td class="p-3 text-center font-bold">
                                @if($market->resolved_outcome)
                                    <span class="{{ strtolower($market->resolved_outcome) === 'yes' ? 'text-[var(--color-degen-bull)]' : 'text-[var(--color-degen-bear)]' }}">
                                        {{ strtoupper($market->resolved_outcome) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if($market->status === 'active')
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="resolveMarket({{ $market->id }}, 'YES')" wire:confirm="Are you sure you want to resolve this market as YES?" class="px-3 py-1 bg-[var(--color-degen-bull)]/20 text-[var(--color-degen-bull)] border border-[var(--color-degen-bull)]/30 rounded hover:bg-[var(--color-degen-bull)]/30 transition text-xs font-medium">
                                            Resolve YES
                                        </button>
                                        <button wire:click="resolveMarket({{ $market->id }}, 'NO')" wire:confirm="Are you sure you want to resolve this market as NO?" class="px-3 py-1 bg-[var(--color-degen-bear)]/20 text-[var(--color-degen-bear)] border border-[var(--color-degen-bear)]/30 rounded hover:bg-[var(--color-degen-bear)]/30 transition text-xs font-medium">
                                            Resolve NO
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-[var(--color-degen-text-muted)]">
                                No markets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
