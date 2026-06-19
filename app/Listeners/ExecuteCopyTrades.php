<?php

namespace App\Listeners;

use App\Events\TradeExecuted;
use App\Models\CopyTrade;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ExecuteCopyTrades
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    public function handle(TradeExecuted $event): void
    {
        $leader = $event->user;
        $market = $event->market;

        // Find active followers
        $followers = CopyTrade::where('leader_id', $leader->id)
            ->where('is_active', true)
            ->with('follower')
            ->get();

        $marketService = app(\App\Services\MarketService::class);

        foreach ($followers as $copyTrade) {
            $followerUser = $copyTrade->follower;
            if (!$followerUser) continue;

            try {
                if ($event->tradeType === 'buy') {
                    // Calculate how much the follower should buy.
                    // To keep it simple, they mirror the exact amount, capped at their max_amount_per_trade.
                    $amountToBuy = $event->amountOrShares;
                    
                    if ($copyTrade->max_amount_per_trade && $amountToBuy > $copyTrade->max_amount_per_trade) {
                        $amountToBuy = $copyTrade->max_amount_per_trade;
                    }

                    // Check if follower has enough balance
                    if ($followerUser->hype_coins < $amountToBuy) {
                        // They can't mirror it, or they buy with what they have. Let's just buy with what they have.
                        $amountToBuy = floor($followerUser->hype_coins);
                    }

                    if ($amountToBuy > 0) {
                        $marketService->buy($followerUser, $market, $event->marketType, $amountToBuy, true);
                    }
                } elseif ($event->tradeType === 'sell') {
                    // For sell, they sell proportional shares or exact shares.
                    // Given they might have a different amount, let's just sell the same percentage of shares?
                    // To keep it simple, if leader sells, follower sells all their position or exact shares if they have it.
                    $position = $followerUser->positions()
                        ->where('market_id', $market->id)
                        ->where('type', $event->marketType)
                        ->first();
                        
                    if ($position && $position->shares > 0) {
                        $sharesToSell = min($position->shares, $event->amountOrShares);
                        $marketService->sell($followerUser, $market, $sharesToSell, true);
                    }
                }
            } catch (\Exception $e) {
                // Log or ignore if follower can't execute trade
                \Illuminate\Support\Facades\Log::error("Copy trade failed for follower {$followerUser->id}: " . $e->getMessage());
            }
        }
    }
}
