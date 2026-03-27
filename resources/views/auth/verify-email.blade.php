<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-black font-['Space_Grotesk'] tracking-tighter text-[#e5e1e4] mb-2">
            Verify Email <span class="gradient-text">.</span>
        </h1>
        <p class="text-sm text-[#9d8ba0] leading-relaxed">
            Thanks for signing up! We've sent a verification link to your email address. Please check your inbox and click the link to verify your account.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-[#00686f]/20 border border-[#d3fbff]/30 rounded-lg">
            <p class="text-sm text-[#d3fbff]">
                ✓ A new verification link has been sent to your email address.
            </p>
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full">
            @csrf
            <x-primary-button class="w-full">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" class="w-full py-3 px-6 bg-[#201f22] text-[#d3fbff] font-semibold font-['Space_Grotesk'] text-sm uppercase tracking-wider rounded-lg border border-[#504255]/30 hover:bg-[#2a2a2c] hover:text-[#ebb2ff] focus:outline-none transition ease-in-out duration-150">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
