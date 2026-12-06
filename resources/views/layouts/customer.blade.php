<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7°Celcius Cafe - Self Order</title>
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2b3a42;
            --accent-color: #ff6f59;
            --bg-light: #f7f9fa;
            --card-radius: 16px;
            --font-main: 'Outfit', sans-serif;
        }

        body {
            font-family: var(--font-main);
            background-color: #eef2f5;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Centered Mobile Wrapper */
        .mobile-container {
            max-width: 480px;
            min-height: 100vh;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.08);
            position: relative;
            display: flex;
            flex-direction: column;
            padding-bottom: 75px; /* space for bottom nav */
        }

        /* Premium Header */
        .header-bar {
            background: linear-gradient(135deg, var(--primary-color), #3f5561);
            color: #ffffff;
            padding: 20px 16px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 4px 15px rgba(43, 58, 66, 0.15);
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .table-badge {
            background-color: rgba(255, 111, 89, 0.9);
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 30px;
        }

        /* Floating Bottom Cart Bar */
        .cart-bar {
            position: fixed;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 432px;
            background: linear-gradient(135deg, #1b262c, var(--primary-color));
            color: white;
            padding: 12px 20px;
            border-radius: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cart-bar:hover {
            transform: translateX(-50%) scale(1.02);
            box-shadow: 0 10px 28px rgba(255, 111, 89, 0.25);
            color: white;
        }

        /* Custom Cards */
        .menu-card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            background: #fff;
            margin-bottom: 16px;
        }

        .menu-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        }

        .menu-img {
            height: 110px;
            object-fit: cover;
            width: 100%;
        }

        .price-text {
            color: var(--accent-color);
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Accent Buttons */
        .btn-accent {
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-accent:hover {
            background-color: #e55c47;
            color: white;
        }

        .btn-outline-accent {
            background-color: transparent;
            color: var(--accent-color);
            border: 2px solid var(--accent-color);
            border-radius: 12px;
            padding: 8px 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-outline-accent:hover {
            background-color: var(--accent-color);
            color: white;
        }

        /* Custom Category Pills */
        .cat-scroll {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            padding: 12px 4px;
            scrollbar-width: none; /* Firefox */
        }
        
        .cat-scroll::-webkit-scrollbar {
            display: none; /* Safari & Chrome */
        }

        .cat-pill {
            padding: 8px 18px;
            border-radius: 20px;
            background-color: #f1f3f5;
            color: #555;
            font-weight: 500;
            font-size: 0.9rem;
            margin-right: 8px;
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .cat-pill.active {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 10px rgba(43, 58, 66, 0.2);
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="mobile-container">
        <!-- Header -->
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="header-title d-flex align-items-center gap-2">
                        <img src="{{ asset('images/logo.svg') }}" class="rounded-circle bg-white" alt="Logo" style="width: 32px; height: 32px; padding: 1px; border: 1px solid rgba(0,0,0,0.1);">
                        7°Celcius Cafe
                    </h1>
                    <small class="text-white-50">Menyegarkan Hari Anda</small>
                </div>
                <div class="text-end">
                    @if(session('table_number'))
                        <span class="table-badge"><i class="fa-solid fa-chair me-1"></i> Meja {{ session('table_number') }}</span>
                    @else
                        <span class="table-badge bg-secondary"><i class="fa-solid fa-chair me-1"></i> Meja --</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Alert messages -->
        <div class="px-3 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Content -->
        <div class="flex-grow-1 px-3 py-2">
            @yield('content')
        </div>

        <!-- Floating Cart Bar (Shown when cart has items and not on checkout/cart pages) -->
        @php
            $cartCount = 0;
            $cartTotal = 0;
            $cartItems = session('cart', []);
            foreach($cartItems as $item) {
                $cartCount += $item['quantity'];
                $cartTotal += $item['price'] * $item['quantity'];
            }
        @endphp

        @if($cartCount > 0 && !Route::is('customer.cart') && !Route::is('customer.checkout') && !Route::is('customer.payment') && !Route::is('customer.status'))
            <a href="{{ route('customer.cart') }}" class="cart-bar">
                <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                        <i class="fa-solid fa-basket-shopping fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem; padding: 3px 6px;">
                            {{ $cartCount }}
                        </span>
                    </div>
                    <div>
                        <small class="d-block text-white-50" style="font-size: 0.7rem;">Lihat Keranjang</small>
                        <span class="fw-bold">Pesanan Anda</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="fw-bold" style="font-size: 1.1rem;">Rp{{ number_format($cartTotal, 0, ',', '.') }}</span>
                    <i class="fa-solid fa-chevron-right ms-2 align-middle"></i>
                </div>
            </a>
        @endif
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
