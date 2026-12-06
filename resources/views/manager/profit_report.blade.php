@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Laporan Estimasi Laba Kotor</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Daftar margin profitabilitas, omzet, beban pokok (HPP) per menu pada rentang waktu terpilih.</p>
        </div>
    </div>

    <!-- Date Filters Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 shadow-sm flex flex-col gap-base">
        <form action="{{ route('reports.profit') }}" method="GET" class="flex flex-wrap items-end gap-base">
            <div>
                <label for="start_date" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="h-11 px-4 bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
            </div>
            <div>
                <label for="end_date" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="h-11 px-4 bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
            </div>
            <div class="grow sm:grow-0">
                <button type="submit" class="h-11 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2 w-full">
                    <span class="material-symbols-outlined text-[20px]">filter_list</span> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Financial Aggregations Bento Grid -->
    @php
        $totalSales = collect($profitStats)->sum('revenue');
        $totalHpp = collect($profitStats)->sum('hpp');
        $estimatedProfit = $totalSales - $totalHpp;
        $grossMargin = $totalSales > 0 ? ($estimatedProfit / $totalSales) * 100 : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter w-full">
        <!-- Sales Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Total Penjualan</span>
                <h3 class="font-display text-2xl font-black text-on-surface">Rp{{ number_format($totalSales, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Omzet kotor dari transaksi lunas</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-orange-50 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">payments</span>
            </div>
        </div>

        <!-- Cost of Goods Sold Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Total HPP (Beban Pokok)</span>
                <h3 class="font-display text-2xl font-black text-error">Rp{{ number_format($totalHpp, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Biaya bahan baku kumulatif</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-red-50 text-error flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">inventory</span>
            </div>
        </div>

        <!-- Profit Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Estimasi Laba Kotor</span>
                <h3 class="font-display text-2xl font-black text-green-700">Rp{{ number_format($estimatedProfit, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Laba sebelum operasional/sewa</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-green-50 text-green-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">trending_up</span>
            </div>
        </div>

        <!-- Gross Margin Percentage Card -->
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <span class="text-xs text-on-surface-variant font-bold uppercase tracking-wider block mb-1">Gross Margin Cafe</span>
                <h3 class="font-display text-2xl font-black text-primary">{{ number_format($grossMargin, 1) }}%</h3>
                <span class="text-[11px] text-on-surface-variant mt-1 block">Rasio efisiensi laba kotor</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-status-processing flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">percent</span>
            </div>
        </div>
    </div>

    <!-- P&L Table Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Nama Menu</th>
                        <th class="px-4 py-3 text-center">Kuantitas Terjual</th>
                        <th class="px-4 py-3 text-right">Pendapatan Kotor (Revenue)</th>
                        <th class="px-4 py-3 text-right">Beban Pokok (Total HPP)</th>
                        <th class="px-4 py-3 text-right text-green-700">Estimasi Laba Kotor</th>
                        <th class="px-4 py-3 rounded-r-lg text-center" style="width: 150px;">Profit Margin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim">
                    @forelse($profitStats as $stat)
                        <tr class="hover:bg-cream-surface/20 transition-colors">
                            <td class="px-4 py-3.5 font-bold text-on-surface">{{ $stat['name'] }}</td>
                            <td class="px-4 py-3.5 text-center font-semibold">{{ $stat['qty'] }} pcs</td>
                            <td class="px-4 py-3.5 text-right font-semibold">Rp{{ number_format($stat['revenue'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right text-error font-medium">Rp{{ number_format($stat['hpp'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right text-green-700 font-bold">Rp{{ number_format($stat['profit'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-block px-3 py-1 font-bold rounded-lg text-xs {{ $stat['margin'] >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-error' }}">
                                    {{ number_format($stat['margin'], 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-on-surface-variant">Belum ada transaksi penjualan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
