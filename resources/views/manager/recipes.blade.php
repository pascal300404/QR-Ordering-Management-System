@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Komposisi Resep Menu</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Kelola resep/komposisi bahan baku untuk setiap menu untuk menghitung HPP secara otomatis.</p>
        </div>
        <div>
            @if($menusWithoutRecipe->count() > 0)
                <button onclick="openAddRecipeModal()" class="h-11 px-5 bg-primary text-on-primary font-bold text-sm rounded-xl flex items-center justify-center gap-1.5 shadow-md hover:shadow-lg hover:opacity-90 transition-all whitespace-nowrap">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span> Tambah Resep
                </button>
            @else
                <button disabled class="h-11 px-5 bg-surface-container text-on-surface-variant/40 border border-surface-dim font-bold text-sm rounded-xl flex items-center justify-center gap-1.5 cursor-not-allowed whitespace-nowrap" title="Semua menu sudah memiliki resep">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span> Semua Resep Lengkap
                </button>
            @endif
        </div>
    </div>

    <!-- Active Recipes Table Bento Card -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
        <div class="flex items-center gap-2 pb-2 border-b border-surface-dim">
            <span class="material-symbols-outlined text-primary text-[24px]">menu_book</span>
            <h5 class="font-display font-black text-md text-on-surface">Daftar Resep Aktif (Sudah Memiliki Resep)</h5>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg" style="width: 250px;">Nama Menu</th>
                        <th class="px-4 py-3">Komposisi Resep (Bahan & Kebutuhan)</th>
                        <th class="px-4 py-3 text-right" style="width: 150px;">Total HPP</th>
                        <th class="px-4 py-3 rounded-r-lg text-right" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim">
                    @forelse($menusWithRecipe as $menu)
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
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($menu->menuIngredients as $mi)
                                        @if($mi->ingredient)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-container border border-surface-dim font-bold text-xs text-on-surface">
                                                {{ $mi->ingredient->name }} &nbsp;<span class="text-primary font-black">{{ number_format($mi->quantity, 0) }} {{ $mi->ingredient->unit }}</span> 
                                                <span class="text-on-surface-variant/70 font-medium text-[10px]">(Rp{{ number_format($mi->quantity * $mi->ingredient->cost_per_unit, 0) }})</span>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-black text-error">
                                Rp{{ number_format($menu->hpp, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <button 
                                    data-menu-id="{{ $menu->id }}" 
                                    data-menu-name="{{ $menu->name }}" 
                                    data-recipe='@json($menu->ingredients->pluck("pivot.quantity", "id"))'
                                    class="h-9 px-4 bg-surface-container text-on-surface border border-surface-dim font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 hover:bg-surface-container-high transition-colors ml-auto btn-kelola-resep">
                                    <span class="material-symbols-outlined text-[16px]">edit</span> Edit Resep
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-on-surface-variant text-xs">Belum ada resep menu yang dibuat. Silakan klik "Tambah Resep" di atas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODALS SECTION (PURE TAILWIND MODALS)     -->
<!-- ========================================== -->

<!-- 1. ADD RECIPE MODAL -->
<div id="addRecipeModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddRecipeModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-4xl z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">add_circle</span> Tambah Resep Menu Baru</h5>
            <button type="button" onclick="closeAddRecipeModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        
        <form id="addRecipeForm" method="POST">
            @csrf
            <div class="p-6 max-h-[60vh] overflow-y-auto flex flex-col gap-5">
                
                <!-- Dropdown Select Menu -->
                <div class="bg-surface-container border border-surface-dim p-4 rounded-2xl flex flex-col gap-2">
                    <label for="add_menu_id" class="block font-bold text-sm text-on-surface">Pilih Menu (Yang Belum Memiliki Resep)</label>
                    <select id="add_menu_id" required class="h-11 px-3 w-full bg-surface-container-lowest rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all" onchange="updateAddFormAction(this.value)">
                        <option value="" disabled selected>-- Pilih Menu --</option>
                        @foreach($menusWithoutRecipe as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }} ({{ $menu->category->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl text-xs text-on-surface-variant font-medium flex gap-2">
                    <span class="material-symbols-outlined text-primary text-[18px]">info</span>
                    <span>Tentukan gram/mililiter/pcs bahan baku di bawah untuk menyajikan 1 porsi menu terpilih.</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-base">
                    @foreach($ingredients as $ingredient)
                        <div class="p-4 border border-surface-dim rounded-2xl bg-surface-container-low flex flex-col justify-between gap-3">
                            <div>
                                <label for="add_ing_{{ $ingredient->id }}" class="block font-bold text-sm text-on-surface mb-0.5">{{ $ingredient->name }}</label>
                                <span class="text-[10px] text-on-surface-variant font-medium block">Satuan: {{ $ingredient->unit }} | Cost: Rp{{ number_format($ingredient->cost_per_unit, 0) }}</span>
                            </div>
                            <div class="relative w-full">
                                <input type="number" step="0.01" name="ingredients[{{ $ingredient->id }}]" id="add_ing_{{ $ingredient->id }}" placeholder="0" class="h-10 pl-4 pr-12 w-full bg-surface-container-lowest rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-on-surface-variant/80 uppercase">{{ $ingredient->unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeAddRecipeModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Resep</button>
            </div>
        </form>
    </div>
</div>


<!-- 2. EDIT/DETAIL RECIPE MODAL -->
<div id="recipeModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeRecipeModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-4xl z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined text-primary">edit_note</span> Edit Komposisi Resep: <span id="recipeMenuName" class="font-black text-primary"></span></h5>
            <button type="button" onclick="closeRecipeModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        
        <form id="recipeForm" method="POST">
            @csrf
            <div class="p-6 max-h-[60vh] overflow-y-auto">
                <div class="p-4 bg-surface-container-low border border-surface-dim rounded-2xl mb-5 text-xs text-on-surface-variant font-medium flex gap-2">
                    <span class="material-symbols-outlined text-primary text-[18px]">info</span>
                    <span>Ubah takaran komposisi di bawah. Masukkan angka <strong>0</strong> atau kosongkan jika tidak lagi menggunakan bahan tersebut.</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-base">
                    @foreach($ingredients as $ingredient)
                        <div class="p-4 border border-surface-dim rounded-2xl bg-surface-container-low flex flex-col justify-between gap-3">
                            <div>
                                <label for="ing_{{ $ingredient->id }}" class="block font-bold text-sm text-on-surface mb-0.5">{{ $ingredient->name }}</label>
                                <span class="text-[10px] text-on-surface-variant font-medium block">Satuan: {{ $ingredient->unit }} | Cost: Rp{{ number_format($ingredient->cost_per_unit, 0) }}</span>
                            </div>
                            <div class="relative w-full">
                                <input type="number" step="0.01" name="ingredients[{{ $ingredient->id }}]" id="ing_{{ $ingredient->id }}" placeholder="0" class="h-10 pl-4 pr-12 w-full bg-surface-container-lowest rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all ingredient-input">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-on-surface-variant/80 uppercase">{{ $ingredient->unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeRecipeModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // --- ADD RECIPE LOGIC ---
    function openAddRecipeModal() {
        // Reset select dropdown
        document.getElementById('add_menu_id').selectedIndex = 0;
        document.getElementById('addRecipeForm').action = "";
        
        // Reset all ingredients inputs
        @foreach($ingredients as $ingredient)
            document.getElementById('add_ing_{{ $ingredient->id }}').value = '';
        @endforeach
        
        document.getElementById('addRecipeModal').classList.remove('hidden');
    }

    function closeAddRecipeModal() {
        document.getElementById('addRecipeModal').classList.add('hidden');
    }

    function updateAddFormAction(menuId) {
        if (menuId) {
            document.getElementById('addRecipeForm').action = "{{ url('/manager/recipes') }}/" + menuId;
        }
    }

    // --- EDIT RECIPE LOGIC ---
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-kelola-resep').forEach(button => {
            button.addEventListener('click', function () {
                const menuId = this.getAttribute('data-menu-id');
                const menuName = this.getAttribute('data-menu-name');
                const recipeQuantities = JSON.parse(this.getAttribute('data-recipe') || '{}');
                
                document.getElementById('recipeForm').action = "{{ url('/manager/recipes') }}/" + menuId;
                document.getElementById('recipeMenuName').innerText = menuName;
                
                // Reset all inputs first
                document.querySelectorAll('.ingredient-input').forEach(input => {
                    input.value = '';
                });

                // Populate quantities if exists
                for (const ingredientId in recipeQuantities) {
                    const input = document.getElementById('ing_' + ingredientId);
                    if (input) {
                        input.value = parseFloat(recipeQuantities[ingredientId]);
                    }
                }

                document.getElementById('recipeModal').classList.remove('hidden');
            });
        });
    });

    function closeRecipeModal() {
        document.getElementById('recipeModal').classList.add('hidden');
    }
</script>
@endsection
