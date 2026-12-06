@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pb-base relative z-10 pt-4">
        <div>
            <h1 class="font-display text-4xl font-bold text-on-surface">Kategori Management</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Kelola kategori makanan dan minuman cafe untuk pengelompokan menu.</p>
        </div>
        <div class="flex flex-wrap gap-4 w-full md:w-auto">
            <!-- Search bar -->
            <div class="relative w-full sm:w-64">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="search-input" class="w-full h-12 pl-12 pr-4 bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all" placeholder="Cari kategori..." type="text">
            </div>
            <!-- Add Button -->
            <button onclick="openAddCategoryModal()" class="h-12 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add</span> Tambah Kategori Baru
            </button>
        </div>
    </div>

    <!-- Category Bento Card List (Full Width) -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-container-padding flex flex-col gap-gutter">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg" style="width: 80px;">No</th>
                        <th class="px-4 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Jumlah Menu</th>
                        <th class="px-4 py-3 rounded-r-lg text-right" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-dim" id="category-rows">
                    @forelse($categories as $index => $cat)
                        <tr class="hover:bg-cream-surface/20 transition-colors category-row">
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-on-surface category-name">{{ $cat->name }}</td>
                            <td class="px-4 py-3.5"><code class="font-mono bg-surface p-1 rounded text-xs text-[#b38600]">{{ $cat->slug }}</code></td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 bg-blue-50 text-status-processing rounded-full font-bold text-[11px] uppercase">
                                    {{ $cat->menus_count }} Menu
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right flex justify-end gap-2">
                                <button onclick="openEditCategoryModal({{ $cat->id }}, '{{ $cat->name }}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="Edit Kategori">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua menu terkait akan kehilangan kategori.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-error hover:bg-red-100 transition-colors" title="Hapus Kategori">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-on-surface-variant">Belum ada kategori yang terdaftar.</td>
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

<!-- Add Category Modal -->
<div id="addCategoryModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddCategoryModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">category</span> Tambah Kategori Baru</h5>
            <button type="button" onclick="closeAddCategoryModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="form-control h-11 px-3 w-full" placeholder="Contoh: Non-Coffee" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2">
                <button type="button" onclick="closeAddCategoryModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeEditCategoryModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">edit_square</span> Edit Kategori</h5>
            <button type="button" onclick="closeEditCategoryModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="edit_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="edit_name" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2">
                <button type="button" onclick="closeEditCategoryModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddCategoryModal() {
        document.getElementById('name').value = '';
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }

    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }

    function openEditCategoryModal(id, name) {
        document.getElementById('editForm').action = "{{ url('/admin/categories') }}/" + id + "/update";
        document.getElementById('edit_name').value = name;
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }

    // Client-side search logic
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search-input');
        const rows = document.querySelectorAll('.category-row');

        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            
            rows.forEach(row => {
                const name = row.querySelector('.category-name').textContent.toLowerCase();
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
