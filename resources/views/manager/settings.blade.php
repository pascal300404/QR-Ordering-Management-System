@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Pengaturan Cafe</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Kelola parameter profil cafe dan target margin keuntungan global.</p>
        </div>
    </div>

    <!-- Settings Forms Bento layout (1 col on mobile, 2 col on desktop) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter w-full">
        <!-- Cafe Settings Form -->
        <div class="lg:col-span-7 bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
            <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
                <span class="material-symbols-outlined text-primary text-[24px]">storefront</span>
                <h5 class="font-display font-black text-md text-on-surface">Profil & Parameter Cafe</h5>
            </div>

            <form action="{{ route('manager.settings.update') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                
                <!-- Cafe Name -->
                <div>
                    <label for="cafe_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Nama Cafe</label>
                    <input type="text" name="cafe_name" id="cafe_name" value="{{ old('cafe_name', $settings['cafe_name'] ?? '7°Celcius Cafe') }}" required class="h-12 px-4 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                </div>

                <!-- Cafe Info -->
                <div>
                    <label for="cafe_info" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Alamat & Informasi Cafe</label>
                    <textarea name="cafe_info" id="cafe_info" rows="3" class="p-4 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">{{ old('cafe_info', $settings['cafe_info'] ?? 'Main Street No. 7, Jakarta') }}</textarea>
                </div>

                <!-- Default Target Margin -->
                <div>
                    <label for="target_margin" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Target Margin Default (%)</label>
                    <div class="relative w-full sm:w-48">
                        <input type="number" name="target_margin" id="target_margin" value="{{ old('target_margin', $settings['target_margin'] ?? 50) }}" min="5" max="95" required class="h-12 pl-4 pr-12 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-on-surface-variant">%</span>
                    </div>
                    <span class="text-xs text-on-surface-variant/80 block mt-2 leading-relaxed">
                        *Target margin ini digunakan sistem untuk menghitung rekomendasi harga jual otomatis (Formula: HPP / (1 - Margin %)).
                    </span>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end gap-2 pt-2 border-t border-surface-dim">
                    <button type="submit" class="h-12 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">save</span> Simpan Pengaturan Cafe
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar Explanations (lg:col-span-5) -->
        <div class="lg:col-span-5 flex flex-col gap-gutter">
            <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
                <h5 class="font-display font-black text-sm text-on-surface">ℹ Informasi Alur Kerja HPP</h5>
                <p class="text-xs text-on-surface-variant leading-relaxed">
                    Sistem <strong>7°Celcius Cafe</strong> dikonfigurasi untuk menghitung Harga Pokok Penjualan (HPP) menu secara otomatis.
                </p>
                <div class="flex flex-col gap-3 mt-2 text-xs text-on-surface-variant">
                    <div class="flex gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                        <span>Apabila harga bahan baku diperbarui di modul **Bahan Baku**, sistem secara instan memperbarui HPP untuk semua resep menu terkait.</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                        <span>Menu dengan margin baru di bawah <strong>Target Margin Default</strong> Anda (misal: 50%) akan langsung muncul sebagai peringatan di dashboard utama Anda.</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                        <span>Anda dapat meninjau dan menerapkan penyesuaian harga jual yang disarankan dalam satu klik di modul **Harga & HPP**.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
