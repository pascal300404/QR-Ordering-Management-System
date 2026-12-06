@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Kelola Harga Jual & HPP</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Bandingkan HPP, margin saat ini, dan target margin untuk menetapkan harga jual optimal.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pricing.history') }}" class="h-11 px-5 bg-surface-container hover:bg-surface-container-high text-on-surface font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 text-decoration-none">
                <span class="material-symbols-outlined text-[18px]">history</span> Riwayat Perubahan Harga
            </a>
        </div>
    </div>

    <!-- Parameter Setup Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 shadow-sm flex flex-col gap-base">
        <form action="{{ route('pricing.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-base items-end">
            <div class="md:col-span-6">
                <label for="margin" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Target Margin Keuntungan (%)</label>
                <div class="relative">
                    <input type="number" name="margin" id="margin" value="{{ $targetMargin * 100 }}" min="5" max="95" required class="h-11 pl-4 pr-12 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-on-surface-variant">%</span>
                </div>
            </div>
            
            <div class="md:col-span-3">
                <button type="submit" class="h-11 w-full bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">calculate</span> Hitung Ulang
                </button>
            </div>

            <div class="md:col-span-3">
                @if(request()->filled('filter'))
                    <a href="{{ route('pricing.index') }}" class="h-11 w-full border border-surface-dim hover:bg-surface-container-low text-on-surface font-bold text-sm rounded-xl flex items-center justify-center gap-2 text-decoration-none">
                        Tampilkan Semua Menu
                    </a>
                @else
                    <a href="{{ route('pricing.index') }}?filter=low_margin" class="h-11 w-full bg-red-50 hover:bg-red-100 text-error font-bold text-sm rounded-xl flex items-center justify-center gap-2 text-decoration-none">
                        Tampilkan Margin Rendah
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Pricing Console Table Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Nama Menu</th>
                        <th class="px-4 py-3 text-right">HPP Menu</th>
                        <th class="px-4 py-3 text-right">Harga Saat Ini</th>
                        <th class="px-4 py-3 text-center">Margin Saat Ini</th>
                        <th class="px-4 py-3 text-right text-green-700">Rekomendasi Harga</th>
                        <th class="px-4 py-3 text-center">Kesesuaian</th>
                        <th class="px-4 py-3 rounded-r-lg text-right" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim">
                    @forelse($menus as $menu)
                        @php
                            $hpp = $menu->hpp;
                            $currentMargin = $menu->current_margin;
                            $recommended = $menu->getRecommendedPrice($targetMargin);
                            $isMarginOk = $menu->price >= $recommended;
                        @endphp
                        <tr class="hover:bg-cream-surface/20 transition-colors">
                            <td class="px-4 py-3.5 font-bold text-on-surface">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $menu->photo ?? 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=600&q=80' }}" class="w-10 h-10 rounded-lg object-cover">
                                    <div>
                                        <span class="block text-sm font-bold text-on-surface">{{ $menu->name }}</span>
                                        <span class="block text-[11px] text-on-surface-variant font-medium">{{ $menu->category->name }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-bold text-error">Rp{{ number_format($hpp, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right font-black">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center font-bold">
                                @if($hpp <= 0)
                                    <span class="text-on-surface-variant/60">-</span>
                                @else
                                    <span class="{{ $currentMargin >= $targetMargin ? 'text-green-700' : 'text-error' }}">
                                        {{ number_format($currentMargin * 100, 1) }}%
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-bold text-green-700">Rp{{ number_format($recommended, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if($hpp <= 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-on-surface-variant/40"></span> Resep Kosong</span>
                                @elseif($isMarginOk)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-green-50 text-green-700 text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-green-700"></span> Margin Aman</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 text-error text-[10px] font-bold uppercase animate-pulse"><span class="w-1.5 h-1.5 rounded-full bg-error"></span> Margin Rendah</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if($hpp > 0 && !$isMarginOk)
                                    <form action="{{ route('pricing.adjust') }}" method="POST" onsubmit="return confirm('Terapkan harga jual rekomendasi Rp{{ number_format(round($recommended), 0, ',', '.') }} untuk {{ $menu->name }}?');">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                        <input type="hidden" name="new_price" value="{{ round($recommended) }}">
                                        <button type="submit" class="h-8 px-3.5 bg-green-700 hover:bg-green-800 text-on-primary font-bold text-xs rounded-lg transition-colors flex items-center gap-1.5 whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span> Terapkan Harga
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="h-8 px-3.5 bg-surface-container text-on-surface-variant/50 font-bold text-xs rounded-lg flex items-center gap-1.5 border border-surface-dim whitespace-nowrap mx-auto justify-center">
                                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant/40">check</span> Aman
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-on-surface-variant">Tidak ada menu yang terdaftar atau tidak ada menu dengan margin rendah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
