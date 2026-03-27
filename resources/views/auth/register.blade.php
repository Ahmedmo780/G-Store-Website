<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black font-['Space_Grotesk'] tracking-tighter text-[#e5e1e4] mb-2">
            Join G-Store <span class="gradient-text">.</span>
        </h1>
        <p class="text-sm text-[#9d8ba0]">Create an account to start your gaming gear journey</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="text-xs text-[#9d8ba0] leading-relaxed">
            By creating an account, you agree to our Terms of Service and Privacy Policy
        </div>

        <x-primary-button class="mt-8">
            {{ __('Create Account') }}
        </x-primary-button>
    </form>

    <div class="mt-6 pt-6 border-t border-[#504255]/30">
        <p class="text-center text-sm text-[#9d8ba0]">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#d3fbff] hover:text-[#ebb2ff] font-semibold transition-colors">
                Sign in
            </a>
        </p>
    </div>
</x-guest-layout>
