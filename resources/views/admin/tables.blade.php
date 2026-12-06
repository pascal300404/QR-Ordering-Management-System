@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mt-base relative z-10 gap-4 pt-4">
        <div>
            <h1 class="font-display text-4xl font-bold text-on-surface">Kelola Tata Letak Meja</h1>
            <p class="font-body-md text-sm text-on-surface-variant mt-2">Denah lantai dan status ketersediaan meja cafe secara real-time.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-4 w-full md:w-auto">
            <!-- Filter buttons -->
            <div class="flex bg-surface-container rounded-full p-1 shadow-inner h-12">
                <button class="px-5 py-2 rounded-full bg-primary text-on-primary font-bold text-xs shadow-sm transition-all filter-btn" data-filter="all">Semua Meja</button>
                <button class="px-5 py-2 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-bold text-xs filter-btn" data-filter="available">Tersedia</button>
                <button class="px-5 py-2 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-bold text-xs filter-btn" data-filter="occupied">Terisi</button>
            </div>
            
            <!-- Add Table Button -->
            <button onclick="openAddTableModal()" class="h-12 px-6 bg-primary text-on-primary font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add</span> Tambah Meja Baru
            </button>
        </div>
    </div>

    <!-- Status Legend -->
    <div class="flex flex-wrap items-center gap-6 mt-2 relative z-10 text-xs font-bold uppercase tracking-wider text-on-surface-variant bg-surface-container-lowest p-4 rounded-2xl shadow-sm">
        <div class="flex items-center gap-2">
            <div class="w-3.5 h-3.5 rounded-full bg-teal-500 shadow-sm"></div>
            <span>Tersedia / Kosong</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-3.5 h-3.5 rounded-full bg-amber-400 shadow-sm"></div>
            <span>Terisi / Sedang Makan</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-3.5 h-3.5 rounded-full bg-surface-dim shadow-sm"></div>
            <span>Tutup / Nonaktif</span>
        </div>
    </div>

    <!-- Floor Plan / Seating Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-card-gap mt-4" id="seating-grid">
        @forelse($tables as $table)
            @php
                $order = $table->active_order;
                $isOccupied = $table->is_occupied;
                $statusAttr = $table->status === 'inactive' ? 'inactive' : ($isOccupied ? 'occupied' : 'available');
            @endphp
            
            @if($table->status === 'inactive')
                <!-- Inactive / Closed Table Card -->
                <div class="bg-surface-container/60 border border-surface-dim opacity-70 rounded-3xl p-6 h-[220px] flex flex-col justify-between relative group cursor-pointer transition-all hover:shadow-md table-card" data-status="inactive" onclick='openTableDetailsModal({{ json_encode($table) }})'>
                    <div class="flex justify-between items-start z-10 w-full">
                        <div class="flex flex-col gap-1">
                            <span class="font-bold text-[12px] text-on-surface-variant uppercase tracking-wider">Meja</span>
                            <span class="font-bold text-3xl text-on-surface-variant">{{ $table->table_number }}</span>
                        </div>
                        <div class="bg-surface-dim text-on-surface-variant px-3 py-1 rounded-full flex items-center gap-1.5">
                            <span class="font-bold text-[11px] uppercase tracking-wider">Tutup</span>
                        </div>
                    </div>
                    <div class="z-10 mt-auto text-xs text-on-surface-variant/80 italic">
                        Layanan meja sedang dinonaktifkan
                    </div>
                </div>
            @elseif($isOccupied && $order)
                <!-- Occupied Table Card -->
                <div class="bg-[#fdf9f4] border border-amber-200 rounded-3xl p-6 h-[220px] flex flex-col justify-between relative group cursor-pointer transition-all hover:shadow-md shadow-sm table-card" data-status="occupied" onclick='openTableDetailsModal({{ json_encode($table) }})'>
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-amber-400/5 rounded-full blur-2xl"></div>
                    
                    <div class="flex justify-between items-start z-10 w-full">
                        <div class="flex flex-col gap-1">
                            <span class="font-bold text-[12px] text-on-surface-variant uppercase tracking-wider">Meja</span>
                            <span class="font-bold text-3xl text-on-surface">{{ $table->table_number }}</span>
                        </div>
                        <div class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full flex items-center gap-1.5 shadow-sm">
                            <div class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></div>
                            <span class="font-bold text-[11px] uppercase tracking-wider">{{ $order->elapsed_minutes }} Min</span>
                        </div>
                    </div>
                    
                    <div class="z-10 mt-auto flex justify-between items-end w-full">
                        <div>
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Tagihan Sementara</span>
                            <span class="font-bold text-md text-primary block mt-0.5">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-on-surface-variant font-semibold mt-0.5 block">{{ $order->items_count }} Item Pesanan</span>
                        </div>
                        <!-- Customer Initials Circle -->
                        <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold text-xs uppercase shadow-sm">
                            {{ strtoupper(substr($order->customer_name, 0, 2)) }}
                        </div>
                    </div>
                </div>
            @else
                <!-- Available / Empty Table Card -->
                <div class="bg-surface-container-lowest border border-surface-dim rounded-3xl p-6 h-[220px] flex flex-col justify-between relative group cursor-pointer transition-all hover:shadow-md table-card" data-status="available" onclick='openTableDetailsModal({{ json_encode($table) }})'>
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-teal-500/5 rounded-full blur-2xl"></div>
                    
                    <div class="flex justify-between items-start z-10 w-full">
                        <div class="flex flex-col gap-1">
                            <span class="font-bold text-[12px] text-on-surface-variant uppercase tracking-wider">Meja</span>
                            <span class="font-bold text-3xl text-on-surface">{{ $table->table_number }}</span>
                        </div>
                        <div class="bg-teal-50 text-status-ready px-3 py-1 rounded-full flex items-center gap-1.5">
                            <div class="w-2 h-2 rounded-full bg-status-ready animate-pulse"></div>
                            <span class="font-bold text-[11px] uppercase tracking-wider">Kosong</span>
                        </div>
                    </div>
                    
                    <div class="z-10 mt-auto flex items-center justify-between text-status-ready opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="font-bold text-sm">Lihat Detail / QR</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-span-full bg-surface-container-lowest rounded-xl p-12 text-center text-on-surface-variant shadow-sm">
                <span class="material-symbols-outlined text-[48px] opacity-40">table_restaurant</span>
                <p class="font-bold mt-2">Belum Ada Meja</p>
                <p class="text-sm">Klik "Tambah Meja Baru" di atas untuk menambahkan meja cafe.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- ========================================== -->
<!-- MODALS SECTION (PURE TAILWIND MODALS)     -->
<!-- ========================================== -->

<!-- Add Table Modal -->
<div id="addTableModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeAddTableModal()"></div>
    
    <!-- Modal Content Card -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-md z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-primary text-on-primary py-4 px-6 flex justify-between items-center">
            <h5 class="font-bold text-md flex items-center gap-2"><span class="material-symbols-outlined">table_bar</span> Tambah Meja Baru</h5>
            <button type="button" onclick="closeAddTableModal()" class="text-on-primary/80 hover:text-on-primary">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <form action="{{ route('tables.store') }}" method="POST">
            @csrf
            <div class="p-6 flex flex-col gap-4">
                <div>
                    <label for="table_number" class="form-label text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Nomor Meja</label>
                    <input type="text" name="table_number" id="table_number" class="form-control h-11 px-3 w-full" placeholder="Contoh: 11" required style="border-radius: 10px; font-size: 0.95rem;">
                </div>
            </div>
            <div class="p-4 bg-surface-container-low flex justify-end gap-2">
                <button type="button" onclick="closeAddTableModal()" class="h-10 px-4 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-sm">Batal</button>
                <button type="submit" class="h-10 px-5 bg-primary text-on-primary rounded-xl font-bold text-sm hover:opacity-90">Simpan Meja</button>
            </div>
        </form>
    </div>
</div>

<!-- Unified Table Details Modal -->
<div id="tableDetailsModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeTableDetailsModal()"></div>
    
    <!-- Modal Content Card (Large) -->
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-2xl relative w-full max-w-4xl z-10 mx-4 border border-surface-dim animate-scale-up">
        <div class="bg-surface-container-highest text-on-surface py-4 px-6 flex justify-between items-center border-b border-surface-dim">
            <h5 class="font-bold text-md flex items-center gap-2" id="modalTableTitle">
                <span class="material-symbols-outlined">table_restaurant</span> Meja Detail
            </h5>
            <button type="button" onclick="closeTableDetailsModal()" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined text-[20px] align-middle">close</span>
            </button>
        </div>
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                
                <!-- Left: Table Config & QR Code (5 cols) -->
                <div class="md:col-span-5 flex flex-col items-center border-b md:border-b-0 md:border-r border-surface-dim/50 pb-gutter md:pb-0 md:pr-gutter gap-4 text-center">
                    <h6 class="font-bold text-xs uppercase tracking-wider text-on-surface-variant w-full text-left">Pemesanan Mandiri (QR)</h6>
                    
                    <div class="bg-white border border-surface-dim p-3 rounded-2xl shadow-inner inline-block">
                        <img id="modalQrImage" src="" class="w-40 h-40 object-contain" alt="Table QR">
                    </div>
                    
                    <div class="w-full text-xs text-left bg-surface-container-low p-3 rounded-xl flex flex-col gap-1.5">
                        <span class="text-on-surface-variant font-semibold">Tautan Scan Customer:</span>
                        <a id="modalQrLink" href="" target="_blank" class="text-primary font-bold hover:underline break-all"></a>
                        <span class="text-on-surface-variant mt-1.5 block">Token Meja: <code id="modalQrToken" class="font-mono bg-surface p-1 rounded font-bold text-on-surface"></code></span>
                    </div>
                    
                    <div class="flex gap-2 w-full">
                        <a id="modalPrintLink" href="" target="_blank" class="flex-1 h-10 bg-surface-container text-on-surface hover:bg-surface-container-high rounded-xl font-bold text-xs flex items-center justify-center gap-1 text-decoration-none shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">download</span> Cetak QR
                        </a>
                        <a id="modalSimulateLink" href="" target="_blank" class="flex-1 h-10 bg-primary text-on-primary hover:opacity-90 rounded-xl font-bold text-xs flex items-center justify-center gap-1 text-decoration-none shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">launch</span> Simulasi Order
                        </a>
                    </div>
                </div>
                
                <!-- Right: Seating / Active Order Details & Actions (7 cols) -->
                <div class="md:col-span-7 flex flex-col gap-4">
                    <!-- Active Order Panel -->
                    <div id="modalActiveOrderPanel" class="flex flex-col gap-3">
                        <h6 class="font-bold text-xs uppercase tracking-wider text-on-surface-variant">Detail Pesanan Aktif</h6>
                        
                        <div class="bg-yellow-50/60 border border-yellow-100 p-4 rounded-xl flex flex-col gap-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-on-surface text-md" id="modalCustomerName"></p>
                                    <p class="text-xs text-on-surface-variant mt-0.5" id="modalOrderTime"></p>
                                </div>
                                <span class="font-bold text-lg text-primary" id="modalOrderPrice"></span>
                            </div>
                            
                            <div class="w-full h-px bg-yellow-200/50"></div>
                            
                            <div class="flex flex-col gap-2 max-h-40 overflow-y-auto" id="modalOrderItemsList">
                                <!-- Items loaded dynamically -->
                            </div>
                            
                            <a id="modalManageOrderBtn" href="" class="h-10 bg-primary text-on-primary font-bold text-xs rounded-xl flex items-center justify-center gap-2 hover:opacity-90 text-decoration-none shadow-sm mt-1">
                                <span class="material-symbols-outlined text-[18px]">receipt_long</span> Kelola / Verifikasi Pesanan
                            </a>
                        </div>
                    </div>
                    
                    <!-- Empty Table Panel -->
                    <div id="modalEmptyTablePanel" class="flex flex-col items-center justify-center text-center p-6 bg-surface-container rounded-xl flex-grow opacity-75">
                        <span class="material-symbols-outlined text-[36px] text-status-ready">chair</span>
                        <h6 class="font-bold mt-2 text-on-surface">Meja Kosong (Tersedia)</h6>
                        <p class="text-xs text-on-surface-variant max-w-xs mt-1 leading-normal">Meja ini siap digunakan oleh pelanggan baru. Scan QR untuk langsung memulai pemesanan.</p>
                    </div>
                    
                    <div class="w-full h-px bg-surface-dim/40 my-1"></div>
                    
                    <!-- Form to Edit/Delete Table -->
                    <form id="modalEditTableForm" method="POST" class="flex flex-col gap-3">
                        @csrf
                        <h6 class="font-bold text-xs uppercase tracking-wider text-on-surface-variant">Pengaturan Meja</h6>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="form-label text-[11px] font-bold text-on-surface-variant uppercase block mb-1">Nomor Meja</label>
                                <input type="text" name="table_number" id="modalInputTableNumber" class="form-control h-10 px-3 w-full" required style="border-radius: 8px; font-size: 0.9rem;">
                            </div>
                            <div>
                                <label class="form-label text-[11px] font-bold text-on-surface-variant uppercase block mb-1">Status Layanan</label>
                                <select name="status" id="modalSelectStatus" class="form-select h-10 px-3 w-full" required style="border-radius: 8px; font-size: 0.9rem;">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Tutup (Nonaktif)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center mt-2">
                            <button type="button" id="modalDeleteBtn" onclick="" class="h-10 px-4 text-error hover:bg-error-container/20 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 border border-error/20">
                                <span class="material-symbols-outlined text-[16px]">delete</span> Hapus Meja
                            </button>
                            <button type="submit" class="h-10 px-5 bg-neutral-800 text-white rounded-xl font-bold text-xs hover:bg-neutral-900 shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                    
                    <!-- Standalone Delete Form to trigger via js -->
                    <form id="modalDeleteForm" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddTableModal() {
        document.getElementById('table_number').value = '';
        document.getElementById('addTableModal').classList.remove('hidden');
    }
    
    function closeAddTableModal() {
        document.getElementById('addTableModal').classList.add('hidden');
    }

    function closeTableDetailsModal() {
        document.getElementById('tableDetailsModal').classList.add('hidden');
    }

    function openTableDetailsModal(table) {
        // 1. Setup Header & Table Info
        document.getElementById('modalTableTitle').innerHTML = '<span class="material-symbols-outlined">table_restaurant</span> Meja ' + table.table_number + ' Detail';
        document.getElementById('modalInputTableNumber').value = table.table_number;
        document.getElementById('modalSelectStatus').value = table.status;
        
        // 2. Setup Edit and Delete Form Actions
        document.getElementById('modalEditTableForm').action = "{{ url('/admin/tables') }}/" + table.id + "/update";
        
        const deleteForm = document.getElementById('modalDeleteForm');
        deleteForm.action = "{{ url('/admin/tables') }}/" + table.id;
        document.getElementById('modalDeleteBtn').setAttribute('onclick', "confirmDeleteTable('" + table.table_number + "')");
        
        // 3. Setup QR Details
        const encodedUrl = encodeURIComponent(table.qr_url);
        document.getElementById('modalQrImage').src = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" + encodedUrl;
        document.getElementById('modalQrLink').href = table.qr_url;
        document.getElementById('modalQrLink').innerText = table.qr_url;
        document.getElementById('modalQrToken').innerText = table.qr_token;
        document.getElementById('modalPrintLink').href = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=" + encodedUrl;
        document.getElementById('modalSimulateLink').href = table.qr_url;
        
        // 4. Setup Occupancy Panels
        const activeOrderPanel = document.getElementById('modalActiveOrderPanel');
        const emptyTablePanel = document.getElementById('modalEmptyTablePanel');
        
        if (table.is_occupied && table.active_order) {
            // Show active order details, hide empty placeholder
            activeOrderPanel.classList.remove('hidden');
            emptyTablePanel.classList.add('hidden');
            
            document.getElementById('modalCustomerName').innerText = table.active_order.customer_name;
            document.getElementById('modalOrderTime').innerHTML = '<span class="material-symbols-outlined text-[12px] align-middle me-0.5">schedule</span> Terisi selama ' + table.active_order.elapsed_minutes + ' menit';
            document.getElementById('modalOrderPrice').innerText = 'Rp ' + table.active_order.total_price;
            
            // Build items list
            const itemsList = document.getElementById('modalOrderItemsList');
            itemsList.innerHTML = '';
            table.active_order.items.forEach(item => {
                let noteHtml = item.notes ? `<p class="text-[11px] text-[#ff6600] font-bold mt-0.5 flex items-center gap-0.5"><span class="material-symbols-outlined text-[13px]">info</span> "${item.notes}"</p>` : '';
                itemsList.innerHTML += `
                    <div class="flex justify-between items-start text-xs border-b border-surface-dim/40 py-1.5">
                        <div class="flex gap-2">
                            <span class="font-bold text-primary">${item.quantity}x</span>
                            <div class="flex flex-col">
                                <span class="font-semibold text-on-surface">${item.name}</span>
                                ${noteHtml}
                            </div>
                        </div>
                    </div>
                `;
            });
            
            document.getElementById('modalManageOrderBtn').href = "{{ url('/admin/orders') }}/" + table.active_order.id;
        } else {
            // Hide active order details, show empty placeholder
            activeOrderPanel.classList.add('hidden');
            emptyTablePanel.classList.remove('hidden');
        }
        
        document.getElementById('tableDetailsModal').classList.remove('hidden');
    }

    function confirmDeleteTable(tableNumber) {
        if (confirm("Apakah Anda yakin ingin menghapus Meja " + tableNumber + "? Semua pesanan terkait akan terpengaruh.")) {
            document.getElementById('modalDeleteForm').submit();
        }
    }

    // Seating client-side filters
    document.addEventListener('DOMContentLoaded', () => {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const tableCards = document.querySelectorAll('.table-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                // Update active button styling
                filterBtns.forEach(b => {
                    b.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
                    b.classList.add('bg-transparent', 'text-on-surface-variant');
                });
                
                e.target.classList.remove('bg-transparent', 'text-on-surface-variant');
                e.target.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');

                // Filter logic
                const filter = e.target.getAttribute('data-filter');
                tableCards.forEach(card => {
                    const status = card.getAttribute('data-status');
                    if (filter === 'all' || status === filter) {
                        card.style.display = 'flex';
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.style.opacity = '1';
                        }, 50);
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
