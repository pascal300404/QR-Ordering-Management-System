<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>{{ $menu->name }} - 7°Celcius</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;700&amp;family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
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
                    }, 
                    fontSize: { 
                        'headline-lg-mobile': ['28px', { lineHeight: '36px', fontWeight: '600' }], 
                        'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }], 
                        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }], 
                        'headline-lg': ['32px', { lineHeight: '40px', fontWeight: '600' }], 
                        'title-md': ['20px', { lineHeight: '28px', fontWeight: '600' }], 
                        'body-lg': ['16px', { lineHeight: '24px', fontWeight: '400' }], 
                        'label-bold': ['12px', { lineHeight: '16px', letterSpacing: '0.05em', fontWeight: '700' }] 
                    } 
                } 
            } 
        }
    </script>
    <style>
        @layer base { 
            body { 
                -webkit-tap-highlight-color: transparent; 
            } 
            .pt-safe { 
                padding-top: env(safe-area-inset-top, 0px); 
            } 
            .pb-safe { 
                padding-bottom: env(safe-area-inset-bottom, 0px); 
            } 
        } 
        .glass { 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
        }
    </style>
</head>
<body class="bg-surface font-body-lg text-on-surface">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 glass bg-surface/80 shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-16 px-4 flex items-center gap-stack-md">
            <a href="{{ route('customer.menu') }}" class="w-11 h-11 flex items-center justify-center text-on-surface transition-active hover:bg-surface-container rounded-full text-decoration-none">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="font-title-md text-title-md text-primary">Detail Produk</h1>
            <div class="ml-auto bg-secondary-container/50 px-3 py-1 rounded-full">
                <span class="font-label-bold text-label-bold text-on-secondary-container">MEJA {{ str_pad($tableNumber, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </header>

    <main class="relative pt-16 min-h-screen bg-surface pb-safe">
        <form action="{{ route('customer.cart.add') }}" method="POST" class="flex flex-col w-full relative bg-surface">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            <input type="hidden" name="quantity" id="form-qty" value="1">

            <!-- Photo Banner -->
            <div class="w-full h-80 bg-cover bg-center" style="background-image: url('{{ $menu->photo ?? 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1200' }}')"></div>
            
            <!-- Details Container -->
            <div class="px-container-margin py-stack-lg flex flex-col gap-stack-lg -mt-6 bg-surface rounded-t-xl relative z-10">
                <div class="flex justify-between items-start w-full gap-gutter">
                    <div class="flex flex-col gap-stack-sm flex-1 min-w-0">
                        <h2 class="font-headline-lg-mobile text-headline-lg-mobile text-primary m-0 p-0 break-words line-clamp-2">{{ $menu->name }}</h2>
                        <p class="font-body-lg text-body-lg text-on-surface-variant m-0 p-0 line-clamp-3">{{ $menu->description ?? 'Nikmati kelezatan menu racikan khas cafe 7°Celcius.' }}</p>
                    </div>
                    <span class="font-title-md text-title-md text-primary m-0 p-0 whitespace-nowrap">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
                
                <div class="w-full h-px bg-surface-variant my-base"></div>
                
                <!-- Quantity Picker -->
                <div class="flex items-center justify-between gap-gutter w-full">
                    <span class="font-title-md text-title-md text-on-surface">Jumlah</span>
                    <div class="flex items-center bg-surface-container-high rounded-full p-1 shadow-sm border border-surface-dim">
                        <button type="button" onclick="updateQty(-1)" aria-label="Kurangi jumlah" class="w-11 h-11 rounded-full flex items-center justify-center text-on-surface-variant bg-surface-container-highest/0 active:bg-surface-variant transition-colors">
                            <span class="material-symbols-outlined text-2xl">remove</span>
                        </button>
                        <span id="qty-display" class="font-title-md text-title-md text-on-surface w-12 text-center select-none font-bold">1</span>
                        <button type="button" onclick="updateQty(1)" aria-label="Tambah jumlah" class="w-11 h-11 rounded-full flex items-center justify-center text-on-surface bg-surface-container-highest/0 active:bg-surface-variant transition-colors">
                            <span class="material-symbols-outlined text-2xl">add</span>
                        </button>
                    </div>
                </div>
                
                <div class="w-full h-px bg-surface-variant my-base"></div>
                
                <!-- Notes input -->
                <div class="flex flex-col gap-stack-sm w-full">
                    <label class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-xs font-bold" for="order-note">Catatan untuk pesanan</label>
                    <div class="relative w-full">
                        <textarea name="notes" class="w-full bg-surface-container rounded-lg p-4 font-body-lg text-body-lg text-on-surface placeholder-outline-variant outline-none focus:ring-2 focus:ring-secondary/50 transition-shadow resize-none h-28 border border-surface-dim" id="order-note" placeholder="Contoh: Less ice, manis sedang..."></textarea>
                        <span class="absolute right-4 bottom-4 font-body-sm text-body-sm text-outline-variant/75 text-xs">Opsional</span>
                    </div>
                </div>
            </div>
            
            <!-- Sticky Bottom CTA -->
            <div class="sticky bottom-0 left-0 w-full bg-surface/90 backdrop-blur-md px-container-margin py-gutter pb-[calc(1rem+env(safe-area-inset-bottom))] shadow-[0_-4px_24px_rgba(37,22,14,0.06)] z-20">
                @if($menu->status !== 'available' || $menu->stock <= 0)
                    <button type="button" disabled class="w-full bg-surface-variant text-outline font-title-md text-title-md py-4 px-6 rounded-full flex items-center justify-center shadow-sm cursor-not-allowed">
                        <span>Maaf, Menu Sedang Habis</span>
                    </button>
                @else
                    <button type="submit" class="w-full bg-secondary hover:bg-secondary/90 active:bg-secondary/80 text-on-secondary font-title-md text-title-md py-4 px-6 rounded-full flex items-center justify-between shadow-md transition-all active:scale-[0.98]">
                        <span class="font-bold">Tambah ke Keranjang</span>
                        <span id="total-price-display" class="font-bold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                    </button>
                @endif
            </div>
        </form>
    </main>

    <script>
        const pricePerUnit = {{ $menu->price }};
        const stock = {{ $menu->stock }};
        let currentQty = 1;

        function updateQty(amount) {
            let newQty = currentQty + amount;
            if (newQty < 1) return;
            if (newQty > stock) {
                alert('Batas stok maksimum tercapai (Tersedia: ' + stock + ')');
                return;
            }
            currentQty = newQty;
            document.getElementById('qty-display').innerText = currentQty;
            document.getElementById('form-qty').value = currentQty;
            
            // Update button total price
            const total = currentQty * pricePerUnit;
            document.getElementById('total-price-display').innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(total);
        }
    </script>
</body>
</html>
