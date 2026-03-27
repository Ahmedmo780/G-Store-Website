<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black font-headline tracking-tighter text-on-surface mb-2">
            <?php echo e(__('Update Password')); ?>

        </h2>
        <p class="text-sm text-on-surface-variant">
            <?php echo e(__('Ensure your account is using a long, random password to stay secure.')); ?>

        </p>
    </header>

    <form method="post" action="<?php echo e(route('password.update')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('put'); ?>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Current Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" placeholder="••••••••"/>
            <?php if($errors->updatePassword->has('current_password')): ?>
                <p class="text-xs text-error mt-1"><?php echo e($errors->updatePassword->first('current_password')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">New Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_password" name="password" type="password" autocomplete="new-password" placeholder="••••••••"/>
            <?php if($errors->updatePassword->has('password')): ?>
                <p class="text-xs text-error mt-1"><?php echo e($errors->updatePassword->first('password')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-bold text-on-surface-variant mb-2">Confirm Password</label>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••"/>
            <?php if($errors->updatePassword->has('password_confirmation')): ?>
                <p class="text-xs text-error mt-1"><?php echo e($errors->updatePassword->first('password_confirmation')); ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-bold"><?php echo e(__('Update Password')); ?></button>
            <?php if(session('status') === 'password-updated'): ?>
                <p class="text-sm text-secondary">✓ <?php echo e(__('Password updated successfully.')); ?></p>
            <?php endif; ?>
        </div>
    </form>
</section>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/profile/partials/update-password-form.blade.php ENDPATH**/ ?>