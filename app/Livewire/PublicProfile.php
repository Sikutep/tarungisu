<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\CopyTrade;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class PublicProfile extends Component
{
    public User $user;
    public $activePositions;
    public $totalHC;
    public $winRate;
    public $isCopying = false;
    public $maxAmountPerTrade = 1000;

    public function mount($username)
    {
        $this->user = User::where('username', $username)->firstOrFail();
        
        $this->activePositions = $this->user->positions()->where('status', 'open')->count();
        $this->totalHC = $this->user->hype_coins;
        
        // Calculate Win Rate (simple mock or real based on transactions)
        // A win would be a transaction of type 'settlement' where amount > 0
        $settlements = $this->user->transactions()->where('type', 'settlement')->get();
        $wins = $settlements->where('amount', '>', 0)->count();
        $totalSettled = $settlements->count();
        $this->winRate = $totalSettled > 0 ? round(($wins / $totalSettled) * 100, 2) : 0;

        if (Auth::check()) {
            $this->isCopying = CopyTrade::where('follower_id', Auth::id())
                ->where('leader_id', $this->user->id)
                ->where('is_active', true)
                ->exists();
        }
    }

    public function toggleCopyTrade()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::id() === $this->user->id) {
            $this->addError('copy', "You cannot copy trade yourself.");
            return;
        }

        $copyTrade = CopyTrade::where('follower_id', Auth::id())
            ->where('leader_id', $this->user->id)
            ->first();

        if ($copyTrade) {
            $copyTrade->update([
                'is_active' => !$copyTrade->is_active,
                'max_amount_per_trade' => $this->maxAmountPerTrade
            ]);
            $this->isCopying = $copyTrade->is_active;
        } else {
            CopyTrade::create([
                'follower_id' => Auth::id(),
                'leader_id' => $this->user->id,
                'is_active' => true,
                'max_amount_per_trade' => $this->maxAmountPerTrade
            ]);
            $this->isCopying = true;
        }
    }

    public function render()
    {
        return view('livewire.public-profile')->layout('layouts.app');
    }
}
