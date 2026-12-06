@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in pt-4">
    <!-- Header Navigation Back Link -->
    <div class="flex items-center justify-between gap-base w-full pb-base relative z-10">
        <div class="flex items-center gap-3">
            <a href="{{ route('orders.index') }}" class="w-10 h-10 rounded-full bg-surface-container hover:bg-surface-container-high transition-colors flex items-center justify-center text-on-surface-variant text-decoration-none">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="font-display text-3xl font-bold text-on-surface">Detail Pesanan #{{ $order->order_number }}</h1>
                <p class="font-body-md text-xs text-on-surface-variant mt-1">Kelola tiket transaksi, verifikasi pembayaran, dan status operasional.</p>
            </div>
        </div>
        <div>
            <span class="px-4 py-2 bg-secondary-container text-on-secondary-container font-bold text-xs uppercase rounded-full shadow-sm">
                Meja {{ $order->table->table_number ?? '--' }}
            </span>
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mt-2 relative z-10">
        
        <!-- Left Section: Transaction Details & Payment Proof (Col 8) -->
        <div class="lg:col-span-8 flex flex-col gap-gutter">
            
            <!-- Rincian Transaksi Card -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 md:p-8 shadow-sm flex flex-col gap-6">
                <div class="flex justify-between items-center pb-2 border-b border-surface-dim">
                    <h5 class="font-bold text-lg text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span> Rincian Item Belanja
                    </h5>
                    <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">
                        {{ $order->orderItems->count() }} item
                    </span>
                </div>

                <!-- Customer & Order Metadata Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-surface rounded-2xl p-4 border border-surface-dim">
                    <div>
                        <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Pelanggan</span>
                        <strong class="text-sm text-on-surface block mt-1">{{ $order->customer_name }}</strong>
                        <span class="text-xs text-on-surface-variant block mt-0.5">{{ $order->customer_phone ?? 'Tidak ada nomor telepon' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Waktu Pemesanan</span>
                        <strong class="text-sm text-on-surface block mt-1">{{ $order->created_at->format('d F Y') }}</strong>
                        <span class="text-xs text-on-surface-variant block mt-0.5">{{ $order->created_at->format('H:i:s') }} WIB</span>
                    </div>
                </div>

                <!-- Menu Item Details Table -->
                <div class="overflow-x-auto w-full">
                    <table class="min-w-full divide-y divide-surface-dim align-middle text-sm text-left">
                        <thead class="bg-surface-container-low text-on-surface-variant font-bold text-xs">
                            <tr>
                                <th class="px-4 py-2.5 rounded-l-lg">Menu</th>
                                <th class="px-4 py-2.5 text-center" style="width: 100px;">Jumlah</th>
                                <th class="px-4 py-2.5 text-right" style="width: 150px;">Harga Satuan</th>
                                <th class="px-4 py-2.5 rounded-r-lg text-right" style="width: 150px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-dim">
                            @foreach($order->orderItems as $item)
                                <tr class="hover:bg-cream-surface/20 transition-colors">
                                    <td class="px-4 py-3.5">
                                        <span class="font-bold text-on-surface block">{{ $item->menu->name ?? 'Menu Dihapus' }}</span>
                                        @if($item->notes)
                                            <span class="inline-flex items-center gap-1 text-[11px] text-secondary font-semibold mt-1 bg-secondary-container/20 px-2.5 py-0.5 rounded-full">
                                                <span class="material-symbols-outlined text-[12px]">chat_bubble_outline</span> "{{ $item->notes }}"
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-bold text-on-surface">{{ $item->quantity }}x</td>
                                    <td class="px-4 py-3.5 text-right font-semibold text-on-surface-variant">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-right font-bold text-primary">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Customer General Notes -->
                @if($order->notes)
                    <div class="p-4 bg-surface-container-low rounded-2xl border border-surface-dim">
                        <span class="font-bold text-xs text-on-surface-variant uppercase tracking-wider block mb-1">Catatan Tambahan Customer</span>
                        <p class="text-sm text-on-surface italic">"{{ $order->notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- Informasi Pembayaran Card -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 md:p-8 shadow-sm flex flex-col gap-6">
                <div class="flex justify-between items-center pb-2 border-b border-surface-dim">
                    <h5 class="font-bold text-lg text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">credit_card</span> Informasi & Verifikasi Pembayaran
                    </h5>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <!-- Left Payment Details Column -->
                    <div class="flex flex-col gap-4">
                        <div>
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Metode Pembayaran</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container font-bold text-xs uppercase text-on-surface rounded-full mt-1.5 shadow-inner">
                                <span class="material-symbols-outlined text-[16px]">
                                    {{ $order->payment_method === 'cash' ? 'payments' : ($order->payment_method === 'qris' ? 'qr_code_scanner' : 'account_balance') }}
                                </span>
                                {{ $order->payment_method }}
                            </span>
                        </div>
                        
                        <div>
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Total Tagihan</span>
                            <strong class="text-2xl font-bold text-primary block mt-1">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        </div>
                        
                        <div>
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Status Transaksi</span>
                            <div class="mt-1.5">
                                @if($order->latestPayment)
                                    @if($order->latestPayment->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-status-paid/10 text-status-paid rounded-full font-bold text-xs">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> Disetujui / Lunas
                                        </span>
                                        <div class="text-[11px] text-on-surface-variant mt-2.5 leading-relaxed bg-surface p-2.5 rounded-xl border border-surface-dim">
                                            Diverifikasi oleh: <strong class="text-on-surface">{{ $order->latestPayment->verifiedBy->name ?? 'System' }}</strong><br>
                                            Pada: <span class="font-mono text-on-surface">{{ $order->latestPayment->verified_at ? $order->latestPayment->verified_at->format('d/m/Y H:i') : '--' }}</span>
                                        </div>
                                    @elseif($order->latestPayment->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-status-cancelled/10 text-status-cancelled rounded-full font-bold text-xs">
                                            <span class="material-symbols-outlined text-[14px]">cancel</span> Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-status-pending/10 text-[#c29600] rounded-full font-bold text-xs animate-pulse">
                                            <span class="material-symbols-outlined text-[14px]">pending</span> Menunggu Verifikasi
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-container text-on-surface-variant rounded-full font-bold text-xs">
                                        <span class="material-symbols-outlined text-[14px]">payments</span> Belum Mengirim Pembayaran
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right Payment Receipt Column -->
                    <div class="flex flex-col gap-3 p-4 bg-surface rounded-2xl border border-surface-dim items-center justify-center min-h-[200px]">
                        @if($order->latestPayment && $order->latestPayment->proof_of_payment)
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider self-start flex items-center gap-1 mb-1">
                                <span class="material-symbols-outlined text-[14px]">image</span> Bukti Transfer / Pembayaran
                            </span>
                            <a href="{{ asset($order->latestPayment->proof_of_payment) }}" target="_blank" title="Klik untuk memperbesar gambar" class="relative group block overflow-hidden rounded-xl border border-surface-dim hover:ring-2 hover:ring-secondary transition-all">
                                <img src="{{ asset($order->latestPayment->proof_of_payment) }}" class="max-h-48 max-w-full object-contain transition-transform duration-300 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity duration-300">
                                    <span class="material-symbols-outlined text-[24px]">zoom_in</span>
                                </div>
                            </a>
                            <span class="text-[10px] text-on-surface-variant mt-1.5 italic text-center">Klik gambar untuk membuka tab baru.</span>
                        @else
                            <div class="flex flex-col items-center justify-center text-center p-4">
                                <span class="material-symbols-outlined text-[48px] text-on-surface-variant opacity-30">receipt_long</span>
                                <p class="text-xs font-bold text-on-surface mt-2">Tidak Ada Lampiran Bukti</p>
                                <p class="text-[11px] text-on-surface-variant mt-1 leading-normal max-w-[200px]">Pelanggan memilih metode tunai atau belum mengunggah gambar transfer.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Admin Action Buttons for Verification -->
                @if(auth()->user()->role === 'admin' && $order->status === 'waiting_payment')
                    <div class="pt-4 border-t border-surface-dim mt-4">
                        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-3">Aksi Verifikasi Kasir</span>
                        <form action="{{ route('orders.verify-payment', $order->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <button type="submit" name="payment_status" value="approved" class="flex-grow h-12 rounded-xl bg-status-paid text-white font-bold text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-all shadow-md active:scale-95">
                                <span class="material-symbols-outlined">check_circle</span> Setujui & Konfirmasi Lunas
                            </button>
                            @if($order->latestPayment)
                                <button type="submit" name="payment_status" value="rejected" class="h-12 px-6 rounded-xl border border-error text-error font-bold text-sm flex items-center justify-center gap-2 hover:bg-error-container/20 transition-all active:scale-95">
                                    <span class="material-symbols-outlined">block</span> Tolak Bukti
                                </button>
                            @endif
                        </form>
                    </div>
                @elseif(auth()->user()->role === 'manager' && $order->status === 'waiting_payment')
                    <div class="p-4 bg-blue-50 text-status-processing rounded-2xl flex items-center gap-3 mt-4 text-xs font-bold leading-normal">
                        <span class="material-symbols-outlined text-[20px] shrink-0">info</span>
                        <span>Pesanan sedang menunggu persetujuan kasir (Admin). Anda masuk sebagai Manager (Read-Only).</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Section: Order Status Controls (Col 4) -->
        <div class="lg:col-span-4 flex flex-col gap-gutter">
            
            <!-- Status Card -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-sm flex flex-col gap-6">
                <div class="flex items-center justify-between pb-2 border-b border-surface-dim">
                    <h5 class="font-bold text-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">hourglass_empty</span> Status Operasional
                    </h5>
                </div>

                <div class="flex flex-col gap-4">
                    <div>
                        <span class="text-[10px] text-on-surface-variant uppercase font-bold tracking-wider block">Status Saat Ini</span>
                        <div class="mt-2">
                            @if($order->status === 'pending')
                                <span class="px-4 py-2 bg-status-pending/20 text-[#b38600] font-bold text-sm uppercase rounded-full">Pending</span>
                            @elseif($order->status === 'waiting_payment')
                                <span class="px-4 py-2 bg-blue-50 text-status-processing font-bold text-sm uppercase rounded-full">Waiting Payment</span>
                            @elseif($order->status === 'paid')
                                <span class="px-4 py-2 bg-status-paid/20 text-status-paid font-bold text-sm uppercase rounded-full">Paid (Lunas)</span>
                            @elseif($order->status === 'processing')
                                <span class="px-4 py-2 bg-blue-100 text-status-processing font-bold text-sm uppercase rounded-full">Processing Dapur</span>
                            @elseif($order->status === 'ready')
                                <span class="px-4 py-2 bg-teal-100 text-status-ready font-bold text-sm uppercase rounded-full">Ready (Siap Saji)</span>
                            @elseif($order->status === 'completed')
                                <span class="px-4 py-2 bg-surface-container text-on-surface-variant font-bold text-sm uppercase rounded-full">Completed (Selesai)</span>
                            @elseif($order->status === 'cancelled')
                                <span class="px-4 py-2 bg-status-cancelled/20 text-status-cancelled font-bold text-sm uppercase rounded-full">Cancelled (Batal)</span>
                            @endif
                        </div>
                    </div>

                    <!-- Update Form (Admin Only) -->
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="pt-4 border-t border-surface-dim flex flex-col gap-4">
                            @csrf
                            <div>
                                <label for="status" class="text-xs font-bold text-on-surface-variant uppercase tracking-wider block mb-2">Ubah Status Alur Kerja</label>
                                <select name="status" id="status" class="form-select h-11 px-3 w-full" style="border-radius: 10px; font-size: 0.9rem;">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending (Baru Masuk)</option>
                                    <option value="waiting_payment" {{ $order->status === 'waiting_payment' ? 'selected' : '' }}>Waiting Payment</option>
                                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid (Sudah Lunas)</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing (Dapur)</option>
                                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Ready (Siap Saji)</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                                </select>
                            </div>
                            <button type="submit" class="h-11 w-full bg-primary text-on-primary font-bold text-xs rounded-xl hover:opacity-90 flex items-center justify-center gap-2 active:scale-95 transition-all shadow-sm">
                                <span class="material-symbols-outlined text-[18px]">save</span> Perbarui Status
                            </button>
                        </form>
                    @else
                        <div class="pt-4 border-t border-surface-dim text-center text-xs font-semibold text-on-surface-variant opacity-60 leading-normal">
                            *Ubah status operasional hanya dapat diakses oleh Admin/Kasir.
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
