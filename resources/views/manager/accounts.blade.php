@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-base w-full pt-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface">Kelola Semua Akun</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Pusat konfigurasi akun manajer dan pembuatan akses staf kasir.</p>
        </div>
    </div>

    <!-- 2-Column Responsive Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter w-full items-start">
        
        <!-- Left Section: Cashiers Staff CRUD (lg:col-span-8) -->
        <div class="lg:col-span-8 flex flex-col gap-base">
            <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-base pb-3 border-b border-surface-dim">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[24px]">badge</span>
                        <h5 class="font-display font-black text-md text-on-surface">Akun Staf Admin / Kasir</h5>
                    </div>
                    <button onclick="openAddCashierModal()" class="h-10 px-4 bg-primary text-on-primary font-bold text-xs rounded-xl shadow-sm hover:opacity-90 transition-all flex items-center justify-center gap-1.5 w-full sm:w-auto">
                        <span class="material-symbols-outlined text-[18px]">person_add</span> Tambah Staf Baru
                    </button>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                        <thead class="bg-surface-container-low text-on-surface-variant font-bold">
                            <tr>
                                <th class="px-3 py-2.5 rounded-l-lg">No</th>
                                <th class="px-3 py-2.5">Nama Lengkap</th>
                                <th class="px-3 py-2.5">Username</th>
                                <th class="px-3 py-2.5">Email</th>
                                <th class="px-3 py-2.5 text-center">Status</th>
                                <th class="px-3 py-2.5 rounded-r-lg text-right" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-dim">
                            @forelse($cashiers as $index => $c)
                                <tr class="hover:bg-cream-surface/20 transition-colors">
                                    <td class="px-3 py-3 text-on-surface-variant">{{ $index + 1 }}</td>
                                    <td class="px-3 py-3 font-bold text-on-surface">{{ $c->name }}</td>
                                    <td class="px-3 py-3 font-mono text-xs text-on-surface-variant">{{ $c->username ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-on-surface-variant">{{ $c->email }}</td>
                                    <td class="px-3 py-3 text-center">
                                        @if($c->status === 'active')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-green-50 text-green-700 text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-green-700"></span> Aktif</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 text-error text-[10px] font-bold uppercase"><span class="w-1.5 h-1.5 rounded-full bg-error"></span> Locked</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-right flex justify-end gap-1.5">
                                        <!-- Toggle Status Lock -->
                                        <form action="{{ route('cashiers.toggle-status', $c->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $c->status === 'active' ? 'bg-orange-50 text-secondary' : 'bg-green-50 text-green-700' }} hover:opacity-90 transition-opacity" title="{{ $c->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                <span class="material-symbols-outlined text-[16px]">{{ $c->status === 'active' ? 'lock' : 'lock_open' }}</span>
                                            </button>
                                        </form>
                                        
                                        <!-- Edit Details -->
                                        <button onclick="openEditCashierModal({{ $c->id }}, '{{ $c->name }}', '{{ $c->username }}', '{{ $c->email }}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="Edit Akun">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </button>
                                        
                                        <!-- Delete Account -->
                                        <form action="{{ route('cashiers.destroy', $c->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun kasir ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-error hover:bg-red-100 transition-colors" title="Hapus Akun">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-on-surface-variant text-xs">Belum ada akun kasir yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Section: Manager Account details (lg:col-span-4) -->
        <div class="lg:col-span-4 flex flex-col gap-base">
            <div class="bg-surface-container-lowest border border-surface-dim rounded-2xl p-6 shadow-sm flex flex-col gap-base">
                <div class="flex items-center gap-2 pb-3 border-b border-surface-dim">
                    <span class="material-symbols-outlined text-primary text-[24px]">manage_accounts</span>
                    <h5 class="font-display font-black text-md text-on-surface">Kredensial Akun Manajer</h5>
                </div>

                <form action="{{ route('manager.accounts.update') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    
                    <!-- Manager Name -->
                    <div>
                        <label for="manager_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Nama Lengkap Manajer</label>
                        <input type="text" name="manager_name" id="manager_name" value="{{ old('manager_name', auth()->user()->name) }}" required class="h-11 px-3 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    </div>

                    <!-- Manager Email -->
                    <div>
                        <label for="manager_email" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Alamat Email Login</label>
                        <input type="email" name="manager_email" id="manager_email" value="{{ old('manager_email', auth()->user()->email) }}" required class="h-11 px-3 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    </div>

                    <!-- Change Password -->
                    <div>
                        <label for="manager_password" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Password Baru (Opsional)</label>
                        <input type="password" name="manager_password" id="manager_password" placeholder="Kosongkan jika tak diubah" class="h-11 px-3 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="manager_password_confirmation" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="manager_password_confirmation" id="manager_password_confirmation" placeholder="Ulangi password baru" class="h-11 px-3 w-full bg-surface-container rounded-xl font-body-md text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary transition-all">
                    </div>

                    <button type="submit" class="h-11 w-full bg-primary text-on-primary font-bold text-sm rounded-xl shadow-sm hover:opacity-90 transition-all flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">save</span> Simpan Akun Manajer
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- ========================================== -->
<!-- MODALS SECTION (PURE TAILWIND MODALS)     -->
<!-- ========================================== -->

<!-- Add Cashier Modal -->
<div id="addCashierModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddCashierModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">person_add</span> Buat Akun Kasir Baru</h5>
            <button type="button" onclick="closeAddCashierModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form action="{{ route('cashiers.store') }}" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control h-11 px-3 w-full" placeholder="Contoh: Pascal Kasir" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
                
                <div>
                    <label for="username" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Username</label>
                    <input type="text" name="username" id="username" class="form-control h-11 px-3 w-full" placeholder="Contoh: pascal_kasir" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>

                <div>
                    <label for="email" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" class="form-control h-11 px-3 w-full" placeholder="Contoh: kasir@7celcius.com" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>

                <div>
                    <label for="password" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Password</label>
                    <input type="password" name="password" id="password" class="form-control h-11 px-3 w-full" placeholder="Minimal 6 karakter" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeAddCashierModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Cashier Modal -->
<div id="editCashierModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeEditCashierModal()"></div>
    
    <!-- Modal Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="modal-title font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">edit_square</span> Edit Detail Akun</h5>
            <button type="button" onclick="closeEditCashierModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="edit_name" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
                
                <div>
                    <label for="edit_username" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>

                <div>
                    <label for="edit_email" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control h-11 px-3 w-full" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>

                <div>
                    <label for="edit_password" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Password Baru (Opsional)</label>
                    <input type="password" name="password" id="edit_password" class="form-control h-11 px-3 w-full" placeholder="Kosongkan jika tak diubah" style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2 border-t border-surface-dim">
                <button type="button" onclick="closeEditCashierModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddCashierModal() {
        document.getElementById('name').value = '';
        document.getElementById('username').value = '';
        document.getElementById('email').value = '';
        document.getElementById('password').value = '';
        document.getElementById('addCashierModal').classList.remove('hidden');
    }

    function closeAddCashierModal() {
        document.getElementById('addCashierModal').classList.add('hidden');
    }

    function openEditCashierModal(id, name, username, email) {
        document.getElementById('editForm').action = "{{ url('/manager/accounts/cashier') }}/" + id + "/update";
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_password').value = '';
        document.getElementById('editCashierModal').classList.remove('hidden');
    }

    function closeEditCashierModal() {
        document.getElementById('editCashierModal').classList.add('hidden');
    }
</script>
@endsection
