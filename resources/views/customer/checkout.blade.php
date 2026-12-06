<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Checkout - 7°Celcius</title>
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
            <h1 class="font-title-md text-title-md text-primary">Checkout</h1>
            <div class="ml-auto bg-secondary-container/50 px-3 py-1 rounded-full">
                <span class="font-label-bold text-label-bold text-on-secondary-container">MEJA {{ session('table_number', '01') }}</span>
            </div>
        </div>
    </header>

    <main class="relative pt-16 min-h-screen bg-surface pb-safe">
        <div class="flex flex-col w-full relative">
            <div class="px-gutter pt-container-margin pb-stack-lg flex flex-col gap-stack-lg">
                
                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                        <span class="flex items-center gap-2 font-semibold text-sm">
                            <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                            {{ session('success') }}
                        </span>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                        <span class="flex items-center gap-2 font-semibold text-sm">
                            <span class="material-symbols-outlined text-red-600 text-[18px]">error</span>
                            {{ session('error') }}
                        </span>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </div>
                @endif

                <!-- Cart Items -->
                <div class="flex flex-col gap-stack-md">
                    @foreach($cart as $item)
                        @php
                            $menuModel = \App\Models\Menu::find($item['id']);
                            $maxStock = $menuModel ? $menuModel->stock : 999;
                        @endphp
                        <div class="bg-surface-container-low rounded-xl p-stack-md flex gap-stack-md items-center shadow-sm relative overflow-hidden transition-all duration-300">
                            <div class="w-16 h-16 rounded-lg bg-surface-container-high shrink-0 overflow-hidden relative">
                                <img alt="{{ $item['name'] }}" class="w-full h-full object-cover" src="{{ $item['photo'] ?? 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=300' }}"/>
                            </div>
                            <div class="flex flex-col flex-grow min-w-0">
                                <h3 class="font-title-md text-title-md text-on-surface truncate">{{ $item['name'] }}</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $item['notes'] ? $item['notes'] : 'Tanpa catatan khusus' }}</p>
                                <p class="font-label-bold text-label-bold text-primary mt-1">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                            </div>
                            
                            <!-- Qty Control Forms -->
                            <div class="flex items-center bg-surface border border-surface-dim rounded-full shadow-sm p-1">
                                <form action="{{ route('customer.cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $item['id'] }}">
                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                    <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center text-primary bg-surface-container hover:bg-surface-container-highest transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">remove</span>
                                    </button>
                                </form>
                                <span class="font-title-md text-title-md text-on-surface w-8 text-center font-bold">{{ $item['quantity'] }}</span>
                                <form action="{{ route('customer.cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $item['id'] }}">
                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                    <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center text-on-secondary bg-secondary hover:bg-secondary-fixed transition-colors" {{ $item['quantity'] >= $maxStock ? 'disabled opacity-40 cursor-not-allowed' : '' }}>
                                        <span class="material-symbols-outlined text-[20px]">add</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Main Order Placement Form -->
                <form action="{{ route('customer.place-order') }}" method="POST" class="flex flex-col gap-stack-lg">
                    @csrf
                    
                    <!-- Customer Info Section -->
                    <div class="flex flex-col gap-stack-md bg-surface-container-low border border-surface-dim p-5 rounded-2xl shadow-sm">
                        <h3 class="font-title-md text-title-md text-primary font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">person_outline</span>
                            Informasi Pemesan
                        </h3>
                        
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-xs font-bold" for="customer_name">Nama Lengkap</label>
                            <input type="text" name="customer_name" id="customer_name" required class="w-full bg-surface-container rounded-xl p-3 font-body-lg text-body-lg text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-1 focus:ring-secondary border border-surface-dim transition-shadow" placeholder="Masukkan nama Anda (mis. Pascal)">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-xs font-bold" for="customer_phone">Nomor WhatsApp / HP</label>
                            <input type="tel" name="customer_phone" id="customer_phone" required class="w-full bg-surface-container rounded-xl p-3 font-body-lg text-body-lg text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-1 focus:ring-secondary border border-surface-dim transition-shadow" placeholder="Masukkan nomor HP aktif (mis. 08xxxxxxxx)">
                        </div>
                    </div>

                    <!-- Payment Method Section -->
                    <div class="flex flex-col gap-stack-md bg-surface-container-low border border-surface-dim p-5 rounded-2xl shadow-sm">
                        <h3 class="font-title-md text-title-md text-primary font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">account_balance_wallet</span>
                            Metode Pembayaran
                        </h3>

                        <div class="grid grid-cols-1 gap-3">
                            <!-- Cash Option -->
                            <label class="flex items-center gap-4 bg-surface-container rounded-2xl p-4 cursor-pointer hover:border-secondary transition-all border border-surface-dim">
                                <input type="radio" name="payment_method" value="cash" checked class="w-5 h-5 accent-secondary">
                                <span class="material-symbols-outlined text-green-600 bg-green-50 p-2 rounded-full">payments</span>
                                <div class="flex flex-col">
                                    <span class="font-bold text-sm text-on-surface">Cash (Tunai)</span>
                                    <span class="text-xs text-on-surface-variant">Bayar langsung di meja kasir</span>
                                </div>
                            </label>

                            <!-- Transfer Option -->
                            <label class="flex items-center gap-4 bg-surface-container rounded-2xl p-4 cursor-pointer hover:border-secondary transition-all border border-surface-dim">
                                <input type="radio" name="payment_method" value="transfer" class="w-5 h-5 accent-secondary">
                                <span class="material-symbols-outlined text-primary bg-primary-fixed-dim/20 p-2 rounded-full">account_balance</span>
                                <div class="flex flex-col">
                                    <span class="font-bold text-sm text-on-surface">Transfer Bank</span>
                                    <span class="text-xs text-on-surface-variant">Transfer via ATM / Mobile Banking</span>
                                </div>
                            </label>

                            <!-- QRIS Option -->
                            <label class="flex items-center gap-4 bg-surface-container rounded-2xl p-4 cursor-pointer hover:border-secondary transition-all border border-surface-dim">
                                <input type="radio" name="payment_method" value="qris" class="w-5 h-5 accent-secondary">
                                <span class="material-symbols-outlined text-error bg-error-container/30 p-2 rounded-full">qr_code_2</span>
                                <div class="flex flex-col">
                                    <span class="font-bold text-sm text-on-surface">QRIS</span>
                                    <span class="text-xs text-on-surface-variant">Scan QR code QRIS untuk membayar</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div class="flex flex-col gap-stack-sm">
                        <label class="font-title-md text-title-md text-on-surface font-bold" for="order-notes">Catatan Pesanan (Global)</label>
                        <div class="relative group">
                            <textarea name="notes" class="w-full bg-surface-container-low border border-surface-dim rounded-xl p-stack-md font-body-lg text-body-lg text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-1 focus:ring-secondary transition-shadow resize-none h-24" id="order-notes" placeholder="Contoh: Tolong disajikan bersamaan..."></textarea>
                            <span class="material-symbols-outlined absolute top-stack-md right-stack-md text-on-surface-variant/50 pointer-events-none">edit_note</span>
                        </div>
                    </div>

                    <!-- Summary Card -->
                    @php
                        $subtotal = 0;
                        foreach($cart as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                        $serviceFee = $subtotal * 0.05;
                        $taxFee = $subtotal * 0.10;
                        $totalPayment = $subtotal + $serviceFee + $taxFee;
                    @endphp
                    <div class="bg-primary-container rounded-xl p-stack-lg flex flex-col gap-stack-md shadow-md mb-32 relative overflow-hidden">
                        <!-- Decorative element -->
                        <div class="absolute -right-12 -top-12 w-40 h-40 bg-primary/10 rounded-full blur-2xl"></div>
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-body-lg text-body-lg text-on-primary-container">Subtotal</span>
                            <span class="font-title-md text-title-md text-on-primary-container">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-body-lg text-body-lg text-on-primary-container">Service (5%)</span>
                            <span class="font-body-lg text-body-lg text-on-primary-container">Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-body-lg text-body-lg text-on-primary-container">Tax (10%)</span>
                            <span class="font-body-lg text-body-lg text-on-primary-container">Rp {{ number_format($taxFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-[1px] w-full bg-on-primary-container/20 my-stack-sm relative z-10"></div>
                        <div class="flex justify-between items-end relative z-10">
                            <div class="flex flex-col">
                                <span class="font-label-bold text-label-bold text-on-primary-container/70 uppercase tracking-wider mb-1">Total Pembayaran</span>
                                <span class="font-display-lg text-[32px] leading-9 font-bold text-on-primary-container">Rp {{ number_format($totalPayment, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Bottom Bar Inside Form -->
                    <div class="fixed bottom-0 left-0 right-0 p-gutter bg-surface/90 backdrop-blur-md shadow-[0_-4px_24px_rgba(37,22,14,0.08)] pb-safe z-40">
                        <div class="relative w-full max-w-md mx-auto">
                            <button type="submit" class="w-full bg-secondary hover:bg-secondary/90 active:scale-[0.98] transition-all duration-200 text-on-secondary rounded-xl py-4 px-6 flex items-center justify-between shadow-lg group">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                                    <span class="font-title-md text-title-md font-bold text-left">Buat Pesanan & Bayar</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-title-md text-title-md font-bold">Rp {{ number_format($totalPayment, 0, ',', '.') }}</span>
                                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
