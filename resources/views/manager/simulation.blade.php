@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Simulasi Dampak Harga</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Simulasikan dampak kenaikan/penurunan harga bahan baku terhadap HPP dan Margin sebelum mengubah data riil.</p>
        </div>
    </div>

    <!-- Simulator Form Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
        <form action="{{ route('simulation.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-base items-end">
            <!-- Select Ingredient -->
            <div class="md:col-span-5">
                <label for="ingredient_id" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Pilih Bahan Baku</label>
                <select name="ingredient_id" id="ingredient_id" required class="h-12 px-4 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    <option value="" disabled selected>-- Pilih Bahan Baku --</option>
                    @foreach($ingredients as $ing)
                        <option value="{{ $ing->id }}" {{ $selectedIngredientId == $ing->id ? 'selected' : '' }}>
                            {{ $ing->name }} (Saat ini: Rp{{ number_format($ing->cost_per_unit, 2, ',', '.') }} / {{ $ing->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Simulated Cost -->
            <div class="md:col-span-4">
                <label for="simulated_cost" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Simulasi Harga Baru (Rp)</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant font-bold">Rp</span>
                    <input type="number" step="0.0001" name="simulated_cost" id="simulated_cost" value="{{ $simulatedCost }}" placeholder="Contoh: 22000" required class="h-12 pl-10 pr-4 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="md:col-span-3">
                <button type="submit" class="h-12 w-full px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">calculate</span> Hitung Simulasi
                </button>
            </div>
        </form>
    </div>

    <!-- Simulation Results -->
    @if($results !== null)
        <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-primary text-[24px]">analytics</span>
                <h5 class="font-display font-black text-md text-on-surface">Hasil Analisis Simulasi Dampak</h5>
            </div>

            <div class="p-4 bg-surface-container-low rounded-xl">
                <p class="text-sm text-on-surface-variant font-medium">
                    Bahan Baku: <strong class="text-on-surface">{{ $selectedIngredient->name }}</strong><br>
                    Harga Riil: <strong class="text-on-surface">Rp{{ number_format($selectedIngredient->cost_per_unit, 2, ',', '.') }} / {{ $selectedIngredient->unit }}</strong><br>
                    Harga Simulasi: <strong class="text-error">Rp{{ number_format($simulatedCost, 2, ',', '.') }} / {{ $selectedIngredient->unit }}</strong>
                    (@if($simulatedCost > $selectedIngredient->cost_per_unit)
                        <span class="text-error font-bold">Naik {{ number_format((($simulatedCost - $selectedIngredient->cost_per_unit) / $selectedIngredient->cost_per_unit) * 100, 1) }}%</span>
                    @elseif($simulatedCost < $selectedIngredient->cost_per_unit)
                        <span class="text-green-700 font-bold">Turun {{ number_format((($selectedIngredient->cost_per_unit - $simulatedCost) / $selectedIngredient->cost_per_unit) * 100, 1) }}%</span>
                    @else
                        Tidak berubah
                    @endif)
                </p>
            </div>

            @if(count($results) > 0)
                <div class="overflow-x-auto w-full">
                    <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                        <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">Nama Menu</th>
                                <th class="px-4 py-3 text-right">HPP Sebelum</th>
                                <th class="px-4 py-3 text-right text-error">HPP Simulasi</th>
                                <th class="px-4 py-3 text-center">Margin Sebelum</th>
                                <th class="px-4 py-3 text-center text-error">Margin Simulasi</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Rekomendasi Harga</th>
                                <th class="px-4 py-3 rounded-r-lg text-right" style="width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-dim">
                            @foreach($results as $res)
                                <tr class="hover:bg-cream-surface/20 transition-colors">
                                    <td class="px-4 py-3.5 font-bold text-on-surface">
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $res['menu']->photo ?? 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=600&q=80' }}" class="w-8 h-8 rounded-lg object-cover">
                                            <span>{{ $res['menu']->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-medium">Rp{{ number_format($res['current_hpp'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-right font-bold text-error">Rp{{ number_format($res['simulated_hpp'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-center font-medium">{{ number_format($res['current_margin'], 1) }}%</td>
                                    <td class="px-4 py-3.5 text-center font-bold {{ $res['simulated_margin'] < $res['current_margin'] ? 'text-error' : 'text-green-700' }}">{{ number_format($res['simulated_margin'], 1) }}%</td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if($res['margin_decreased'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 text-error text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-error"></span> Margin Turun</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-green-50 text-green-700 text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-green-700"></span> Margin Aman</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-green-700">Rp{{ number_format($res['recommended_price'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-right">
                                        <a href="{{ route('pricing.index') }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-surface-container hover:bg-surface-container-high rounded-lg text-on-surface font-bold text-xs text-decoration-none">
                                            Terapkan Harga
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center py-6 text-on-surface-variant font-medium">Bahan baku ini tidak digunakan pada resep menu mana pun.</p>
            @endif
        </div>
    @endif
</div>
@endsection
