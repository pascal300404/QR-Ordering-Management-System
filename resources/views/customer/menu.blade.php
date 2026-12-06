<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Menu - 7°Celcius</title>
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
                overscroll-behavior-y: contain; 
            } 
            .pb-safe { 
                padding-bottom: env(safe-area-inset-bottom, 0px); 
            } 
            .pt-safe { 
                padding-top: env(safe-area-inset-top, 0px); 
            } 
        } 
        .glass { 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-surface font-body-lg text-on-surface">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 glass bg-surface/80 shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-20 px-container-margin flex items-center justify-between">
            <div class="flex items-center gap-stack-md">
                <!-- Coffee Logo Icon -->
                <img alt="7°Celcius Logo" class="h-10 w-auto object-contain rounded-full border border-outline-variant/30" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCfvQNNeqXvt-HPkdWBx9PwguQWEXDHy7dLFWR1fa1LKb-W8HZJtJRf8GkHImYf55L-2Dl1bGmrV-Ig0k3Mfq7R7InrJ8F6Gl7njKTW4nu_ch5npfr1uSUYDIR96sI5k_ydmQ_k_IKNxAHtd_l3R2gD6qLTeb5V4baLwyeXpP-djs0eaglJUU6xGo2GPzZzSgoVBTfhCG_uTQl8Nf8zCfTdEpgPNQowXOw-eNncWPv3OfuWohKhorQ5Q"/>
                <div class="flex flex-col">
                    <span class="font-label-bold text-label-bold uppercase tracking-wider text-secondary">7°Celcius</span>
                    <span class="font-title-md text-title-md text-primary">Menu</span>
                </div>
            </div>
            <div class="flex items-center gap-stack-md">
                <div class="bg-secondary-container px-3 py-1 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-on-secondary-container">table_restaurant</span>
                    <span class="font-label-bold text-label-bold text-on-secondary-container">MEJA {{ session('table_number', '01') }}</span>
                </div>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
            </div>
        </div>
    </header>

    <main class="relative pt-20 pb-24 min-h-screen bg-surface">
        <div class="flex flex-col w-full pb-32">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mx-container-margin mt-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
                    <span class="flex items-center gap-2 font-semibold text-sm">
                        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                        {{ session('success') }}
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>
            @endif

            <!-- Search Section -->
            <form action="{{ route('customer.menu') }}" method="GET" class="px-container-margin pt-stack-lg pb-stack-md">
                @if(request('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-outline">search</span>
                    </div>
                    <input name="search" value="{{ request('search') }}" class="w-full bg-surface-container rounded-full py-3 pl-12 pr-4 font-body-lg text-on-surface-variant focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-outline shadow-sm transition-all" placeholder="Cari menu..." type="text"/>
                    @if(request('search'))
                        <a href="{{ route('customer.menu', request()->except('search')) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <span class="material-symbols-outlined text-outline hover:text-on-surface">close</span>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Category Tabs -->
            <div class="px-container-margin py-stack-md overflow-x-auto no-scrollbar pb-2">
                <div class="flex gap-stack-sm min-w-max">
                    <a href="{{ route('customer.menu', request()->only('search')) }}" class="px-6 py-2 rounded-full font-label-bold text-label-bold text-decoration-none {{ !request('category_id') ? 'bg-primary text-on-primary shadow-md' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors' }}">Semua</a>
                    @foreach($categories as $category)
                        <a href="{{ route('customer.menu', array_merge(request()->only('search'), ['category_id' => $category->id])) }}" class="px-6 py-2 rounded-full font-label-bold text-label-bold text-decoration-none {{ request('category_id') == $category->id ? 'bg-primary text-on-primary shadow-md' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors' }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>

            <!-- Menu Grid -->
            <div class="px-container-margin pt-stack-md grid grid-cols-1 gap-stack-lg">
                @forelse($menus as $menu)
                    @php
                        $isSoldOut = ($menu->status !== 'available' || $menu->stock <= 0);
                        $cartItem = $cart[$menu->id] ?? null;
                        $cartQty = $cartItem ? $cartItem['quantity'] : 0;
                    @endphp

                    <div class="bg-surface-container rounded-[24px] overflow-hidden shadow-[0_4px_30px_rgba(37,22,14,0.04)] relative {{ $isSoldOut ? 'opacity-60 grayscale-[40%]' : '' }}">
                        <!-- Sold Out overlay badge -->
                        @if($isSoldOut)
                            <div class="absolute inset-0 bg-surface/20 z-10 pointer-events-none flex items-center justify-center backdrop-blur-[1px]">
                                <div class="bg-error px-4 py-2 rounded-full shadow-lg transform -rotate-12">
                                    <span class="font-label-bold text-label-bold text-on-error uppercase tracking-widest">Sold Out</span>
                                </div>
                            </div>
                        @elseif($menu->stock <= 5)
                            <!-- Low stock warning badge -->
                            <div class="absolute top-4 left-4 z-10">
                                <div class="bg-error text-on-error px-3 py-1 rounded-xl shadow-sm">
                                    <span class="font-label-bold text-label-bold text-xs uppercase tracking-wider">Sisa {{ $menu->stock }}</span>
                                </div>
                            </div>
                        @elseif($menu->stock >= 15)
                            <!-- Best Seller Badge -->
                            <div class="absolute top-4 left-4 z-10">
                                <div class="bg-surface/80 backdrop-blur-md px-3 py-1 rounded-xl shadow-sm">
                                    <span class="font-label-bold text-label-bold text-primary text-[10px] tracking-wider uppercase">BEST SELLER</span>
                                </div>
                            </div>
                        @endif

                        <!-- Photo Header -->
                        <a href="{{ route('customer.product', $menu->id) }}" class="block h-48 w-full bg-cover bg-center cursor-pointer" style="background-image: url('{{ $menu->photo ?? 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600' }}')"></a>
                        
                        <div class="p-4 flex flex-col gap-2">
                            <a href="{{ route('customer.product', $menu->id) }}" class="block cursor-pointer text-decoration-none hover:opacity-95 transition-opacity">
                                <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface text-xl font-bold">{{ $menu->name }}</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-2">{{ $menu->description ?? 'Nikmati kesegaran racikan minuman khas 7°Celcius Cafe.' }}</p>
                            </a>
                            
                            <div class="flex justify-between items-end mt-2">
                                <span class="font-title-md text-title-md text-primary font-bold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                                
                                @if($isSoldOut)
                                    <!-- Disabled Add button -->
                                    <button class="w-11 h-11 rounded-full bg-surface-variant text-outline flex items-center justify-center cursor-not-allowed" disabled>
                                        <span class="material-symbols-outlined">add</span>
                                    </button>
                                @else
                                    <!-- Add button OR Qty Picker -->
                                    @if($cartQty > 0)
                                        <div class="flex items-center bg-surface border border-surface-dim rounded-full shadow-sm p-1">
                                            <form action="{{ route('customer.cart.update') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                                <input type="hidden" name="quantity" value="{{ $cartQty - 1 }}">
                                                <button type="submit" class="w-9 h-9 rounded-full text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors">
                                                    <span class="material-symbols-outlined text-[20px]">remove</span>
                                                </button>
                                            </form>
                                            <span class="font-title-md text-title-md text-primary px-3 w-8 text-center font-bold">{{ $cartQty }}</span>
                                            <form action="{{ route('customer.cart.update') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                                <input type="hidden" name="quantity" value="{{ $cartQty + 1 }}">
                                                <button type="submit" class="w-9 h-9 rounded-full text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors" {{ $menu->stock <= $cartQty ? 'disabled' : '' }}>
                                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <form action="{{ route('customer.cart.add') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="w-11 h-11 rounded-full bg-secondary text-on-secondary flex items-center justify-center shadow-sm hover:bg-secondary/90 transition-colors">
                                                <span class="material-symbols-outlined">add</span>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <span class="material-symbols-outlined text-outline text-[48px] mb-2">restaurant_menu</span>
                        <p class="font-bold text-on-surface-variant">Menu Tidak Ditemukan</p>
                        <p class="text-xs text-outline mt-1">Silakan cari menu dengan kata kunci lainnya.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sticky Bottom Cart -->
        @php
            $cartCount = 0;
            $cartTotal = 0;
            foreach($cart as $item) {
                $cartCount += $item['quantity'];
                $cartTotal += $item['price'] * $item['quantity'];
            }
        @endphp

        @if($cartCount > 0)
            <div class="fixed bottom-[88px] left-0 right-0 px-container-margin z-40 pointer-events-none">
                <div class="relative w-full max-w-md mx-auto pointer-events-auto">
                    <a href="{{ route('customer.cart') }}" class="bg-primary text-on-primary rounded-2xl p-4 shadow-xl flex items-center justify-between hover:bg-primary/95 transition-all text-decoration-none border border-primary-container">
                        <div class="flex flex-col">
                            <span class="font-body-sm text-[11px] text-on-primary/75 tracking-wider uppercase font-bold">{{ $cartCount }} Item</span>
                            <span class="font-title-md text-title-md font-bold text-lg">Rp{{ number_format($cartTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-label-bold text-label-bold uppercase tracking-wider text-xs font-bold">Lihat Keranjang</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </div>
                    </a>
                </div>
            </div>
        @endif
    </main>

    <!-- Bottom Navigation Bar -->
    <nav class="fixed bottom-0 w-full z-50 pb-safe glass bg-surface/90 shadow-[0_-1px_12px_rgba(0,0,0,0.04)]">
        <div class="h-16 flex items-center justify-around px-container-margin">
            <a class="flex flex-col items-center justify-center gap-1 transition-colors min-w-[64px] {{ Route::is('customer.menu') && !request('search') ? 'text-primary font-bold' : 'text-on-surface-variant' }} text-decoration-none" href="{{ route('customer.menu') }}">
                <span class="material-symbols-outlined">restaurant_menu</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Menu</span>
            </a>
            <a class="flex flex-col items-center justify-center gap-1 transition-colors min-w-[64px] {{ request('search') ? 'text-primary font-bold' : 'text-on-surface-variant' }} text-decoration-none" href="#" onclick="event.preventDefault(); document.querySelector('input[name=search]').focus();">
                <span class="material-symbols-outlined">search</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Cari</span>
            </a>
            <!-- Orders (My Orders) Status of Last placed order if exists in session -->
            <a class="flex flex-col items-center justify-center gap-1 text-on-surface-variant transition-colors min-w-[64px] text-decoration-none" href="{{ session('last_order_number') ? route('customer.status', session('last_order_number')) : '#' }}" onclick="if(!this.getAttribute('href') || this.getAttribute('href') === '#') { alert('Anda belum memiliki pesanan aktif.'); event.preventDefault(); }">
                <span class="material-symbols-outlined">receipt_long</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Orders</span>
            </a>
        </div>
    </nav>
</body>
</html>
