<!DOCTYPE html>
<html class="dark" dir="ltr" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-tertiary-fixed": "#23005b",
              "secondary-container": "#00eefc",
              "surface-container-high": "#2a2a2c",
              "secondary-fixed-dim": "#00dbe9",
              "on-primary-fixed": "#320047",
              "outline-variant": "#504255",
              "on-error": "#690005",
              "background": "#131315",
              "outline": "#9d8ba0",
              "inverse-on-surface": "#313032",
              "on-secondary-container": "#00686f",
              "tertiary-fixed-dim": "#d1bcff",
              "secondary-fixed": "#7df4ff",
              "on-primary-fixed-variant": "#74009f",
              "error-container": "#93000a",
              "on-error-container": "#ffdad6",
              "surface": "#131315",
              "on-secondary-fixed-variant": "#004f54",
              "error": "#ffb4ab",
              "tertiary-container": "#884eff",
              "on-primary": "#520071",
              "on-tertiary": "#3c0090",
              "on-tertiary-fixed-variant": "#5700c9",
              "on-background": "#e5e1e4",
              "surface-variant": "#353437",
              "primary-fixed-dim": "#ebb2ff",
              "on-primary-container": "#fffeff",
              "on-surface": "#e5e1e4",
              "surface-container-highest": "#353437",
              "inverse-surface": "#e5e1e4",
              "primary-container": "#bc00ff",
              "surface-container": "#201f22",
              "surface-dim": "#131315",
              "tertiary": "#d1bcff",
              "on-secondary": "#00363a",
              "surface-tint": "#ebb2ff",
              "surface-container-low": "#1c1b1e",
              "on-secondary-fixed": "#002022",
              "inverse-primary": "#9800d0",
              "primary": "#ebb2ff",
              "surface-container-lowest": "#0e0e10",
              "primary-fixed": "#f8d8ff",
              "tertiary-fixed": "#e9ddff",
              "on-surface-variant": "#d4c0d7",
              "secondary": "#d3fbff",
              "surface-bright": "#39393b",
              "on-tertiary-container": "#fffeff"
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
      body {
        background-color: #131315;
        color: #e5e1e4;
        font-family: 'Inter', sans-serif;
      }
      .font-headline { font-family: 'Space Grotesk', sans-serif; }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
      }
    </style>
</head>
<body class="bg-background text-on-background selection:bg-primary-container selection:text-on-primary-container">
<?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main class="pt-20 animate-fade-in">
<!-- Hero Section -->
<section class="relative h-[870px] flex items-center overflow-hidden" data-aos="fade-up">
<div class="absolute inset-0 z-0">
<img class="w-full h-full object-cover opacity-60 scale-105" data-alt="Close-up of a high-end AULA mechanical keyboard with vibrant neon purple and pink RGB backlighting in a dark aesthetic gaming room" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDmFEa0gOEfEbN4pTiK-901yLNjaAAMm5OhKn01RiIzRLVV6VhCKId28l_KNf7u9WMeoTtyH35xKoAncJvVWXD3pic_QF1e_TUMyoH7kfRjLZhaQed9eMyjvoRBxXGhfs8SCt--cWchXlGWOEryXHv4vxqKq575wbChktN0zcPkd5RGLpoUBNIBLwwV0VUPT8CvZZX0jREvXFiI-tO1t-8IN1wOUNq4HHFOrAg9xDqrIMZbtxqFmBFpmki-DVL7BIs-tvN9H9SWHRY"/>
<div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent"></div>
<div class="absolute inset-0 bg-gradient-to-r from-background/40 via-transparent to-transparent"></div>
</div>
<div class="container mx-auto px-8 relative z-10">
<div class="max-w-2xl">
<span class="inline-block px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold tracking-[0.2em] uppercase rounded-sm mb-6">Pro Series 2026</span>
<h1 class="font-headline text-7xl md:text-8xl font-black leading-none tracking-tighter mb-8 text-on-surface">
                        Level Up <br/>
<span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-primary-container to-secondary">Your Gear</span>
</h1>
<p class="text-on-surface-variant text-xl mb-12 max-w-lg leading-relaxed font-light">
                        Experience the ultimate precision with the new AULA F series. Engineered for speed, built for the void.
                    </p>
<div class="flex gap-6">
<button class="bg-gradient-to-br from-primary to-primary-container text-on-primary-container px-10 py-4 rounded-md font-bold text-lg hover:shadow-[0_0_30px_rgba(188,0,255,0.4)] transition-all active:scale-95 flex items-center gap-3" onclick="location.href='<?php echo e(route('pc')); ?>'">
                            Shop Now
                            <span class="material-symbols-outlined">arrow_forward</span>
</button>
<button class="border border-outline/30 bg-surface/20 backdrop-blur-md text-secondary px-10 py-4 rounded-md font-bold text-lg hover:bg-secondary/5 transition-all active:scale-95" onclick="location.href='<?php echo e(route('about')); ?>'">
                            Specs
                        </button>
</div>
</div>
</div>
<!-- Floating Spec Card -->
<div class="absolute bottom-20 right-8 hidden xl:flex flex-col gap-4 bg-surface-container-high/40 backdrop-blur-xl p-6 rounded-xl border border-outline-variant/10 shadow-2xl">
<div class="flex items-center gap-4">
<div class="w-12 h-12 bg-primary/20 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-primary">speed</span>
</div>
<div>
<div class="text-[10px] text-outline uppercase tracking-widest">Response Time</div>
<div class="text-lg font-headline font-bold">0.1ms Latency</div>
</div>
</div>
<div class="h-px bg-outline-variant/20 w-full"></div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 bg-secondary/20 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-secondary">keyboard</span>
</div>
<div>
<div class="text-[10px] text-outline uppercase tracking-widest">Switch Type</div>
<div class="text-lg font-headline font-bold">Gateron Yellow</div>
</div>
</div>
</div>
</section>
<!-- Categories Section -->
<section class="py-24 bg-surface-container-low" data-aos="fade-up">
<div class="container mx-auto px-8">
<div class="flex justify-between items-end mb-16" data-aos="fade-up" data-aos-delay="200">
<div>
<span class="text-secondary font-headline font-bold tracking-[0.3em] text-xs uppercase block mb-2">Departments</span>
<h2 class="text-4xl font-headline font-black uppercase">Browse Arsenal</h2>
</div>
<a class="text-outline hover:text-primary transition-colors flex items-center gap-2 text-sm uppercase tracking-widest font-bold" href="<?php echo e(route('pc')); ?>">
                        View All Categories <span class="material-symbols-outlined text-sm">north_east</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-delay="400">
<div class="group relative aspect-square overflow-hidden rounded-xl bg-surface-container-highest">
<img class="w-full h-full object-cover opacity-70 group-hover:scale-110 transition-transform duration-700" data-alt="High-angle shot of a custom mechanical keyboard with colorful keycaps on a dark desk mat" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAjj9oyqIESw2rOKXkcWQGw1TibLRDgus5d2HX2U5mnR0lIUElD2WretnSUN6kal_4ikGgr8CXuPtbmgX1GqN68gXQfOw_4clFvyeMSBHJ1o2JqDKcKX2mcRmWH0Ctxkv43Jnbq2grmF8I5LNxIWbTz9_h4LwhErFP081L3OnTOW7MC5x5fh7KGf8nGg1svpJYcvIfi6SmroeF2HwkD1uUo8OQOUsae8-cB0tSMiE-4LbPbSLd8GfH95uWx6fsYjNzuZq5wyD2kjeA"/>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute bottom-8 left-8 right-8">
<h3 class="text-2xl font-headline font-black mb-1">Keyboards</h3>
<p class="text-sm text-outline-variant font-medium">Mechanical Precision</p>
</div>
</div>
<div class="group relative aspect-square overflow-hidden rounded-xl bg-surface-container-highest">
<img class="w-full h-full object-cover opacity-70 group-hover:scale-110 transition-transform duration-700" data-alt="Gaming mouse with glowing blue LED strips resting on a sleek black surface" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcfjizj0W-1toPa_5AID62_zcpfyOTozXUiNrqQaLP45baYP0BH8-qWTO55p8LkT40JeXitbKoECeN6weHOjWJnnSTkaGk9bXc73-ZO891ZVdaWhV23V-nI_CicZYqsMU0NlmGZ4qLS3V33Qcui8u5_Poq66P_ATq0F0-bi2N8eexOC40c7UVcP-MMnQecuaXLvfftii_vEwwjMXEn-msS2MjOL9Eo4Qo_EygJVq8sbNIRwL1SPMvAQudS0vd8J7zqjdDoy4EA-hQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute bottom-8 left-8 right-8">
<h3 class="text-2xl font-headline font-black mb-1">Mice</h3>
<p class="text-sm text-outline-variant font-medium">Lightweight Speed</p>
</div>
</div>
<div class="group relative aspect-square overflow-hidden rounded-xl bg-surface-container-highest">
<img class="w-full h-full object-cover opacity-70 group-hover:scale-110 transition-transform duration-700" data-alt="Modern professional wireless headphones against a dark moody background with subtle atmospheric lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB438ZmE1E4tJQP43ByoR9kbXl_VdoD-W_VdK1Gg0L4gkpjsj6SWE8eqf4RChTJFvIV9Jv1oJYuZc5IhOuzCN1Tq4Y7y32THP1Flrqj6w-E23mZgMSlAe_iZnQhxqu2sz_xtYfbdHsDeizmgfnIfij26NzDqPc5RfUlbD6hKEqkzbqBlK3BygAE5_oDRHshgchB24MFLEkrQ19zSwUg_DN1BAKOtuZov_sHdxbvgYYT18sYW40EcnKGnzA32UDV1ev8TddVKYI_uSE"/>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute bottom-8 left-8 right-8">
<h3 class="text-2xl font-headline font-black mb-1">Headsets</h3>
<p class="text-sm text-outline-variant font-medium">Immersive Audio</p>
</div>
</div>
<div class="group relative aspect-square overflow-hidden rounded-xl bg-surface-container-highest">
<img class="w-full h-full object-cover opacity-70 group-hover:scale-110 transition-transform duration-700" data-alt="Premium ergonomic black and purple gaming chair with high-back support in a modern room" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7Ow7VPk0M6XEe3i9yq6_4_svH_de4cy2_hRFWk-GoCwp6rGnxbiVbKaEvqmkndaq1isLsKDl4drIJqBtVPKjS5wZcPUQyDq820oCwkvy34FQJbUvRWF93nPc-Sk5rOkLBeWdKp2PDPH89BqjkncMUX37RlavEcPpoA-VkzTS_2SV3srKOUqVM6-HGG8mr1xKZIgOwd_2woJaSZlNXks4aPxYF_d9NM3OazKYGqW4jxx3rmsWty3eg7luTrIj2WCPZkFhPPd2IMrU"/>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute bottom-8 left-8 right-8">
<h3 class="text-2xl font-headline font-black mb-1">Chairs</h3>
<p class="text-sm text-outline-variant font-medium">Ergonomic Comfort</p>
</div>
</div>
</div>
</div>
</section>
  <!-- Featured Products -->
  <section class="py-24" data-aos="fade-up">
    <div class="container mx-auto px-8">
      <div class="text-center mb-20" data-aos="fade-up" data-aos-delay="200">
        <span class="inline-block px-4 py-1 border border-primary/30 text-primary font-headline text-[10px] tracking-[0.4em] uppercase mb-4">Elite Selection</span>
        <h2 class="text-5xl font-headline font-black">Featured Gear</h2>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Product 1 - Big Bento Style -->
        <div class="lg:col-span-2 group relative bg-surface-container rounded-2xl overflow-hidden border border-outline-variant/5">
          <div class="flex flex-col md:flex-row h-full">
            <div class="p-12 flex flex-col justify-center flex-1">
              <div class="flex gap-2 mb-6">
                <span class="bg-primary/20 text-primary px-2 py-1 text-[10px] font-bold rounded">HOT</span>
                <span class="bg-secondary/20 text-secondary px-2 py-1 text-[10px] font-bold rounded">IN STOCK</span>
              </div>
              <h3 class="text-4xl font-headline font-black mb-4">AULA F75 Pro</h3>
              <p class="text-on-surface-variant mb-8 max-w-sm">Tri-mode mechanical keyboard with gasket mount design and custom tactile switches.</p>
              <div class="text-3xl font-headline font-bold text-primary mb-8">$129.99</div>
              <button class="w-fit bg-on-surface text-surface-container px-8 py-3 font-bold rounded-md hover:bg-primary transition-colors" onclick="location.href='<?php echo e(route('pc')); ?>'">Shop Now</button>
            </div>
            <div class="flex-1 relative overflow-hidden h-96 md:h-auto">
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Detailed close-up of high-quality mechanical keyboard switches and keycaps with glowing purple accents" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB3LCuKiDbxh-kybs3wIck6Ingm3zmVi62GIsru0JZU6i7rvKF5qfd6IK2x4hXGESjrQ9qcFJzJ8OHyHU3lp4fRJxkfLvBCJ3kJN1Ibxm71N9P3eztNvRgTUFZxtC0bKIde5hYRwaeW2NFZx-PAUhzNDMhgHM6EtSQZbWF8M1BnEFxu18jQwwtPVHbUTNQxuLGaFZrwasEDWscjFG4GoMBk8gVXtfMSoDTaCG47YsKvmFnsSHfOXHVYAIGBxFo6VItLNGfh1H5UADE"/>
            </div>
          </div>
        </div>
        <!-- Product 2 - Vertical Bento -->
        <div class="group bg-surface-container-high rounded-2xl p-8 flex flex-col border border-outline-variant/5">
          <div class="relative aspect-square mb-8 rounded-xl overflow-hidden">
            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="Top view of a sleek carbon fiber gaming mouse with neon light reflection" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLtTcDreucpGgGeAZzkSOUAxY_BmHtcbhl4XFqXls0KU2ga1gqf_El6Jz9aMkgAQpzT3oYGwkxi_AXudtO5k3KV_jEmVyphEMdsIduwskhlCi0alAUlHTT9CfgeM5_otnjmmRav1PvSXEAKB18RpeXbBGiGMBms5l_eOD_WswdKwORWdN9v_i517G1qrGF6krphP603v6YR_qYYIr19R-CjTUT0MmD0zeBbH8kALeSaInEElcKowgvhAN5MmoqflE1GrK8W5TwSKQ"/>
          </div>
          <h3 class="text-2xl font-headline font-black mb-2">AULA H512 Mouse</h3>
          <p class="text-outline text-sm mb-6">12,400 DPI optical sensor with weight tuning system.</p>
          <div class="mt-auto flex justify-between items-center">
            <span class="text-2xl font-headline font-bold text-secondary">$54.00</span>
            <button class="material-symbols-outlined bg-surface-container-highest p-3 rounded-full hover:bg-secondary hover:text-surface active:scale-95 transition-all" onclick="location.href='<?php echo e(route('pc')); ?>'">shopping_bag</button>
          </div>
        </div>
        <!-- Product 3 -->
        <div class="group bg-surface-container-high rounded-2xl p-8 flex flex-col border border-outline-variant/5">
          <div class="relative aspect-square mb-8 rounded-xl overflow-hidden">
            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="Sleek silver and black gaming headset with RGB lights around the earcups" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFabKjg36K8ntkCqz750ZyYDtf_WfWhe9yGpydK33YFhyDxBqrAfjjnEUyV8bG5bORPD9Reyf4OPdozLu26bcsn2yb8NXOvBmO9hnbkf-5_AgrCivCZAvMYj46pm15YjSgSqagV-CzzahVbQjHxJlCyUj0h31L3y2bC2PBDO71M9EwJ78BMO3wKq017DCxpw6vX0uaVSSNv2RV9fENIhTHzx3jhBMwfUsEZuc_y3KfHzUxPFf31zavoBggljSd6vrp4kij2k1PWX8"/>
          </div>
          <h3 class="text-2xl font-headline font-black mb-2">AULA S603 Headset</h3>
          <p class="text-outline text-sm mb-6">7.1 Surround sound with noise-cancelling microphone.</p>
          <div class="mt-auto flex justify-between items-center">
            <span class="text-2xl font-headline font-bold text-secondary">$89.00</span>
            <button class="material-symbols-outlined bg-surface-container-highest p-3 rounded-full hover:bg-secondary hover:text-surface active:scale-95 transition-all" onclick="location.href='<?php echo e(route('pc')); ?>'">shopping_bag</button>
          </div>
        </div>
        <!-- Product 4 -->
        <div class="lg:col-span-2 group relative bg-surface-container-low rounded-2xl overflow-hidden border border-outline-variant/5 p-12">
          <div class="flex flex-col md:flex-row gap-12 items-center">
            <div class="flex-1">
              <img class="rounded-xl shadow-2xl transform -rotate-3 group-hover:rotate-0 transition-transform duration-700" data-alt="Sleek white mechanical keyboard on a white minimalist setup with soft blue light" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD2TnnWa9i2KoxncvnGNs1BNurOEnjt45i6pGryHdsy5SgppY8RCSiu3pkmo8W2O9wj8W-oQSAev2hlX7w8eVFH2MnEaKUhm7REqWdRfFTOYg6CpF7S6fDYuKD7lUYfSnEkP9wLWeRzGe_ifPOLDlns_QE4MGoxUO5h-3zBtdrN-fCQrO3__NYI-Za2QZqcdwvty0le4sRb41BmtTGcmv8hMSUDMRcMD_ZJ0byTaTxaBai5s4jbd92iPUS-SvuU--YMBcLn2Ej8Yzs"/>
            </div>
            <div class="flex-1">
              <span class="text-primary font-bold text-xs tracking-widest uppercase block mb-4">Limited Edition</span>
              <h3 class="text-4xl font-headline font-black mb-4">Ghost Edition TKL</h3>
              <p class="text-on-surface-variant mb-8">Minimalist aesthetic meets maximum performance. Ultra-white finish with ice-blue LED lighting.</p>
              <button class="border-2 border-primary text-primary px-8 py-3 font-bold rounded-md hover:bg-primary hover:text-on-primary transition-all" onclick="location.href='<?php echo e(route('pc')); ?>'">Pre-Order Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Newsletter / Community -->
  <section class="py-24 bg-surface" data-aos="fade-up">
    <div class="container mx-auto px-8">
      <div class="bg-gradient-to-br from-[#1c1b1e] to-[#131315] rounded-3xl p-16 border border-primary-container/10 flex flex-col items-center text-center relative overflow-hidden" data-aos="zoom-in" data-aos-delay="200">
        <!-- Decorative Glows -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-primary/20 blur-[100px]"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-secondary/20 blur-[100px]"></div>
        <div class="relative z-10 max-w-2xl">
          <h2 class="text-5xl font-headline font-black mb-6">Join the Collective</h2>
          <p class="text-outline mb-10 text-lg leading-relaxed">Be the first to get exclusive access to limited drops, firmware updates, and competitive benchmarks.</p>
          <div class="flex flex-col md:flex-row gap-4 w-full max-w-md mx-auto">
            <input class="flex-1 bg-surface-container-lowest border border-outline-variant/30 rounded-md px-6 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-transparent outline-none" placeholder="Enter your email" type="email"/>
            <button class="bg-primary text-on-primary font-black px-8 py-4 rounded-md hover:brightness-110 transition-all uppercase tracking-widest text-sm">Subscribe</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<!-- Footer -->
<footer class="bg-[#0e0e10] w-full py-12 px-8 border-t border-[#504255]/20 font-['Inter'] text-sm uppercase tracking-widest">
  <div class="grid grid-cols-1 md:grid-cols-4 gap-12 max-w-7xl mx-auto">
    <div class="space-y-6">
      <span class="text-lg font-bold text-[#e5e1e4]">G-Store</span>
      <p class="text-[#9d8ba0] normal-case tracking-normal max-w-xs leading-relaxed">High-performance gaming peripherals curated for those who demand excellence from their setup.</p>
      <div class="flex gap-4">
        <a class="w-10 h-10 rounded-full border border-outline-variant/30 flex items-center justify-center text-outline hover:text-primary hover:border-primary transition-all" href="#">
          <span class="material-symbols-outlined text-xl">share</span>
        </a>
        <a class="w-10 h-10 rounded-full border border-outline-variant/30 flex items-center justify-center text-outline hover:text-primary hover:border-primary transition-all" href="#">
          <span class="material-symbols-outlined text-xl">rss_feed</span>
        </a>
      </div>
    </div>
    <div class="flex flex-col gap-4">
      <span class="text-[#bc00ff] font-bold mb-2">Shop</span>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="<?php echo e(route('pc')); ?>">Keyboards</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="<?php echo e(route('pc')); ?>">Mice</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="<?php echo e(route('pc')); ?>">Headsets</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="<?php echo e(route('pc')); ?>">Chairs</a>
    </div>
    <div class="flex flex-col gap-4">
      <span class="text-[#bc00ff] font-bold mb-2">Support</span>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="<?php echo e(route('contact')); ?>">Support</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Shipping</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Terms</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Returns</a>
    </div>
    <div class="flex flex-col gap-4">
      <span class="text-[#bc00ff] font-bold mb-2">Legal</span>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Privacy Policy</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Cookie Policy</a>
      <a class="text-[#9d8ba0] hover:text-[#ebb2ff] hover:translate-x-1 transition-all" href="#">Warranty</a>
    </div>
  </div>
  <div class="max-w-7xl mx-auto mt-16 pt-8 border-t border-outline-variant/10 text-center text-[#9d8ba0]">© 2026 G-Store. Made By Ahmed Mohamed.</div>
</footer>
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
</html>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/home.blade.php ENDPATH**/ ?>