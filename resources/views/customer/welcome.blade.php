<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Selamat Datang - 7°Celcius</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = { 
            darkMode: 'class', 
            theme: { 
                extend: { 
                    colors: { 
                        'on-secondary': '#ffffff', 
                        'outline-variant': '#d3c3bd', 
                        'tertiary-fixed-dim': '#82d3de', 
                        'on-surface-variant': '#4f4540', 
                        'on-secondary-fixed': '#2c1600', 
                        'surface-container-highest': '#e3e2e0', 
                        'on-tertiary-fixed': '#001f23', 
                        'surface-container': '#efeeeb', 
                        'surface': '#faf9f6', 
                        'inverse-primary': '#dec1b3', 
                        'on-primary': '#ffffff', 
                        'on-tertiary': '#ffffff', 
                        'on-primary-container': '#aa9084', 
                        'on-error': '#ffffff', 
                        'on-tertiary-container': '#4fa2ac', 
                        'on-surface': '#1a1c1a', 
                        'error': '#ba1a1a', 
                        'error-container': '#ffdad6', 
                        'primary': '#25160e', 
                        'background': '#faf9f6', 
                        'surface-container-lowest': '#ffffff', 
                        'secondary-fixed': '#ffdcbd', 
                        'on-background': '#1a1c1a', 
                        'tertiary': '#001d21', 
                        'primary-fixed-dim': '#dec1b3', 
                        'on-primary-fixed-variant': '#574238', 
                        'surface-tint': '#705a4f', 
                        'surface-container-high': '#e9e8e5', 
                        'primary-container': '#3c2a21', 
                        'secondary-fixed-dim': '#f0bd8b', 
                        'on-tertiary-fixed-variant': '#004f56', 
                        'inverse-surface': '#2f312f', 
                        'on-primary-fixed': '#281810', 
                        'tertiary-fixed': '#9ff0fb', 
                        'inverse-on-surface': '#f2f1ee', 
                        'secondary': '#7d562d', 
                        'surface-container-low': '#f4f3f1', 
                        'surface-dim': '#dbdad7', 
                        'surface-bright': '#faf9f6', 
                        'on-error-container': '#93000a', 
                        'secondary-container': '#ffca98', 
                        'tertiary-container': '#003439', 
                        'primary-fixed': '#fbdcce', 
                        'outline': '#81756f', 
                        'on-secondary-fixed-variant': '#623f18', 
                        'on-secondary-container': '#7a532a', 
                        'surface-variant': '#e3e2e0' 
                    }, 
                    borderRadius: { 
                        'DEFAULT': '0.25rem', 
                        'lg': '0.5rem', 
                        'xl': '0.75rem', 
                        'full': '9999px' 
                    }, 
                    spacing: { 
                        'stack-md': '12px', 
                        'stack-sm': '4px', 
                        'stack-lg': '24px', 
                        'base': '8px', 
                        'gutter': '16px', 
                        'container-margin': '20px', 
                        'section-padding': '40px' 
                    }, 
                    fontFamily: { 
                        'headline-lg-mobile': ['Libre Caslon Text'], 
                        'body-sm': ['Plus Jakarta Sans'], 
                        'display-lg': ['Libre Caslon Text'], 
                        'headline-lg': ['Libre Caslon Text'], 
                        'title-md': ['Plus Jakarta Sans'], 
                        'body-lg': ['Plus Jakarta Sans'], 
                        'label-bold': ['Plus Jakarta Sans'] 
                    } 
                } 
            } 
        }
    </script>
</head>
<body class="bg-surface min-h-screen pt-safe pb-safe">
    <main class="relative w-full">
        <div class="flex flex-col w-full relative">
            <!-- Hero Image Section -->
            <div class="relative w-full aspect-[4/5] md:aspect-[16/9] bg-cover bg-center" data-alt="A warm, inviting, high-contrast close-up photograph of a perfectly poured latte art on a rustic wooden cafe table. Soft natural morning light streaming through a nearby window, illuminating the steam rising from the cup. Cinematic depth of field, warm espresso browns and creamy latte tones." style="background-image: url('https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&q=80&w=1200')">
                <!-- Gradient overlay for smooth transition to content -->
                <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/20 to-transparent"></div>
            </div>
            
            <!-- Main Content Area -->
            <div class="flex flex-col items-center justify-center px-container-margin -mt-section-padding relative z-10 text-center pb-32">
                <!-- Logo -->
                <div class="w-32 h-32 rounded-full shadow-xl bg-surface p-2 mb-stack-lg relative overflow-hidden flex items-center justify-center border border-outline-variant">
                    <img alt="7°Celcius Logo" class="w-full h-full object-cover rounded-full" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCfvQNNeqXvt-HPkdWBx9PwguQWEXDHy7dLFWR1fa1LKb-W8HZJtJRf8GkHImYf55L-2Dl1bGmrV-Ig0k3Mfq7R7InrJ8F6Gl7njKTW4nu_ch5npfr1uSUYDIR96sI5k_ydmQ_k_IKNxAHtd_l3R2gD6qLTeb5V4baLwyeXpP-djs0eaglJUU6xGo2GPzZzSgoVBTfhCG_uTQl8Nf8zCfTdEpgPNQowXOw-eNncWPv3OfuWohKhorQ5Q"/>
                </div>
                
                <!-- Typography -->
                <div class="flex flex-col gap-stack-sm mb-stack-md">
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface text-4xl font-bold">Selamat datang!</h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant">Anda berada di</p>
                </div>
                
                <div class="bg-primary-container px-stack-lg py-stack-md rounded-2xl shadow-sm mb-stack-lg">
                    <h2 class="font-display-lg text-display-lg text-on-primary-container text-3xl font-bold">Meja {{ str_pad($tableNumber, 2, '0', STR_PAD_LEFT) }}</h2>
                </div>
                
                <p class="font-body-lg text-body-lg text-outline max-w-[280px]">
                    Silakan pilih menu yang ingin dipesan. Pesanan akan diantar langsung ke meja Anda.
                </p>
            </div>
            
            <!-- Sticky Bottom CTA -->
            <div class="fixed bottom-0 left-0 w-full p-container-margin pb-safe z-50">
                <div class="absolute inset-0 bg-surface/80 backdrop-blur-md pointer-events-none"></div>
                <div class="relative w-full max-w-md mx-auto">
                    <a href="{{ route('customer.menu') }}" class="w-full flex items-center justify-center gap-base bg-primary text-on-primary font-title-md text-title-md py-4 rounded-full shadow-xl hover:bg-on-primary-fixed-variant transition-colors duration-300 group text-decoration-none">
                        Mulai Pesan
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
