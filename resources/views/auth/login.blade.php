<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status :status="session('status')" />

    <div class="mb-8">
        <h1 class="text-2xl font-black font-['Space_Grotesk'] tracking-tighter text-[#e5e1e4] mb-2">
            Welcome Back <span class="gradient-text">.</span>
        </h1>
        <p class="text-sm text-[#9d8ba0]">Sign in to your G-Store account to continue shopping</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="w-4 h-4 bg-[#0e0e10] border border-[#504255]/30 rounded text-[#bc00ff] focus:ring-[#bc00ff]" name="remember">
                <span class="ms-2 text-sm text-[#9d8ba0]">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm text-[#d3fbff] hover:text-[#ebb2ff] transition-colors" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="mt-8">
            {{ __('Sign In') }}
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <div class="mt-6 pt-6 border-t border-[#504255]/30">
            <p class="text-center text-sm text-[#9d8ba0]">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-[#d3fbff] hover:text-[#ebb2ff] font-semibold transition-colors">
                    Create one
                </a>
            </p>
        </div>
    @endif
</x-guest-layout>
