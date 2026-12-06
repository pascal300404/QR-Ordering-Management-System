@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pb-base relative z-10 pt-4">
        <div>
            <h1 class="font-display text-4xl font-bold text-on-surface">Menu Management</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Aktifkan atau nonaktifkan ketersediaan menu cafe dengan sekali klik.</p>
        </div>
        <div class="flex flex-wrap gap-4 w-full md:w-auto">
            <!-- Search bar -->
            <div class="relative w-full sm:w-64">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="search-input" class="w-full h-12 pl-12 pr-4 bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all" placeholder="Cari menu..." type="text">
            </div>
            <!-- Add Item Button -->
            <button onclick="openAddMenuModal()" class="h-12 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add</span> Tambah Menu Baru
            </button>
        </div>
    </div>

    <!-- Category Tabs -->
    <div class="flex gap-2 overflow-x-auto pb-2 scroll-smooth hide-scrollbar" id="category-tabs">
        <button class="h-12 px-6 rounded-full bg-secondary text-on-secondary font-bold text-sm whitespace-nowrap shadow-md transition-transform hover:scale-105 active:scale-95 category-btn" data-filter="all">
            Semua Kategori
        </button>
        @foreach($categories as $cat)
            <button class="h-12 px-6 rounded-full bg-surface-container text-on-surface-variant font-bold text-sm whitespace-nowrap hover:bg-surface-container-high transition-colors category-btn" data-filter="cat-{{ $cat->id }}">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>

    <!-- Menu Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-card-gap mt-4" id="menu-grid">
        @forelse($menus as $menu)
            @php
                $isAvailable = $menu->status === 'available';
                $grayscaleClass = $isAvailable ? '' : 'grayscale opacity-60';
                $badgeBg = $isAvailable ? 'bg-status-ready/20 text-status-ready' : 'bg-status-cancelled/20 text-status-cancelled';
                $badgeText = $isAvailable ? 'Available' : 'Unavailable';
                
                $toggleBtnClass = $isAvailable 
                    ? 'flex-grow h-12 rounded-xl bg-error-container text-on-error-container font-bold text-sm flex items-center justify-center gap-2 hover:bg-error transition-colors toggle-btn' 
                    : 'flex-grow h-12 rounded-xl bg-status-ready text-on-primary font-bold text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-colors toggle-btn';
                
                $toggleBtnText = $isAvailable 
                    ? '<span class="material-symbols-outlined text-[18px]">block</span> Nonaktifkan' 
                    : '<span class="material-symbols-outlined text-[18px]">check_circle</span> Aktifkan';
            @endphp
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-shadow flex flex-col overflow-hidden relative group menu-item" data-category="cat-{{ $menu->category_id }}">
                <div class="h-40 w-full relative overflow-hidden">
                    <img class="w-full h-full object-cover item-image-container {{ $grayscaleClass }}" src="{{ $menu->photo ?? 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=600' }}" alt="{{ $menu->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent opacity-80"></div>
                    <div class="absolute top-3 left-3 px-3 py-1 font-bold text-[11px] uppercase rounded-full backdrop-blur-md availability-badge {{ $badgeBg }}">
                        {{ $badgeText }}
                    </div>
                    
                    <!-- Quick action edit/delete overlays on hover -->
                    <div class="absolute top-3 right-3 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <button onclick="openEditMenuModal({{ json_encode($menu) }})" class="w-8 h-8 rounded-full bg-white text-on-surface shadow flex items-center justify-center hover:bg-neutral-100" title="Edit Menu">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>
                        <button onclick="confirmDeleteMenu({{ $menu->id }}, '{{ $menu->name }}')" class="w-8 h-8 rounded-full bg-white text-error shadow flex items-center justify-center hover:bg-red-50" title="Hapus Menu">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>
                
                <div class="p-4 flex flex-col flex-grow">
                    <span class="font-bold text-[10px] uppercase text-on-surface-variant tracking-wider mb-1">{{ $menu->category->name }}</span>
                    <h3 class="font-bold text-md text-on-surface leading-tight mb-2 truncate menu-title">{{ $menu->name }}</h3>
                    <p class="text-xs text-on-surface-variant line-clamp-2 min-h-[32px] mb-2">{{ $menu->description ?? 'Tidak ada deskripsi.' }}</p>
                    
                    <div class="flex justify-between items-end mt-auto pt-2">
                        <div>
                            <span class="text-[10px] text-on-surface-variant font-semibold block uppercase">Harga Jual</span>
                            <span class="font-bold text-lg text-primary">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-on-surface-variant font-semibold block uppercase">Stok</span>
                            <span class="font-bold text-sm {{ $menu->stock <= 5 ? 'text-error' : 'text-on-surface' }}">{{ $menu->stock }} pcs</span>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-4 pt-1">
                        <!-- AJAX status toggle button -->
                        <button type="button" onclick="toggleMenuStatus({{ $menu->id }}, this)" class="{{ $toggleBtnClass }}">
                            {!! $toggleBtnText !!}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-surface-container-lowest rounded-xl p-12 text-center text-on-surface-variant shadow-sm">
                <span class="material-symbols-outlined text-[48px] opacity-40">restaurant_menu</span>
                <p class="font-bold mt-2">Belum Ada Menu</p>
                <p class="text-sm">Klik "Tambah Menu Baru" di atas untuk menambahkan item menu.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Standalone Delete Form to trigger via js -->
<form id="delete-menu-form" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<!-- ========================================== -->
<!-- MODALS SECTION (PURE TAILWIND MODALS)     -->
<!-- ========================================== -->

<!-- Add Menu Modal -->
<div id="addMenuModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddMenuModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-lg z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">add_box</span> Tambah Menu Baru</h5>
            <button type="button" onclick="closeAddMenuModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 flex flex-col gap-3.5 max-h-[70vh] overflow-y-auto">
                <div>
                    <label for="category_id" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Nama Menu</label>
                    <input type="text" name="name" id="name" class="form-control h-11 px-3 w-full" placeholder="Contoh: Caramel Macchiato Iced" required style="border-radius: 10px; font-size: 0.9rem;">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="price" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Harga Jual (Rp)</label>
                        <input type="number" name="price" id="price" class="form-control h-11 px-3 w-full" placeholder="38000" required style="border-radius: 10px; font-size: 0.9rem;">
                    </div>
                    <div>
                        <label for="stock" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Stok Awal</label>
                        <input type="number" name="stock" id="stock" class="form-control h-11 px-3 w-full" placeholder="50" required style="border-radius: 10px; font-size: 0.9rem;">
                    </div>
                </div>

                <div>
                    <label for="status" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Status Ketersediaan</label>
                    <select name="status" id="status" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                        <option value="available">Tersedia (Available)</option>
                        <option value="unavailable">Habis (Unavailable)</option>
                    </select>
                </div>

                <div>
                    <label for="description" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control px-3 py-2 w-full" rows="2" placeholder="Masukkan rincian deskripsi menu..." style="border-radius: 10px; font-size: 0.9rem;"></textarea>
                </div>

                <div>
                    <label for="photo" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Foto Menu</label>
                    <input type="file" name="photo" id="photo" class="form-control h-11 px-3 w-full" accept="image/*" style="border-radius: 10px; font-size: 0.9rem; padding-top: 8px;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2">
                <button type="button" onclick="closeAddMenuModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Menu Modal -->
<div id="editMenuModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeEditMenuModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-lg z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">edit_square</span> Edit Menu</h5>
            <button type="button" onclick="closeEditMenuModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form id="editMenuForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 flex flex-col gap-3.5 max-h-[70vh] overflow-y-auto">
                <div>
                    <label for="edit_category_id" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Kategori</label>
                    <select name="category_id" id="edit_category_id" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="edit_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Nama Menu</label>
                    <input type="text" name="name" id="edit_name" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="edit_price" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Harga Jual (Rp)</label>
                        <input type="number" name="price" id="edit_price" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                    </div>
                    <div>
                        <label for="edit_stock" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Stok</label>
                        <input type="number" name="stock" id="edit_stock" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                    </div>
                </div>

                <div>
                    <label for="edit_status" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Status Ketersediaan</label>
                    <select name="status" id="edit_status" class="form-select h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.9rem;">
                        <option value="available">Tersedia (Available)</option>
                        <option value="unavailable">Habis (Unavailable)</option>
                    </select>
                </div>

                <div>
                    <label for="edit_description" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Deskripsi</label>
                    <textarea name="description" id="edit_description" class="form-control px-3 py-2 w-full" rows="2" style="border-radius: 10px; font-size: 0.9rem;"></textarea>
                </div>

                <div>
                    <label for="edit_photo" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Ganti Foto Menu (Biarkan kosong jika tetap)</label>
                    <input type="file" name="photo" id="edit_photo" class="form-control h-11 px-3 w-full" accept="image/*" style="border-radius: 10px; font-size: 0.9rem; padding-top: 8px;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2">
                <button type="button" onclick="closeEditMenuModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddMenuModal() {
        document.getElementById('category_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('price').value = '';
        document.getElementById('stock').value = '';
        document.getElementById('status').value = 'available';
        document.getElementById('description').value = '';
        document.getElementById('photo').value = '';
        document.getElementById('addMenuModal').classList.remove('hidden');
    }

    function closeAddMenuModal() {
        document.getElementById('addMenuModal').classList.add('hidden');
    }

    function openEditMenuModal(menu) {
        document.getElementById('editMenuForm').action = "{{ url('/admin/menus') }}/" + menu.id + "/update";
        document.getElementById('edit_category_id').value = menu.category_id;
        document.getElementById('edit_name').value = menu.name;
        document.getElementById('edit_price').value = Math.round(menu.price);
        document.getElementById('edit_stock').value = menu.stock;
        document.getElementById('edit_status').value = menu.status;
        document.getElementById('edit_description').value = menu.description || '';
        document.getElementById('edit_photo').value = '';
        
        document.getElementById('editMenuModal').classList.remove('hidden');
    }

    function closeEditMenuModal() {
        document.getElementById('editMenuModal').classList.add('hidden');
    }

    function confirmDeleteMenu(id, name) {
        if (confirm("Apakah Anda yakin ingin menghapus menu '" + name + "'?")) {
            const form = document.getElementById('delete-menu-form');
            form.action = "{{ url('/admin/menus') }}/" + id;
            form.submit();
        }
    }

    // AJAX Toggle Menu Availability
    function toggleMenuStatus(menuId, button) {
        const itemCard = button.closest('.menu-item');
        const imgContainer = itemCard.querySelector('.item-image-container');
        const badge = itemCard.querySelector('.availability-badge');
        
        button.disabled = true;
        const originalHtml = button.innerHTML;
        button.innerHTML = '<span class="material-symbols-outlined animate-spin text-[16px] align-middle">sync</span> Updating...';

        fetch("{{ url('/admin/menus') }}/" + menuId + "/toggle-status", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const isAvailable = data.status === 'available';
                
                if (isAvailable) {
                    imgContainer.classList.remove('grayscale', 'opacity-60');
                    badge.textContent = 'Available';
                    badge.className = 'absolute top-3 left-3 px-3 py-1 bg-status-ready/20 text-status-ready font-bold text-[11px] uppercase rounded-full backdrop-blur-md availability-badge';
                    
                    button.className = 'flex-grow h-12 rounded-xl bg-error-container text-on-error-container font-bold text-sm flex items-center justify-center gap-2 hover:bg-error transition-colors toggle-btn';
                    button.innerHTML = '<span class="material-symbols-outlined text-[18px]">block</span> Nonaktifkan';
                } else {
                    imgContainer.classList.add('grayscale', 'opacity-60');
                    badge.textContent = 'Unavailable';
                    badge.className = 'absolute top-3 left-3 px-3 py-1 bg-status-cancelled/20 text-status-cancelled font-bold text-[11px] uppercase rounded-full backdrop-blur-md availability-badge';
                    
                    button.className = 'flex-grow h-12 rounded-xl bg-status-ready text-on-primary font-bold text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-colors toggle-btn';
                    button.innerHTML = '<span class="material-symbols-outlined text-[18px]">check_circle</span> Aktifkan';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            button.innerHTML = originalHtml;
        })
        .finally(() => {
            button.disabled = false;
        });
    }

    // Search and Category Filter Logic
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.category-btn');
        const items = document.querySelectorAll('.menu-item');
        const searchInput = document.getElementById('search-input');

        let activeFilter = 'all';

        function filterMenu() {
            const query = searchInput.value.toLowerCase();

            items.forEach(item => {
                const category = item.getAttribute('data-category');
                const title = item.querySelector('.menu-title').textContent.toLowerCase();

                const matchesCategory = activeFilter === 'all' || category === activeFilter;
                const matchesSearch = title.includes(query);

                if (matchesCategory && matchesSearch) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Category Tab Filtering
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => {
                    t.classList.remove('bg-secondary', 'text-on-secondary', 'shadow-md');
                    t.classList.add('bg-surface-container', 'text-on-surface-variant');
                });
                
                tab.classList.remove('bg-surface-container', 'text-on-surface-variant');
                tab.classList.add('bg-secondary', 'text-on-secondary', 'shadow-md');

                activeFilter = tab.getAttribute('data-filter');
                filterMenu();
            });
        });

        // Search Input Filtering
        searchInput.addEventListener('input', filterMenu);
    });
</script>
@endsection
