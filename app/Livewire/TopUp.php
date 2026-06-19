<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class TopUp extends Component
{
    public string $successMessage = '';
    public string $errorMessage = '';

    // Allowed top-up packages
    private const ALLOWED_AMOUNTS = [1000, 5000, 100000];

    public function render()
    {
        return view('livewire.top-up');
    }

    public function buy($amount)
    {
        $amount = (int) $amount;

        if (!in_array($amount, self::ALLOWED_AMOUNTS)) {
            $this->errorMessage = 'Invalid top-up amount.';
            $this->successMessage = '';
            return;
        }

        $user = Auth::user();
        $user->increment('hype_coins', $amount);

        // Create transaction record
        \App\Models\Transaction::create([
            'user_id' => $user->id,
            'market_id' => null,
            'type' => 'deposit',
            'amount' => $amount,
            'description' => 'Top up ' . number_format($amount) . ' HC',
        ]);
        
        // Dispatch balance update to navbar via native browser event
        $balance = number_format($user->fresh()->hype_coins);
        $this->js("window.dispatchEvent(new CustomEvent('balance-updated', { detail: { balance: '{$balance}' } }))");

        $this->successMessage = "Successfully topped up " . number_format($amount) . " HC!";
        $this->errorMessage = '';
    }
}
