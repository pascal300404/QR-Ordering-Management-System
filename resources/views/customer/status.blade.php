<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Track Order #{{ $order->order_number }} - 7°Celcius</title>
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
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>
<body class="bg-surface font-body-lg text-on-surface">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 glass bg-surface/80 shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe">
        <div class="h-20 px-container-margin flex items-center justify-between">
            <div class="flex items-center gap-stack-md">
                <img alt="7°Celcius Logo" class="h-8 w-auto object-contain rounded-full border border-outline-variant/30" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCfvQNNeqXvt-HPkdWBx9PwguQWEXDHy7dLFWR1fa1LKb-W8HZJtJRf8GkHImYf55L-2Dl1bGmrV-Ig0k3Mfq7R7InrJ8F6Gl7njKTW4nu_ch5npfr1uSUYDIR96sI5k_ydmQ_k_IKNxAHtd_l3R2gD6qLTeb5V4baLwyeXpP-djs0eaglJUU6xGo2GPzZzSgoVBTfhCG_uTQl8Nf8zCfTdEpgPNQowXOw-eNncWPv3OfuWohKhorQ5Q"/>
                <div class="flex flex-col">
                    <span class="font-label-bold text-label-bold uppercase tracking-wider text-secondary">7°Celcius</span>
                    <span class="font-title-md text-title-md text-primary">My Orders</span>
                </div>
            </div>
            <div class="flex items-center gap-stack-md">
                <div class="bg-secondary-container px-3 py-1 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-on-secondary-container">table_restaurant</span>
                    <span class="font-label-bold text-label-bold text-on-secondary-container">MEJA {{ str_pad($order->table->table_number, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
            </div>
        </div>
    </header>

    @php
        $statusTitle = '';
        $statusDesc = '';
        $statusImage = '';

        switch($order->status) {
            case 'pending':
                $statusTitle = 'Menunggu Antrean';
                $statusDesc = 'Pesanan Anda telah diterima dan sedang mengantre di kasir.';
                $statusImage = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=600';
                break;
            case 'waiting_payment':
                $statusTitle = 'Menunggu Pembayaran';
                $statusDesc = 'Pesanan menunggu pembayaran diselesaikan agar dapat dikerjakan.';
                $statusImage = 'https://images.unsplash.com/photo-1556742044-3c52d6e88c62?auto=format&fit=crop&w=600';
                break;
            case 'paid':
                $statusTitle = 'Pembayaran Berhasil';
                $statusDesc = 'Pembayaran terkonfirmasi. Pesanan masuk antrean dapur.';
                $statusImage = 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600';
                break;
            case 'processing':
                $statusTitle = 'Sedang Diproses';
                $statusDesc = 'Pesanan Anda sedang disiapkan dengan cermat oleh barista kami.';
                $statusImage = 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600';
                break;
            case 'ready':
                $statusTitle = 'Siap Disajikan';
                $statusDesc = 'Pesanan siap disajikan atau diambil di counter!';
                $statusImage = 'https://images.unsplash.com/photo-1507133750040-4a8f57021571?auto=format&fit=crop&w=600';
                break;
            case 'completed':
                $statusTitle = 'Selesai';
                $statusDesc = 'Pesanan selesai disajikan. Terima kasih atas kunjungan Anda!';
                $statusImage = 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=600';
                break;
            case 'cancelled':
                $statusTitle = 'Dibatalkan';
                $statusDesc = 'Pesanan Anda telah dibatalkan oleh kasir/admin.';
                $statusImage = 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600';
                break;
        }

        // Timeline Step States
        $step1_done = true;
        
        $step2_done = in_array($order->status, ['paid', 'processing', 'ready', 'completed']);
        $step2_active = ($order->status === 'waiting_payment');
        
        $step3_done = in_array($order->status, ['processing', 'ready', 'completed']);
        $step3_active = ($order->status === 'paid');
        
        $step4_done = in_array($order->status, ['ready', 'completed']);
        $step4_active = ($order->status === 'processing');
        
        $step5_done = ($order->status === 'completed');
        $step5_active = ($order->status === 'ready');
        
        $step6_done = ($order->status === 'completed');
    @endphp

    <main class="relative pt-20 pb-24 min-h-screen bg-surface">
        <div class="flex flex-col w-full pb-section-padding max-w-md mx-auto">
            
            <!-- Alert Warning if Transfer unpaid -->
            @if(in_array($order->status, ['pending', 'waiting_payment']))
                @if($order->payment_method !== 'cash' && !$order->latestPayment)
                    <div class="mx-container-margin mt-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-3xl p-5 shadow-sm flex flex-col gap-2">
                        <span class="font-bold text-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-amber-600 text-[18px]">warning</span>
                            Bukti Pembayaran Belum Diupload
                        </span>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            Silakan unggah bukti transfer/pembayaran Anda agar kasir dapat memverifikasi dan melanjutkan pesanan Anda ke dapur.
                        </p>
                        <a href="{{ route('customer.payment', ['order_number' => $order->order_number]) }}" class="font-bold text-xs text-secondary hover:underline flex items-center gap-0.5 mt-1.5">
                            Upload Bukti Pembayaran <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </a>
                    </div>
                @endif
            @endif

            <div class="px-container-margin py-stack-lg flex flex-col gap-stack-md">
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-primary">Status Pesanan #{{ substr($order->order_number, -5) }}</h1>
                <div class="flex justify-between items-center bg-surface-container p-gutter rounded-xl border border-surface-dim">
                    <div class="flex flex-col">
                        <span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Meja</span>
                        <span class="font-title-md text-title-md text-primary">{{ str_pad($order->table->table_number, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Total</span>
                        <span class="font-title-md text-title-md text-primary">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Main Status Card -->
            <div class="px-container-margin py-stack-md flex flex-col items-center">
                <img class="w-full h-48 object-cover rounded-[24px] shadow-sm mb-stack-lg border border-surface-dim" src="{{ $statusImage }}"/>
                <h2 class="font-title-md text-title-md text-primary text-center mb-stack-sm font-bold">{{ $statusTitle }}</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant text-center mb-6 max-w-[280px]">{{ $statusDesc }}</p>
            </div>

            <!-- Dynamic Timeline -->
            <div class="px-container-margin mb-8">
                <div class="relative flex flex-col gap-stack-lg">
                    <!-- Line connecting checkpoints -->
                    <div class="absolute left-[19px] top-4 bottom-4 w-[2px] bg-surface-variant/40 z-0"></div>

                    <!-- Step 1: Pesanan Dibuat -->
                    <div class="relative z-10 flex items-start gap-gutter">
                        <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center shrink-0 shadow-sm border border-surface-dim">
                            <span class="material-symbols-outlined text-on-secondary-container text-[20px] font-bold">check</span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Pesanan Dibuat</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $order->created_at->format('H:i A') }}</span>
                        </div>
                    </div>

                    <!-- Step 2: Pembayaran -->
                    <div class="relative z-10 flex items-start gap-gutter {{ !$step2_done && !$step2_active ? 'opacity-50' : '' }}">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm border border-surface-dim {{ $step2_done ? 'bg-secondary-container text-on-secondary-container' : ($step2_active ? 'bg-tertiary-container ring-4 ring-tertiary-fixed-dim/20 animate-pulse text-on-tertiary-container' : 'bg-surface-container-highest text-on-surface-variant') }}">
                            <span class="material-symbols-outlined text-[20px]">
                                {{ $step2_done ? 'check' : 'payments' }}
                            </span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Pembayaran</span>
                            @if($step2_done)
                                <span class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $order->updated_at->format('H:i A') }}</span>
                            @else
                                <span class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $step2_active ? 'Saat ini' : '' }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Step 3: Antrean Dapur (Diproses) -->
                    <div class="relative z-10 flex items-start gap-gutter {{ !$step3_done && !$step3_active ? 'opacity-50' : '' }}">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm border border-surface-dim {{ $step3_done ? 'bg-secondary-container text-on-secondary-container' : ($step3_active ? 'bg-tertiary-container ring-4 ring-tertiary-fixed-dim/20 animate-pulse text-on-tertiary-container' : 'bg-surface-container-highest text-on-surface-variant') }}">
                            <span class="material-symbols-outlined text-[20px]">
                                {{ $step3_done ? 'check' : 'coffee_maker' }}
                            </span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Diproses</span>
                            @if($step3_active)
                                <span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Masuk antrean dapur</span>
                            @endif
                        </div>
                    </div>

                    <!-- Step 4: Sedang Disiapkan (Barista) -->
                    <div class="relative z-10 flex items-start gap-gutter {{ !$step4_done && !$step4_active ? 'opacity-50' : '' }}">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm border border-surface-dim {{ $step4_done ? 'bg-secondary-container text-on-secondary-container' : ($step4_active ? 'bg-tertiary-container ring-4 ring-tertiary-fixed-dim/20 animate-pulse text-on-tertiary-container' : 'bg-surface-container-highest text-on-surface-variant') }}">
                            <span class="material-symbols-outlined text-[20px]">
                                {{ $step4_done ? 'check' : 'kitchen' }}
                            </span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Sedang Disiapkan</span>
                            @if($step4_active)
                                <span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Barista sedang menyiapkan</span>
                            @endif
                        </div>
                    </div>

                    <!-- Step 5: Siap Diambil -->
                    <div class="relative z-10 flex items-start gap-gutter {{ !$step5_done && !$step5_active ? 'opacity-50' : '' }}">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm border border-surface-dim {{ $step5_done ? 'bg-secondary-container text-on-secondary-container' : ($step5_active ? 'bg-tertiary-container ring-4 ring-tertiary-fixed-dim/20 animate-pulse text-on-tertiary-container' : 'bg-surface-container-highest text-on-surface-variant') }}">
                            <span class="material-symbols-outlined text-[20px]">
                                {{ $step5_done ? 'check' : 'takeout_dining' }}
                            </span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Siap Diambil</span>
                            @if($step5_active)
                                <span class="font-body-sm text-body-sm text-on-surface-variant mt-1 animate-bounce">Silakan ambil di counter</span>
                            @endif
                        </div>
                    </div>

                    <!-- Step 6: Selesai -->
                    <div class="relative z-10 flex items-start gap-gutter {{ !$step6_done ? 'opacity-50' : '' }}">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm border border-surface-dim {{ $step6_done ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container-highest text-on-surface-variant' }}">
                            <span class="material-symbols-outlined text-[20px]">done_all</span>
                        </div>
                        <div class="flex flex-col pt-2">
                            <span class="font-title-md text-title-md text-primary leading-none font-semibold">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items List -->
            <div class="px-container-margin">
                <h3 class="font-title-md text-title-md text-primary mb-stack-md font-bold">Rincian Pesanan</h3>
                <div class="bg-surface-container rounded-xl p-gutter flex flex-col gap-stack-md border border-surface-dim">
                    @foreach($order->orderItems as $item)
                        <div class="flex justify-between items-start border-b border-surface-container-high pb-2.5 last:border-none last:pb-0">
                            <div class="flex gap-3">
                                <span class="font-label-bold text-label-bold text-secondary bg-secondary-fixed/50 px-2 py-1 rounded h-fit">
                                    {{ $item->quantity }}x
                                </span>
                                <div class="flex flex-col">
                                    <span class="font-body-lg text-body-lg text-primary font-semibold leading-tight">{{ $item->menu->name }}</span>
                                    @if($item->notes)
                                        <span class="font-body-sm text-xs text-secondary mt-0.5 flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-[12px]">chat_bubble_outline</span> "{{ $item->notes }}"
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <span class="font-body-lg text-body-lg text-primary font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status refreshing footer text -->
            <div class="text-center text-outline/80 text-xs py-6 flex items-center justify-center gap-1.5 mt-4">
                <span class="material-symbols-outlined animate-spin text-[16px]">sync</span>
                Memantau pesanan Anda setiap 10 detik...
            </div>
        </div>
    </main>

    <!-- Bottom Navigation Bar -->
    <nav class="fixed bottom-0 w-full z-50 pb-safe glass bg-surface/90 shadow-[0_-1px_12px_rgba(0,0,0,0.04)]">
        <div class="h-16 flex items-center justify-around px-container-margin">
            <a class="flex flex-col items-center justify-center gap-1 text-on-surface-variant transition-colors min-w-[64px] text-decoration-none" href="{{ route('customer.menu') }}">
                <span class="material-symbols-outlined">restaurant_menu</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Menu</span>
            </a>
            <a class="flex flex-col items-center justify-center gap-1 text-on-surface-variant transition-colors min-w-[64px] text-decoration-none" href="#" onclick="event.preventDefault(); document.location.href='{{ route('customer.menu') }}?search=';">
                <span class="material-symbols-outlined">search</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Cari</span>
            </a>
            <a aria-current="page" class="flex flex-col items-center justify-center gap-1 transition-colors min-w-[64px] text-primary font-bold text-decoration-none" href="#">
                <span class="material-symbols-outlined">receipt_long</span>
                <span class="font-label-bold text-[10px] uppercase font-bold tracking-wider">Orders</span>
            </a>
        </div>
    </nav>
</body>
</html>
