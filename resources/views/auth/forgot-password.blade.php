<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black font-['Space_Grotesk'] tracking-tighter text-[#e5e1e4] mb-2">
            Reset Password <span class="gradient-text">.</span>
        </h1>
        <p class="text-sm text-[#9d8ba0]">Enter your email address and we'll send you a password reset link</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="mt-8">
            {{ __('Send Reset Link') }}
        </x-primary-button>
    </form>

    <div class="mt-6 pt-6 border-t border-[#504255]/30">
        <p class="text-center text-sm text-[#9d8ba0]">
            Remember your password?
            <a href="{{ route('login') }}" class="text-[#d3fbff] hover:text-[#ebb2ff] font-semibold transition-colors">
                Sign in
            </a>
        </p>
    </div>
</x-guest-layout>
