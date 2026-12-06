@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Stok Bahan Baku Cafe</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Daftar stok bahan baku aktif. Kasir dapat mengurangi stok secara instan jika 1 kemasan telah habis digunakan.</p>
        </div>
    </div>

    <!-- Stock List Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Nama Bahan</th>
                        <th class="px-4 py-3 text-center" style="width: 180px;">Sisa Stok Saat Ini</th>
                        <th class="px-4 py-3 text-center" style="width: 250px;">Aksi Cepat (Kurangi 1)</th>
                        <th class="px-4 py-3 rounded-r-lg text-right" style="width: 280px;">Kurangi Kustom</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim">
                    @forelse($ingredients as $ing)
                        <tr class="hover:bg-cream-surface/20 transition-colors">
                            <td class="px-4 py-3.5 font-bold text-on-surface">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-on-surface">{{ $ing->name }}</span>
                                    <span class="text-[10px] text-on-surface-variant uppercase tracking-wider mt-0.5">Kemasan: {{ $ing->unit }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($ing->stock <= 3)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-50 text-error font-black text-xs animate-pulse">
                                        <span class="material-symbols-outlined text-[14px]">warning</span>
                                        {{ (float)$ing->stock }} {{ $ing->unit }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-50 text-green-700 font-bold text-xs">
                                        {{ (float)$ing->stock }} {{ $ing->unit }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($ing->stock >= 1)
                                    <form action="{{ route('admin.stock.decrement', $ing->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="amount" value="1">
                                        <button type="submit" class="h-9 px-4 bg-orange-50 hover:bg-orange-100 text-secondary border border-orange-200 font-bold text-xs rounded-xl transition-all inline-flex items-center gap-1.5 justify-center">
                                            <span class="material-symbols-outlined text-[16px]">remove_circle</span> Habis 1 {{ $ing->unit }}
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="h-9 px-4 bg-surface-container text-on-surface-variant/40 border border-surface-dim font-bold text-xs rounded-xl cursor-not-allowed inline-flex items-center gap-1.5 justify-center">
                                        <span class="material-symbols-outlined text-[16px]">block</span> Stok Habis
                                    </button>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if($ing->stock > 0)
                                    <form action="{{ route('admin.stock.decrement', $ing->id) }}" method="POST" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <div class="relative w-32">
                                            <input type="number" step="0.01" name="amount" min="0.01" max="{{ $ing->stock }}" placeholder="Jumlah" required class="h-9 px-3 w-full bg-surface-container rounded-xl font-body-md text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary transition-all">
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-on-surface-variant uppercase">{{ $ing->unit }}</span>
                                        </div>
                                        <button type="submit" class="h-9 px-4 bg-primary text-on-primary font-bold text-xs rounded-xl shadow-sm hover:opacity-90 transition-all flex items-center justify-center gap-1">
                                            Kurangi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-on-surface-variant/50">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-on-surface-variant">Belum ada bahan baku yang didaftarkan oleh manajer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
