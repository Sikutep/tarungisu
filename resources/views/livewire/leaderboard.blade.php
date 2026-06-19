<div class="max-w-4xl mx-auto py-8">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-yellow-600 mb-2">King of Vibes</h1>
        <p class="text-gray-400">The most ruthless degen predictors on TarungIsu.</p>
    </div>

    <div class="bg-[var(--color-degen-card)] rounded-xl border border-gray-800 overflow-hidden">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto w-full">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-900 border-b border-gray-800">
                        <th class="p-4 text-gray-400 font-semibold uppercase tracking-wider">Rank</th>
                        <th class="p-4 text-gray-400 font-semibold uppercase tracking-wider">Degen</th>
                        <th class="p-4 text-gray-400 font-semibold uppercase tracking-wider text-right">Net Worth (HC)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition">
                            <td class="p-4">
                                @if($index === 0)
                                    <span class="text-2xl" title="King of Vibes">👑</span>
                                @elseif($index === 1)
                                    <span class="text-2xl">🥈</span>
                                @elseif($index === 2)
                                    <span class="text-2xl">🥉</span>
                                @else
                                    <span class="text-gray-500 font-bold ml-2">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="p-4 font-bold flex items-center">
                                @if($user->is_premium)
                                    <span class="mr-2 text-yellow-500" title="VIP Member">⭐</span>
                                @endif
                                <a href="{{ route('public.profile', ['username' => $user->username ?? 'user'.$user->id]) }}" class="hover:text-indigo-400 transition">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td class="p-4 text-right font-bold text-[var(--color-degen-yes)]">
                                {{ number_format($user->hype_coins) }} 
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-gray-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden flex flex-col">
            @forelse($users as $index => $user)
                <div class="flex items-center justify-between p-4 border-b border-gray-800 hover:bg-gray-800/50 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-8 flex justify-center shrink-0">
                            @if($index === 0)
                                <span class="text-2xl" title="King of Vibes">👑</span>
                            @elseif($index === 1)
                                <span class="text-2xl">🥈</span>
                            @elseif($index === 2)
                                <span class="text-2xl">🥉</span>
                            @else
                                <span class="text-gray-500 font-bold">#{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <div>
                            <div class="font-bold flex items-center">
                                @if($user->is_premium)
                                    <span class="mr-1 text-yellow-500 text-xs" title="VIP Member">⭐</span>
                                @endif
                                <a href="{{ route('public.profile', ['username' => $user->username ?? 'user'.$user->id]) }}" class="hover:text-indigo-400 transition">
                                    {{ $user->name }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="text-right font-bold text-[var(--color-degen-yes)]">
                        {{ number_format($user->hype_coins) }} HC
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 border-b border-gray-800">No users found.</div>
            @endforelse
        </div>
    </div>
</div>
