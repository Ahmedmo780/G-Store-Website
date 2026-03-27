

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

    <main class="pt-32 pb-24 px-6 md:px-12 max-w-screen-2xl mx-auto animate-fade-in" data-aos="fade-up">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            <!-- Left: Product Image Section -->
            <div class="lg:col-span-7 space-y-8 animate-slide-in-left">
                <div class="relative group bg-surface-container-low rounded-xl overflow-hidden kinetic-shadow aspect-[4/3] flex items-center justify-center p-8">
                    <img id="main-image" alt="Product" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-700"/>
                    <div class="absolute top-6 right-6 flex flex-col gap-3">
                        <span id="availability-badge" class="bg-tertiary-container text-on-tertiary-container px-3 py-1 text-[10px] font-bold uppercase tracking-widest rounded-sm"></span>
                        <span id="category-badge" class="bg-secondary-container text-on-secondary-container px-3 py-1 text-[10px] font-bold uppercase tracking-widest rounded-sm"></span>
                    </div>
                </div>
                <!-- Image Gallery -->
                <div id="image-gallery" class="grid grid-cols-4 gap-4">
                    <!-- Images will be populated by JS -->
                </div>
            </div>

            <!-- Right: Product Information -->
            <div class="lg:col-span-5 flex flex-col gap-8 animate-bounce-in">
                <header>
                    <div class="mb-4 flex items-center gap-2">
                        <span id="category" class="text-secondary font-label text-xs font-bold uppercase tracking-widest"></span>
                        <div class="h-px flex-grow bg-outline-variant/20"></div>
                    </div>
                    <h1 id="product-name" class="text-5xl font-black font-headline tracking-tighter text-on-surface leading-[1.1]"></h1>
                </header>

                <div class="flex items-end gap-4">
                    <span id="price" class="text-4xl font-bold text-secondary font-headline"></span>
                    <span id="original-price" class="text-outline line-through mb-1 hidden"></span>
                </div>

                <div class="p-6 bg-surface-container rounded-xl border-l-4 border-primary-container">
                    <p id="description" class="text-on-surface-variant font-body leading-relaxed"></p>
                </div>

                <!-- Features List -->
                <div id="features" class="grid grid-cols-3 gap-4">
                    <!-- Features will be populated by JS -->
                </div>

                <!-- Add to Cart Section -->
                <div class="flex gap-4 mt-8">
                    <button id="add-to-cart" class="flex-1 primary-gradient text-on-primary py-4 px-8 rounded-lg font-bold text-lg hover:shadow-[0_0_15px_rgba(188,0,255,0.4)] transition-all active:scale-95 flex items-center justify-center gap-3">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Add to Cart
                    </button>
                    <button class="p-4 bg-surface-container rounded-lg text-outline hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                </div>

                <!-- Quick Add Section -->
                <section id="quick-add-section" class="mt-8 bg-surface-container-low p-4 rounded-xl border border-outline-variant/20">
                    <h3 class="text-on-surface font-bold text-xl mb-4">Quick Add</h3>
                    <div id="quick-add" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3"></div>
                </section>

                <!-- Back to Products -->
                <a href="<?php echo e(route('pc')); ?>" class="inline-flex items-center gap-2 text-outline hover:text-primary transition-colors mt-4">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Back to PC
                </a>
            </div>
        </div>
    </main>

    <script>
        // Product data (same as products page)
      const products = [
    // --- PC COMPONENTS (UNCHANGED) ---
    { id: 1, name: 'Mechanical Keyboard Pro', category: 'Keyboards', price: 149.99, image: 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400&h=300&fit=crop', description: 'RGB backlit mechanical keyboard with hot-swappable switches.', availability: 'In Stock', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuAMyiM9JPrcESLeKKB6sripnY3wXNFu-WUIFxxaExBr6OucDP6asr9Qt5EPXPwNB47XuAPsDBkn8KakGXQSH4wi3yJDfcLSv0g0W0A3_uEfIw1a1Ns-1K6imfRQgDfVD_c3T5la9AjgQNgBJ2iTE4e8h8DRpuyx0n2BFcazo5wlmzmSdS169gP-26lBK4W7J060B4BVngnLsnprQ0JVo74T_wWuZMWsQQTKtsaKD20OJXaNG-IlPfSW-mJWluYXmXhhrlf4DDoTt4Y', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQZqZmi1Qdq84ccfGmsF80lCU81qNv_EBZfXw&s', 'https://i.redd.it/hfrmdmx9ypz31.jpg'] },
    { id: 2, name: 'Wireless Gaming Mouse', category: 'Mice', price: 79.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD7w_NndtdPB3DYH4JsmQ92jxPwAQ3FfshnMFYBb8_HSFhju4uPhTj3T70sUKpdtBcdk2bnMvCAwMm-IdVykrl6yBjFtYnwxDWI3Q0_z8vmUhAlvkhl2ZIyy6kiLGXWHiUTKnhgibunUEk2QRCfyQRWjpbnMwSi0Se2FBlaiKUWpqqGI11xJetEdHPX2lfJZS6Ir0Va-b9qQqnEM_mR3HAFrB0byHDkxvPu0ejZiBBN3jzzVecHEMZ_W27dBXMe89ZA7aCge5Tu9rg', description: 'Ultra-lightweight wireless mouse with 1000Hz polling rate.', availability: 'In Stock', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuD7w_NndtdPB3DYH4JsmQ92jxPwAQ3FfshnMFYBb8_HSFhju4uPhTj3T70sUKpdtBcdk2bnMvCAwMm-IdVykrl6yBjFtYnwxDWI3Q0_z8vmUhAlvkhl2ZIyy6kiLGXWHiUTKnhgibunUEk2QRCfyQRWjpbnMwSi0Se2FBlaiKUWpqqGI11xJetEdHPX2lfJZS6Ir0Va-b9qQqnEM_mR3HAFrB0byHDkxvPu0ejZiBBN3jzzVecHEMZ_W27dBXMe89ZA7aCge5Tu9rg', 'https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=800'] },
    { id: 3, name: 'RGB Gaming Headset', category: 'Headsets', price: 99.99, image: 'https://images.unsplash.com/photo-1599669454699-248893623440?w=400&h=300&fit=crop', description: 'Surround sound gaming headset with noise-canceling mic.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1599669454699-248893623440?w=800', 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=800'] },
    { id: 4, name: 'Ergonomic Gaming Chair', category: 'Chairs', price: 299.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAmWvw-1KjMjBGI4Fq4HrcoBvvnnqb6mHUaC9EEALoRI2gPYaVVfIL7jw7_B-yjofcPaHkosP03C08Aitvxo1D4_IVGGn4w_G7ZUOs1fshGDc6CIe4to4d5vmjozME-QWB3IArh45-B9sTDg4UBmRjPYAsg8A_LEJkMJMM8thaxEOP3mdfDUUrbiqYUkRXzn6Z96Se4S11JcC8-P3sPCXWwCK6VGfsILWn7tWpev30C46zWgVYoIc6pLX6RGvXY64_kTTn4hJ98xMM', description: 'Adjustable gaming chair with lumbar support.', availability: 'Pre-order', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuAmWvw-1KjMjBGI4Fq4HrcoBvvnnqb6mHUaC9EEALoRI2gPYaVVfIL7jw7_B-yjofcPaHkosP03C08Aitvxo1D4_IVGGn4w_G7ZUOs1fshGDc6CIe4to4d5vmjozME-QWB3IArh45-B9sTDg4UBmRjPYAsg8A_LEJkMJMM8thaxEOP3mdfDUUrbiqYUkRXzn6Z96Se4S11JcC8-P3sPCXWwCK6VGfsILWn7tWpev30C46zWgVYoIc6pLX6RGvXY64_kTTn4hJ98xMM', 'https://www.greensoul.online/cdn/shop/files/r1_650x.jpg?v=1756712404'] },
    { id: 5, name: 'Compact Mechanical Keyboard', category: 'Keyboards', price: 119.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAictfoofsw_lumRG3hZTwl4KkcNMbIyU-ZmTmxix517ySjxpZJxC5llBMSvtYsTn7zocfz0GGhK-VNdpny0NAnslKqkEwVOzs3su1qr2_Y458xpXXY7zVLY85mbD0FYobOUTRNmg9MEWBhapQurI0aq94SXzzXem1sKh7wGP7G943ZPLtUviVCwibeaPjxEWyJstUzFZtufmiMgBd_ihMmV_cMVf6lmNjMLpEf2KhzOqTd8oe7QdDhh4vxk2RqpCK_cbuFyuXz_e0', description: '60% layout mechanical keyboard for minimalists.', availability: 'In Stock', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuAictfoofsw_lumRG3hZTwl4KkcNMbIyU-ZmTmxix517ySjxpZJxC5llBMSvtYsTn7zocfz0GGhK-VNdpny0NAnslKqkEwVOzs3su1qr2_Y458xpXXY7zVLY85mbD0FYobOUTRNmg9MEWBhapQurI0aq94SXzzXem1sKh7wGP7G943ZPLtUviVCwibeaPjxEWyJstUzFZtufmiMgBd_ihMmV_cMVf6lmNjMLpEf2KhzOqTd8oe7QdDhh4vxk2RqpCK_cbuFyuXz_e0', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEpxVRJYAfYd5BXVroR4vxWyOdLHFZ7Hq0Cvsfhai6NPwgzbOPGzZhxf9pYHaFWEkJ1Yco3HRE4ElCIstzIhhgishIUr2-GILniBHM5aPb09kXDbwMvmGWuk4uONypbOmPoM24ND-wa7Bg5s_P1MlvvOpgxZNGNGgYtnAgh3gNC4W7Ct_UOo3PNIsFkm8OU3c_fcXdvxjDXGXxSGKNTjjDhBGPkeqD9pw3wTebZ6x-uIqI9dxM7UkooO0JBQLfsk16VxtAch4hRdk'] },
    { id: 6, name: 'Precision Gaming Mouse', category: 'Mice', price: 59.99, image: 'https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=400&h=300&fit=crop', description: 'Wired gaming mouse with customizable DPI.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=800', 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800'] },
    { id: 7, name: 'Wireless Headset Pro', category: 'Headsets', price: 129.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwgb0LTqRfHrPLg0csWs2_xQcy5hUt-lx3bvv95Mp6yzIn0iOiyNrltpbRswlQR2GhmjCiSkobecV8hluxbQAFGYJbqR6jPBIUFqqkSFOsq9B-OqU2lbtDKedMrGNoZZjoi9rUnUAGg5q-wwG8ZZMpfSPUGyQP4XQNDmBMfD-L0tVnlNNOPiIJ1ipf6sOl2EtZ2qEYn8m5vp8folMtnSBQMF45ONUVqvDst7BWe90KQ0f75qVX4mESVBA8ENF_ezlqIUgRd3PFXeQ', description: 'Wireless gaming headset with 7.1 surround sound.', availability: 'In Stock', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuAwgb0LTqRfHrPLg0csWs2_xQcy5hUt-lx3bvv95Mp6yzIn0iOiyNrltpbRswlQR2GhmjCiSkobecV8hluxbQAFGYJbqR6jPBIUFqqkSFOsq9B-OqU2lbtDKedMrGNoZZjoi9rUnUAGg5q-wwG8ZZMpfSPUGyQP4XQNDmBMfD-L0tVnlNNOPiIJ1ipf6sOl2EtZ2qEYn8m5vp8folMtnSBQMF45ONUVqvDst7BWe90KQ0f75qVX4mESVBA8ENF_ezlqIUgRd3PFXeQ', 'https://images.unsplash.com/photo-1599669454699-248893623440?w=800'] },
    { id: 8, name: 'Luxury Gaming Chair', category: 'Chairs', price: 399.99, image: 'https://autofull.uk/cdn/shop/files/1_740fef19-b0ef-4337-a53c-d50752bd411b.jpg?v=1748341833&width=1500', description: 'Premium leather gaming chair with recline function.', availability: 'Pre-order', images: ['https://autofull.uk/cdn/shop/files/1_740fef19-b0ef-4337-a53c-d50752bd411b.jpg?v=1748341833&width=1500', 'https://media.very.co.uk/i/very/VLT9Q_SQ1_0000000088_NO_COLOR_RSr?$pdp_300x400_x2$&fmt=jpg'] },

    // --- MOBILE GAMING (UPDATED) ---
    { 
        id: 21, 
        name: 'Mobile Pro Controller', 
        category: 'Controllers', 
        price: 69.99, 
        image: 'https://images.unsplash.com/photo-1592840496694-26d035b52b48?w=400&h=300&fit=crop', 
        description: 'Bluetooth mobile controller with haptic feedback.', 
        availability: 'In Stock', 
        images: [
            'https://m.media-amazon.com/images/I/81Q9RhoN6DL.jpg', 
            'https://hips.hearstapps.com/hmg-prod/images/pop-xbox-cloud-controllers-1636127175.jpg?crop=0.502xw:1.00xh;0.250xw,0&resize=640:*'
        ] 
    },
    { 
        id: 22, 
        name: 'Phone Game Grip', 
        category: 'Accessories', 
        price: 29.99, 
        image: 'https://m.media-amazon.com/images/I/61wgDXgzpzL.jpg', 
        description: 'Comfort grip for extended mobile sessions.', 
        availability: 'In Stock', 
        images: [
            'https://m.media-amazon.com/images/I/61wgDXgzpzL.jpg',
            'https://images-na.ssl-images-amazon.com/images/I/41yLcQ84INL._SL500_._AC_SL500_.jpg'
        ] 
    },
    { 
        id: 23, 
        name: 'Fast Mobile Charger', 
        category: 'Chargers', 
        price: 39.99, 
        image: 'https://zebronics.com/cdn/shop/files/Zeb-MA100B-white-pic-1.jpg?v=1729231978&width=2000', 
        description: 'Quick charge power adapter for mobile gaming.', 
        availability: 'In Stock', 
        images: [
            'https://zebronics.com/cdn/shop/files/Zeb-MA100B-white-pic-1.jpg?v=1729231978&width=2000',
            'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800'
        ] 
    },
    { 
        id: 24, 
        name: 'Mobile Headset FX', 
        category: 'Headsets', 
        price: 59.99, 
        image: 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=400&h=300&fit=crop', 
        description: 'Lightweight headset with in-line mic for mobile play.', 
        availability: 'Pre-order', 
        images: [
            'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=800',
            'https://images.unsplash.com/photo-1572536147248-ac59a8abfa4b?w=800'
        ] 
    },
    { 
        id: 25, 
        name: 'Clip-on Phone Stand', 
        category: 'Stands', 
        price: 19.99, 
        image: 'https://images.unsplash.com/photo-1586953208448-b95a7920a679?w=400&h=300&fit=crop', 
        description: 'Ergonomic phone stand for mobile games.', 
        availability: 'In Stock', 
        images: [
            'https://www.progressivedesk.com/cdn/shop/products/DA-19_1.jpg?v=1670970917&width=1946',
            'https://images.unsplash.com/photo-1597740985671-2a8a3b80502e?w=800'
        ] 
    },

    // --- CONSOLE GAMING (UPDATED) ---
    { 
        id: 31, 
        name: 'Xbox Wireless Controller', 
        category: 'Xbox Controller', 
        price: 64.99, 
        image: 'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?w=400&h=300&fit=crop', 
        description: 'Official Xbox wireless controller with textured grip.', 
        availability: 'In Stock', 
        images: [
            'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?w=800',
            'https://images.unsplash.com/photo-1605901309584-818e25960b8f?w=800',
            'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=800'
        ] 
    },
    { 
        id: 32, 
        name: 'PS5 DualSense', 
        category: 'PS Controller', 
        price: 69.99, 
        image: 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800', 
        description: 'DualSense controller with adaptive triggers.', 
        availability: 'In Stock', 
        images: [
            'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800',
            'https://images.unsplash.com/photo-1607853202273-797f1c22a38e?w=800',
            'https://images.unsplash.com/photo-1622297845775-5ff3fef71d13?w=800'
        ] 
    },
    { 
        id: 33, 
        name: 'Console Gaming Headset', 
        category: 'Headsets', 
        price: 89.99, 
        image: 'https://images.unsplash.com/photo-1612222869049-d8ec83637a3c?w=400&h=300&fit=crop', 
        description: 'Surround headset compatible with PS/Xbox.', 
        availability: 'In Stock', 
        images: [
            'https://exotique.com.mt/wp-content/uploads/2020/08/Razer-Kraken-Multi-Platform-Wired-Gaming-Headset-Black-v2.jpg',
            'https://images.unsplash.com/photo-1585298723682-7115561c51b7?w=800'
        ] 
    },
    { 
        id: 34, 
        name: 'Charging Station Dock', 
        category: 'Charging Station', 
        price: 49.99, 
        image: 'https://images.unsplash.com/photo-1628191140046-13a853683f2a?w=400&h=300&fit=crop', 
        description: 'Dual controller charging stand for console.', 
        availability: 'Pre-order', 
        images: [
            'https://subsonic.com/img/p/3/2/7/9/3279.jpg',
            'https://subsonic.com/img/p/1/9/1/3/1913.jpg'
        ] 
    }
];

        // Get product ID from URL path (e.g., /product/1)
        const pathSegments = window.location.pathname.split('/');
        const productId = parseInt(pathSegments[pathSegments.length - 1]);

        document.addEventListener('DOMContentLoaded', function() {
            const product = products.find(p => p.id === productId);
            if (product) {
                renderProductDetails(product);
            } else {
                window.location.href = '<?php echo e(route("pc")); ?>';
            }
        });

        function renderProductDetails(product) {
            // Main image
            document.getElementById('main-image').src = product.images[0];
            document.getElementById('main-image').alt = product.name;

            // Badges
            document.getElementById('availability-badge').textContent = product.availability;
            document.getElementById('category-badge').textContent = getCategoryBadge(product.category);

            // Product info
            document.getElementById('category').textContent = product.category;
            document.getElementById('product-name').textContent = product.name;
            document.getElementById('price').textContent = `$${product.price.toFixed(2)}`;
            document.getElementById('description').textContent = product.description;

            // Image gallery
            const gallery = document.getElementById('image-gallery');
            gallery.innerHTML = '';
            product.images.forEach((image, index) => {
                const imgDiv = document.createElement('div');
                imgDiv.className = `h-24 bg-surface-container-high rounded-lg overflow-hidden border cursor-pointer ${index === 0 ? 'border-primary/20' : 'border-outline-variant/10'}`;
                imgDiv.innerHTML = `<img class="w-full h-full object-cover ${index === 0 ? 'opacity-100' : 'opacity-60'} hover:opacity-100 transition-opacity" src="${image}" onclick="changeMainImage('${image}', this)"/>`;
                gallery.appendChild(imgDiv);
            });

            // Features
            const features = document.getElementById('features');
            features.innerHTML = '';
            getFeatures(product.category).forEach(feature => {
                const featureDiv = document.createElement('div');
                featureDiv.className = 'bg-surface-container-high p-4 rounded-lg flex flex-col items-center justify-center text-center gap-2 border border-outline-variant/10';
                featureDiv.innerHTML = `
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">${feature.icon}</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-on-surface">${feature.text}</span>
                `;
                features.appendChild(featureDiv);
            });

            // Add to cart
            document.getElementById('add-to-cart').onclick = () => addToCart(product.id, product.name, product.price, product.image);

            // Quick add suggestions
            renderQuickAdd(product);
        }

        function getProductSection(product) {
            if (product.id > 30) return 'Console';
            if (product.id > 20) return 'Mobile';
            return 'PC';
        }

        function renderQuickAdd(product) {
            const section = getProductSection(product);
            const suggestions = getQuickAddSuggestions(section, product.id);
            const quickAddCont = document.getElementById('quick-add');
            quickAddCont.innerHTML = '';

            suggestions.forEach(suggestion => {
                const card = document.createElement('div');
                card.className = 'bg-surface-container-high p-3 rounded-lg border border-outline-variant/20 flex flex-col gap-2';
                card.innerHTML = `
                    <img src="${suggestion.image}" class="h-20 w-full object-cover rounded" alt="${suggestion.name}" />
                    <h4 class="text-on-surface font-bold text-sm">${suggestion.name}</h4>
                    <p class="text-on-surface-variant text-xs">$${suggestion.price.toFixed(2)}</p>
                    <button class="py-1 px-2 bg-primary text-on-primary rounded text-xs" onclick="addToCart(${suggestion.id}, '${suggestion.name}', ${suggestion.price}, '${suggestion.image}')">Quick Add</button>
                `;
                quickAddCont.appendChild(card);
            });
        }

        function getQuickAddSuggestions(section, currentId) {
            let pool = [];
            if (section === 'PC') {
                pool = [
                    { id: 2, name: 'Wireless Gaming Mouse', price: 79.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD7w_NndtdPB3DYH4JsmQ92jxPwAQ3FfshnMFYBb8_HSFhju4uPhTj3T70sUKpdtBcdk2bnMvCAwMm-IdVykrl6yBjFtYnwxDWI3Q0_z8vmUhAlvkhl2ZIyy6kiLGXWHiUTKnhgibunUEk2QRCfyQRWjpbnMwSi0Se2FBlaiKUWpqqGI11xJetEdHPX2lfJZS6Ir0Va-b9qQqnEM_mR3HAFrB0byHDkxvPu0ejZiBBN3jzzVecHEMZ_W27dBXMe89ZA7aCge5Tu9rg' },
                    { id: 3, name: 'RGB Gaming Headset', price: 99.99, image: 'https://images.unsplash.com/photo-1599669454699-248893623440?w=400&h=300&fit=crop' },
                    { id: 4, name: 'Ergonomic Gaming Chair', price: 299.99, image: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=300&fit=crop' }
                ];
            } else if (section === 'Mobile') {
                pool = [
                    { id: 22, name: 'Phone Game Grip', price: 29.99, image: 'https://m.media-amazon.com/images/I/61wgDXgzpzL.jpg' },
                    { id: 23, name: 'Fast Mobile Charger', price: 39.99, image: 'https://zebronics.com/cdn/shop/files/Zeb-MA100B-white-pic-1.jpg?v=1729231978&width=2000' },
                    { id: 24, name: 'Mobile Headset FX', price: 59.99, image: 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=800' }
                ];
            } else if (section === 'Console') {
                pool = [
                    { id: 31, name: 'Xbox Wireless Controller', price: 64.99, image: 'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?w=800' },
                    { id: 32, name: 'PS5 DualSense', price: 69.99, image: 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800' },
                    { id: 33, name: 'Console Gaming Headset', price: 89.99, image: 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=300&fit=crop' }
                ];
            }
            return pool.filter(item => item.id !== currentId).slice(0, 3);
        }

        function changeMainImage(imageSrc, element) {
            document.getElementById('main-image').src = imageSrc;
            // Update gallery selection
            document.querySelectorAll('#image-gallery div').forEach(div => {
                div.classList.remove('border-primary/20');
                div.classList.add('border-outline-variant/10');
                div.querySelector('img').classList.remove('opacity-100');
                div.querySelector('img').classList.add('opacity-60');
            });
            element.parentElement.classList.remove('border-outline-variant/10');
            element.parentElement.classList.add('border-primary/20');
            element.classList.remove('opacity-60');
            element.classList.add('opacity-100');
        }

        function getCategoryBadge(category) {
            switch(category) {
                case 'Keyboards': return 'Hot Swap';
                case 'Mice': return 'Ultralight';
                case 'Headsets': return 'Surround';
                case 'Chairs': return 'Premium';
                case 'Controllers': return 'Game Ready';
                case 'Accessories': return 'Essential';
                case 'Chargers': return 'Fast Charge';
                case 'Stands': return 'Hold';
                case 'Xbox Controller': return 'Xbox';
                case 'PS Controller': return 'PlayStation';
                case 'Charging Station': return 'Dock';
                default: return '';
            }
        }

        function getFeatures(category) {
            switch(category) {
                case 'Keyboards':
                    return [
                        { icon: 'wifi', text: 'Wireless' },
                        { icon: 'layers', text: 'Gasket Mount' },
                        { icon: 'palette', text: 'RGB Active' }
                    ];
                case 'Mice':
                    return [
                        { icon: 'sensors', text: 'High DPI' },
                        { icon: 'battery_full', text: 'Long Battery' },
                        { icon: 'speed', text: 'Fast Polling' }
                    ];
                case 'Headsets':
                    return [
                        { icon: 'volume_up', text: '7.1 Surround' },
                        { icon: 'mic', text: 'Noise Cancel' },
                        { icon: 'headphones', text: 'Comfort Fit' }
                    ];
                case 'Chairs':
                    return [
                        { icon: 'chair', text: 'Ergonomic' },
                        { icon: 'support', text: 'Adjustable' },
                        { icon: 'local_shipping', text: 'Premium' }
                    ];
                case 'Controllers':
                case 'Xbox Controller':
                case 'PS Controller':
                    return [
                        { icon: 'gamepad', text: 'Tactile Feedback' },
                        { icon: 'speed', text: 'Low Latency' },
                        { icon: 'battery_charging_full', text: 'Long Battery' }
                    ];
                case 'Accessories':
                    return [
                        { icon: 'layers', text: 'Versatile' },
                        { icon: 'router', text: 'Bluetooth' },
                        { icon: 'build', text: 'Durable' }
                    ];
                case 'Chargers':
                case 'Charging Station':
                    return [
                        { icon: 'flash_on', text: 'Fast Charge' },
                        { icon: 'power', text: 'Safe' },
                        { icon: 'battery_charging_full', text: 'Reliable' }
                    ];
                case 'Stands':
                    return [
                        { icon: 'support', text: 'Steady' },
                        { icon: 'zoom_in', text: 'Adjustable' },
                        { icon: 'construction', text: 'Sturdy' }
                    ];
                default:
                    return [];
            }
        }

        function addToCart(id, name, price, image) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let existing = cart.find(item => item.id === id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id, name, price, image, quantity: 1 });
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            alert('Added to cart!');
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/product-details.blade.php ENDPATH**/ ?>