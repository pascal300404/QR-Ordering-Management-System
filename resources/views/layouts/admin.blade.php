<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>7°Celcius Cafe - Portal Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary-fixed-variant": "#004c68",
                        "on-surface-variant": "#4e453d",
                        "on-error": "#ffffff",
                        "background": "#f5faff",
                        "status-cancelled": "#d32f2f",
                        "tertiary": "#002839",
                        "on-primary-fixed-variant": "#59422c",
                        "surface-container-low": "#eff4f9",
                        "on-surface": "#171c20",
                        "secondary-fixed": "#ffdcc4",
                        "secondary-container": "#fecaa5",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#795336",
                        "inverse-surface": "#2b3135",
                        "on-tertiary-container": "#01b0eb",
                        "inverse-primary": "#e1c1a4",
                        "status-pending": "#ffbf00",
                        "ice-blue": "#00b0eb",
                        "surface-bright": "#f5faff",
                        "outline-variant": "#d2c4ba",
                        "tertiary-container": "#003f57",
                        "surface-dim": "#d5dbdf",
                        "on-tertiary": "#ffffff",
                        "on-background": "#171c20",
                        "on-primary-container": "#bd9f83",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#ecf1f6",
                        "on-primary-fixed": "#291806",
                        "primary": "#33210d",
                        "surface-container-highest": "#dee3e8",
                        "on-secondary-fixed": "#2f1501",
                        "on-error-container": "#93000a",
                        "outline": "#80756c",
                        "secondary-fixed-dim": "#efbc98",
                        "primary-fixed": "#fedcbe",
                        "secondary": "#7c5639",
                        "on-tertiary-fixed": "#001e2c",
                        "tertiary-fixed-dim": "#7ad0ff",
                        "error-container": "#ffdad6",
                        "status-processing": "#0288d1",
                        "surface-container-lowest": "#ffffff",
                        "status-ready": "#008080",
                        "on-secondary-fixed-variant": "#613f24",
                        "surface-container": "#e9eef3",
                        "cream-surface": "#f5faff",
                        "primary-fixed-dim": "#e1c1a4",
                        "surface-container-high": "#e4e9ee",
                        "tertiary-fixed": "#c3e8ff",
                        "surface": "#f5faff",
                        "primary-container": "#4b3621",
                        "surface-variant": "#dee3e8",
                        "surface-tint": "#725a42",
                        "error": "#ba1a1a",
                        "status-paid": "#2e7d32"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "card-gap": "16px",
                        "touch-target": "48px",
                        "margin-edge": "32px",
                        "base": "8px",
                        "gutter": "24px",
                        "container-padding": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "headline-lg": ["Inter"],
                        "numeral-xl": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "display": ["Inter"],
                        "label-lg": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["20px", { "lineHeight": "30px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "44px", "fontWeight": "600" }],
                        "numeral-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "headline-md": ["24px", { "lineHeight": "34px", "fontWeight": "600" }],
                        "body-md": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "display": ["48px", { "lineHeight": "60px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0..1,0&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes scaleUp {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-scale-up {
            animation: scaleUp 0.15s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade-in {
            animation: fadeIn 0.2s ease-out forwards;
        }
        /* Custom scrollbar hiding */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-cream-surface font-body-md text-on-surface">

    <!-- Sidebar Navigation -->
    <aside class="fixed left-0 top-0 h-full w-24 bg-surface-container-lowest z-50 hidden md:flex flex-col items-center py-base shadow-[4px_0_24px_rgba(51,33,13,0.04)]">
        <div class="mb-gutter mt-base">
            <!-- Brand icon/logo -->
            <img src="{{ asset('images/logo.svg') }}" class="h-12 w-12 object-contain" alt="7°C Logo">
        </div>
        
        <nav class="flex flex-col gap-2 w-full px-2">
            @if(auth()->user()->role === 'manager')
                <!-- 1. Dashboard -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('manager.dashboard') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('manager.dashboard') }}">
                    <span class="material-symbols-outlined text-[28px]">dashboard</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Dashboard</span>
                </a>

                <!-- 2. Kategori -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('categories.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('categories.index') }}">
                    <span class="material-symbols-outlined text-[28px]">category</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Kategori</span>
                </a>

                <!-- 3. Menu -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('menus.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('menus.index') }}">
                    <span class="material-symbols-outlined text-[28px]">restaurant_menu</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Menu</span>
                </a>

                <!-- 4. Bahan Baku -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('ingredients.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('ingredients.index') }}">
                    <span class="material-symbols-outlined text-[28px]">inventory</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Bahan</span>
                </a>

                <!-- 5. Resep -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('recipes.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('recipes.index') }}">
                    <span class="material-symbols-outlined text-[28px]">menu_book</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Resep</span>
                </a>

                <!-- 6. HPP & Kelola Harga -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('pricing.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('pricing.index') }}">
                    <span class="material-symbols-outlined text-[28px]">calculate</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">HPP</span>
                </a>

                <!-- 7. Laporan Laba Kotor -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('reports.profit') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('reports.profit') }}">
                    <span class="material-symbols-outlined text-[28px]">bar_chart</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Laporan</span>
                </a>

                <!-- 8. Kelola Akun -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('manager.accounts') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('manager.accounts') }}">
                    <span class="material-symbols-outlined text-[28px]">manage_accounts</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Akun</span>
                </a>

                <!-- 9. Pengaturan Cafe -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('manager.settings') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('manager.settings') }}">
                    <span class="material-symbols-outlined text-[28px]">settings</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Setting</span>
                </a>
            @elseif(auth()->user()->role === 'admin')
                <!-- 1. Dashboard -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('admin.dashboard') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-[28px]">dashboard</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Dashboard</span>
                </a>

                <!-- 2. Pesanan -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('orders.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined text-[28px]">receipt_long</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Pesanan</span>
                </a>

                <!-- 3. Dapur (KDS) -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('admin.kds') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('admin.kds') }}">
                    <span class="material-symbols-outlined text-[28px]">soup_kitchen</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Dapur</span>
                </a>

                <!-- 4. Meja & QR Code -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('tables.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('tables.index') }}">
                    <span class="material-symbols-outlined text-[28px]">table_restaurant</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Meja</span>
                </a>

                <!-- 5. Menu Ketersediaan -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('menus.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('menus.index') }}">
                    <span class="material-symbols-outlined text-[28px]">restaurant_menu</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Menu</span>
                </a>

                <!-- 6. Stok Bahan -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('admin.stock') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('admin.stock') }}">
                    <span class="material-symbols-outlined text-[28px]">inventory_2</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Stok</span>
                </a>

                <!-- 7. Laporan Harian -->
                <a class="flex flex-col items-center justify-center h-20 rounded-xl transition-all gap-1 {{ Route::is('reports.sales') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('reports.sales') }}">
                    <span class="material-symbols-outlined text-[28px]">bar_chart</span>
                    <span class="font-label-lg text-[10px] uppercase tracking-wider">Laporan</span>
                </a>
            @endif
        </nav>
    </aside>

    <!-- Content Right Container -->
    <div class="pl-0 md:pl-24 pb-16 md:pb-0">
        <!-- Top Navbar Header -->
        <header class="fixed top-0 left-0 md:left-24 right-0 h-20 bg-surface/80 backdrop-blur-xl z-40 flex items-center justify-between px-margin-edge border-b border-surface-dim">
            <!-- Left Info (Brand Logo on mobile, ambient description on desktop) -->
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[28px] md:hidden">local_cafe</span>
                <span class="font-display font-black text-lg text-primary md:hidden">7°Celcius</span>
                <span class="text-sm font-semibold text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full hidden md:inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-mug-hot text-warning"></i> 7°Celcius Cafe Management Portal
                </span>
            </div>
            
            <!-- Right Actions (neatly grouped flex row) -->
            <div class="flex items-center gap-2 md:gap-4">
                <!-- Bantuan Button -->
                <button onclick="openHelpModal()" class="flex items-center justify-center w-9 h-9 rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-primary transition-all" title="Panduan Penggunaan">
                    <span class="material-symbols-outlined text-[22px]">help</span>
                </button>

                <!-- User Profile & Avatar -->
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="font-label-lg text-on-surface leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[12px] text-on-surface-variant uppercase font-bold tracking-wider">{{ auth()->user()->role }} Panel</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold ring-2 ring-surface-container text-xs md:text-sm" title="{{ auth()->user()->name }} ({{ auth()->user()->role }})">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </div>

                <!-- Logout Button -->
                <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center w-9 h-9 rounded-xl text-error hover:bg-red-50 hover:text-error transition-all" title="Logout">
                    <span class="material-symbols-outlined text-[22px]">logout</span>
                </button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="relative pt-20 px-margin-edge pb-margin-edge bg-cream-surface min-h-screen">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-gutter bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm" role="alert">
                    <span class="flex items-center gap-2 font-semibold text-sm">
                        <span class="material-symbols-outlined text-green-600">check_circle</span>
                        {{ session('success') }}
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-gutter bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm" role="alert">
                    <span class="flex items-center gap-2 font-semibold text-sm">
                        <span class="material-symbols-outlined text-red-600">error</span>
                        {{ session('error') }}
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @if(auth()->check() && auth()->user()->role === 'manager')
        <!-- Mobile Bottom Navigation Bar (Visible only on mobile/tablet, hidden on md/lg screens) -->
        <div class="fixed bottom-0 left-0 right-0 h-16 bg-surface-container-lowest border-t border-surface-dim z-50 flex items-center justify-around md:hidden shadow-[0_-4px_24px_rgba(51,33,13,0.06)] px-4">
            <!-- Home -->
            <a href="{{ route('manager.dashboard') }}" class="flex flex-col items-center justify-center text-center gap-1 {{ Route::is('manager.dashboard') ? 'text-primary' : 'text-on-surface-variant' }} flex-1 h-full text-decoration-none">
                <span class="material-symbols-outlined text-[24px]">home</span>
                <span class="text-[9px] font-bold uppercase tracking-wider">Home</span>
            </a>
            
            <!-- HPP & Harga -->
            <a href="{{ route('pricing.index') }}" class="flex flex-col items-center justify-center text-center gap-1 {{ Route::is('pricing.index') ? 'text-primary' : 'text-on-surface-variant' }} flex-1 h-full text-decoration-none">
                <span class="material-symbols-outlined text-[24px]">calculate</span>
                <span class="text-[9px] font-bold uppercase tracking-wider">HPP & Harga</span>
            </a>
            
            <!-- Laporan -->
            <a href="{{ route('reports.profit') }}" class="flex flex-col items-center justify-center text-center gap-1 {{ Route::is('reports.profit') ? 'text-primary' : 'text-on-surface-variant' }} flex-1 h-full text-decoration-none">
                <span class="material-symbols-outlined text-[24px]">bar_chart</span>
                <span class="text-[9px] font-bold uppercase tracking-wider">Laporan</span>
            </a>
            
            <!-- More Button -->
            <button onclick="toggleMobileMoreMenu()" class="flex flex-col items-center justify-center text-center gap-1 text-on-surface-variant flex-1 h-full">
                <span class="material-symbols-outlined text-[24px]">menu</span>
                <span class="text-[9px] font-bold uppercase tracking-wider">More</span>
            </button>
        </div>

        <!-- Mobile More Overlay Drawer -->
        <div id="mobile-more-drawer" class="fixed inset-0 z-50 flex justify-end hidden">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleMobileMoreMenu()"></div>
            <!-- Drawer Card -->
            <div class="bg-surface-container-lowest w-72 h-full z-50 shadow-2xl flex flex-col p-6 border-l border-surface-dim relative">
                <div class="flex justify-between items-center pb-4 border-b border-surface-dim mb-4">
                    <h5 class="font-bold text-md text-on-surface flex items-center gap-2"><span class="material-symbols-outlined">menu_open</span> Menu Lainnya</h5>
                    <button onclick="toggleMobileMoreMenu()" class="text-on-surface-variant"><span class="material-symbols-outlined text-[20px] align-middle">close</span></button>
                </div>
                <div class="flex flex-col gap-3 overflow-y-auto flex-grow pb-16">
                    <!-- Bahan Baku -->
                    <a href="{{ route('ingredients.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('ingredients.index') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">inventory</span>
                        <span class="text-sm font-semibold">Bahan Baku</span>
                    </a>
                    <!-- Komposisi Resep -->
                    <a href="{{ route('recipes.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('recipes.index') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">menu_book</span>
                        <span class="text-sm font-semibold">Komposisi Resep</span>
                    </a>
                    <!-- Kategori -->
                    <a href="{{ route('categories.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('categories.index') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">category</span>
                        <span class="text-sm font-semibold">Kategori Menu</span>
                    </a>
                    <!-- Simulasi Perubahan Harga -->
                    <a href="{{ route('simulation.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('simulation.index') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">analytics</span>
                        <span class="text-sm font-semibold">Simulasi Harga</span>
                    </a>
                    <!-- Menu Perlu Ditinjau -->
                    <a href="{{ route('pricing.index') }}?filter=low_margin" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all text-on-surface text-decoration-none">
                        <span class="material-symbols-outlined">warning</span>
                        <span class="text-sm font-semibold">Menu Rendah Margin</span>
                    </a>
                    <!-- Kelola Akun -->
                    <a href="{{ route('manager.accounts') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('manager.accounts') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">manage_accounts</span>
                        <span class="text-sm font-semibold">Kelola Akun</span>
                    </a>
                    <!-- Notifikasi -->
                    <a href="{{ route('manager.notifications') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('manager.notifications') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="text-sm font-semibold">Notifikasi Penting</span>
                    </a>
                    <!-- Pengaturan Cafe -->
                    <a href="{{ route('manager.settings') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container transition-all {{ Route::is('manager.settings') ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface' }} text-decoration-none">
                        <span class="material-symbols-outlined">settings</span>
                        <span class="text-sm font-semibold">Pengaturan Cafe</span>
                    </a>
                </div>
            </div>
        </div>
    @endif

        <!-- Help Modal -->
        <div id="helpModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeHelpModal()"></div>
            
            <!-- Modal Card -->
            <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-2xl z-10 mx-4 border border-surface-dim animate-scale-up">
                <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
                    <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">help</span> Panduan Penggunaan Portal {{ ucfirst(auth()->user()->role) }}</h5>
                    <button type="button" onclick="closeHelpModal()" class="text-on-primary/80 hover:text-on-primary">
                        <span class="material-symbols-outlined text-[20px] align-middle">close</span>
                    </button>
                </div>
                
                <div class="p-6 max-h-[70vh] overflow-y-auto flex flex-col gap-5 text-left">
                    @if(auth()->user()->role === 'manager')
                        <!-- Manager Instructions -->
                        <div class="flex flex-col gap-4">
                            <p class="font-body-md text-sm text-on-surface-variant">Halo Manajer! Berikut adalah panduan singkat cara mengoperasikan halaman kerja Anda:</p>
                            
                            <div class="flex flex-col gap-3">
                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">dashboard</span> 1. Dashboard & Notifikasi</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Pantau omzet, laba kotor, dan margin rata-rata cafe. Cek bento warning untuk **Margin Rendah** (menu di bawah target) dan **Stok Menipis** (bahan baku ≤ 3) agar dapat segera memesan ulang bahan.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">category</span> 2. Kategori & Menu</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Kelola kategori menu cafe (seperti Kopi, Makanan, Teh). Gunakan halaman Menu untuk memantau ketersediaan menu secara global.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">inventory</span> 3. Bahan Baku & Resep</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Daftarkan bahan baku beserta harga kemasan (botol, kotak, pack) dan stok awalnya. Di halaman **Resep**, tekan **"Tambah Resep"** untuk menu baru atau **"Edit Resep"** untuk mengaitkan bahan baku ke menu guna menghitung HPP otomatis.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">calculate</span> 4. HPP & Simulasi Harga</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Sistem menghitung otomatis harga jual ideal berdasarkan **Target Margin Global** Anda. Klik **"Terapkan Harga"** jika margin menipis. Gunakan **Simulasi Harga** untuk menguji dampak kenaikan harga bahan terhadap keuntungan sebelum disimpan.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">manage_accounts</span> 5. Kelola Akun & Setting</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Ubah data profil & password Anda di kolom kanan. Daftarkan akun baru untuk staf kasir/admin Anda di kolom kiri, serta atur parameter Nama Cafe dan Target Margin global di menu Setting.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Cashier Instructions -->
                        <div class="flex flex-col gap-4">
                            <p class="font-body-md text-sm text-on-surface-variant">Halo Admin/Kasir! Berikut adalah panduan singkat cara mengoperasikan halaman kerja Anda:</p>
                            
                            <div class="flex flex-col gap-3">
                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">receipt_long</span> 1. Manajemen Pesanan & Pembayaran</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Semua pesanan pelanggan masuk ke halaman **Pesanan**. Periksa bukti pembayaran transfer/QRIS, klik **"Verifikasi Pembayaran"**, lalu terima order untuk mulai diproses.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">soup_kitchen</span> 2. Dapur (KDS - Kitchen Display)</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Gunakan halaman **Dapur** sebagai papan petunjuk bagi chef/barista. Klik **"Proses"** saat mulai dimasak, **"Siap Saji"** jika hidangan selesai, dan **"Selesai"** ketika pesanan diambil pelanggan.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">table_restaurant</span> 3. Manajemen Meja & QR Code</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Tambahkan meja baru jika cafe menambah kapasitas. Unduh dan cetak QR Code meja agar pelanggan dapat memindai dan memesan langsung via handphone mereka.
                                    </p>
                                </div>

                                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl">
                                    <span class="font-bold text-sm text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">restaurant_menu</span> 4. Ketersediaan Menu & Stok Bahan</span>
                                    <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                                        Nonaktifkan menu di halaman **Menu** jika bahan bakunya kosong agar tidak dipesan pelanggan. Pada halaman **Stok**, klik tombol **"Habis 1 [Satuan]"** setiap kali satu kemasan bahan baku (seperti Susu UHT kotak) selesai digunakan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="p-4 bg-surface-container-low flex justify-end border-t border-surface-dim">
                    <button type="button" onclick="closeHelpModal()" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Mengerti</button>
                </div>
            </div>
        </div>

        <script>
            function toggleMobileMoreMenu() {
                const drawer = document.getElementById('mobile-more-drawer');
                if (drawer) {
                    drawer.classList.toggle('hidden');
                }
            }
            function openHelpModal() {
                document.getElementById('helpModal').classList.remove('hidden');
            }
            function closeHelpModal() {
                document.getElementById('helpModal').classList.add('hidden');
            }
        </script>

    @yield('scripts')
</body>
</html>
