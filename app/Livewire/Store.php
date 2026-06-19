<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\RewardItem;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class Store extends Component
{
    public function redeem($itemId)
    {
        $item = RewardItem::findOrFail($itemId);
        $user = Auth::user();

        if ($user->hype_coins < $item->price_hc) {
            $this->addError('redeem', 'Not enough HypeCoins.');
            return;
        }

        if ($item->stock <= 0) {
            $this->addError('redeem', 'Item out of stock.');
            return;
        }

        // Deduct HC
        $user->hype_coins -= $item->price_hc;
        $user->save();

        // Reduce stock
        $item->stock -= 1;
        $item->save();

        // Normally we'd create an Order here, but we just mock redemption
        $this->dispatch('notify', message: 'Successfully redeemed ' . $item->name . '!', type: 'success');
    }

    public function render()
    {
        return view('livewire.store', [
            'rewards' => RewardItem::all()
        ]);
    }
}
