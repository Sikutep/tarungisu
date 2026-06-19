<div class="h-full w-full bg-[var(--color-tv-bg)] p-8 overflow-y-auto flex flex-col items-center text-white">
    <div class="max-w-4xl w-full">
        <!-- Header Section -->
        <div class="bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg p-6 mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-1">{{ auth()->user()->name }}</h1>
                <p class="text-[var(--color-tv-text-muted)]">{{ auth()->user()->email }}</p>
            </div>
            <div class="text-right">
                <p class="text-[var(--color-tv-text-muted)] text-sm uppercase tracking-wider mb-1">Total Balance</p>
                <p class="text-4xl font-bold text-green-400 font-mono">HC {{ number_format($balance) }}</p>
            </div>
        </div>

        <!-- Active Positions Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-4">Active Positions</h2>
            <div class="bg-transparent md:bg-[var(--color-tv-panel)] md:border md:border-[var(--color-tv-border)] rounded-lg overflow-hidden w-full">
                @if($activePositions->count() > 0)
                    <!-- Desktop Table View -->
                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse min-w-max">
                            <thead>
                                <tr class="bg-[var(--color-tv-bg)] border-b border-[var(--color-tv-border)]">
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)]">Market</th>
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)]">Position</th>
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)] text-right">Shares</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activePositions as $position)
                                    <tr class="border-b border-[var(--color-tv-border)] hover:bg-[var(--color-tv-bg)]/50 transition">
                                        <td class="p-4">
                                            <a href="{{ route('market.show', $position->market->id) }}" class="text-[var(--color-tv-accent)] hover:underline font-medium">
                                                {{ $position->market->title }}
                                            </a>
                                        </td>
                                        <td class="p-4">
                                            <span class="px-2 py-1 rounded text-xs font-bold uppercase {{ strtolower($position->type) === 'yes' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                                {{ strtoupper($position->type) }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-right font-mono">
                                            {{ number_format($position->shares) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile Card View -->
                    <div class="md:hidden flex flex-col space-y-3">
                        @foreach($activePositions as $position)
                            <div class="bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg p-4 flex flex-col gap-3">
                                <a href="{{ route('market.show', $position->market->id) }}" class="text-[var(--color-tv-accent)] hover:underline font-medium line-clamp-2 leading-tight">
                                    {{ $position->market->title }}
                                </a>
                                <div class="flex items-center justify-between mt-auto">
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase {{ strtolower($position->type) === 'yes' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                        {{ strtoupper($position->type) }}
                                    </span>
                                    <span class="font-mono text-sm">
                                        {{ number_format($position->shares) }} shares
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-[var(--color-tv-text-muted)] bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg">
                        You don't have any active positions yet. <a href="{{ route('home') }}" class="text-[var(--color-tv-accent)] hover:underline">Start trading</a>.
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Transactions Section -->
        <div class="w-full">
            <h2 class="text-2xl font-bold mb-4">Recent Transactions</h2>
            <div class="bg-transparent md:bg-[var(--color-tv-panel)] md:border md:border-[var(--color-tv-border)] rounded-lg overflow-hidden w-full">
                @if($recentTransactions->count() > 0)
                    <!-- Desktop Table View -->
                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse min-w-max">
                            <thead>
                                <tr class="bg-[var(--color-tv-bg)] border-b border-[var(--color-tv-border)]">
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)]">Type</th>
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)]">Market</th>
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)] text-right">Amount</th>
                                    <th class="p-4 font-semibold text-[var(--color-tv-text-muted)] text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                    <tr class="border-b border-[var(--color-tv-border)] hover:bg-[var(--color-tv-bg)]/50 transition">
                                        <td class="p-4">
                                            <span class="px-2 py-1 rounded text-xs font-bold bg-gray-700 text-gray-300">
                                                {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            @if($transaction->market)
                                                <a href="{{ route('market.show', $transaction->market->id) }}" class="text-[var(--color-tv-accent)] hover:underline truncate block max-w-xs">
                                                    {{ $transaction->market->title }}
                                                </a>
                                            @else
                                                <span class="text-[var(--color-tv-text-muted)]">-</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-right font-mono {{ $transaction->amount > 0 ? 'text-green-400' : 'text-red-400' }}">
                                            {{ $transaction->amount > 0 ? '+' : '' }}{{ number_format($transaction->amount) }}
                                        </td>
                                        <td class="p-4 text-right text-sm text-[var(--color-tv-text-muted)]">
                                            {{ $transaction->created_at->format('M d, Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile Card View -->
                    <div class="md:hidden flex flex-col space-y-3">
                        @foreach($recentTransactions as $transaction)
                            <div class="bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-1 rounded text-xs font-bold bg-gray-700 text-gray-300">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                    </span>
                                    <span class="text-sm text-[var(--color-tv-text-muted)]">
                                        {{ $transaction->created_at->format('M d, Y H:i') }}
                                    </span>
                                </div>
                                @if($transaction->market)
                                    <a href="{{ route('market.show', $transaction->market->id) }}" class="text-[var(--color-tv-accent)] hover:underline text-sm font-medium line-clamp-2 leading-tight">
                                        {{ $transaction->market->title }}
                                    </a>
                                @else
                                    <span class="text-[var(--color-tv-text-muted)] text-sm">-</span>
                                @endif
                                <div class="text-right font-mono font-bold text-lg {{ $transaction->amount > 0 ? 'text-green-400' : 'text-red-400' }}">
                                    {{ $transaction->amount > 0 ? '+' : '' }}{{ number_format($transaction->amount) }} HC
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-[var(--color-tv-text-muted)] bg-[var(--color-tv-panel)] border border-[var(--color-tv-border)] rounded-lg">
                        No transactions found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
