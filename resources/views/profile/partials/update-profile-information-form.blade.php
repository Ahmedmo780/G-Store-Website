<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black font-headline tracking-tighter text-on-surface mb-2">
            {{ __('Profile Information') }}
        </h2>
        <p class="text-sm text-on-surface-variant">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Full Name</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" placeholder="John Doe"/>
            @if ($errors->has('name'))
                <p class="text-xs text-error mt-1">{{ $errors->first('name') }}</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Email Address</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" placeholder="you@example.com"/>
            @if ($errors->has('email'))
                <p class="text-xs text-error mt-1">{{ $errors->first('email') }}</p>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-secondary/10 border border-secondary/30 rounded-lg">
                    <p class="text-sm text-secondary">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="ml-2 underline hover:text-secondary font-bold">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-secondary font-semibold">
                            ✓ {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-bold">{{ __('Save Changes') }}</button>
            @if (session('status') === 'profile-updated')
                <p class="text-sm text-secondary">✓ {{ __('Saved successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
