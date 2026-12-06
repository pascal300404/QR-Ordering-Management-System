@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pb-base relative z-10 pt-4">
        <div>
            <h1 class="font-display text-4xl font-bold text-on-surface">Kelola Bahan Baku</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Atur jumlah stok, satuan kemasan, dan harga beli bahan baku cafe.</p>
        </div>
        <div class="flex flex-wrap gap-4 w-full md:w-auto">
            <!-- Search bar -->
            <div class="relative w-full sm:w-64">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="search-input" class="w-full h-12 pl-12 pr-4 bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all" placeholder="Cari bahan..." type="text">
            </div>
            <!-- Add Button -->
            <button onclick="openAddIngredientModal()" class="h-12 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add</span> Tambah Bahan Baru
            </button>
        </div>
    </div>

    <!-- Ingredients List Bento Card (Full Width) -->
    <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl shadow-sm p-6 flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg" style="width: 80px;">No</th>
                        <th class="px-4 py-3">Nama Bahan</th>
                        <th class="px-4 py-3 text-center">Jumlah Stok & Satuan</th>
                        <th class="px-4 py-3 text-right">Harga Beli / Satuan</th>
                        <th class="px-4 py-3 text-center">Digunakan di Resep</th>
                        <th class="px-4 py-3 rounded-r-lg text-right" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim" id="ingredient-rows">
                    @forelse($ingredients as $index => $ing)
                        <tr class="hover:bg-cream-surface/20 transition-colors ingredient-row">
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-on-surface ingredient-name">{{ $ing->name }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if($ing->stock <= 3)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-error font-black text-xs animate-pulse" title="Stok menipis!">
                                        <span class="material-symbols-outlined text-[14px]">warning</span>
                                        {{ (float)$ing->stock }} {{ $ing->unit }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-surface-container text-on-surface font-bold text-xs rounded-full">
                                        {{ (float)$ing->stock }} {{ $ing->unit }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-black text-primary">Rp{{ number_format($ing->cost_per_unit, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="px-2.5 py-0.5 bg-blue-50 text-status-processing rounded-full font-bold text-[11px] uppercase">
                                    {{ $ing->menu_ingredients_count }} Menu
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right flex justify-end gap-2">
                                <button onclick="openEditIngredientModal({{ $ing->id }}, '{{ $ing->name }}', '{{ $ing->unit }}', {{ $ing->cost_per_unit }}, {{ $ing->stock }})" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="Edit Bahan Baku">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form action="{{ route('ingredients.destroy', $ing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bahan baku ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-error hover:bg-red-100 transition-colors" title="Hapus Bahan Baku">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-on-surface-variant">Belum ada bahan baku yang terdaftar.</td>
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

<!-- Add Ingredient Modal -->
<div id="addIngredientModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddIngredientModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">inventory</span> Tambah Bahan Baku Baru</h5>
            <button type="button" onclick="closeAddIngredientModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form action="{{ route('ingredients.store') }}" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Nama Bahan Baku</label>
                    <input type="text" name="name" id="name" class="form-control h-11 px-3 w-full" placeholder="Contoh: Susu UHT Fresh" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
                
                <div class="grid grid-cols-2 gap-base">
                    <div>
                        <label for="stock" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Jumlah Stok</label>
                        <input type="number" step="0.01" name="stock" id="stock" class="form-control h-11 px-3 w-full" placeholder="Contoh: 10" required style="border-radius: 10px; font-size: 0.95rem;">
                    </div>
                    <div>
                        <label for="unit" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Satuan Kemasan</label>
                        <select name="unit" id="unit" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                            <option value="botol">botol</option>
                            <option value="pcs">pcs</option>
                            <option value="kotak">kotak</option>
                            <option value="pack">pack</option>
                            <option value="kaleng">kaleng</option>
                            <option value="bungkus">bungkus</option>
                            <option value="karung">karung</option>
                            <option value="box">box</option>
                            <option value="gram">gram</option>
                            <option value="ml">ml</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="cost_per_unit" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Harga Beli Per Satuan Paket (Rp)</label>
                    <input type="number" step="0.01" name="cost_per_unit" id="cost_per_unit" class="form-control h-11 px-3 w-full" placeholder="Contoh: 18000" required style="border-radius: 10px; font-size: 0.95rem;">
                    <span class="text-xs text-on-surface-variant/80 block mt-2 leading-normal">
                        *Masukkan harga per kemasan terpilih. Misal Susu UHT seharga Rp18.000 per 1 kotak, maka input harga = <strong>18000</strong>.
                    </span>
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeAddIngredientModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Bahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Ingredient Modal -->
<div id="editIngredientModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeEditIngredientModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">edit_square</span> Edit Bahan Baku</h5>
            <button type="button" onclick="closeEditIngredientModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="edit_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Nama Bahan Baku</label>
                    <input type="text" name="name" id="edit_name" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
                
                <div class="grid grid-cols-2 gap-base">
                    <div>
                        <label for="edit_stock" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Jumlah Stok</label>
                        <input type="number" step="0.01" name="stock" id="edit_stock" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                    </div>
                    <div>
                        <label for="edit_unit" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Satuan Kemasan</label>
                        <select name="unit" id="edit_unit" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                            <option value="botol">botol</option>
                            <option value="pcs">pcs</option>
                            <option value="kotak">kotak</option>
                            <option value="pack">pack</option>
                            <option value="kaleng">kaleng</option>
                            <option value="bungkus">bungkus</option>
                            <option value="karung">karung</option>
                            <option value="box">box</option>
                            <option value="gram">gram</option>
                            <option value="ml">ml</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit_cost_per_unit" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Harga Beli Per Satuan Paket (Rp)</label>
                    <input type="number" step="0.01" name="cost_per_unit" id="edit_cost_per_unit" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeEditIngredientModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddIngredientModal() {
        document.getElementById('name').value = '';
        document.getElementById('stock').value = '';
        document.getElementById('unit').selectedIndex = 0;
        document.getElementById('cost_per_unit').value = '';
        document.getElementById('addIngredientModal').classList.remove('hidden');
    }

    function closeAddIngredientModal() {
        document.getElementById('addIngredientModal').classList.add('hidden');
    }

    function openEditIngredientModal(id, name, unit, cost, stock) {
        document.getElementById('editForm').action = "{{ url('/manager/ingredients') }}/" + id + "/update";
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_unit').value = unit;
        document.getElementById('edit_cost_per_unit').value = cost;
        document.getElementById('edit_stock').value = stock;
        document.getElementById('editIngredientModal').classList.remove('hidden');
    }

    function closeEditIngredientModal() {
        document.getElementById('editIngredientModal').classList.add('hidden');
    }

    // Client-side search logic
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search-input');
        const rows = document.querySelectorAll('.ingredient-row');

        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            
            rows.forEach(row => {
                const name = row.querySelector('.ingredient-name').textContent.toLowerCase();
                if (name.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
