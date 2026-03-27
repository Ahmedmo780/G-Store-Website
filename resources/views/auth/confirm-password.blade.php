<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black font-['Space_Grotesk'] tracking-tighter text-[#e5e1e4] mb-2">
            Confirm Password <span class="gradient-text">.</span>
        </h1>
        <p class="text-sm text-[#9d8ba0]">This is a secure area. Please confirm your password before continuing</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="mt-8">
            {{ __('Confirm') }}
        </x-primary-button>
    </form>
</x-guest-layout>
