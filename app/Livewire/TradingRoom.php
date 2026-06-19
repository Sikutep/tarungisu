<?php

namespace App\Livewire;

use App\Models\Market;
use App\Models\ChatMessage;
use App\Models\Position;
use App\Services\MarketService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TradingRoom extends Component
{
    public Market $market;
    public string $message = '';
    public int $tradeAmount = 10;
    
    // Listeners for Echo broadcasting
    public function getListeners()
    {
        return [
            "echo:market.{$this->market->id},MarketPriceUpdated" => 'updatePrice',
            "echo:market.{$this->market->id},NewChatMessage" => 'newMessage',
        ];
    }

    public function mount(Market $market)
    {
        $this->market = $market;
    }

    public function updatePrice($event)
    {
        // $event is the payload from broadcasting
        $this->market->current_price_yes = $event['priceYes'];
        $this->market->current_price_no = $event['priceNo'];
        
        // Dispatch to frontend chart via native browser event (works with @script)
        $this->js("window.dispatchEvent(new CustomEvent('chart-price-update', { detail: { priceYes: {$event['priceYes']}, priceNo: {$event['priceNo']} } }))");
    }

    public function newMessage($event)
    {
        // Just triggering re-render is enough if we fetch chat from DB
    }

    public function buy(string $type)
    {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        // Validate type
        if (!in_array($type, ['yes', 'no'])) {
            $this->errorMessage = 'Invalid type. Must be yes or no.';
            return;
        }

        // Validate amount
        if ($this->tradeAmount < 1 || $this->tradeAmount > 100000) {
            $this->errorMessage = 'Amount must be between 1 and 100,000 HC.';
            return;
        }

        try {
            app(MarketService::class)->buy(Auth::user(), $this->market, $type, $this->tradeAmount);
            $this->market->refresh();
            
            $priceYes = $this->market->current_price_yes;
            $priceNo = $this->market->current_price_no;
            $this->js("window.dispatchEvent(new CustomEvent('chart-price-update', { detail: { priceYes: {$priceYes}, priceNo: {$priceNo} } }))");
            
            $balance = number_format(Auth::user()->fresh()->hype_coins);
            $this->js("window.dispatchEvent(new CustomEvent('balance-updated', { detail: { balance: '{$balance}' } }))");
            
            $this->dispatch('notify', message: "Successfully bought {$this->tradeAmount} HC of " . strtoupper($type) . "!", type: 'success');
            
            $this->tradeAmount = 10;
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function sell(string $type)
    {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        if (!in_array($type, ['yes', 'no'])) {
            $this->dispatch('notify', message: 'Invalid type. Must be yes or no.', type: 'error');
            return;
        }

        if ($this->tradeAmount < 1 || $this->tradeAmount > 100000) {
            $this->dispatch('notify', message: 'Amount must be between 1 and 100,000 HC.', type: 'error');
            return;
        }

        try {
            app(MarketService::class)->sell(Auth::user(), $this->market, $this->tradeAmount);
            $this->market->refresh();
            
            $priceYes = $this->market->current_price_yes;
            $priceNo = $this->market->current_price_no;
            $this->js("window.dispatchEvent(new CustomEvent('chart-price-update', { detail: { priceYes: {$priceYes}, priceNo: {$priceNo} } }))");
            
            $balance = number_format(Auth::user()->fresh()->hype_coins);
            $this->js("window.dispatchEvent(new CustomEvent('balance-updated', { detail: { balance: '{$balance}' } }))");
            
            $this->dispatch('notify', message: "Successfully sold {$this->tradeAmount} shares!", type: 'success');
            $this->tradeAmount = 10;
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function sendMessage()
    {
        if (!Auth::check()) {
            return;
        }

        $this->validate([
            'message' => 'required|string|max:500',
        ]);

        $chat = ChatMessage::create([
            'market_id' => $this->market->id,
            'user_id' => Auth::id(),
            'message' => trim($this->message),
        ]);

        \App\Events\NewChatMessage::dispatch($chat);

        $this->message = '';
    }

    public function render()
    {
        $chats = ChatMessage::where('market_id', $this->market->id)->with('user')->latest()->take(50)->get()->reverse();

        // Get historical prices from DB
        $histories = \App\Models\MarketPriceHistory::where('market_id', $this->market->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $chartDataYes = [];
        $chartDataNo = [];
        
        $lastTimestamp = 0;
        foreach ($histories as $history) {
            $timestamp = $history->created_at->timestamp;
            
            // Ensure strictly increasing timestamps
            if ($timestamp <= $lastTimestamp) {
                $timestamp = $lastTimestamp + 1;
            }
            
            $chartDataYes[] = ['time' => $timestamp, 'value' => (float) $history->price_yes];
            $chartDataNo[] = ['time' => $timestamp, 'value' => (float) $history->price_no];
            
            $lastTimestamp = $timestamp;
        }

        // Get user position for this market
        $userPosition = null;
        $profitOrLoss = 0;
        
        if (Auth::check()) {
            $userPosition = Position::where('user_id', Auth::id())
                ->where('market_id', $this->market->id)
                ->first();
                
            if ($this->market->status === 'resolved') {
                $buys = \App\Models\Transaction::where('user_id', Auth::id())
                    ->where('market_id', $this->market->id)
                    ->where('type', 'buy')
                    ->sum('amount');
                $sells = \App\Models\Transaction::where('user_id', Auth::id())
                    ->where('market_id', $this->market->id)
                    ->where('type', 'sell')
                    ->sum('amount');
                $rewards = \App\Models\Transaction::where('user_id', Auth::id())
                    ->where('market_id', $this->market->id)
                    ->whereIn('type', ['reward', 'payout'])
                    ->sum('amount');
                    
                $profitOrLoss = $sells + $rewards - $buys;
            }
        }
        
        return view('livewire.trading-room', [
            'chats' => $chats,
            'chartDataYes' => $chartDataYes,
            'chartDataNo' => $chartDataNo,
            'userPosition' => $userPosition,
            'profitOrLoss' => $profitOrLoss,
        ]);
    }
}
