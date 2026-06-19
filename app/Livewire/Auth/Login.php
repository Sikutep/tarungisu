<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = strtolower($this->email) . '|' . request()->ip();
        if (app(\Illuminate\Cache\RateLimiter::class)->tooManyAttempts($throttleKey, 5)) {
            $this->addError('email', 'Too many login attempts. Please try again in ' . app(\Illuminate\Cache\RateLimiter::class)->availableIn($throttleKey) . ' seconds.');
            return;
        }
        app(\Illuminate\Cache\RateLimiter::class)->hit($throttleKey, 60);

        if (Auth::attempt($credentials)) {
            app(\Illuminate\Cache\RateLimiter::class)->clear($throttleKey);
            session()->regenerate();
            return redirect()->intended('/');
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
