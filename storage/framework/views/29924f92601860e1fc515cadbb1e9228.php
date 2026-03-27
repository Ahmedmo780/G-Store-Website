<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>About G-Store | Engineered for the Void</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary-fixed-dim": "#00dbe9",
                        "surface-container-high": "#2a2a2c",
                        "on-error": "#690005",
                        "surface-bright": "#39393b",
                        "secondary-container": "#00eefc",
                        "on-error-container": "#ffdad6",
                        "on-secondary-fixed": "#002022",
                        "on-surface-variant": "#d4c0d7",
                        "on-tertiary": "#3c0090",
                        "outline-variant": "#504255",
                        "tertiary-fixed-dim": "#d1bcff",
                        "inverse-primary": "#9800d0",
                        "tertiary-container": "#884eff",
                        "on-secondary-fixed-variant": "#004f54",
                        "surface-dim": "#131315",
                        "primary-fixed": "#f8d8ff",
                        "tertiary": "#d1bcff",
                        "background": "#131315",
                        "on-secondary": "#00363a",
                        "inverse-on-surface": "#313032",
                        "on-secondary-container": "#00686f",
                        "error": "#ffb4ab",
                        "secondary": "#d3fbff",
                        "secondary-fixed": "#7df4ff",
                        "on-tertiary-container": "#fffeff",
                        "surface-container-lowest": "#0e0e10",
                        "on-primary-fixed": "#320047",
                        "on-surface": "#e5e1e4",
                        "on-primary-container": "#fffeff",
                        "on-primary-fixed-variant": "#74009f",
                        "on-primary": "#520071",
                        "primary": "#ebb2ff",
                        "error-container": "#93000a",
                        "surface": "#131315",
                        "on-tertiary-fixed-variant": "#5700c9",
                        "primary-container": "#bc00ff",
                        "outline": "#9d8ba0",
                        "surface-container": "#201f22",
                        "primary-fixed-dim": "#ebb2ff",
                        "tertiary-fixed": "#e9ddff",
                        "surface-container-low": "#1c1b1e",
                        "on-background": "#e5e1e4",
                        "surface-variant": "#353437",
                        "surface-tint": "#ebb2ff",
                        "on-tertiary-fixed": "#23005b",
                        "inverse-surface": "#e5e1e4",
                        "surface-container-highest": "#353437"
                    },
                    fontFamily: {
                        "headline": ["Space Grotesk"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .kinetic-void-gradient {
            background: linear-gradient(135deg, #ebb2ff 0%, #bc00ff 100%);
        }
        .glass-panel {
            background: rgba(53, 52, 55, 0.4);
            backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body selection:bg-primary-container selection:text-white">
<?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main class="pt-20">
<!-- Hero Section -->
<section class="relative min-h-[819px] flex items-center justify-center overflow-hidden bg-surface" data-aos="fade-up">
<div class="absolute inset-0 z-0">
<div class="absolute inset-0 bg-gradient-to-b from-transparent via-background/80 to-background"></div>
<img alt="Retro tech aesthetic" class="w-full h-full object-cover opacity-30 grayscale hover:grayscale-0 transition-all duration-1000" data-alt="High-contrast close-up of futuristic hardware components with neon purple and cyan highlights in a dark, atmospheric setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDvWIQ9meMIfhlVdDnpufh1_7Megzz7ZCeRjgB_btywrtu-4vIxRA3tKBQseSzjIS2lA5f9KQJ-_-YwG7V6LEGmFXf6cO8ktztxweiPYAkNKPs7dZOndDKqTSMBlDXhUKNLxHuzcMtWhEZSTW1ITjy9BkNpHanC5dy8WTmUUaYlPyBomby_WTII1pQWhv8Id5kK-WGnodMhMrafVBHw7RELOPu7OQcMPzAOIFJBWbsFuJg5RlKrU9_8G9zuk68yUODmzp6lol5m8XA"/>
</div>
<div class="relative z-10 max-w-7xl mx-auto px-8 text-center">
<span class="font-headline text-primary tracking-[0.3em] uppercase text-sm mb-6 block">Engineered for the Void</span>
<h1 class="font-headline text-6xl md:text-8xl font-bold tracking-tighter text-on-surface mb-8 leading-tight">
                    CURATED FOR THE <br/>
<span class="text-transparent bg-clip-text kinetic-void-gradient">COLLECTIVE.</span>
</h1>
<p class="max-w-2xl mx-auto text-lg text-on-surface-variant leading-relaxed">
                    We transcend standard peripherals. We build the interfaces between human intent and digital dominance.
                </p>
</div>
</section>
<!-- Our Mission: Bento Grid -->
<section class="py-24 px-8 max-w-7xl mx-auto" data-aos="fade-up">
<div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto md:h-[600px]">
<div class="md:col-span-7 bg-surface-container p-12 flex flex-col justify-end relative overflow-hidden">
<div class="absolute top-0 right-0 p-8 opacity-10">
<span class="material-symbols-outlined text-9xl">target</span>
</div>
<h2 class="font-headline text-label-md uppercase tracking-widest text-primary mb-4">Our Mission</h2>
<h3 class="font-headline text-4xl font-bold mb-6">Precision Gear for the Competitive Edge.</h3>
<p class="text-on-surface-variant leading-relaxed max-w-md">
                        G-Store was founded on a singular premise: competitive gaming demands hardware that doesn't just work, but vanishes into the subconscious. We deliver the tools that bridge the gap between reaction and result.
                    </p>
</div>
<div class="md:col-span-5 grid grid-rows-2 gap-6">
<div class="bg-surface-container-high p-8 flex items-center justify-between border-l-4 border-primary">
<div>
<span class="text-4xl font-bold font-headline block">99.9%</span>
<span class="text-xs uppercase tracking-tighter text-on-surface-variant">Uptime Reliability</span>
</div>
<span class="material-symbols-outlined text-primary text-4xl">bolt</span>
</div>
<div class="bg-primary-container p-8 flex flex-col justify-center">
<p class="font-headline text-xl font-medium text-white mb-2 italic">"The gear defines the outcome before the first shot is fired."</p>
<span class="text-xs uppercase text-white/70">— Collective Member #0402</span>
</div>
</div>
</div>
</section>
<!-- The Gear: Tonal Depth Cards -->
<section class="py-24 bg-surface-container-low">
<div class="max-w-7xl mx-auto px-8">
<div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
<div class="max-w-xl">
<h2 class="font-headline text-5xl font-bold mb-4">THE GEAR.</h2>
<p class="text-on-surface-variant">Sourcing only the most responsive mechanical keyboards, pixel-perfect sensors, and immersive audio.</p>
</div>
<div class="flex gap-4">
<div class="h-1 w-24 bg-primary-container"></div>
<div class="h-1 w-8 bg-surface-variant"></div>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Mechanical Keyboards -->
<div class="group bg-surface-container-high p-1 border-transparent hover:border-primary/20 transition-all duration-500">
<div class="relative h-64 overflow-hidden mb-6">
<img alt="Mechanical Keyboard" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" data-alt="Close up of a custom mechanical keyboard with translucent keycaps and intense RGB lighting reflecting on a dark desk" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBppQruv3No-xhqaM_JlaU99j9_MY1jAxuSDdMA8OO_Xu-k0LgObSMhGksUfid6T27R8i8iE54JFcJKjAyOEiZc6z9RexxbnQGUshtCFExjeUhyrFuqyN9LYXS0_h_IGz4kXOO3PHQTyrrx3yCH0SqIP-wgO2gMblnvi7W_0id74CUNoQYF-i_Q1F-FNs06gBeln_NOVzA-zxRs2noa9ISoMmGk7h6m5g6mr1V9Zq29i0kvQxxe736DuaJT6Y9wJtpFai4dBtlHk58"/>
</div>
<div class="px-6 pb-8">
<h4 class="font-headline text-xl font-bold mb-2">Tactile Response</h4>
<p class="text-sm text-on-surface-variant leading-relaxed">Precision-milled switches with zero-latency input. Engineered for high-APM environments.</p>
</div>
</div>
<!-- Sensors -->
<div class="group bg-surface-container-high p-1 transition-all duration-500">
<div class="relative h-64 overflow-hidden mb-6">
<img alt="Gaming Mouse" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" data-alt="Modern wireless gaming mouse with sleek angular design and subtle glowing scroll wheel against a dark carbon fiber background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNyA2Rj50dhkua-SF-72x0xXDHOVcyRx5Y8gobUUt_d953prYweud9nOTjSbnl0EFQLkyJecMeI8lMbgHxiT8x1WcBTt5M48M7imUcChcv2-mb2qhO9Q10DSET5l97i-x56LTYmPHmvV1d2dHOtPR-2Gq3hskU064P8IWURaME1IJJ-8BXmroWCUCdEKJ9E3RXrIr0ZrpFufsWWsm-1lRS5nXr8lyaH0b04pTmwcKr7_KXESipBo4jtRV7rlpgKEzFhCjg0kUG94k"/>
</div>
<div class="px-6 pb-8">
<h4 class="font-headline text-xl font-bold mb-2">Optical Purity</h4>
<p class="text-sm text-on-surface-variant leading-relaxed">Sensors tuned for 1:1 movement parity. Every pixel counted, every flick registered.</p>
</div>
</div>
<!-- Audio -->
<div class="group bg-surface-container-high p-1 transition-all duration-500">
<div class="relative h-64 overflow-hidden mb-6">
<img alt="Audio Gear" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" data-alt="Professional studio-grade gaming headphones with matte finish and subtle glowing accents, floating in a dark void" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfc1bFOKnHWGvtpRmfGNxRHtM8Fah4x8f8EA5SxQ6ggfQC0kBa00RByIbmy8NpgzsTdFsGOLCrOcm9mEwBs5wr2x9LTo53FjsFcptR-sJO__kxOvdChEHiUAx_yREBwHFHePJt9PNfaMlOHfDsxUnGttqJR2HWEyLcAyGt2mGOhnDWPXadBUhghwgY5_KvXvCnvWePrTgygHjxWydZTs7NvYgw3k7yimySjRQ-hLIX2nn0u_4J6REmWwgjELGzPLUUKY4xvl9UM3w"/>
</div>
<div class="px-6 pb-8">
<h4 class="font-headline text-xl font-bold mb-2">Sonic Immersion</h4>
<p class="text-sm text-on-surface-variant leading-relaxed">Spatial awareness as a weapon. Studio-grade drivers for surgical audio clarity.</p>
</div>
</div>
</div>
</div>
</section>
<!-- The Collective: Community Section -->
<section class="py-32 relative overflow-hidden" data-aos="fade-up">
<div class="absolute -right-20 top-20 w-96 h-96 bg-primary/5 blur-[120px] rounded-full"></div>
<div class="max-w-7xl mx-auto px-8 relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
<div>
<h2 class="font-headline text-5xl font-bold mb-8">THE COLLECTIVE.</h2>
<p class="text-lg text-on-surface-variant mb-10 leading-relaxed">
                            G-Store isn't a retail outlet; it's an ecosystem. We are driven by the players who demand more from their hardware. Our community tests, breaks, and refines every product in our catalog.
                        </p>
<div class="space-y-6">
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-full glass-panel flex items-center justify-center text-primary">
<span class="material-symbols-outlined">groups</span>
</div>
<div>
<h5 class="font-headline font-bold">Player Driven</h5>
<p class="text-sm text-on-surface-variant">Monthly feedback loops with top-tier pro players.</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-full glass-panel flex items-center justify-center text-primary">
<span class="material-symbols-outlined">hub</span>
</div>
<div>
<h5 class="font-headline font-bold">Global Network</h5>
<p class="text-sm text-on-surface-variant">Connecting competitive spirits across the void.</p>
</div>
</div>
</div>
</div>
<div class="relative group">
<div class="absolute -inset-4 bg-primary/10 blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
<img alt="Esports Arena" class="relative glass-panel p-2" data-alt="Wide angle view of a dark esports arena with a massive crowd and vibrant blue and purple neon stage lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDogi0SF0DSaOqrIug4hotKYOLpVGlTNJgtvfoBJVchOuNXBnFUA2dxJKmylp5eSH4VUChrNUOR-20E7KasLWUjlql2-n-XljujE-qO2nVFw_X9yZZZOFQUIgRZwK8m-OKl1XOPKDXrU5iYB7_r6wqtOef4Kd9s4U7rtlvYxTa3siTs6MLUq3L20VeF07oRhO2YcwNO_lOuOCzWOMYCNj6Bai0eyOEWajaTAJWMKBR8xtEWG1KC81E8NO9u80wxFf58SijdNTHk58U"/>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-[#0e0e10] border-t border-[#504255]/15 py-12 px-8">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
<div class="text-center md:text-left">
<div class="text-lg font-bold text-[#e5e1e4] mb-2 font-headline">G-Store</div>
<p class="text-[#9d8ba0] text-sm font-body antialiased">
                    © 2026 G-Store. High-Performance Gear. All prices in USD.
                </p>
</div>
<div class="flex flex-wrap justify-center gap-8 font-body text-sm antialiased">
<a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors opacity-80 hover:opacity-100" href="#">Privacy Policy</a>
<a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors opacity-80 hover:opacity-100" href="#">Terms of Service</a>
<a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors opacity-80 hover:opacity-100" href="#">Shipping Info</a>
<a class="text-[#9d8ba0] hover:text-[#bc00ff] transition-colors opacity-80 hover:opacity-100" href="#">Returns</a>
</div>
</div>
</footer>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
    offset: 100
  });
</script>
</body>
</html><?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/about.blade.php ENDPATH**/ ?>