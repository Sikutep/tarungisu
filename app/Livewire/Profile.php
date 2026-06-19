<?php

namespace App\Livewire;

use Livewire\Component;

class Profile extends Component
{
    public function render()
    {
        $user = auth()->user();
        
        $balance = $user->hype_coins;
        $activePositions = $user->positions()->with('market')->get();
        $recentTransactions = $user->transactions()->with('market')->latest()->take(20)->get();

        return view('livewire.profile', [
            'balance' => $balance,
            'activePositions' => $activePositions,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
