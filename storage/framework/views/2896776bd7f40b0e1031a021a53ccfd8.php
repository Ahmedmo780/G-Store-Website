

<?php $__env->startSection('content'); ?>
    <!-- Navbar Component -->
    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <main class="pt-24">
        <!-- Hero Section -->
        <section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden bg-surface" data-aos="fade-up">
            <div class="absolute inset-0 z-0">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-background/80 to-background"></div>
                <img alt="Contact Us" class="w-full h-full object-cover " src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1200&h=800&fit=crop"/>
            </div>
            <div class="relative z-10 max-w-7xl mx-auto px-8 text-center">
                <span class="font-headline text-primary tracking-[0.3em] uppercase text-sm mb-6 block">Establish Connection</span>
                <h1 class="font-headline text-6xl md:text-7xl font-bold tracking-tighter text-on-surface mb-8 leading-tight">
                    CONTACT THE <br/>
                    <span class=" text-primary bg-clip-text kinetic-void-gradient">COLLECTIVE.</span>
                </h1>
                <p class="max-w-2xl mx-auto text-lg text-on-surface-variant leading-relaxed">
                    Ready to elevate your setup? Join the network of competitive players who demand more from their hardware.
                </p>
            </div>
        </section>
        <!-- Contact Form Section -->
        <section class="py-24 bg-surface-container-lowest" data-aos="fade-up">
            <div class="max-w-7xl mx-auto px-8">
                <div class="bg-surface-container-high rounded-lg overflow-hidden flex flex-col md:flex-row shadow-2xl">
                    <div class="md:w-1/3 bg-surface-container p-12">
                        <h2 class="font-headline text-3xl font-bold mb-8">ESTABLISH CONNECTION.</h2>
                        <div class="space-y-8">
                            <div>
                                <label class="text-[10px] uppercase tracking-widest text-on-surface-variant block mb-2">Direct Signal</label>
                                <p class="font-headline text-primary font-bold">hello@g-store.gg</p>
                            </div>
                            <div>
                                <label class="text-[10px] uppercase tracking-widest text-on-surface-variant block mb-2">Location</label>
                                <p class="font-headline text-on-surface">Earth / Sector 01</p>
                            </div>
                            <div class="flex gap-4 pt-4">
                                <span class="material-symbols-outlined text-outline cursor-pointer hover:text-primary transition-colors">language</span>
                                <span class="material-symbols-outlined text-outline cursor-pointer hover:text-primary transition-colors">terminal</span>
                                <span class="material-symbols-outlined text-outline cursor-pointer hover:text-primary transition-colors">forum</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 p-12 bg-surface-container-high">
                        <form class="grid grid-cols-1 md:grid-cols-2 gap-6" method="POST" action="#">
                            <?php echo csrf_field(); ?>
                            <div class="col-span-1">
                                <label class="text-xs font-headline uppercase tracking-tighter text-on-surface-variant mb-2 block">Operator Name</label>
                                <input class="w-full bg-surface-container-lowest border-none text-on-surface placeholder:text-surface-variant focus:ring-2 focus:ring-secondary-container transition-all py-3 px-4" placeholder="G-USER_01" type="text" name="name" required/>
                            </div>
                            <div class="col-span-1">
                                <label class="text-xs font-headline uppercase tracking-tighter text-on-surface-variant mb-2 block">Frequency (Email)</label>
                                <input class="w-full bg-surface-container-lowest border-none text-on-surface placeholder:text-surface-variant focus:ring-2 focus:ring-secondary-container transition-all py-3 px-4" placeholder="user@void.net" type="email" name="email" required/>
                            </div>
                            <div class="col-span-2">
                                <label class="text-xs font-headline uppercase tracking-tighter text-on-surface-variant mb-2 block">Transmission Details</label>
                                <textarea class="w-full bg-surface-container-lowest border-none text-on-surface placeholder:text-surface-variant focus:ring-2 focus:ring-secondary-container transition-all py-3 px-4 resize-none" placeholder="Enter inquiry..." rows="4" name="message" required></textarea>
                            </div>
                            <div class="col-span-2 text-right">
                                <button class="kinetic-void-gradient px-12 py-3 font-headline font-bold uppercase tracking-widest text-sm hover:scale-105 active:scale-95 transition-all shadow-[0_0_15px_rgba(188,0,255,0.4)]" type="submit">
                                    Initiate Transmission
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/contact.blade.php ENDPATH**/ ?>