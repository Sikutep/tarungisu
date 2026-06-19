<?php

namespace App\Livewire;

use App\Models\Market;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public function render()
    {
        // 1. Trending Markets: Highest Total Pool Volume
        $volumeLeaders = Market::where('status', 'active')
            ->orderByRaw('(pool_yes + pool_no) DESC')
            ->take(8)
            ->get();

        // 2. Top Gainers (Trending YES)
        $topGainers = Market::where('status', 'active')
            ->orderBy('current_price_yes', 'desc')
            ->take(6)
            ->get();

        // 3. Top Losers (Trending NO)
        $topLosers = Market::where('status', 'active')
            ->orderBy('current_price_no', 'desc')
            ->take(6)
            ->get();

        // 4. Recently Resolved Markets
        $resolvedMarkets = Market::where('status', 'resolved')
            ->orderBy('updated_at', 'desc')
            ->take(6)
            ->get();

        // 5. Recently Added Markets
        $newMarkets = Market::where('status', 'active')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        return view('livewire.dashboard', [
            'volumeLeaders' => $volumeLeaders,
            'topGainers' => $topGainers,
            'topLosers' => $topLosers,
            'resolvedMarkets' => $resolvedMarkets,
            'newMarkets' => $newMarkets,
        ]);
    }
}
