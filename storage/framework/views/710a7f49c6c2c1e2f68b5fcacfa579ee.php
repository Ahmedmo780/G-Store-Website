<section class="space-y-6">
    <header class="mb-8">
        <h2 class="text-2xl font-black font-headline tracking-tighter text-error mb-2">
            <?php echo e(__('Delete Account')); ?>

        </h2>
        <p class="text-sm text-on-surface-variant">
            <?php echo e(__('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.')); ?>

        </p>
    </header>

    <button type="button" class="bg-error text-on-error px-6 py-3 rounded-lg font-bold hover:opacity-90 transition-opacity" onclick="document.getElementById('confirm-delete-modal').classList.remove('hidden')">
        <?php echo e(__('Delete My Account')); ?>

    </button>

    <!-- Delete Confirmation Modal -->
    <div id="confirm-delete-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
        <div class="bg-surface-container-high border border-outline-variant/10 rounded-2xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-black font-headline tracking-tighter text-error mb-4">
                <?php echo e(__('Delete Account?')); ?>

            </h2>

            <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">
                <?php echo e(__('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.')); ?>

            </p>

            <form method="post" action="<?php echo e(route('profile.destroy')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('delete'); ?>

                <div>
                    <label class="block text-sm font-bold text-on-surface-variant mb-2">Password</label>
                    <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" id="password" name="password" type="password" placeholder="••••••••"/>
                    <?php if($errors->userDeletion->has('password')): ?>
                        <p class="text-xs text-error mt-1"><?php echo e($errors->userDeletion->first('password')); ?></p>
                    <?php endif; ?>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" class="px-6 py-2 border border-outline-variant/30 rounded-lg text-on-surface hover:bg-surface-container transition-colors" onclick="document.getElementById('confirm-delete-modal').classList.add('hidden')">
                        <?php echo e(__('Cancel')); ?>

                    </button>
                    <button type="submit" class="px-6 py-2 bg-error text-on-error rounded-lg font-bold hover:opacity-90 transition-opacity">
                        <?php echo e(__('Delete Account')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/profile/partials/delete-user-form.blade.php ENDPATH**/ ?>