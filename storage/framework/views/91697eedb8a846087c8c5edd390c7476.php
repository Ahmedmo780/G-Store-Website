<nav class="fixed top-0 w-full z-50 bg-[#131315]/60 backdrop-blur-xl flex justify-between items-center px-4 md:px-8 h-20 shadow-[0_0_15px_rgba(188,0,255,0.1)] font-['Space_Grotesk'] tracking-tight">
    
    <div class="flex items-center gap-12">
        <a href="/">
            <img src="<?php echo e(asset('images/logo.png')); ?>" class="h-24 w-auto object-contain" alt="logo">
        </a>
        
        <div class="hidden md:flex items-center gap-8">
            <a class="<?php echo e(request()->is('/') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(url('/')); ?>">Home</a>
            <a class="<?php echo e(request()->routeIs('pc') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(route('pc')); ?>">PC</a>
            <a class="<?php echo e(request()->routeIs('mobile') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(route('mobile')); ?>">Mobile</a>
            <a class="<?php echo e(request()->routeIs('console') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(route('console')); ?>">Console</a>
            <a class="<?php echo e(request()->routeIs('contact') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(route('contact')); ?>">Contact</a>
            <a class="<?php echo e(request()->routeIs('about') ? 'text-[#ebb2ff] border-b-2 border-[#bc00ff] pb-1' : 'text-[#9d8ba0] hover:text-[#e5e1e4]'); ?> transition-all duration-300 hover:bg-[#353437]/40 active:scale-95 px-2 rounded-md" href="<?php echo e(route('about')); ?>">About</a>
        </div>
    </div>

    <div class="flex items-center gap-4 lg:gap-6">
        
        <div class="relative group hidden lg:block">
            <input class="bg-surface-container-lowest border-none rounded-full px-6 py-2 w-64 focus:ring-2 focus:ring-secondary text-sm placeholder:text-outline" placeholder="Search gear..." type="text"/>
            <span class="material-symbols-outlined absolute right-4 top-2 text-outline">search</span>
        </div>
        
        <div class="flex gap-2 md:gap-4">
            <button class="material-symbols-outlined text-[#ebb2ff] hover:bg-[#353437]/40 transition-all duration-300 active:scale-95 p-2 rounded-full" onclick="location.href='<?php echo e(route('cart')); ?>'">shopping_cart</button>
            
            <?php if(auth()->guard()->check()): ?>
            <button class="material-symbols-outlined hidden sm:block text-[#ebb2ff] hover:bg-[#353437]/40 transition-all duration-300 active:scale-95 p-2 rounded-full" onclick="location.href='<?php echo e(route('profile.edit')); ?>'">account_circle</button>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="hidden sm:inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="material-symbols-outlined text-[#ebb2ff] hover:bg-[#353437]/40 transition-all duration-300 active:scale-95 p-2 rounded-full">logout</button>
            </form>
            <?php else: ?>
            <button class="material-symbols-outlined hidden sm:block text-[#ebb2ff] hover:bg-[#353437]/40 transition-all duration-300 active:scale-95 p-2 rounded-full" onclick="location.href='<?php echo e(route('login')); ?>'">account_circle</button>
            <?php endif; ?>

            <button id="mobile-menu-btn" class="md:hidden material-symbols-outlined text-[#ebb2ff] hover:bg-[#353437]/40 transition-all duration-300 active:scale-95 p-2 rounded-full">
                menu
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden absolute top-20 left-0 w-full bg-[#131315]/95 backdrop-blur-xl border-t border-[#bc00ff]/20 flex-col items-center py-6 px-4 gap-4 md:hidden shadow-[0_15px_15px_rgba(188,0,255,0.05)]">
        
        <div class="relative w-full max-w-sm mb-2 lg:hidden">
            <input class="bg-surface-container-lowest border-none rounded-full px-6 py-3 w-full focus:ring-2 focus:ring-secondary text-sm placeholder:text-outline" placeholder="Search gear..." type="text"/>
            <span class="material-symbols-outlined absolute right-4 top-3 text-outline">search</span>
        </div>

        <a class="w-full text-center py-2 text-lg <?php echo e(request()->is('/') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(url('/')); ?>">Home</a>
        <a class="w-full text-center py-2 text-lg <?php echo e(request()->routeIs('pc') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(route('pc')); ?>">PC</a>
        <a class="w-full text-center py-2 text-lg <?php echo e(request()->routeIs('mobile') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(route('mobile')); ?>">Mobile</a>
        <a class="w-full text-center py-2 text-lg <?php echo e(request()->routeIs('console') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(route('console')); ?>">Console</a>
        <a class="w-full text-center py-2 text-lg <?php echo e(request()->routeIs('contact') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(route('contact')); ?>">Contact</a>
        <a class="w-full text-center py-2 text-lg <?php echo e(request()->routeIs('about') ? 'text-[#ebb2ff] font-medium' : 'text-[#9d8ba0]'); ?> hover:bg-[#353437]/40 rounded-lg transition-colors" href="<?php echo e(route('about')); ?>">About</a>

        <div class="w-full border-t border-[#353437] mt-2 pt-4 flex flex-col gap-2 sm:hidden">
            <?php if(auth()->guard()->check()): ?>
                <button class="w-full text-center py-2 text-[#ebb2ff] hover:bg-[#353437]/40 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="location.href='<?php echo e(route('profile.edit')); ?>'">
                    <span class="material-symbols-outlined">account_circle</span> Profile
                </button>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-center py-2 text-[#ebb2ff] hover:bg-[#353437]/40 rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">logout</span> Logout
                    </button>
                </form>
            <?php else: ?>
                <button class="w-full text-center py-2 text-[#ebb2ff] hover:bg-[#353437]/40 rounded-lg transition-colors flex items-center justify-center gap-2" onclick="location.href='<?php echo e(route('login')); ?>'">
                    <span class="material-symbols-outlined">login</span> Login
                </button>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            // Toggle the menu visibility
            mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('flex');
            
            // Toggle the icon between 'menu' and 'close'
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenuBtn.textContent = 'menu';
            } else {
                mobileMenuBtn.textContent = 'close';
            }
        });
    });
</script><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/components/navbar.blade.php ENDPATH**/ ?>