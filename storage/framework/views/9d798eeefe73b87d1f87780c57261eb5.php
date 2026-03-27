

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

    <main class="pt-32 pb-20 px-8 max-w-6xl mx-auto min-h-screen" data-aos="fade-up">
        <h1 class="text-5xl font-black font-headline mb-12 tracking-tighter">Checkout <span class="text-primary-container">.</span></h1>

        <form class="grid grid-cols-1 lg:grid-cols-12 gap-12" method="POST" action="#" onsubmit="handleCheckout(event)">
            <?php echo csrf_field(); ?>

            <!-- Left: Billing & Shipping -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Billing Information -->
                <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up">
                    <h2 class="font-headline font-bold text-2xl mb-6 text-primary">Billing Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">First Name</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="first_name" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Last Name</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="last_name" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Email Address</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="email" name="email" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Phone Number</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="tel" name="phone" required>
                        </div>
                    </div>
                </div>

                <!-- Shipping Information -->
                <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="font-headline font-bold text-2xl mb-6 text-primary">Shipping Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Street Address</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="address" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">City</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="city" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">State/Province</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="state" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">ZIP/Postal Code</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="zip" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Country</label>
                            <select class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" name="country" required>
                                <option value="">Select Country</option>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="UK">United Kingdom</option>
                                <option value="AU">Australia</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input class="bg-surface-container-lowest border-outline-variant text-primary focus:ring-primary h-4 w-4" type="checkbox" name="same_address" checked>
                            <span class="text-sm text-on-surface-variant">Billing address is the same as shipping</span>
                        </label>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="font-headline font-bold text-2xl mb-6 text-primary">Payment Method</h2>
                    <div class="space-y-4">
                        <label class="flex items-center gap-4 cursor-pointer p-4 border border-outline-variant/20 rounded-lg hover:border-primary/50 transition-colors">
                            <input class="bg-surface-container-lowest border-outline-variant text-primary focus:ring-primary h-4 w-4" type="radio" name="payment_method" value="credit_card" checked>
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">credit_card</span>
                                <span class="font-bold text-on-surface">Credit Card</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-4 cursor-pointer p-4 border border-outline-variant/20 rounded-lg hover:border-primary/50 transition-colors">
                            <input class="bg-surface-container-lowest border-outline-variant text-primary focus:ring-primary h-4 w-4" type="radio" name="payment_method" value="paypal">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">account_balance_wallet</span>
                                <span class="font-bold text-on-surface">PayPal</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-4 cursor-pointer p-4 border border-outline-variant/20 rounded-lg hover:border-primary/50 transition-colors">
                            <input class="bg-surface-container-lowest border-outline-variant text-primary focus:ring-primary h-4 w-4" type="radio" name="payment_method" value="apple_pay">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">phone_iphone</span>
                                <span class="font-bold text-on-surface">Apple Pay</span>
                            </div>
                        </label>
                    </div>

                    <!-- Credit Card Fields -->
                    <div id="credit-card-fields" class="mt-6 space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Card Number</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="card_number" placeholder="1234 5678 9012 3456">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-2">Expiry Date</label>
                                <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="expiry" placeholder="MM/YY">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-2">CVV</label>
                                <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="cvv" placeholder="123">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-2">Cardholder Name</label>
                            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-4 py-3 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="cardholder_name">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-4">
                <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10 sticky top-32" data-aos="fade-up" data-aos-delay="600">
                    <h2 class="font-headline font-bold text-2xl mb-8">Order Summary</h2>

                    <!-- Order Items -->
                    <div id="checkout-items" class="space-y-4 mb-8 max-h-64 overflow-y-auto">
                        <!-- Items will be populated by JavaScript -->
                    </div>

                    <!-- Summary -->
                    <div class="space-y-4 mb-8 pt-6 border-t border-outline-variant/20">
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Subtotal</span>
                            <span class="font-headline font-medium text-on-surface" id="checkout-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Shipping</span>
                            <span class="font-headline font-medium text-secondary" id="checkout-shipping">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-outline">
                            <span class="text-sm">Tax (15%)</span>
                            <span class="font-headline font-medium text-on-surface" id="checkout-tax">$0.00</span>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-outline-variant/20 mb-8">
                        <div class="flex justify-between items-end">
                            <div>
                                <span class="text-xs uppercase tracking-widest text-outline">Total Price</span>
                                <p class="text-3xl font-black font-headline text-primary-container" id="checkout-total">$0.00</p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 rounded-lg btn-primary text-on-primary font-bold font-headline text-lg tracking-wider hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                        Complete Order
                        <span class="material-symbols-outlined">lock</span>
                    </button>

                    <p class="text-xs text-outline text-center mt-4">Your payment information is secure and encrypted.</p>
                </div>
            </div>
        </form>
    </main>

    <script>
        // Load cart data
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function renderCheckoutItems() {
            const checkoutItemsContainer = document.getElementById('checkout-items');
            checkoutItemsContainer.innerHTML = '';

            cart.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.className = 'flex items-center gap-4 p-3 bg-surface-container-low rounded-lg';
                itemElement.innerHTML = `
                    <img class="w-12 h-12 object-cover rounded" src="${item.image}" alt="${item.name}">
                    <div class="flex-grow">
                        <h4 class="font-bold text-sm text-on-surface">${item.name}</h4>
                        <p class="text-xs text-outline">Qty: ${item.quantity}</p>
                    </div>
                    <span class="font-bold text-primary">$${(item.price * item.quantity).toFixed(2)}</span>
                `;
                checkoutItemsContainer.appendChild(itemElement);
            });

            updateCheckoutSummary();
        }

        function updateCheckoutSummary() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const shipping = subtotal > 0 ? 6.50 : 0;
            const tax = subtotal * 0.15;
            const total = subtotal + shipping + tax;

            document.getElementById('checkout-subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('checkout-shipping').textContent = `$${shipping.toFixed(2)}`;
            document.getElementById('checkout-tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('checkout-total').textContent = `$${total.toFixed(2)}`;
        }

        function handleCheckout(event) {
            event.preventDefault();

            // Simulate order processing
            alert('Order placed successfully! (This is a demo - no real payment processed)');

            // Clear cart
            localStorage.removeItem('cart');
            cart = [];

            // Redirect to home
            window.location.href = '<?php echo e(route("home")); ?>';
        }

        // Payment method toggle
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const creditCardFields = document.getElementById('credit-card-fields');
                if (this.value === 'credit_card') {
                    creditCardFields.style.display = 'block';
                } else {
                    creditCardFields.style.display = 'none';
                }
            });
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            if (cart.length === 0) {
                alert('Your cart is empty!');
                window.location.href = '<?php echo e(route("cart")); ?>';
                return;
            }
            renderCheckoutItems();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/checkout.blade.php ENDPATH**/ ?>