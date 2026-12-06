@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Riwayat Perubahan Harga Jual</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Log audit historis perubahan harga jual menu cafe.</p>
        </div>
        <div>
            <a href="{{ route('pricing.index') }}" class="h-11 px-5 bg-surface-container hover:bg-surface-container-high text-on-surface font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 text-decoration-none">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Kelola Harga
            </a>
        </div>
    </div>

    <!-- History Bento Card Table -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg" style="width: 80px;">No</th>
                        <th class="px-4 py-3">Nama Menu</th>
                        <th class="px-4 py-3 text-right">Harga Lama</th>
                        <th class="px-4 py-3 text-right text-green-700">Harga Baru</th>
                        <th class="px-4 py-3 text-center">Selisih</th>
                        <th class="px-4 py-3">Diubah Oleh</th>
                        <th class="px-4 py-3 rounded-r-lg">Waktu Pengubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim">
                    @forelse($histories as $index => $history)
                        @php
                            $diff = $history->new_price - $history->old_price;
                        @endphp
                        <tr class="hover:bg-cream-surface/20 transition-colors">
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-on-surface">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $history->menu->photo ?? 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=600&q=80' }}" class="w-8 h-8 rounded-lg object-cover">
                                    <span>{{ $history->menu->name ?? 'Menu Terhapus' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold">Rp{{ number_format($history->old_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right font-bold text-green-700">Rp{{ number_format($history->new_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center font-bold">
                                @if($diff > 0)
                                    <span class="text-green-700">+Rp{{ number_format($diff, 0, ',', '.') }}</span>
                                @elseif($diff < 0)
                                    <span class="text-error">-Rp{{ number_format(abs($diff), 0, ',', '.') }}</span>
                                @else
                                    <span class="text-on-surface-variant">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-medium">{{ $history->changedBy->name ?? 'System / Manager' }}</td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $history->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-on-surface-variant">Belum ada riwayat perubahan harga jual menu yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
