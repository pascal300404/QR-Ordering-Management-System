<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <title>Pembayaran - 7°Celcius</title>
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
            <h1 class="font-title-md text-title-md text-primary">Status Pembayaran</h1>
            <div class="ml-auto bg-secondary-container/50 px-3 py-1 rounded-full">
                <span class="font-label-bold text-label-bold text-on-secondary-container">MEJA {{ str_pad($order->table->table_number, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </header>

    <main class="relative pt-16 min-h-screen bg-surface pb-safe">
        <div class="flex flex-col w-full relative">
            <div class="px-gutter pt-container-margin pb-stack-lg flex flex-col gap-stack-lg max-w-md mx-auto w-full">
                
                <!-- Status Header -->
                <div class="text-center flex flex-col items-center mt-4">
                    <div class="w-16 h-16 rounded-full bg-primary-container/30 flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined text-primary text-[36px]">hourglass_empty</span>
                    </div>
                    <h2 class="font-headline-lg-mobile text-2xl font-bold text-primary">Menunggu Pembayaran</h2>
                    <p class="text-xs text-outline mt-1 font-semibold">Pesanan #{{ $order->order_number }}</p>
                </div>

                <!-- Total Amount due -->
                <div class="bg-surface-container-low border border-outline-variant/40 rounded-3xl p-6 text-center shadow-sm">
                    <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Total Yang Harus Dibayar</span>
                    <h3 class="font-display-lg text-3xl font-bold text-secondary">Rp{{ number_format($order->total_price, 0, ',', '.') }}</h3>
                </div>

                <!-- Cash instruction -->
                @if($order->payment_method === 'cash')
                    <div class="bg-green-50 border border-green-200 rounded-3xl p-6 flex flex-col items-center gap-3 text-center">
                        <span class="material-symbols-outlined text-green-600 text-[48px]">storefront</span>
                        <h4 class="font-bold text-green-800 text-lg">Bayar Langsung di Kasir</h4>
                        <p class="text-xs text-green-700 leading-relaxed">
                            Silakan kunjungi meja kasir dan tunjukkan nomor pesanan di bawah ini untuk menyelesaikan pembayaran pesanan Anda.
                        </p>
                        
                        <div class="w-full bg-white rounded-2xl p-4 border border-green-150 text-left flex flex-col gap-2 mt-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-outline">Pemesan:</span>
                                <span class="font-bold text-on-surface">{{ $order->customer_name }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-outline">Meja:</span>
                                <span class="font-bold text-on-surface">Meja {{ $order->table->table_number }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-outline">No Pesanan:</span>
                                <span class="font-bold text-primary">#{{ $order->order_number }}</span>
                            </div>
                        </div>

                        <a href="{{ route('customer.status', ['order_number' => $order->order_number]) }}" class="w-full bg-secondary text-on-secondary py-3.5 rounded-full font-bold text-sm shadow-md hover:bg-secondary/90 transition-all text-decoration-none mt-4 block">
                            Pantau Status Pesanan
                        </a>
                    </div>

                <!-- Bank transfer instruction -->
                @elseif($order->payment_method === 'transfer')
                    <div class="bg-surface-container-low border border-surface-dim rounded-3xl p-5 flex flex-col gap-4">
                        <h3 class="font-title-md text-sm text-primary font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">account_balance</span>
                            Rekening Bank Cafe
                        </h3>
                        
                        <div class="bg-surface-container rounded-2xl p-4 flex flex-col gap-2 border border-surface-dim">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-outline">Bank:</span>
                                <span class="font-bold text-primary">BCA</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-outline">Nomor Rekening:</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-on-surface" id="acc_number">7712345678</span>
                                    <button type="button" onclick="copyText('acc_number')" class="text-xs text-secondary font-bold hover:underline flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[14px]">content_copy</span> Copy
                                    </button>
                                </div>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-outline">Atas Nama:</span>
                                <span class="font-bold text-on-surface">7°Celcius Cafe</span>
                            </div>
                        </div>

                        <!-- Upload proof of transfer -->
                        <form action="{{ route('customer.payment.upload', ['order_number' => $order->order_number]) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 mt-2">
                            @csrf
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-xs font-bold" for="proof_of_payment">Upload Bukti Transfer</label>
                                <input type="file" name="proof_of_payment" id="proof_of_payment" accept="image/*" required class="w-full bg-surface-container rounded-xl p-3 font-body-sm text-xs border border-surface-dim focus:outline-none focus:ring-1 focus:ring-secondary file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:opacity-90">
                                <span class="text-[10px] text-outline">Format file: JPG, PNG. Maksimal 2MB.</span>
                            </div>

                            <button type="submit" class="w-full bg-secondary hover:bg-secondary/90 text-on-secondary py-3.5 rounded-full font-bold text-sm shadow-md transition-all">
                                Kirim Bukti Transfer
                            </button>
                        </form>
                    </div>

                    <div class="text-center mt-2">
                        <a href="{{ route('customer.status', ['order_number' => $order->order_number]) }}" class="text-xs text-outline hover:underline">
                            Saya akan upload nanti / Pantau Pesanan
                        </a>
                    </div>

                <!-- QRIS instruction -->
                @elseif($order->payment_method === 'qris')
                    <div class="bg-surface-container-low border border-surface-dim rounded-3xl p-5 flex flex-col gap-4 items-center">
                        <h3 class="font-title-md text-sm text-primary font-bold flex items-center gap-2 self-start">
                            <span class="material-symbols-outlined text-secondary">qr_code_2</span>
                            QRIS Cafe
                        </h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed text-center">
                            Silakan scan QRIS berikut melalui aplikasi dompet digital Anda (GoPay, OVO, DANA, LinkAja) atau Mobile Banking.
                        </p>
                        
                        <!-- QRIS code image -->
                        <div class="bg-white p-4 border border-outline-variant/35 rounded-3xl shadow-sm flex flex-col items-center gap-2">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=qris-simulate-pay-7celcius-amount-{{ $order->total_price }}" alt="QRIS QR Code" class="w-48 h-48">
                            <span class="text-[10px] font-bold text-error uppercase tracking-wider flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">qr_code_scanner</span> QRIS STATIS
                            </span>
                        </div>

                        <!-- Upload proof of QRIS -->
                        <form action="{{ route('customer.payment.upload', ['order_number' => $order->order_number]) }}" method="POST" enctype="multipart/form-data" class="w-full flex flex-col gap-4 mt-2">
                            @csrf
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-xs font-bold" for="proof_of_payment">Upload Bukti Pembayaran QRIS</label>
                                <input type="file" name="proof_of_payment" id="proof_of_payment" accept="image/*" required class="w-full bg-surface-container rounded-xl p-3 font-body-sm text-xs border border-surface-dim focus:outline-none focus:ring-1 focus:ring-secondary file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:opacity-90">
                                <span class="text-[10px] text-outline">Format file: JPG, PNG. Maksimal 2MB.</span>
                            </div>

                            <button type="submit" class="w-full bg-secondary hover:bg-secondary/90 text-on-secondary py-3.5 rounded-full font-bold text-sm shadow-md transition-all">
                                Kirim Bukti Pembayaran
                            </button>
                        </form>
                    </div>

                    <div class="text-center mt-2">
                        <a href="{{ route('customer.status', ['order_number' => $order->order_number]) }}" class="text-xs text-outline hover:underline">
                            Saya akan upload nanti / Pantau Pesanan
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </main>

    <script>
        function copyText(elementId) {
            const textToCopy = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(textToCopy).then(() => {
                alert('Nomor rekening disalin: ' + textToCopy);
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        }
    </script>
</body>
</html>
