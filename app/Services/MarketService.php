<?php

namespace App\Services;

use App\Models\Market;
use App\Models\Position;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Events\MarketPriceUpdated;
use App\Models\MarketPriceHistory;
use Exception;

class MarketService
{
    /**
     * Constant Product Market Maker initial virtual liquidity.
     */
    const INITIAL_LIQUIDITY = 1000.0;

    /**
     * Calculate current prices based on pool sizes.
     * 
     * @param Market $market
     * @return array ['yes' => price, 'no' => price]
     */
    public function calculatePrices(Market $market): array
    {
        $rY = (float) $market->pool_yes + self::INITIAL_LIQUIDITY;
        $rN = (float) $market->pool_no + self::INITIAL_LIQUIDITY;

        $totalPool = $rY + $rN;

        // In CPMM, price of YES is rN / (rY + rN)
        $priceYes = round(($rN / $totalPool) * 100);
        $priceNo = 100 - $priceYes;

        // Ensure bounds
        $priceYes = max(1, min(99, $priceYes));
        $priceNo = 100 - $priceYes;

        return [
            'yes' => $priceYes,
            'no' => $priceNo
        ];
    }

    /**
     * Buy shares in a market.
     */
    public function buy(User $user, Market $market, string $type, int $amount, bool $isCopyTrade = false): Position
    {
        if (!in_array($type, ['yes', 'no'])) {
            throw new \Exception('Invalid type. Must be yes or no.');
        }

        return DB::transaction(function () use ($user, $market, $type, $amount, $isCopyTrade) {
            $market = Market::lockForUpdate()->find($market->id);
            
            if ($market->status !== 'active') {
                throw new Exception("Market is no longer active.");
            }

            $user = User::lockForUpdate()->find($user->id);
            
            if ($user->hype_coins < $amount) {
                throw new Exception("Insufficient HypeCoins.");
            }

            $amountFloat = (float) $amount;
            $rY = (float) $market->pool_yes + self::INITIAL_LIQUIDITY;
            $rN = (float) $market->pool_no + self::INITIAL_LIQUIDITY;

            if ($type === 'yes') {
                $sharesBought = $amountFloat + ($rY * $amountFloat) / ($rN + $amountFloat);
                $rY_new = $rY - ($rY * $amountFloat) / ($rN + $amountFloat);
                $rN_new = $rN + $amountFloat;
            } else {
                $sharesBought = $amountFloat + ($rN * $amountFloat) / ($rY + $amountFloat);
                $rY_new = $rY + $amountFloat;
                $rN_new = $rN - ($rN * $amountFloat) / ($rY + $amountFloat);
            }

            // Deduct user balance
            $user->decrement('hype_coins', $amount);

            // Update market pools using CPMM new reserves
            $market->update([
                'pool_yes' => $rY_new - self::INITIAL_LIQUIDITY,
                'pool_no' => $rN_new - self::INITIAL_LIQUIDITY,
            ]);

            $pricePerShare = $amountFloat / $sharesBought;

            // Recalculate new prices after purchase
            $market->refresh();
            $newPrices = $this->calculatePrices($market);
            $market->update([
                'current_price_yes' => $newPrices['yes'],
                'current_price_no' => $newPrices['no'],
            ]);

            MarketPriceHistory::create([
                'market_id' => $market->id,
                'price_yes' => $newPrices['yes'],
                'price_no' => $newPrices['no'],
            ]);

            MarketPriceUpdated::dispatch($market->id, $newPrices['yes'], $newPrices['no']);

            // Create Transaction record
            Transaction::create([
                'user_id' => $user->id,
                'market_id' => $market->id,
                'type' => 'buy',
                'amount' => $amount,
                'shares' => $sharesBought,
                'price_at_transaction' => $pricePerShare,
            ]);

            // Update or Create Position
            $position = Position::firstOrCreate(
                ['user_id' => $user->id, 'market_id' => $market->id],
                ['type' => $type, 'shares' => 0, 'average_buy_price' => 0]
            );

            // If user changes side, this needs complex handling (closing old position). 
            // For simplicity, let's assume they only add to their current position or we average it.
            // A true prediction market would close the opposite position first. 
            // Here, we just add shares if it's the same type.
            if ($position->type !== $type && $position->shares > 0) {
                throw new Exception("You already have a position on the opposite side. Sell it first.");
            }

            $totalValue = ($position->shares * $position->average_buy_price) + $amount;
            $newShares = $position->shares + $sharesBought;
            $newAvgPrice = $totalValue / $newShares;

            $position->update([
                'type' => $type,
                'shares' => $newShares,
                'average_buy_price' => $newAvgPrice,
            ]);

            if (!$isCopyTrade) {
                \App\Events\TradeExecuted::dispatch($user, $market, 'buy', $type, $amount);
            }

            return $position;
        });
    }

    /**
     * Sell shares in a market.
     */
    public function sell(User $user, Market $market, int $sharesToSell, bool $isCopyTrade = false): Transaction
    {
        return DB::transaction(function () use ($user, $market, $sharesToSell, $isCopyTrade) {
            $market = Market::lockForUpdate()->find($market->id);
            
            if ($market->status !== 'active') {
                throw new Exception("Market is no longer active.");
            }

            $user = User::lockForUpdate()->find($user->id);
            $position = Position::where('user_id', $user->id)->where('market_id', $market->id)->lockForUpdate()->first();

            if (!$position || $position->shares < $sharesToSell) {
                throw new Exception("Insufficient shares to sell.");
            }
            $sharesToSellFloat = (float) $sharesToSell;
            $type = $position->type;

            $rY = (float) $market->pool_yes + self::INITIAL_LIQUIDITY;
            $rN = (float) $market->pool_no + self::INITIAL_LIQUIDITY;

            if ($type === 'yes') {
                $c = $rY + $rN + $sharesToSellFloat;
                $insideSqrt = ($c * $c) - (4 * $sharesToSellFloat * $rN);
                $returnValue = ($c - sqrt($insideSqrt)) / 2;

                $rY_new = $rY + $sharesToSellFloat - $returnValue;
                $rN_new = $rN - $returnValue;
            } else {
                $c = $rY + $rN + $sharesToSellFloat;
                $insideSqrt = ($c * $c) - (4 * $sharesToSellFloat * $rY);
                $returnValue = ($c - sqrt($insideSqrt)) / 2;

                $rY_new = $rY - $returnValue;
                $rN_new = $rN + $sharesToSellFloat - $returnValue;
            }

            // Add to user balance
            $user->increment('hype_coins', $returnValue);

            // Update market pools
            $market->update([
                'pool_yes' => $rY_new - self::INITIAL_LIQUIDITY,
                'pool_no' => $rN_new - self::INITIAL_LIQUIDITY,
            ]);

            $pricePerShare = $returnValue / $sharesToSellFloat;

            // Recalculate new prices after sale
            $market->refresh();
            $newPrices = $this->calculatePrices($market);
            $market->update([
                'current_price_yes' => $newPrices['yes'],
                'current_price_no' => $newPrices['no'],
            ]);

            MarketPriceHistory::create([
                'market_id' => $market->id,
                'price_yes' => $newPrices['yes'],
                'price_no' => $newPrices['no'],
            ]);

            MarketPriceUpdated::dispatch($market->id, $newPrices['yes'], $newPrices['no']);

            // Create Transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'market_id' => $market->id,
                'type' => 'sell',
                'amount' => $returnValue,
                'shares' => $sharesToSell,
                'price_at_transaction' => $pricePerShare,
            ]);

            // Update Position
            $position->decrement('shares', $sharesToSell);

            if (!$isCopyTrade) {
                \App\Events\TradeExecuted::dispatch($user, $market, 'sell', $type, $sharesToSell);
            }

            return $transaction;
        });
    }

    /**
     * Resolve a market and pay out winners.
     */
    public function resolve(Market $market, string $outcome): void
    {
        if ($market->status !== 'active') {
            throw new Exception("Market is already resolved or cancelled.");
        }

        if (!in_array($outcome, ['yes', 'no'])) {
            throw new Exception("Invalid outcome. Must be 'yes' or 'no'.");
        }

        DB::transaction(function () use ($market, $outcome) {
            $market->update([
                'status' => 'resolved',
                'resolved_outcome' => $outcome,
                'current_price_yes' => $outcome === 'yes' ? 100 : 0,
                'current_price_no' => $outcome === 'no' ? 100 : 0,
            ]);

            MarketPriceHistory::create([
                'market_id' => $market->id,
                'price_yes' => $outcome === 'yes' ? 100 : 0,
                'price_no' => $outcome === 'no' ? 100 : 0,
            ]);

            MarketPriceUpdated::dispatch($market->id, $outcome === 'yes' ? 100 : 0, $outcome === 'no' ? 100 : 0);

            // Payout winners
            $winningPositions = Position::where('market_id', $market->id)
                                        ->where('type', $outcome)
                                        ->where('shares', '>', 0)
                                        ->get();

            foreach ($winningPositions as $position) {
                // Each share is worth exactly 100 HypeCoins upon winning
                $payout = $position->shares * 100;
                $position->user->increment('hype_coins', $payout);

                // Optional: Record payout transaction
                Transaction::create([
                    'user_id' => $position->user_id,
                    'market_id' => $market->id,
                    'type' => 'reward',
                    'amount' => $payout,
                    'shares' => $position->shares,
                    'price_at_transaction' => 100,
                ]);
            }
        });
    }
}
