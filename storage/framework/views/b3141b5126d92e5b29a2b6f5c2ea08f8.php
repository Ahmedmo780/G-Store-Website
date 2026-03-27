<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black font-headline tracking-tighter text-on-surface mb-2">
            <?php echo e(__('Profile Information')); ?>

        </h2>
        <p class="text-sm text-on-surface-variant">
            <?php echo e(__("Update your account's profile information and email address.")); ?>

        </p>
    </header>

    <form id="send-verification" method="post" action="<?php echo e(route('verification.send')); ?>">
        <?php echo csrf_field(); ?>
    </form>

    <form method="post" action="<?php echo e(route('profile.update')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('patch'); ?>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Full Name</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="name" name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required autofocus autocomplete="name" placeholder="John Doe"/>
            <?php if($errors->has('name')): ?>
                <p class="text-xs text-error mt-1"><?php echo e($errors->first('name')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Email Address</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="email" name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required autocomplete="username" placeholder="you@example.com"/>
            <?php if($errors->has('email')): ?>
                <p class="text-xs text-error mt-1"><?php echo e($errors->first('email')); ?></p>
            <?php endif; ?>

            <?php if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail()): ?>
                <div class="mt-4 p-4 bg-secondary/10 border border-secondary/30 rounded-lg">
                    <p class="text-sm text-secondary">
                        <?php echo e(__('Your email address is unverified.')); ?>

                        <button form="send-verification" class="ml-2 underline hover:text-secondary font-bold">
                            <?php echo e(__('Click here to re-send the verification email.')); ?>

                        </button>
                    </p>
                    <?php if(session('status') === 'verification-link-sent'): ?>
                        <p class="mt-2 text-sm text-secondary font-semibold">
                            ✓ <?php echo e(__('A new verification link has been sent to your email address.')); ?>

                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-bold"><?php echo e(__('Save Changes')); ?></button>
            <?php if(session('status') === 'profile-updated'): ?>
                <p class="text-sm text-secondary">✓ <?php echo e(__('Saved successfully.')); ?></p>
            <?php endif; ?>
        </div>
    </form>
</section>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/profile/partials/update-profile-information-form.blade.php ENDPATH**/ ?>