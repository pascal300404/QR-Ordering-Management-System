@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full gap-gutter animate-fade-in relative">
    
    <!-- Page Header & Controls -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mt-base relative z-10 gap-4">
        <div>
            <h1 class="font-display text-4xl font-bold text-on-surface">Laporan Penjualan</h1>
            @php
                $rangeTitles = [
                    'today' => 'Ringkasan performa hari ini',
                    'week' => 'Ringkasan performa minggu ini',
                    'month' => 'Ringkasan performa bulan ini',
                    'custom' => 'Ringkasan performa periode kustom'
                ];
                $titleText = $rangeTitles[$range] ?? 'Ringkasan performa penjualan';
            @endphp
            <p class="font-body-md text-sm text-on-surface-variant mt-1">{{ $titleText }} ({{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }})</p>
        </div>
        
        <div class="flex items-center gap-2 bg-surface-container rounded-full p-1.5 shadow-inner">
            <a href="{{ route('reports.sales', ['range' => 'today']) }}" class="px-5 py-2 rounded-full font-bold text-xs text-decoration-none transition-all active:scale-95 flex items-center justify-center {{ $range === 'today' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">Hari Ini</a>
            <a href="{{ route('reports.sales', ['range' => 'week']) }}" class="px-5 py-2 rounded-full font-bold text-xs text-decoration-none transition-all active:scale-95 flex items-center justify-center {{ $range === 'week' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">Minggu Ini</a>
            <a href="{{ route('reports.sales', ['range' => 'month']) }}" class="px-5 py-2 rounded-full font-bold text-xs text-decoration-none transition-all active:scale-95 flex items-center justify-center {{ $range === 'month' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">Bulan Ini</a>
            <button onclick="toggleCustomDatePanel()" class="w-10 h-10 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-[20px]">calendar_month</span>
            </button>
        </div>
    </div>

    <!-- Custom Date Picker Panel (Collapsible) -->
    <div id="custom-date-panel" class="{{ $range === 'custom' ? '' : 'hidden' }} bg-surface-container-low border border-surface-dim p-4 rounded-2xl relative z-10 shadow-sm mt-1 transition-all">
        <form action="{{ route('reports.sales') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <input type="hidden" name="range" value="custom">
            <div>
                <label for="start_date" class="text-xs font-bold text-on-surface-variant block mb-1 uppercase">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="h-10 px-3 rounded-xl border border-surface-dim bg-white text-sm font-semibold">
            </div>
            <div>
                <label for="end_date" class="text-xs font-bold text-on-surface-variant block mb-1 uppercase">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="h-10 px-3 rounded-xl border border-surface-dim bg-white text-sm font-semibold">
            </div>
            <button type="submit" class="h-10 px-5 bg-primary text-on-primary font-bold rounded-xl text-xs hover:opacity-90 shadow-sm flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span> Terapkan Filter
            </button>
        </form>
    </div>

    <!-- Top KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter relative z-10 mt-2">
        <!-- Total Sales Card -->
        <div class="col-span-1 md:col-span-8 bg-surface-container rounded-[32px] p-8 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
            <!-- Decorative background blur -->
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-colors"></div>
            
            <div class="flex items-center justify-between z-10">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[28px]">payments</span>
                    </div>
                    <span class="font-bold text-sm text-on-surface-variant uppercase tracking-wider">Total Penjualan</span>
                </div>
                <div class="flex items-center gap-2 bg-status-paid/10 text-status-paid px-4 py-2 rounded-full font-bold text-xs">
                    <span class="material-symbols-outlined text-[16px]">trending_up</span>
                    <span>+12.5%</span>
                </div>
            </div>
            <div class="mt-8 z-10 flex flex-wrap items-end gap-3">
                <h2 class="font-bold text-3xl md:text-4xl text-on-surface">Rp{{ number_format($totalSales, 0, ',', '.') }}</h2>
                <span class="text-xs text-on-surface-variant pb-1">Periode terpilih</span>
            </div>
            
            <!-- Sparkline using SVG -->
            <div class="mt-6 h-16 w-full z-10 opacity-75">
                <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 400 60">
                    <path class="text-primary" d="M0,50 Q20,40 50,45 T100,30 T150,35 T200,20 T250,25 T300,10 T350,15 T400,5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="4"></path>
                    <path class="text-primary" d="M0,50 Q20,40 50,45 T100,30 T150,35 T200,20 T250,25 T300,10 T350,15 T400,5 L400,60 L0,60 Z" fill="url(#sparkline-gradient)"></path>
                    <defs>
                        <linearGradient id="sparkline-gradient" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="currentColor" stop-opacity="0.2"></stop>
                            <stop offset="100%" stop-color="currentColor" stop-opacity="0"></stop>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="col-span-1 md:col-span-4 bg-surface-container rounded-[32px] p-8 shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute -left-10 -top-10 w-40 h-40 bg-tertiary-container/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 z-10">
                <div class="w-12 h-12 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[28px]">receipt_long</span>
                </div>
                <span class="font-bold text-sm text-on-surface-variant uppercase tracking-wider">Total Pesanan</span>
            </div>
            <div class="mt-12 z-10">
                <h2 class="font-bold text-4xl text-on-surface">{{ $totalTransactions }}</h2>
                <div class="mt-2 flex items-center justify-between w-full text-xs font-semibold text-on-surface-variant">
                    <span>Transaksi Selesai</span>
                    <span>Avg. Rp{{ $totalTransactions > 0 ? number_format($totalSales / $totalTransactions / 1000, 1) : '0' }}K</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Split Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mt-2 relative z-10">
        <!-- Payment Breakdown (Bento Style) -->
        <div class="lg:col-span-7 flex flex-col gap-4">
            <h3 class="font-bold text-lg text-on-surface">Metode Pembayaran</h3>
            
            @php
                $qrisPct = $totalSales > 0 ? round(($qrisSales / $totalSales) * 100) : 0;
                $transferPct = $totalSales > 0 ? round(($transferSales / $totalSales) * 100) : 0;
                $cashPct = $totalSales > 0 ? round(($cashSales / $totalSales) * 100) : 0;
                
                // fallback to default ratios if sales are 0
                if ($totalSales <= 0) {
                    $qrisPct = 40;
                    $transferPct = 32;
                    $cashPct = 28;
                }
            @endphp
            <div class="grid grid-cols-3 gap-4">
                <!-- QRIS -->
                <div class="bg-surface-container rounded-[24px] p-5 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div class="flex justify-between items-start">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-ice-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                        </div>
                        <span class="text-xs font-bold text-on-surface-variant">{{ $qrisPct }}%</span>
                    </div>
                    <div class="mt-6">
                        <p class="text-xs font-bold text-on-surface-variant mb-1">QRIS</p>
                        <p class="font-bold text-lg text-on-surface">Rp{{ number_format($qrisSales, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <!-- Transfer -->
                <div class="bg-surface-container rounded-[24px] p-5 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div class="flex justify-between items-start">
                        <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">account_balance</span>
                        </div>
                        <span class="text-xs font-bold text-on-surface-variant">{{ $transferPct }}%</span>
                    </div>
                    <div class="mt-6">
                        <p class="text-xs font-bold text-on-surface-variant mb-1">Transfer</p>
                        <p class="font-bold text-lg text-on-surface">Rp{{ number_format($transferSales, 0, ',', '.') }}</p>
                    </div>
                </div>
                
                <!-- Cash -->
                <div class="bg-surface-container rounded-[24px] p-5 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div class="flex justify-between items-start">
                        <div class="w-10 h-10 rounded-full bg-surface-dim text-on-surface flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">payments</span>
                        </div>
                        <span class="text-xs font-bold text-on-surface-variant">{{ $cashPct }}%</span>
                    </div>
                    <div class="mt-6">
                        <p class="text-xs font-bold text-on-surface-variant mb-1">Tunai</p>
                        <p class="font-bold text-lg text-on-surface">Rp{{ number_format($cashSales, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Progress Bar Visualization -->
            <div class="w-full mt-2">
                <div class="h-3.5 w-full rounded-full flex overflow-hidden shadow-inner bg-surface-dim/30">
                    <div class="h-full bg-ice-blue" style="width: {{ $qrisPct }}%" title="QRIS: {{ $qrisPct }}%"></div>
                    <div class="h-full bg-secondary" style="width: {{ $transferPct }}%" title="Transfer: {{ $transferPct }}%"></div>
                    <div class="h-full bg-neutral-400" style="width: {{ $cashPct }}%" title="Cash: {{ $cashPct }}%"></div>
                </div>
            </div>
        </div>
        
        <!-- Best Selling Menu (col-span-5) -->
        <div class="lg:col-span-5 flex flex-col gap-4">
            <div class="flex items-center justify-between h-[28px]">
                <h3 class="font-bold text-lg text-on-surface">Menu Terlaris</h3>
            </div>
            
            <div class="bg-surface-container rounded-[32px] p-6 shadow-sm flex-grow flex flex-col gap-3 min-h-[260px]">
                @php
                    $rank = 1;
                @endphp
                @forelse(array_slice($bestSelling, 0, 3, true) as $menuId => $stat)
                    @php
                        $menuItem = \App\Models\Menu::with('category')->find($menuId);
                        $photoUrl = $menuItem ? $menuItem->photo : null;
                        $catName = $menuItem && $menuItem->category ? $menuItem->category->name : 'Kategori';
                    @endphp
                    <!-- Item -->
                    <div class="flex items-center gap-4 bg-surface rounded-2xl p-3 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 relative border border-surface-dim">
                            <div class="absolute inset-0 bg-black/10 z-10"></div>
                            <span class="absolute top-1 left-1 z-20 w-6 h-6 bg-primary text-on-primary rounded-full flex items-center justify-center font-bold text-xs">
                                {{ $rank++ }}
                            </span>
                            <img class="w-full h-full object-cover" src="{{ $photoUrl ?? 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=150' }}" alt="{{ $stat['name'] }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-md text-on-surface truncate">{{ $stat['name'] }}</h4>
                            <p class="text-xs text-on-surface-variant font-bold mt-0.5">Kategori: {{ $catName }}</p>
                        </div>
                        <div class="text-right pr-2">
                            <p class="font-bold text-xl text-on-surface leading-none">{{ $stat['qty'] }}</p>
                            <p class="font-bold text-[10px] text-on-surface-variant uppercase tracking-wider mt-1">Porsi</p>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-on-surface-variant text-xs opacity-60 flex-grow flex items-center justify-center">
                        Belum ada data penjualan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleCustomDatePanel() {
        const panel = document.getElementById('custom-date-panel');
        if (panel.classList.contains('hidden')) {
            panel.classList.remove('hidden');
        } else {
            panel.classList.add('hidden');
        }
    }
</script>
@endsection
