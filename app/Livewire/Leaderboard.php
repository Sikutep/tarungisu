<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class Leaderboard extends Component
{
    public function render()
    {
        $users = User::select('id', 'name', 'username', 'hype_coins', 'is_premium')->orderBy('hype_coins', 'desc')->take(10)->get();

        return view('livewire.leaderboard', [
            'users' => $users
        ]);
    }
}
