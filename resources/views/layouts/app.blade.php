<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'TarungIsu - Advanced Prediction Market' }}</title>
        
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#2962FF">
        <link rel="apple-touch-icon" href="/icon-192x192.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        <style>
            body { font-family: 'Inter', sans-serif; }
            /* Custom scrollbar for TV aesthetic */
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: var(--color-tv-bg); }
            ::-webkit-scrollbar-thumb { background: var(--color-tv-border); border-radius: 3px; }
            ::-webkit-scrollbar-thumb:hover { background: var(--color-tv-text-muted); }
        </style>
    </head>
    <body class="antialiased bg-[var(--color-tv-bg)] text-[var(--color-tv-text)] min-h-screen flex flex-col text-sm">
        
        <nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 bg-[var(--color-tv-panel)] border-b border-[var(--color-tv-border)]">
            <div class="h-14 flex items-center justify-between px-4">
                <div class="flex items-center">
                    <a href="/" wire:navigate class="mr-4 md:mr-8 flex items-center h-full py-2">
                        <img src="{{ asset('images/logo.png') }}" alt="TarungIsu" class="h-full w-auto object-contain hover:opacity-80 transition" style="max-height: 32px;">
                    </a>
                    
                    <!-- Desktop Links -->
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('home') }}" wire:navigate class="px-3 py-1.5 rounded transition font-medium {{ request()->routeIs('home') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Markets</a>
                        <a href="{{ route('leaderboard') }}" wire:navigate class="px-3 py-1.5 rounded transition font-medium {{ request()->routeIs('leaderboard') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Leaderboard</a>
                        @auth
                            <a href="{{ route('store') }}" wire:navigate class="px-3 py-1.5 rounded transition font-medium {{ request()->routeIs('store') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Store</a>
                            <a href="{{ route('profile') }}" wire:navigate class="px-3 py-1.5 rounded transition font-medium {{ request()->routeIs('profile') ? 'bg-[var(--color-tv-border)] text-white' : 'text-blue-400 hover:bg-[var(--color-tv-border)] hover:text-blue-300' }}">Portfolio</a>
                        @endauth
                    </div>
                </div>
                
                <!-- Desktop Right Section -->
                <div class="hidden md:flex items-center space-x-3">
                    @auth
                        <a href="{{ route('topup') }}" wire:navigate class="text-[var(--color-tv-text-muted)] hover:text-[var(--color-tv-accent)] mr-2 transition text-xs font-medium">💰 Top Up</a>
                        <a href="{{ route('profile') }}" wire:navigate 
                             x-data="{ balance: '{{ number_format(auth()->user()->hype_coins) }}' }" 
                             @balance-updated.window="balance = $event.detail.balance"
                             class="flex items-center px-3 py-1 rounded bg-[var(--color-tv-bg)] border border-[var(--color-tv-border)] hover:border-[var(--color-tv-accent)] transition cursor-pointer"
                             title="View Profile & Portfolio">
                            <span class="text-xs text-[var(--color-tv-text-muted)] mr-2">{{ auth()->user()->name }}</span>
                            <span class="font-bold text-[var(--color-tv-text)]" x-text="balance + ' HC'"></span>
                        </a>

                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin') }}" wire:navigate class="text-xs text-yellow-500 font-bold hover:text-yellow-400 transition ml-2">Admin</a>
                        @endif
                        
                        <form method="POST" action="{{ route('logout') }}" class="inline ml-2">
                            @csrf
                            <button type="submit" class="text-xs text-[var(--color-tv-text-muted)] hover:text-white transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" wire:navigate class="px-4 py-1.5 text-xs font-medium rounded text-white bg-[var(--color-tv-accent)] hover:bg-blue-600 transition">
                            Login
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-[var(--color-tv-text-muted)] hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="md:hidden border-t border-[var(--color-tv-border)] bg-[var(--color-tv-panel)] shadow-lg absolute w-full left-0"
                 style="display: none;">
                
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}" wire:navigate class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Markets</a>
                    <a href="{{ route('leaderboard') }}" wire:navigate class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('leaderboard') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Leaderboard</a>
                    @auth
                        <a href="{{ route('store') }}" wire:navigate class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('store') ? 'bg-[var(--color-tv-border)] text-white' : 'text-[var(--color-tv-text)] hover:bg-[var(--color-tv-border)] hover:text-white' }}">Store</a>
                        <a href="{{ route('profile') }}" wire:navigate class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('profile') ? 'bg-[var(--color-tv-border)] text-white' : 'text-blue-400 hover:bg-[var(--color-tv-border)] hover:text-blue-300' }}">Portfolio</a>
                    @endauth
                </div>
                
                @auth
                <div class="pt-4 pb-3 border-t border-[var(--color-tv-border)]">
                    <div class="flex items-center px-4">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-[var(--color-tv-border)] flex items-center justify-center text-white font-bold text-lg">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-white">{{ auth()->user()->name }}</div>
                            <div class="text-sm font-bold text-[var(--color-tv-bull)]" x-data="{ balance: '{{ number_format(auth()->user()->hype_coins) }}' }" @balance-updated.window="balance = $event.detail.balance" x-text="balance + ' HC'"></div>
                        </div>
                        <div class="ml-auto">
                            <a href="{{ route('topup') }}" wire:navigate class="inline-flex items-center justify-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-[var(--color-tv-bg)] bg-yellow-500 hover:bg-yellow-600 focus:outline-none">
                                Top Up
                            </a>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin') }}" wire:navigate class="block px-3 py-2 rounded-md text-base font-medium text-yellow-500 hover:text-yellow-400 hover:bg-[var(--color-tv-border)]">Admin Panel</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-[var(--color-tv-text-muted)] hover:text-white hover:bg-[var(--color-tv-border)]">Logout</button>
                        </form>
                    </div>
                </div>
                @else
                <div class="pt-4 pb-3 border-t border-[var(--color-tv-border)] px-4">
                    <a href="{{ route('login') }}" wire:navigate class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[var(--color-tv-accent)] hover:bg-blue-600 focus:outline-none">
                        Login to Trade
                    </a>
                </div>
                @endauth
            </div>
        </nav>

        <main class="flex-grow w-full h-[calc(100vh-3.5rem-2.5rem)] overflow-hidden relative" 
              x-data="{ showToast: false, message: '', type: 'success' }"
              @notify.window="showToast = true; message = $event.detail.message; type = $event.detail.type || 'success'; setTimeout(() => showToast = false, 3000)">
            
            {{ $slot }}

            <!-- Global Toast Notification -->
            <div x-show="showToast" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 style="display: none;"
                 class="fixed bottom-12 right-4 px-4 py-3 rounded-lg shadow-lg z-50 font-medium text-white flex items-center space-x-2"
                 :class="type === 'success' ? 'bg-[var(--color-degen-bull)]' : 'bg-[var(--color-degen-bear)]'">
                
                <svg x-show="type === 'success'" class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <svg x-show="type === 'error'" class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                
                <span x-text="message"></span>
            </div>
        </main>

        <!-- Legal Disclaimer Footer -->
        <footer class="h-10 bg-[var(--color-tv-panel)] border-t border-[var(--color-tv-border)] flex items-center justify-center px-4 shrink-0 z-50">
            <p class="text-[10px] md:text-xs text-[var(--color-tv-text-muted)] text-center line-clamp-1 hover:line-clamp-none transition-all duration-300">
                <strong>Disclaimer:</strong> TarungIsu adalah platform gamifikasi simulasi sosial berbasis poin (HC). Platform ini tidak memfasilitasi perdagangan berjangka, sekuritas, atau aset keuangan ril apa pun. Risiko kehilangan poin sepenuhnya bersifat hiburan. <a href="{{ route('terms') }}" wire:navigate class="text-blue-500 hover:text-blue-400 font-medium ml-1">Baca Syarat & Ketentuan</a>
            </p>
        </footer>

        @livewireScripts
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js').then(function(registration) {
                        console.log('ServiceWorker registration successful with scope: ', registration.scope);
                    }, function(err) {
                        console.log('ServiceWorker registration failed: ', err);
                    });
                });
            }
        </script>
    </body>
</html>
