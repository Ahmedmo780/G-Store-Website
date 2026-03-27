<!DOCTYPE html>
<html class="dark" lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'G-Store')); ?></title>

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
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
            html {
                background: linear-gradient(135deg, #131315 0%, #1a1a1d 100%);
            }
            body {
                background: linear-gradient(135deg, #131315 0%, #1a1a1d 100%);
                color: #e5e1e4;
                font-family: 'Inter', sans-serif;
            }
            .gradient-text {
                background: linear-gradient(135deg, #ebb2ff 0%, #bc00ff 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .btn-primary {
                background: linear-gradient(135deg, #ebb2ff 0%, #bc00ff 100%);
                box-shadow: 0 0 15px rgba(235, 178, 255, 0.3);
            }
        </style>
    </head>
    <body class="min-h-screen antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-8">
                <a href="/" class="text-3xl font-bold font-headline gradient-text">
                    G-Store
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-10 bg-[#1c1b1e] border border-[#504255]/30 rounded-2xl shadow-2xl backdrop-blur-lg">
                <?php echo e($slot); ?>

            </div>

            <p class="mt-8 text-sm text-[#9d8ba0] text-center">
                © 2026 G-Store. High-Performance Gear.
            </p>
        </div>
    </body>
</html>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\G-Store\stitch_shopping_cart (1)\stitch_shopping_cart\g_store_full_site\backend\resources\views/layouts/guest.blade.php ENDPATH**/ ?>