<div class="max-w-md mx-auto py-12">
    <div class="bg-[var(--color-degen-card)] rounded-xl border border-gray-800 p-8 shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-center text-white">Join the Degen Army</h2>
        
        <form wire:submit="register">
            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-2">Username</label>
                <input type="text" wire:model="name" wire:keydown.enter="register" class="w-full bg-black border border-gray-700 rounded-md p-3 text-white focus:outline-none focus:border-[var(--color-degen-yes)] transition">
                @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-2">Email</label>
                <input type="email" wire:model="email" wire:keydown.enter="register" class="w-full bg-black border border-gray-700 rounded-md p-3 text-white focus:outline-none focus:border-[var(--color-degen-yes)] transition">
                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-2">Password</label>
                <input type="password" wire:model="password" wire:keydown.enter="register" class="w-full bg-black border border-gray-700 rounded-md p-3 text-white focus:outline-none focus:border-[var(--color-degen-yes)] transition">
                @error('password') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-400 mb-2">Confirm Password</label>
                <input type="password" wire:model="password_confirmation" wire:keydown.enter="register" class="w-full bg-black border border-gray-700 rounded-md p-3 text-white focus:outline-none focus:border-[var(--color-degen-yes)] transition">
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:loading.class="opacity-70 cursor-wait" class="w-full py-3 bg-[var(--color-degen-yes)] hover:bg-green-400 text-[var(--color-degen-bg)] font-bold rounded-lg transition shadow-[0_0_15px_rgba(0,255,102,0.5)] flex items-center justify-center">
                <span wire:loading.remove wire:target="register">Register & Claim 1,000 HC</span>
                <span wire:loading wire:target="register">Creating Account...</span>
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-400">
            Already a degen? <a href="{{ route('login') }}" wire:navigate class="text-[var(--color-degen-yes)] hover:underline">Login here</a>
        </div>
    </div>
</div>
