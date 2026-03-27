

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
    <?php $section = $section ?? 'PC'; ?>

    <!-- Hero Carousel -->
    <section class="relative overflow-hidden bg-surface animate-slide-in-left" data-aos="fade-up">
        <div id="hero-carousel" class="relative h-96">
            <!-- Carousel items will be populated by JS -->
        </div>
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <button id="prev-slide" class="bg-surface-container/80 text-on-surface p-2 rounded-full hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button id="next-slide" class="bg-surface-container/80 text-on-surface p-2 rounded-full hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
    </section>

    <main class="pt-12 pb-12 px-8 min-h-screen flex flex-col lg:flex-row gap-8 animate-fade-in" data-aos="fade-up">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-72 shrink-0">
            <div class="bg-surface-container-low p-6 rounded-xl sticky top-24">
                <h3 class="font-headline text-lg font-bold mb-6 text-on-surface border-l-4 border-primary px-3">Filters</h3>
                <!-- Search -->
                <div class="mb-8">
                    <span class="font-label text-xs uppercase tracking-widest text-outline block mb-4">Search</span>
                    <input id="search-input" class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded px-4 py-2 text-sm focus:ring-2 focus:ring-primary" placeholder="Search products..." type="text"/>
                </div>
                <!-- Category Filter -->
                <div class="mb-8">
                    <span class="font-label text-xs uppercase tracking-widest text-outline block mb-4">Category</span>
                    <div id="category-filters" class="flex flex-col gap-3"></div>
                </div>
                <!-- Price Range Filter -->
                <div class="mb-8">
                    <span class="font-label text-xs uppercase tracking-widest text-outline block mb-4">Price Range (USD)</span>
                    <div class="px-2">
                        <input id="price-range" class="w-full h-1 bg-surface-container-highest accent-primary-container rounded-lg appearance-none cursor-pointer" max="1000" min="0" step="50" type="range" value="1000"/>
                        <div class="flex justify-between mt-2 text-[10px] text-outline-variant font-mono">
                            <span>$0</span>
                            <span>$1000</span>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <input id="min-price" class="w-1/2 bg-surface-container-lowest border border-outline-variant/30 rounded px-2 py-1 text-xs" placeholder="Min" type="number" value="0"/>
                            <input id="max-price" class="w-1/2 bg-surface-container-lowest border border-outline-variant/30 rounded px-2 py-1 text-xs" placeholder="Max" type="number" value="1000"/>
                        </div>
                    </div>
                </div>
                <!-- Availability -->
                <div>
                    <span class="font-label text-xs uppercase tracking-widest text-outline block mb-4">Availability</span>
                    <div class="flex flex-col gap-3">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input id="availability-in-stock" checked="" class="bg-surface-container-lowest border-outline-variant text-secondary focus:ring-secondary h-4 w-4" name="availability" type="radio"/>
                            <span class="text-sm text-on-surface-variant group-hover:text-secondary transition-colors">In Stock</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input id="availability-pre-order" class="bg-surface-container-lowest border-outline-variant text-secondary focus:ring-secondary h-4 w-4" name="availability" type="radio"/>
                            <span class="text-sm text-on-surface-variant group-hover:text-secondary transition-colors">Pre-order</span>
                        </label>
                    </div>
                </div>
                <button id="reset-filters" class="w-full mt-8 py-2 border border-primary/30 text-primary text-xs font-bold uppercase tracking-widest rounded hover:bg-primary/10 transition-colors">
                    Reset Filters
                </button>
            </div>
        </aside>
        <!-- Product Grid Section -->
        <section class="flex-grow">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
                <div>
                    <h1 class="font-headline text-4xl font-black text-on-surface mb-2"><?php echo e($section); ?> Performance Gear</h1>
                    <p class="text-outline font-label text-sm uppercase tracking-widest">Selected for precision &amp; durability • USD pricing</p>
                </div>
                <div class="flex gap-2">
                    <button id="view-grid" class="p-2 bg-surface-container rounded-lg text-outline hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">grid_view</span>
                    </button>
                    <button id="view-list" class="p-2 bg-surface-container rounded-lg text-outline hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">list</span>
                    </button>
                </div>
            </div>
            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6 animate-fade-in">
                <!-- Products will be populated by JS -->
            </div>
        </section>
    </main>

    <script>
        const currentSection = "<?php echo e($section); ?>";

        const sectionProducts = {
            PC: [
                { id: 1, name: 'Mechanical Keyboard Pro', category: 'Keyboards', price: 149.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAMyiM9JPrcESLeKKB6sripnY3wXNFu-WUIFxxaExBr6OucDP6asr9Qt5EPXPwNB47XuAPsDBkn8KakGXQSH4wi3yJDfcLSv0g0W0A3_uEfIw1a1Ns-1K6imfRQgDfVD_c3T5la9AjgQNgBJ2iTE4e8h8DRpuyx0n2BFcazo5wlmzmSdS169gP-26lBK4W7J060B4BVngnLsnprQ0JVo74T_wWuZMWsQQTKtsaKD20OJXaNG-IlPfSW-mJWluYXmXhhrlf4DDoTt4Y', description: 'RGB backlit mechanical keyboard with hot-swappable switches.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=800', 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=800', 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=800'] },
                { id: 2, name: 'Wireless Gaming Mouse', category: 'Mice', price: 79.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD7w_NndtdPB3DYH4JsmQ92jxPwAQ3FfshnMFYBb8_HSFhju4uPhTj3T70sUKpdtBcdk2bnMvCAwMm-IdVykrl6yBjFtYnwxDWI3Q0_z8vmUhAlvkhl2ZIyy6kiLGXWHiUTKnhgibunUEk2QRCfyQRWjpbnMwSi0Se2FBlaiKUWpqqGI11xJetEdHPX2lfJZS6Ir0Va-b9qQqnEM_mR3HAFrB0byHDkxvPu0ejZiBBN3jzzVecHEMZ_W27dBXMe89ZA7aCge5Tu9rg', description: 'Ultra-lightweight wireless mouse with 1000Hz polling rate.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1527814050087-3793815479db?w=800', 'https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=800'] },
                { id: 3, name: 'RGB Gaming Headset', category: 'Headsets', price: 99.99, image: 'https://images.unsplash.com/photo-1599669454699-248893623440?w=400&h=300&fit=crop', description: 'Surround sound gaming headset with noise-canceling mic.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1599669454699-248893623440?w=800', 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=800'] },
                { id: 4, name: 'Ergonomic Gaming Chair', category: 'Chairs', price: 299.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAmWvw-1KjMjBGI4Fq4HrcoBvvnnqb6mHUaC9EEALoRI2gPYaVVfIL7jw7_B-yjofcPaHkosP03C08Aitvxo1D4_IVGGn4w_G7ZUOs1fshGDc6CIe4to4d5vmjozME-QWB3IArh45-B9sTDg4UBmRjPYAsg8A_LEJkMJMM8thaxEOP3mdfDUUrbiqYUkRXzn6Z96Se4S11JcC8-P3sPCXWwCK6VGfsILWn7tWpev30C46zWgVYoIc6pLX6RGvXY64_kTTn4hJ98xMM', description: 'Adjustable gaming chair with lumbar support.', availability: 'Pre-order', images: ['https://lh3.googleusercontent.com/aida-public/AB6AXuAmWvw-1KjMjBGI4Fq4HrcoBvvnnqb6mHUaC9EEALoRI2gPYaVVfIL7jw7_B-yjofcPaHkosP03C08Aitvxo1D4_IVGGn4w_G7ZUOs1fshGDc6CIe4to4d5vmjozME-QWB3IArh45-B9sTDg4UBmRjPYAsg8A_LEJkMJMM8thaxEOP3mdfDUUrbiqYUkRXzn6Z96Se4S11JcC8-P3sPCXWwCK6VGfsILWn7tWpev30C46zWgVYoIc6pLX6RGvXY64_kTTn4hJ98xMM', 'https://images.unsplash.com/photo-1541558869434-2840d308329a?w=800'] },
                { id: 5, name: 'Compact Mechanical Keyboard', category: 'Keyboards', price: 119.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAictfoofsw_lumRG3hZTwl4KkcNMbIyU-ZmTmxix517ySjxpZJxC5llBMSvtYsTn7zocfz0GGhK-VNdpny0NAnslKqkEwVOzs3su1qr2_Y458xpXXY7zVLY85mbD0FYobOUTRNmg9MEWBhapQurI0aq94SXzzXem1sKh7wGP7G943ZPLtUviVCwibeaPjxEWyJstUzFZtufmiMgBd_ihMmV_cMVf6lmNjMLpEf2KhzOqTd8oe7QdDhh4vxk2RqpCK_cbuFyuXz_e0', description: '60% layout mechanical keyboard for minimalists.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=800', 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=800'] },
                { id: 6, name: 'Precision Gaming Mouse', category: 'Mice', price: 59.99, image: 'https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=400&h=300&fit=crop', description: 'Wired gaming mouse with customizable DPI.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1605773527852-c546a8584ea3?w=800', 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800'] },
                { id: 7, name: 'Wireless Headset Pro', category: 'Headsets', price: 129.99, image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwgb0LTqRfHrPLg0csWs2_xQcy5hUt-lx3bvv95Mp6yzIn0iOiyNrltpbRswlQR2GhmjCiSkobecV8hluxbQAFGYJbqR6jPBIUFqqkSFOsq9B-OqU2lbtDKedMrGNoZZjoi9rUnUAGg5q-wwG8ZZMpfSPUGyQP4XQNDmBMfD-L0tVnlNNOPiIJ1ipf6sOl2EtZ2qEYn8m5vp8folMtnSBQMF45ONUVqvDst7BWe90KQ0f75qVX4mESVBA8ENF_ezlqIUgRd3PFXeQ', description: 'Wireless gaming headset with 7.1 surround sound.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1484704849700-f032a568e944?w=800', 'https://images.unsplash.com/photo-1599669454699-248893623440?w=800'] },
                { id: 8, name: 'Luxury Gaming Chair', category: 'Chairs', price: 399.99, image: 'https://autofull.uk/cdn/shop/files/1_740fef19-b0ef-4337-a53c-d50752bd411b.jpg?v=1748341833&width=1500', description: 'Premium leather gaming chair with recline function.', availability: 'Pre-order', images: ['https://images.unsplash.com/photo-1541558869434-2840d308329a?w=800', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800'] }
            ],
            Mobile: [
                { id: 21, name: 'Mobile Pro Controller', category: 'Controllers', price: 69.99, image: 'https://m.media-amazon.com/images/I/81Q9RhoN6DL.jpg', description: 'Bluetooth mobile controller with haptic feedback.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1583714511800-28a46f79beef?w=800', 'https://images.unsplash.com/photo-1602831662195-aa7d73eab004?w=800'] },
                { id: 22, name: 'Phone Game Grip', category: 'Accessories', price: 29.99, image: 'https://m.media-amazon.com/images/I/61wgDXgzpzL.jpg', description: 'Comfort grip for extended mobile sessions.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1607603512940-1dfb4b94ac8e?w=800'] },
                { id: 23, name: 'Fast Mobile Charger', category: 'Chargers', price: 39.99, image: 'https://zebronics.com/cdn/shop/files/Zeb-MA100B-white-pic-1.jpg?v=1729231978&width=2000', description: 'Quick charge power adapter for mobile gaming.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1555617984-d066fbfe8f5f?w=800'] },
                { id: 24, name: 'Mobile Headset FX', category: 'Headsets', price: 59.99, image: 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=800', description: 'Lightweight headset with in-line mic for mobile play.', availability: 'Pre-order', images: ['https://images.unsplash.com/photo-1583082751204-0a32fd6c8db2?w=800'] },
                { id: 25, name: 'Clip-on Phone Stand', category: 'Stands', price: 19.99, image: 'https://www.progressivedesk.com/cdn/shop/products/DA-19_1.jpg?v=1670970917&width=1946', description: 'Ergonomic phone stand for mobile games.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1503602642458-232111445657?w=800'] }
            ],
            Console: [
                { id: 31, name: 'Xbox Wireless Controller', category: 'Xbox Controller', price: 64.99, image: 'https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?w=800', description: 'Official Xbox wireless controller with textured grip.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1606813907895-9b19d2d1a4ec?w=800'] },
                { id: 32, name: 'PS5 DualSense', category: 'PS Controller', price: 69.99, image: 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800', description: 'DualSense controller with adaptive triggers.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1618416297277-e616e9180aee?w=800'] },
                { id: 33, name: 'Console Gaming Headset', category: 'Headsets', price: 89.99, image: 'https://exotique.com.mt/wp-content/uploads/2020/08/Razer-Kraken-Multi-Platform-Wired-Gaming-Headset-Black-v2.jpg', description: 'Surround headset compatible with PS/Xbox.', availability: 'In Stock', images: ['https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800'] },
                { id: 34, name: 'Charging Station Dock', category: 'Charging Station', price: 49.99, image: 'https://subsonic.com/img/p/3/2/7/9/3279.jpg', description: 'Dual controller charging stand for console.', availability: 'Pre-order', images: ['https://subsonic.com/img/p/3/2/7/9/3279.jpg'] }
            ]
        };

        const carouselSlides = [
            { image: 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=1200&h=400&fit=crop', title: 'Ultimate Gaming Setup', subtitle: 'Precision gear for competitive play' },
            { image: 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=1200&h=400&fit=crop', title: 'Wireless Freedom', subtitle: 'Experience lag-free gaming' },
            { image: 'https://images.unsplash.com/photo-1599669454699-248893623440?w=1200&h=400&fit=crop', title: 'Immersive Audio', subtitle: 'Hear every detail in the game' }
        ];

        let currentSlide = 0;
        let products = sectionProducts[currentSection] || sectionProducts.PC;
        let filteredProducts = [...products];

        console.log('section', currentSection);
        console.log('initial products length', products.length);

        document.addEventListener('DOMContentLoaded', function() {
            renderCarousel();
            buildCategoryFilters();
            renderProducts();
            updateCounts();
            setupEventListeners();
        });

        function buildCategoryFilters() {
            const filterContainer = document.getElementById('category-filters');
            filterContainer.innerHTML = '';
            const categories = [...new Set(products.map(p => p.category))];
            categories.forEach(category => {
                const slug = category.toLowerCase().replace(/[^a-z0-9]/g, '-');
                const checked = true;
                const item = document.createElement('label');
                item.className = 'flex items-center justify-between group cursor-pointer';
                item.innerHTML = `
                    <div class="flex items-center gap-3">
                        <input id="filter-${slug}" value="${category}" ${checked ? 'checked' : ''} class="rounded-sm bg-surface-container-lowest border-outline-variant text-primary focus:ring-primary-container h-4 w-4" type="checkbox" />
                        <span class="text-sm text-on-surface-variant group-hover:text-primary transition-colors">${category}</span>
                    </div>
                    <span id="count-${slug}" class="text-[10px] text-outline px-2 py-0.5 bg-surface-container rounded-full">0</span>
                `;
                filterContainer.appendChild(item);
            });
        }

        function updateCounts() {
            const categories = [...new Set(products.map(p => p.category))];
            categories.forEach(category => {
                const count = products.filter(p => p.category === category).length;
                const slug = category.toLowerCase().replace(/[^a-z0-9]/g, '-');
                const countElement = document.getElementById(`count-${slug}`);
                if (countElement) countElement.textContent = count;
            });
        }

        function renderCarousel() {
            const carousel = document.getElementById('hero-carousel');
            carousel.innerHTML = `
                <div class="relative h-full">
                    <img src="${carouselSlides[currentSlide].image}" alt="Hero" class="w-full h-full object-cover"/>
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <div class="text-center text-white">
                            <h2 class="text-4xl font-bold mb-2">${carouselSlides[currentSlide].title}</h2>
                            <p class="text-xl">${carouselSlides[currentSlide].subtitle}</p>
                        </div>
                    </div>
                </div>
            `;
        }

        function setupEventListeners() {
            document.getElementById('prev-slide').addEventListener('click', () => {
                currentSlide = (currentSlide - 1 + carouselSlides.length) % carouselSlides.length;
                renderCarousel();
            });
            document.getElementById('next-slide').addEventListener('click', () => {
                currentSlide = (currentSlide + 1) % carouselSlides.length;
                renderCarousel();
            });

            document.getElementById('search-input').addEventListener('input', filterProducts);

            document.querySelectorAll('#category-filters input[type="checkbox"]').forEach(input => {
                input.addEventListener('change', filterProducts);
            });

            document.getElementById('price-range').addEventListener('input', (e) => {
                document.getElementById('max-price').value = e.target.value;
                filterProducts();
            });
            document.getElementById('min-price').addEventListener('input', filterProducts);
            document.getElementById('max-price').addEventListener('input', filterProducts);

            document.getElementById('availability-in-stock').addEventListener('change', filterProducts);
            document.getElementById('availability-pre-order').addEventListener('change', filterProducts);

            document.getElementById('reset-filters').addEventListener('click', resetFilters);
        }

        function filterProducts() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const selectedCategories = Array.from(document.querySelectorAll('#category-filters input[type="checkbox"]:checked')).map(el => el.value);

            const minPrice = parseFloat(document.getElementById('min-price').value) || 0;
            const maxPrice = parseFloat(document.getElementById('max-price').value) || 1000;

            const availability = document.getElementById('availability-in-stock').checked ? 'In Stock' : 'Pre-order';

            filteredProducts = products.filter(product => {
                const matchesSearch = product.name.toLowerCase().includes(searchTerm) || product.category.toLowerCase().includes(searchTerm);
                const matchesCategory = selectedCategories.length === 0 ? true : selectedCategories.includes(product.category);
                const matchesPrice = product.price >= minPrice && product.price <= maxPrice;
                const matchesAvailability = product.availability === availability || (document.getElementById('availability-pre-order').checked && product.availability === 'Pre-order');

                return matchesSearch && matchesCategory && matchesPrice && matchesAvailability;
            });

            renderProducts();
            updateCounts();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.querySelectorAll('#category-filters input[type="checkbox"]').forEach(input => input.checked = true);
            document.getElementById('price-range').value = 1000;
            document.getElementById('min-price').value = 0;
            document.getElementById('max-price').value = 1000;
            document.getElementById('availability-in-stock').checked = true;
            filterProducts();
        }

        function renderCarousel() {
            const carousel = document.getElementById('hero-carousel');
            carousel.innerHTML = `
                <div class="relative h-full">
                    <img src="${carouselSlides[currentSlide].image}" alt="Hero" class="w-full h-full object-cover"/>
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <div class="text-center text-white">
                            <h2 class="text-4xl font-bold mb-2">${carouselSlides[currentSlide].title}</h2>
                            <p class="text-xl">${carouselSlides[currentSlide].subtitle}</p>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderProducts() {
            const grid = document.getElementById('product-grid');
            grid.innerHTML = '';
            filteredProducts.forEach(product => {
                const badge = getBadge(product.category);
                const card = document.createElement('div');
                card.className = 'bg-surface-container-high rounded-xl overflow-hidden group border border-outline-variant/10 hover:border-primary/30 transition-all duration-300';
                card.innerHTML = `
                    <div class="relative h-64 overflow-hidden bg-surface-container-lowest">
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="${product.image}" alt="${product.name}"/>
                        ${badge ? `<span class="absolute top-4 right-4 ${badge.class} px-3 py-1 text-[10px] font-bold uppercase tracking-tighter rounded-sm">${badge.text}</span>` : ''}
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col gap-1 mb-4">
                            <span class="text-secondary font-label text-[10px] uppercase tracking-widest">${product.category}</span>
                            <h3 class="font-headline text-xl font-bold text-on-surface truncate">${product.name}</h3>
                        </div>
                        <div class="flex items-center justify-between mt-auto">
                            <span class="text-2xl font-black text-primary">$${product.price.toFixed(2)}</span>
                            <div class="flex gap-2">
                                <button class="text-outline hover:text-primary transition-colors" onclick="viewProduct(${product.id})">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                                <button class="primary-gradient text-on-primary p-3 rounded-lg hover:shadow-[0_0_15px_rgba(188,0,255,0.4)] transition-all active:scale-95" onclick="addToCart(${product.id}, '${product.name}', ${product.price}, '${product.image}')">
                                    <span class="material-symbols-outlined">shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function getBadge(category) {
            switch(category) {
                case 'Keyboards': return { text: 'Hot Swap', class: 'bg-primary-container/90 text-on-primary-container' };
                case 'Mice': return { text: 'Ultralight', class: 'bg-secondary text-on-secondary' };
                case 'Headsets': return { text: 'Surround', class: 'bg-tertiary-container text-on-tertiary-container' };
                case 'Chairs': return { text: 'Premium', class: 'bg-secondary-container text-on-secondary-container' };
                case 'Controllers': return { text: 'Pro', class: 'bg-primary text-on-primary' };
                case 'Accessories': return { text: 'Essential', class: 'bg-tertiary text-on-tertiary' };
                case 'Chargers': return { text: 'Fast Charge', class: 'bg-secondary text-on-secondary' };
                case 'Stands': return { text: 'Stand', class: 'bg-primary-container text-on-primary-container' };
                case 'Xbox Controller': return { text: 'Xbox', class: 'bg-surface-container-high text-on-surface' };
                case 'PS Controller': return { text: 'PlayStation', class: 'bg-surface-container-high text-on-surface' };
                case 'Charging Station': return { text: 'Dock', class: 'bg-surface-container-high text-on-surface' };
                default: return null;
            }
        }

        function updateCounts() {
            const categories = [...new Set(products.map(p => p.category))];
            categories.forEach(category => {
                const slug = category.toLowerCase().replace(/[^a-z0-9]/g, '-');
                const count = products.filter(p => p.category === category).length;
                const countEl = document.getElementById(`count-${slug}`);
                if (countEl) {
                    countEl.textContent = count;
                }
            });
        }

        function setupEventListeners() {
            // Carousel
            document.getElementById('prev-slide').addEventListener('click', () => {
                currentSlide = (currentSlide - 1 + carouselSlides.length) % carouselSlides.length;
                renderCarousel();
            });
            document.getElementById('next-slide').addEventListener('click', () => {
                currentSlide = (currentSlide + 1) % carouselSlides.length;
                renderCarousel();
            });

            // Search
            document.getElementById('search-input').addEventListener('input', filterProducts);

            // Filters
            document.querySelectorAll('#category-filters input[type="checkbox"]').forEach(input => {
                input.addEventListener('change', filterProducts);
            });

            // Price
            document.getElementById('price-range').addEventListener('input', (e) => {
                document.getElementById('max-price').value = e.target.value;
                filterProducts();
            });
            document.getElementById('min-price').addEventListener('input', filterProducts);
            document.getElementById('max-price').addEventListener('input', filterProducts);

            // Availability
            document.getElementById('availability-in-stock').addEventListener('change', filterProducts);
            document.getElementById('availability-pre-order').addEventListener('change', filterProducts);

            // Reset
            document.getElementById('reset-filters').addEventListener('click', resetFilters);
        }

        function filterProducts() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const selectedCategories = Array.from(document.querySelectorAll('#category-filters input[type="checkbox"]:checked')).map(el => el.value);

            const minPrice = parseFloat(document.getElementById('min-price').value) || 0;
            const maxPrice = parseFloat(document.getElementById('max-price').value) || 1000;

            const availability = document.getElementById('availability-in-stock').checked ? 'In Stock' : 'Pre-order';

            filteredProducts = products.filter(product => {
                const matchesSearch = product.name.toLowerCase().includes(searchTerm) || product.category.toLowerCase().includes(searchTerm);
                const matchesCategory = selectedCategories.length === 0 ? true : selectedCategories.includes(product.category);
                const matchesPrice = product.price >= minPrice && product.price <= maxPrice;
                const matchesAvailability = product.availability === availability || (document.getElementById('availability-pre-order').checked && product.availability === 'Pre-order');

                return matchesSearch && matchesCategory && matchesPrice && matchesAvailability;
            });

            renderProducts();
            updateCounts();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.querySelectorAll('#category-filters input[type="checkbox"]').forEach(input => input.checked = true);
            document.getElementById('price-range').value = 1000;
            document.getElementById('min-price').value = 0;
            document.getElementById('max-price').value = 1000;
            document.getElementById('availability-in-stock').checked = true;
            filterProducts();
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

        function viewProduct(id) {
            window.location.href = `<?php echo e(route('product.details', ':id')); ?>`.replace(':id', id);
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/products.blade.php ENDPATH**/ ?>