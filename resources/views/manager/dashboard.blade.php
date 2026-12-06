@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Dashboard Manajer</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-1">Kondisi bisnis dan profitabilitas cafe terkini.</p>
        </div>
        
        <!-- Period Filters -->
        <div class="w-full sm:w-auto">
            <form action="{{ route('manager.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="range" onchange="this.form.submit()" class="h-10 px-3 bg-surface-container rounded-xl font-bold text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    <option value="today" {{ $range === 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="week" {{ $range === 'week' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="month" {{ $range === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="custom" {{ $range === 'custom' ? 'selected' : '' }}>Rentang Kustom</option>
                </select>
                
                @if($range === 'custom')
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="h-10 px-2.5 bg-surface-container rounded-xl font-body-md text-xs text-on-surface" onchange="this.form.submit()">
                    <span class="text-xs text-on-surface-variant font-bold">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="h-10 px-2.5 bg-surface-container rounded-xl font-body-md text-xs text-on-surface" onchange="this.form.submit()">
                @endif
            </form>
        </div>
    </div>

    <!-- Financial Key Metrics (Mobile-first bento grid: 1 col on mobile, 2 col on tablet, 4 col on desktop) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter w-full">
        <!-- Sales Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Penjualan</span>
                <h3 class="font-display text-2xl font-black text-on-surface">Rp{{ number_format($totalSales, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Total pendapatan kotor</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">payments</span>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Pesanan</span>
                <h3 class="font-display text-2xl font-black text-on-surface">{{ $totalOrders }} Pesanan</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Rata-rata: Rp{{ number_format($avgTransaction, 0, ',', '.') }} / trx</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-status-processing flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">receipt_long</span>
            </div>
        </div>

        <!-- Profit Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Estimasi Laba Kotor</span>
                <h3 class="font-display text-2xl font-black text-green-700">Rp{{ number_format($estimatedProfit, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Penjualan dikurangi HPP</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">trending_up</span>
            </div>
        </div>

        <!-- Margin Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Margin Rata-rata</span>
                <h3 class="font-display text-2xl font-black {{ $avgMargin >= 50 ? 'text-green-700' : 'text-error' }}">{{ number_format($avgMargin, 1) }}%</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Target margin cafe: 50%</span>
            </div>
            <div class="w-12 h-12 rounded-xl {{ $avgMargin >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-error' }} flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">percent</span>
            </div>
        </div>
    </div>

    <!-- ⚠️ Attention Center / Warnings Section (Bento layout) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-gutter w-full">
        <!-- Warning 1: Low Margin Menu Alerts -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-error text-[24px] animate-pulse">warning</span>
                <h5 class="font-display font-black text-md text-on-surface">PERLU PERHATIAN: MARGIN DI BAWAH TARGET</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-80 overflow-y-auto pr-1">
                @forelse($warnings as $warn)
                    <div class="p-4 border border-red-100 rounded-xl bg-red-50/20 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $warn['menu']->name }}</h6>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-1 mt-2 text-xs text-on-surface-variant">
                                <span>HPP:</span> <span class="font-semibold text-error">Rp{{ number_format($warn['current_hpp'], 0, ',', '.') }}</span>
                                <span>Harga Jual:</span> <span class="font-semibold">Rp{{ number_format($warn['current_price'], 0, ',', '.') }}</span>
                                <span>Margin:</span> <span class="font-bold text-error">{{ number_format($warn['current_margin'], 1) }}%</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-stretch sm:items-end gap-1.5">
                            <span class="text-[10px] text-on-surface-variant font-bold text-left sm:text-right uppercase">Rekomendasi</span>
                            <span class="font-display font-black text-green-700 text-sm">Rp{{ number_format($warn['recommended_price'], 0, ',', '.') }}</span>
                            <a href="{{ route('pricing.index') }}?margin=50" class="h-8 px-4 bg-error text-on-error hover:opacity-90 transition-opacity font-bold text-xs rounded-lg flex items-center justify-center text-decoration-none">Tinjau Harga</a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <span class="material-symbols-outlined text-green-600 text-[48px] mb-2">check_circle</span>
                        <p class="font-bold text-sm text-green-700">Semua Margin Aman</p>
                        <p class="text-xs text-on-surface-variant mt-1">Semua menu aktif memenuhi target margin minimum 50%.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Warning 2: Ingredient Price Changes -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-warning text-[24px]">trending_up</span>
                <h5 class="font-display font-black text-md text-on-surface">HARGA BAHAN BAKU BERUBAH (7 HARI TERAKHIR)</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-80 overflow-y-auto pr-1">
                @forelse($recentPriceChanges as $change)
                    @php
                        $menusCount = $change->ingredient ? $change->ingredient->menuIngredients()->count() : 0;
                    @endphp
                    <div class="p-4 border border-orange-100 rounded-xl bg-orange-50/20 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $change->ingredient ? $change->ingredient->name : 'Bahan Baku' }}</h6>
                            <p class="text-xs text-on-surface-variant mt-1">
                                Perubahan: <span class="font-semibold line-through text-on-surface-variant">Rp{{ number_format($change->old_cost_per_unit, 0, ',', '.') }}</span>
                                <span class="font-bold text-error mx-1">→</span>
                                <span class="font-bold text-error">Rp{{ number_format($change->new_cost_per_unit, 0, ',', '.') }}</span>
                                / {{ $change->ingredient ? $change->ingredient->unit : 'unit' }}
                            </p>
                            <p class="text-[11px] text-on-surface-variant mt-2 font-medium">
                                <span class="inline-block w-2 h-2 rounded-full bg-warning me-1.5"></span>{{ $menusCount }} menu menggunakan bahan ini.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('simulation.index') }}?ingredient_id={{ $change->ingredient_id }}&simulated_cost={{ $change->new_cost_per_unit }}" class="h-8 px-4 bg-warning text-on-warning hover:opacity-90 font-bold text-xs rounded-lg flex items-center justify-center gap-1.5 text-decoration-none">
                                <span class="material-symbols-outlined text-[16px]">analytics</span> Lihat Dampak
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <span class="material-symbols-outlined text-on-surface-variant text-[48px] mb-2">info</span>
                        <p class="font-bold text-sm text-on-surface-variant">Tidak Ada Kenaikan Harga</p>
                        <p class="text-xs text-on-surface-variant mt-1">Tidak ada perubahan harga beli bahan baku dalam 7 hari terakhir.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Warning 3: Low Stock Ingredients -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-error text-[24px] animate-pulse">inventory_2</span>
                <h5 class="font-display font-black text-md text-on-surface">STOK BAHAN BAKU MENIPIS (≤ 3)</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-80 overflow-y-auto pr-1">
                @forelse($lowStockIngredients as $ing)
                    <div class="p-4 border border-red-100 rounded-xl bg-red-50/20 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $ing->name }}</h6>
                            <p class="text-xs text-error font-black mt-1">
                                Sisa Stok: {{ (float)$ing->stock }} {{ $ing->unit }}
                            </p>
                            <p class="text-[10px] text-on-surface-variant mt-1.5">
                                Stok kritis! Segera hubungi supplier untuk pemesanan ulang.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('ingredients.index') }}" class="h-8 px-4 bg-primary text-on-primary hover:opacity-90 font-bold text-xs rounded-lg flex items-center justify-center gap-1.5 text-decoration-none">
                                Kelola
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <span class="material-symbols-outlined text-green-700 text-[48px] mb-2">check_circle</span>
                        <p class="font-bold text-sm text-green-700">Semua Stok Aman</p>
                        <p class="text-xs text-on-surface-variant mt-1">Semua bahan baku saat ini berada di atas batas kritis (3).</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Charts & Analytics (Bento layout: 1 col on mobile/tablet, 2 col on desktop) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter w-full">
        <!-- Sales Trend Bar Chart (7 Days) -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm lg:col-span-8 flex flex-col gap-base">
            <div>
                <h5 class="font-display font-black text-md text-on-surface">Tren Penjualan (7 Hari Terakhir)</h5>
                <p class="text-xs text-on-surface-variant mt-1">Total akumulasi order lunas per hari.</p>
            </div>
            
            <!-- Graphic Chart Representation (Responsive SVG-based Bar Chart) -->
            <div class="h-64 flex items-end justify-between gap-2.5 pt-6 px-2 border-b border-surface-dim relative">
                @php
                    $maxVal = collect($graphData)->max('value');
                    $maxVal = $maxVal > 0 ? $maxVal : 1;
                @endphp
                @foreach($graphData as $g)
                    @php
                        $percentage = ($g['value'] / $maxVal) * 100;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 group h-full justify-end">
                        <!-- Tooltip on hover -->
                        <span class="opacity-0 group-hover:opacity-100 absolute -top-2 bg-surface-container-highest text-on-surface-variant text-[10px] font-bold py-1 px-2.5 rounded-lg shadow-md transition-opacity duration-200 pointer-events-none z-10">{{ $g['formatted'] }}</span>
                        <!-- Bar -->
                        <div class="w-full bg-secondary-container hover:bg-primary transition-colors duration-200 rounded-t-lg" style="height: {{ max($percentage, 5) }}%;"></div>
                        <!-- X Label -->
                        <span class="text-[11px] font-bold text-on-surface-variant mt-2 uppercase tracking-wide">{{ $g['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Breakdown & Best Sellers (lg:col-span-4) -->
        <div class="lg:col-span-4 flex flex-col gap-gutter">
            <!-- Payment Methods Breakdown -->
            <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
                <div>
                    <h5 class="font-display font-black text-md text-on-surface">Metode Pembayaran</h5>
                    <p class="text-xs text-on-surface-variant mt-1">Proporsi nominal transaksi.</p>
                </div>
                
                <div class="flex flex-col gap-3">
                    <!-- Cash bar -->
                    <div>
                        <div class="flex justify-between items-center text-xs text-on-surface-variant font-bold mb-1.5">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-amber-500"></span>Tunai/Cash</span>
                            <span>Rp{{ number_format($cashSales, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-surface-container h-2.5 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-full rounded-full" style="width: {{ $totalSales > 0 ? ($cashSales / $totalSales) * 100 : 0 }}%;"></div>
                        </div>
                    </div>
                    <!-- QRIS bar -->
                    <div>
                        <div class="flex justify-between items-center text-xs text-on-surface-variant font-bold mb-1.5">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-blue-500"></span>QRIS E-Wallet</span>
                            <span>Rp{{ number_format($qrisSales, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-surface-container h-2.5 rounded-full overflow-hidden">
                            <div class="bg-blue-500 h-full rounded-full" style="width: {{ $totalSales > 0 ? ($qrisSales / $totalSales) * 100 : 0 }}%;"></div>
                        </div>
                    </div>
                    <!-- Transfer bar -->
                    <div>
                        <div class="flex justify-between items-center text-xs text-on-surface-variant font-bold mb-1.5">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-emerald-500"></span>Bank Transfer</span>
                            <span>Rp{{ number_format($transferSales, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-surface-container h-2.5 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $totalSales > 0 ? ($transferSales / $totalSales) * 100 : 0 }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Seller Menu Card -->
            <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
                <div class="flex items-center justify-between pb-2 border-b border-surface-dim">
                    <h5 class="font-display font-black text-md text-on-surface">Menu Terlaris</h5>
                    <form action="{{ route('manager.dashboard') }}" method="GET" class="inline">
                        <input type="hidden" name="range" value="{{ $range }}">
                        <select name="best_seller_range" onchange="this.form.submit()" class="bg-transparent border-none text-xs font-bold text-primary focus:ring-0 p-0 cursor-pointer">
                            <option value="today" {{ $bestSellerRange === 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="week" {{ $bestSellerRange === 'week' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="month" {{ $bestSellerRange === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        </select>
                    </form>
                </div>
                
                <div class="flex flex-col gap-3.5">
                    @forelse($bestSellers as $index => $bs)
                        <div class="flex items-center gap-3.5">
                            <!-- Rank -->
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs {{ $index == 0 ? 'bg-amber-100 text-amber-800' : ($index == 1 ? 'bg-slate-100 text-slate-700' : 'bg-surface-container text-on-surface-variant') }}">{{ $index + 1 }}</span>
                            <!-- Menu Image -->
                            <img src="{{ $bs->menu->photo ?? 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=600&q=80' }}" class="w-10 h-10 rounded-lg object-cover" alt="{{ $bs->menu->name }}">
                            <!-- Details -->
                            <div class="flex-grow min-w-0">
                                <h6 class="font-bold text-sm text-on-surface truncate">{{ $bs->menu->name }}</h6>
                                <span class="text-xs text-on-surface-variant">Rp{{ number_format($bs->menu->price, 0, ',', '.') }}</span>
                            </div>
                            <!-- Count -->
                            <span class="font-display font-black text-sm text-primary text-right whitespace-nowrap">{{ $bs->total_sold }} porsi</span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-on-surface-variant text-xs">Belum ada transaksi penjualan pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
