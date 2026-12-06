@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full gap-gutter animate-fade-in relative">
    <!-- Header Section (Subtle overlay for depth) -->
    <div class="relative w-full rounded-2xl bg-surface-container-low overflow-hidden shadow-sm flex flex-col justify-end p-margin-edge min-h-[140px]">
        <!-- Decorative blurred circle in the background -->
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-tertiary-fixed rounded-full blur-[80px] opacity-40"></div>
        <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-secondary-fixed rounded-full blur-[60px] opacity-30"></div>
        <div class="relative z-10">
            <h1 class="font-headline-lg text-3xl font-bold text-on-surface mb-2 tracking-tight">Dashboard Admin</h1>
            <p class="font-body-md text-on-surface-variant max-w-2xl text-sm">Ringkasan performa bisnis dan analisis penjualan untuk 7°Celcius Cafe.</p>
        </div>
    </div>

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-card-gap w-full">
        <!-- Revenue Card -->
        <div class="bg-surface-container rounded-xl p-card-gap flex flex-col gap-4 shadow-sm relative overflow-hidden group transition-transform hover:-translate-y-1 duration-300 cursor-pointer">
            <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full -z-0 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start z-10">
                <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined text-[28px]">payments</span>
                </div>
                <div class="flex items-center gap-1 bg-status-paid/10 text-status-paid px-2 py-1 rounded-full">
                    <span class="material-symbols-outlined text-[16px] leading-none">trending_up</span>
                    <span class="font-bold text-[12px] leading-none">+12.5%</span>
                </div>
            </div>
            <div class="z-10 mt-2">
                <p class="font-bold text-on-surface-variant text-[12px] uppercase tracking-wider mb-1">Total Pendapatan</p>
                <p class="font-bold text-2xl text-on-surface">Rp{{ number_format($todaySales, 0, ',', '.') }}</p>
                <p class="text-[11px] text-on-surface-variant mt-1">Hari ini vs Kemarin</p>
            </div>
        </div>

        <!-- AOV Card -->
        <div class="bg-surface-container rounded-xl p-card-gap flex flex-col gap-4 shadow-sm relative overflow-hidden group transition-transform hover:-translate-y-1 duration-300 cursor-pointer">
            <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/5 rounded-bl-full -z-0 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start z-10">
                <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm">
                    <span class="material-symbols-outlined text-[28px]">receipt_long</span>
                </div>
                <div class="flex items-center gap-1 bg-status-paid/10 text-status-paid px-2 py-1 rounded-full">
                    <span class="material-symbols-outlined text-[16px] leading-none">trending_up</span>
                    <span class="font-bold text-[12px] leading-none">+3.2%</span>
                </div>
            </div>
            <div class="z-10 mt-2">
                <p class="font-bold text-on-surface-variant text-[12px] uppercase tracking-wider mb-1">Rata-rata Pesanan</p>
                <p class="font-bold text-2xl text-on-surface">Rp{{ number_format($todayAov, 0, ',', '.') }}</p>
                <p class="text-[11px] text-on-surface-variant mt-1">Per transaksi hari ini</p>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="bg-surface-container rounded-xl p-card-gap flex flex-col gap-4 shadow-sm relative overflow-hidden group transition-transform hover:-translate-y-1 duration-300 cursor-pointer">
            <div class="absolute top-0 right-0 w-32 h-32 bg-tertiary/5 rounded-bl-full -z-0 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start z-10">
                <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-tertiary shadow-sm">
                    <span class="material-symbols-outlined text-[28px]">groups</span>
                </div>
                <div class="flex items-center gap-1 bg-status-cancelled/10 text-status-cancelled px-2 py-1 rounded-full">
                    <span class="material-symbols-outlined text-[16px] leading-none">trending_down</span>
                    <span class="font-bold text-[12px] leading-none">-1.8%</span>
                </div>
            </div>
            <div class="z-10 mt-2">
                <p class="font-bold text-on-surface-variant text-[12px] uppercase tracking-wider mb-1">Total Pelanggan</p>
                <p class="font-bold text-2xl text-on-surface">{{ $todayCustomers }}</p>
                <p class="text-[11px] text-on-surface-variant mt-1">Pengunjung unik hari ini</p>
            </div>
        </div>

        <!-- Net Profit Card (Themed differently to stand out) -->
        <div class="bg-primary text-on-primary rounded-xl p-card-gap flex flex-col gap-4 shadow-md relative overflow-hidden group transition-transform hover:-translate-y-1 duration-300 cursor-pointer">
            <div class="absolute -right-8 -top-8 w-40 h-40 bg-on-primary/10 rounded-full blur-2xl transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start z-10">
                <div class="w-12 h-12 rounded-lg bg-on-primary/20 flex items-center justify-center text-on-primary backdrop-blur-sm">
                    <span class="material-symbols-outlined text-[28px]">account_balance_wallet</span>
                </div>
                <div class="flex items-center gap-1 bg-on-primary/20 text-on-primary px-2 py-1 rounded-full backdrop-blur-sm">
                    <span class="material-symbols-outlined text-[16px] leading-none">trending_up</span>
                    <span class="font-bold text-[12px] leading-none">+8.4%</span>
                </div>
            </div>
            <div class="z-10 mt-2">
                <p class="font-bold text-on-primary/80 text-[12px] uppercase tracking-wider mb-1">Laba Bersih</p>
                <p class="font-bold text-2xl text-on-primary">Rp{{ number_format($todayProfit, 0, ',', '.') }}</p>
                <p class="text-[11px] text-on-primary/70 mt-1">Estimasi hari ini</p>
            </div>
        </div>
    </div>

    <!-- Main Content Layout: Bento Grid Style -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter w-full mt-4">
        <!-- Sales Trend Chart (Occupies 8 columns on large screens) -->
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-2xl p-container-padding shadow-sm flex flex-col min-h-[400px]">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="font-bold text-xl text-on-surface">Tren Penjualan</h2>
                    <p class="text-sm text-on-surface-variant">7 Hari Terakhir</p>
                </div>
                <a href="{{ route('reports.sales') }}" class="flex items-center gap-2 px-4 py-2 bg-surface-container rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors min-h-[48px] text-decoration-none">
                    <span class="font-bold text-[14px]">Buka Laporan</span>
                    <span class="material-symbols-outlined text-[20px]">bar_chart</span>
                </a>
            </div>

            <!-- Custom Bar Chart Implementation using SVG & CSS -->
            @php
                $maxTrend = max(array_column($salesTrend, 'amount'));
                if ($maxTrend <= 0) $maxTrend = 10000;
                
                // Formatter helper for Y-Axis labels
                $yLabels = [];
                for ($j = 5; $j >= 0; $j--) {
                    $val = ($maxTrend / 5) * $j;
                    if ($val >= 1000000) {
                        $yLabels[] = number_format($val / 1000000, 1) . 'M';
                    } elseif ($val >= 1000) {
                        $yLabels[] = number_format($val / 1000, 0) . 'K';
                    } else {
                        $yLabels[] = number_format($val, 0);
                    }
                }
            @endphp
            <div class="flex-grow w-full relative mt-4 min-h-[220px]">
                <!-- Y-Axis Labels -->
                <div class="absolute left-0 top-0 bottom-8 w-12 flex flex-col justify-between text-[11px] font-bold text-on-surface-variant text-right pr-2">
                    @foreach($yLabels as $label)
                        <span>{{ $label }}</span>
                    @endforeach
                </div>
                
                <!-- Chart Area -->
                <div class="absolute left-12 right-0 top-0 bottom-8 flex items-end justify-around gap-2 px-2 border-l border-b border-surface-dim pb-1">
                    <!-- Grid Lines -->
                    <div class="absolute left-0 right-0 top-0 h-px bg-surface-dim/40"></div>
                    <div class="absolute left-0 right-0 top-[20%] h-px bg-surface-dim/40"></div>
                    <div class="absolute left-0 right-0 top-[40%] h-px bg-surface-dim/40"></div>
                    <div class="absolute left-0 right-0 top-[60%] h-px bg-surface-dim/40"></div>
                    <div class="absolute left-0 right-0 top-[80%] h-px bg-surface-dim/40"></div>
                    
                    <!-- Bars -->
                    @foreach($salesTrend as $day)
                        @php
                            $barHeight = ($day['amount'] / $maxTrend) * 100;
                            // Clamp bar height to minimum 2% for visual visibility if sales > 0
                            if ($day['amount'] > 0 && $barHeight < 4) $barHeight = 4;
                        @endphp
                        <div class="relative w-full max-w-[48px] bg-tertiary-fixed rounded-t-sm group cursor-pointer flex flex-col justify-end transition-all hover:bg-tertiary hover:shadow-lg" style="height: {{ $barHeight }}%">
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface text-[12px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none z-20 shadow-md">
                                Rp{{ number_format($day['amount'], 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- X-Axis Labels -->
                <div class="absolute left-12 right-0 bottom-0 h-8 flex justify-around items-end text-[11px] font-bold text-on-surface-variant px-2">
                    @foreach($salesTrend as $index => $day)
                        <span class="{{ $index === 6 ? 'text-primary font-bold' : '' }}">{{ $day['day_name'] }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Top Categories (Occupies 4 columns on large screens) -->
        <div class="lg:col-span-4 bg-surface-container-highest rounded-2xl p-container-padding shadow-sm flex flex-col min-h-[400px] relative overflow-hidden">
            <!-- Ambient Background -->
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-primary-fixed rounded-full blur-[80px] opacity-40 pointer-events-none"></div>
            <h2 class="font-bold text-xl text-on-surface mb-2 relative z-10">Kategori Terpopuler</h2>
            <p class="text-sm text-on-surface-variant mb-6 relative z-10">Berdasarkan volume penjualan cafe</p>
            
            <div class="flex-grow flex flex-col gap-6 relative z-10">
                @php
                    $categoryIcons = [
                        'Coffee' => 'local_cafe',
                        'Non Coffee' => 'icecream',
                        'Makanan' => 'bakery_dining',
                        'Snack' => 'cookie'
                    ];
                    $categoryColors = [
                        'Coffee' => 'text-primary bg-primary',
                        'Non Coffee' => 'text-tertiary bg-tertiary',
                        'Makanan' => 'text-secondary bg-secondary',
                        'Snack' => 'text-amber-800 bg-amber-800'
                    ];
                @endphp
                @foreach($topCategories as $cat)
                    @php
                        $icon = $categoryIcons[$cat['name']] ?? 'restaurant_menu';
                        $colorClass = $categoryColors[$cat['name']] ?? 'text-primary bg-primary';
                        $colorParts = explode(' ', $colorClass);
                        $txtCol = $colorParts[0] ?? 'text-primary';
                        $bgCol = $colorParts[1] ?? 'bg-primary';
                    @endphp
                    <!-- Category Item -->
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between items-end">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined {{ $txtCol }} text-[20px]">{{ $icon }}</span>
                                <span class="font-semibold text-sm text-on-surface">{{ $cat['name'] }}</span>
                            </div>
                            <span class="font-bold text-sm text-on-surface">{{ $cat['percentage'] }}%</span>
                        </div>
                        <div class="w-full h-3 bg-surface-dim rounded-full overflow-hidden">
                            <div class="h-full {{ $bgCol }} rounded-full" style="width: {{ $cat['percentage'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Best Seller Highlight Mini-Card -->
            <div class="mt-auto pt-6 relative z-10">
                <div class="bg-surface/60 backdrop-blur-md rounded-xl p-4 flex items-center gap-4 border border-surface-dim/30">
                    <div class="w-12 h-12 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[24px]">workspace_premium</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">Top Item Minggu Ini</p>
                        <p class="font-bold text-sm text-on-surface truncate">{{ $topItemName }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Section -->
    <div class="w-full bg-surface-container rounded-2xl p-container-padding shadow-sm mt-4 flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-bold text-xl text-on-surface">Transaksi Terbaru</h2>
            <a href="{{ route('orders.index') }}" class="text-primary font-bold hover:text-primary-fixed transition-colors flex items-center gap-1 min-h-[48px] px-2 rounded-lg hover:bg-primary/5 text-decoration-none text-sm">
                Lihat Semua <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </a>
        </div>

        <div class="flex flex-col gap-2">
            <!-- Table Header (Hidden on small screens, visual only) -->
            <div class="hidden md:flex items-center px-4 py-2 font-bold text-[11px] text-on-surface-variant uppercase tracking-wider">
                <div class="w-28">Order ID</div>
                <div class="flex-1">Pelanggan / Tipe</div>
                <div class="w-48 text-center">Waktu</div>
                <div class="w-32 text-center">Status</div>
                <div class="w-40 text-right">Total</div>
            </div>

            <!-- Transaction Items -->
            @forelse($recentHighValue as $order)
                @php
                    // Get initials
                    $words = explode(' ', $order->customer_name);
                    $initials = '';
                    foreach ($words as $w) {
                        $initials .= substr($w, 0, 1);
                    }
                    $initials = strtoupper(substr($initials, 0, 2));
                    if (empty($initials)) $initials = 'CS';

                    // Mapping order status class
                    $statusBgClass = 'bg-status-paid/10 text-status-paid';
                    $statusText = 'Selesai';
                    
                    if ($order->status === 'pending' || $order->status === 'waiting_payment') {
                        $statusBgClass = 'bg-status-pending/10 text-on-secondary-container';
                        $statusText = 'Pending';
                    } elseif ($order->status === 'processing' || $order->status === 'paid') {
                        $statusBgClass = 'bg-status-processing/10 text-status-processing';
                        $statusText = 'Diproses';
                    } elseif ($order->status === 'ready') {
                        $statusBgClass = 'bg-status-ready/10 text-status-ready';
                        $statusText = 'Siap Saji';
                    } elseif ($order->status === 'cancelled') {
                        $statusBgClass = 'bg-status-cancelled/10 text-status-cancelled';
                        $statusText = 'Batal';
                    }
                @endphp
                <div onclick="window.location='{{ route('orders.show', $order->id) }}'" class="flex flex-col md:flex-row items-start md:items-center p-4 bg-surface rounded-xl hover:bg-surface-container-high transition-colors min-h-[64px] gap-4 cursor-pointer group">
                    <div class="w-28 font-bold text-sm text-on-surface-variant group-hover:text-primary transition-colors">#{{ substr($order->order_number, -5) }}</div>
                    
                    <div class="flex-1 flex items-center gap-3 w-full">
                        <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold text-[14px]">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-on-surface truncate">{{ $order->customer_name }}</p>
                            <p class="text-xs text-on-surface-variant flex items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined text-[14px]">local_dining</span> 
                                Dine In - Meja {{ $order->table->table_number ?? '--' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-48 flex md:justify-center text-xs text-on-surface-variant">{{ $order->created_at->diffForHumans() }} ({{ $order->created_at->format('H:i') }})</div>
                    
                    <div class="w-full md:w-32 flex md:justify-center">
                        <span class="px-3 py-1 rounded-full {{ $statusBgClass }} font-bold text-[11px] uppercase tracking-wider">{{ $statusText }}</span>
                    </div>
                    
                    <div class="w-full md:w-40 md:text-right font-bold text-lg text-on-surface">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                </div>
            @empty
                <div class="p-6 text-center text-on-surface-variant bg-surface rounded-xl">
                    Belum ada transaksi bernilai tinggi hari ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
