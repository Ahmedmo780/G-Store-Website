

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

    <main class="pt-32 pb-20 px-8 max-w-7xl mx-auto min-h-screen">
        <h1 class="text-5xl font-black font-headline mb-12 tracking-tighter">Shopping Cart <span class="text-primary-container">.</span></h1>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Cart Items Section -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Header -->
                <div class="grid grid-cols-12 px-6 py-4 text-xs font-bold uppercase tracking-widest text-outline bg-surface-container-low rounded-t-lg">
                    <div class="col-span-6">Product</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Quantity</div>
                    <div class="col-span-2 text-right">Total</div>
                </div>

                <!-- Cart Items (Dynamic) -->
                <div id="cart-items">
                    <!-- Items will be populated by JavaScript -->
                </div>

                <!-- Navigation Back -->
                <div class="pt-8 border-t border-outline-variant/10">
                    <a class="inline-flex items-center gap-2 text-secondary hover:translate-x-1 transition-transform" href="<?php echo e(route('pc')); ?>">
                        <span class="material-symbols-outlined">arrow_back</span>
                        <span>Continue Shopping</span>
                    </a>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="lg:col-span-4 sticky top-32">
                <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10">
                    <h2 class="font-headline font-bold text-2xl mb-8">Order Summary</h2>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Subtotal</span>
                            <span class="font-headline font-medium text-on-surface" id="subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Shipping</span>
                            <span class="font-headline font-medium text-secondary" id="shipping">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Tax (15%)</span>
                            <span class="font-headline font-medium text-on-surface" id="tax">$0.00</span>
                        </div>
                    </div>
                    <div class="pt-6 border-t border-outline-variant/20 mb-10">
                        <div class="flex justify-between items-end">
                            <div>
                                <span class="text-xs uppercase tracking-widest text-outline">Total Price</span>
                                <p class="text-3xl font-black font-headline text-primary-container" id="total">$0.00</p>
                            </div>
                        </div>
                    </div>
                    <button class="w-full py-4 rounded-lg btn-primary text-on-primary font-bold font-headline text-lg tracking-wider hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3" onclick="proceedToCheckout()">
                        Proceed to Checkout
                        <span class="material-symbols-outlined">payments</span>
                    </button>
                    <div class="mt-8 grid grid-cols-3 gap-4 opacity-50 grayscale">
                        <div class="h-8 bg-surface-container-lowest rounded flex items-center justify-center text-[10px] font-bold">VISA</div>
                        <div class="h-8 bg-surface-container-lowest rounded flex items-center justify-center text-[10px] font-bold">MASTERCARD</div>
                        <div class="h-8 bg-surface-container-lowest rounded flex items-center justify-center text-[10px] font-bold">APPLE PAY</div>
                    </div>
                </div>
                <!-- Promo Code -->
                <div class="mt-6 bg-surface-container-low rounded-xl p-4 flex gap-2">
                    <input class="bg-surface-container-lowest border-none rounded flex-grow px-4 text-sm focus:ring-1 focus:ring-primary" placeholder="Promo Code" type="text" id="promo-code"/>
                    <button class="px-6 py-2 bg-surface-variant text-primary rounded text-sm font-bold hover:bg-primary/10 transition-colors" onclick="applyPromoCode()">Apply</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#0e0e10] w-full border-t border-[#504255]/15 mt-20">
        <div class="flex flex-col md:flex-row justify-between items-center py-12 px-8 max-w-7xl mx-auto font-['Inter'] text-sm antialiased">
            <div class="flex flex-col md:flex-row items-center gap-8 mb-6 md:mb-0">
                <span class="text-lg font-bold text-[#e5e1e4]">G-Store</span>
                <div class="flex gap-6">
                    <a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors" href="#">Privacy Policy</a>
                    <a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors" href="#">Terms of Service</a>
                    <a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors" href="#">Shipping Info</a>
                    <a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors" href="#">Returns</a>
                </div>
            </div>
            <div class="flex flex-col items-end gap-2">
                <p class="text-[#9d8ba0] opacity-80 hover:opacity-100 transition-opacity">© 2026 G-Store. High-Performance Gear. All prices in USD.</p>
                <div class="flex gap-4">
                    <span class="text-[#bc00ff] material-symbols-outlined text-lg cursor-pointer">facebook</span>
                    <span class="text-[#bc00ff] material-symbols-outlined text-lg cursor-pointer">brand_family</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function renderCart() {
            const cartItemsContainer = document.getElementById('cart-items');
            cartItemsContainer.innerHTML = '';

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="text-center py-12">
                        <span class="material-symbols-outlined text-6xl text-outline mb-4">shopping_cart</span>
                        <h3 class="text-xl font-bold mb-2">Your cart is empty</h3>
                        <p class="text-outline mb-6">Add some products to get started!</p>
                        <a href="<?php echo e(route('pc')); ?>" class="btn-primary px-6 py-3 rounded-lg inline-flex items-center gap-2">
                            <span>Browse Products</span>
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                `;
                updateSummary();
                return;
            }

            cart.forEach((item, index) => {
                const itemElement = document.createElement('div');
                itemElement.className = 'group relative bg-surface-container-high rounded-xl overflow-hidden p-6 transition-all hover:shadow-[0_0_30px_rgba(188,0,255,0.05)]';
                itemElement.innerHTML = `
                    <div class="grid grid-cols-12 items-center gap-4">
                        <div class="col-span-6 flex items-center gap-6">
                            <div class="w-24 h-24 bg-surface-container-lowest rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="${item.image}" alt="${item.name}">
                            </div>
                            <div>
                                <h3 class="font-headline font-bold text-lg text-on-surface">${item.name}</h3>
                                <p class="text-xs text-outline mt-1 font-body">${item.description}</p>
                                <button class="mt-3 text-xs text-error flex items-center gap-1 hover:underline" onclick="removeItem(${index})">
                                    <span class="material-symbols-outlined text-sm">delete</span> Remove
                                </button>
                            </div>
                        </div>
                        <div class="col-span-2 text-center font-headline font-medium">$${item.price.toFixed(2)}</div>
                        <div class="col-span-2 flex justify-center">
                            <div class="flex items-center bg-surface-container-lowest rounded-full p-1 border border-outline-variant/20">
                                <button class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant transition-colors text-primary" onclick="updateQuantity(${index}, ${item.quantity - 1})">
                                    <span class="material-symbols-outlined text-sm">remove</span>
                                </button>
                                <span class="w-8 text-center font-bold">${item.quantity}</span>
                                <button class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant transition-colors text-primary" onclick="updateQuantity(${index}, ${item.quantity + 1})">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-span-2 text-right font-headline font-bold text-primary">$${(item.price * item.quantity).toFixed(2)}</div>
                    </div>
                `;
                cartItemsContainer.appendChild(itemElement);
            });

            updateSummary();
        }

        function updateQuantity(index, newQuantity) {
            if (newQuantity <= 0) {
                removeItem(index);
                return;
            }
            cart[index].quantity = newQuantity;
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function updateSummary() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const shipping = subtotal > 0 ? 6.50 : 0;
            const tax = subtotal * 0.15;
            const total = subtotal + shipping + tax;

            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = `$${shipping.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }

        function applyPromoCode() {
            const promoCode = document.getElementById('promo-code').value.trim();
            if (promoCode.toLowerCase() === 'save10') {
                alert('Promo code applied! 10% discount added.');
                // Implement promo code logic here
            } else {
                alert('Invalid promo code.');
            }
        }

        function proceedToCheckout() {
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }
            window.location.href = '<?php echo e(route("checkout")); ?>';
        }

        // Initialize cart on page load
        document.addEventListener('DOMContentLoaded', renderCart);
    </script>
<?php $__env->stopSection(); ?>

<parameter name="filePath">c:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views\cart.blade.php
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/cart.blade.php ENDPATH**/ ?>