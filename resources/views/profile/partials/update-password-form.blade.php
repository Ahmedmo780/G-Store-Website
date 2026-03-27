<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black font-headline tracking-tighter text-on-surface mb-2">
            {{ __('Update Password') }}
        </h2>
        <p class="text-sm text-on-surface-variant">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Current Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" placeholder="••••••••"/>
            @if ($errors->updatePassword->has('current_password'))
                <p class="text-xs text-error mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">New Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_password" name="password" type="password" autocomplete="new-password" placeholder="••••••••"/>
            @if ($errors->updatePassword->has('password'))
                <p class="text-xs text-error mt-1">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Confirm Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••"/>
            @if ($errors->updatePassword->has('password_confirmation'))
                <p class="text-xs text-error mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-bold">{{ __('Update Password') }}</button>
            @if (session('status') === 'password-updated')
                <p class="text-sm text-secondary">✓ {{ __('Password updated successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
