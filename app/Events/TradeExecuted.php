<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TradeExecuted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $market;
    public $tradeType; // 'buy' or 'sell'
    public $marketType; // 'yes' or 'no'
    public $amountOrShares;

    public function __construct($user, $market, $tradeType, $marketType, $amountOrShares)
    {
        $this->user = $user;
        $this->market = $market;
        $this->tradeType = $tradeType;
        $this->marketType = $marketType;
        $this->amountOrShares = $amountOrShares;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
