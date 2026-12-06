@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Notifikasi Bisnis</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Daftar kejadian krusial dan indikasi masalah keuangan cafe Anda.</p>
        </div>
    </div>

    <!-- Alert Groups Bento Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-gutter w-full">
        <!-- Low Margin Alert Group -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-error text-[24px]">warning</span>
                <h5 class="font-display font-black text-md text-on-surface">Menu Di Bawah Target Margin ({{ number_format($targetMargin * 100) }}%)</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-[500px] overflow-y-auto pr-1">
                @forelse($lowMarginMenus as $menu)
                    <div class="p-4 border border-red-100 rounded-xl bg-red-50/10 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $menu->name }}</h6>
                            <p class="text-xs text-on-surface-variant mt-1.5">
                                HPP: <span class="font-semibold text-error">Rp{{ number_format($menu->hpp, 0, ',', '.') }}</span> |
                                Harga Jual: <span class="font-semibold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                            </p>
                            <p class="text-[11px] font-bold text-error mt-1">
                                Margin saat ini: {{ number_format($menu->current_margin * 100, 1) }}%
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('pricing.index') }}?filter=low_margin" class="h-8 px-4 bg-error text-on-error hover:opacity-90 transition-opacity font-bold text-xs rounded-lg flex items-center justify-center text-decoration-none">
                                Terapkan Rekomendasi
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <span class="material-symbols-outlined text-green-600 text-[48px] mb-2">check_circle</span>
                        <p class="font-bold text-sm text-green-700">Semua Aman!</p>
                        <p class="text-xs text-on-surface-variant mt-1">Seluruh menu aktif memenuhi target margin minimum Anda.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Ingredient Price History Group -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-warning text-[24px]">history</span>
                <h5 class="font-display font-black text-md text-on-surface">Riwayat Perubahan Harga Bahan Baku</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-[500px] overflow-y-auto pr-1">
                @forelse($priceChanges as $change)
                    @php
                        $menusCount = $change->ingredient ? $change->ingredient->menuIngredients()->count() : 0;
                    @endphp
                    <div class="p-4 border border-surface-dim rounded-xl bg-surface-container-low/40 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $change->ingredient ? $change->ingredient->name : 'Bahan Baku' }}</h6>
                            <p class="text-xs text-on-surface-variant mt-1">
                                Perubahan harga: <span class="font-semibold line-through text-on-surface-variant">Rp{{ number_format($change->old_cost_per_unit, 0, ',', '.') }}</span>
                                <span class="font-bold text-error mx-1">→</span>
                                <span class="font-bold text-error">Rp{{ number_format($change->new_cost_per_unit, 0, ',', '.') }}</span>
                                / {{ $change->ingredient ? $change->ingredient->unit : 'unit' }}
                            </p>
                            <span class="text-[10px] text-on-surface-variant mt-2 block font-medium">
                                Tanggal: {{ $change->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} | Terkait dengan {{ $menusCount }} resep menu
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('simulation.index') }}?ingredient_id={{ $change->ingredient_id }}&simulated_cost={{ $change->new_cost_per_unit }}" class="h-8 px-4 bg-warning text-on-warning hover:opacity-90 font-bold text-xs rounded-lg flex items-center justify-center gap-1.5 text-decoration-none">
                                <span class="material-symbols-outlined text-[16px]">analytics</span> Lihat Dampak
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <span class="material-symbols-outlined text-on-surface-variant text-[48px] mb-2">info</span>
                        <p class="font-bold text-sm text-on-surface-variant">Tidak Ada Riwayat Perubahan</p>
                        <p class="text-xs text-on-surface-variant mt-1">Belum ada catatan perubahan harga beli bahan baku.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Ingredients Alert Group -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-error text-[24px]">inventory_2</span>
                <h5 class="font-display font-black text-md text-on-surface">Peringatan Stok Menipis (≤ 3)</h5>
            </div>
            
            <div class="flex flex-col gap-4 max-h-[500px] overflow-y-auto pr-1">
                @forelse($lowStockIngredients as $ing)
                    <div class="p-4 border border-red-100 rounded-xl bg-red-50/10 flex flex-col sm:flex-row sm:items-center justify-between gap-base">
                        <div>
                            <h6 class="font-bold text-sm text-on-surface">{{ $ing->name }}</h6>
                            <p class="text-xs text-error font-black mt-1">
                                Sisa Stok: {{ (float)$ing->stock }} {{ $ing->unit }}
                            </p>
                            <p class="text-[10px] text-on-surface-variant mt-1.5 leading-normal">
                                Stok bahan baku ini berada di bawah batas minimum pengamanan. Segera lakukan restock.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('ingredients.index') }}" class="h-8 px-4 bg-primary text-on-primary hover:opacity-90 transition-opacity font-bold text-xs rounded-lg flex items-center justify-center text-decoration-none">
                                Restock
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <span class="material-symbols-outlined text-green-600 text-[48px] mb-2">check_circle</span>
                        <p class="font-bold text-sm text-green-700">Semua Stok Aman!</p>
                        <p class="text-xs text-on-surface-variant mt-1">Seluruh bahan baku berada di tingkat aman (lebih dari 3).</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
