@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter">
    <!-- Header Section -->
    <header class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-base w-full pb-base relative z-10">
        <div class="flex flex-col gap-1 w-full sm:w-2/3">
            <h1 class="font-display text-4xl font-bold text-on-surface">Pesanan</h1>
            <p class="font-body-md text-on-surface-variant max-w-2xl">Kelola pesanan pelanggan secara real-time.</p>
        </div>
        <div class="flex w-full sm:w-auto items-center gap-2">
            <!-- Table listing link as helper -->
            <a href="{{ route('tables.index') }}" class="h-touch-target px-container-padding bg-primary text-on-primary rounded-xl font-label-lg flex items-center justify-center gap-2 hover:bg-on-primary-fixed transition-colors shadow-sm text-decoration-none">
                <span class="material-symbols-outlined">table_restaurant</span>
                Kelola Meja
            </a>
        </div>
    </header>

    <!-- Stats & Filters -->
    @php
        $countAll = $orders->count();
        $countNew = $orders->filter(fn($o) => in_array($o->status, ['pending', 'waiting_payment']))->count();
        $countProc = $orders->filter(fn($o) => in_array($o->status, ['paid', 'processing']))->count();
        $countReady = $orders->filter(fn($o) => $o->status === 'ready')->count();
    @endphp
    <div class="flex items-center gap-card-gap overflow-x-auto pb-2 w-full relative z-10">
        <!-- Filter Pills -->
        <a href="{{ route('orders.index') }}" class="h-10 px-4 rounded-full font-label-lg flex items-center gap-2 whitespace-nowrap shadow-sm transition-colors text-decoration-none {{ !request('status') ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
            Semua
            <span class="px-2 py-0.5 rounded-full text-[12px] font-bold {{ !request('status') ? 'bg-on-secondary-container text-secondary-container' : 'bg-on-surface-variant text-surface-container' }}">{{ $countAll }}</span>
        </a>
        <a href="{{ route('orders.index', ['status' => 'waiting_payment']) }}" class="h-10 px-4 rounded-full font-label-lg flex items-center gap-2 whitespace-nowrap transition-colors text-decoration-none {{ request('status') === 'waiting_payment' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
            Baru
            <span class="px-2 py-0.5 rounded-full text-[12px] font-bold {{ request('status') === 'waiting_payment' ? 'bg-on-secondary-container text-secondary-container' : 'bg-on-surface-variant text-surface-container' }}">{{ $countNew }}</span>
        </a>
        <a href="{{ route('orders.index', ['status' => 'processing']) }}" class="h-10 px-4 rounded-full font-label-lg flex items-center gap-2 whitespace-nowrap transition-colors text-decoration-none {{ request('status') === 'processing' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
            Diproses
            <span class="px-2 py-0.5 rounded-full text-[12px] font-bold {{ request('status') === 'processing' ? 'bg-on-secondary-container text-secondary-container' : 'bg-on-surface-variant text-surface-container' }}">{{ $countProc }}</span>
        </a>
        <a href="{{ route('orders.index', ['status' => 'ready']) }}" class="h-10 px-4 rounded-full font-label-lg flex items-center gap-2 whitespace-nowrap transition-colors text-decoration-none {{ request('status') === 'ready' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
            Siap
            <span class="px-2 py-0.5 rounded-full text-[12px] font-bold {{ request('status') === 'ready' ? 'bg-on-secondary-container text-secondary-container' : 'bg-on-surface-variant text-surface-container' }}">{{ $countReady }}</span>
        </a>
    </div>

    <!-- Main Content Area: Bento Grid Layout for Orders -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter flex-grow relative z-10">
        <!-- Left Side: Order List (8 cols) -->
        <div class="col-span-1 md:col-span-8 flex flex-col gap-card-gap">
            @forelse($orders as $order)
                @php
                    $isPending = in_array($order->status, ['pending', 'waiting_payment']);
                    $isProcessing = in_array($order->status, ['paid', 'processing']);
                    $isReady = $order->status === 'ready';
                    $isCompleted = $order->status === 'completed';
                    
                    // Style indicator based on status
                    $indicatorColor = 'bg-status-pending';
                    if ($isProcessing) $indicatorColor = 'bg-status-processing';
                    if ($isReady) $indicatorColor = 'bg-status-ready';
                    if ($isCompleted) $indicatorColor = 'bg-neutral-400';
                    if ($order->status === 'cancelled') $indicatorColor = 'bg-status-cancelled';
                @endphp
                <article class="bg-surface-container-lowest rounded-xl shadow-sm p-container-padding flex flex-col gap-base relative overflow-hidden group hover:shadow-md transition-shadow">
                    <!-- Status Bar Indicator -->
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $indicatorColor }} group-hover:w-2 transition-all"></div>
                    
                    <div class="flex justify-between items-start w-full">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-on-surface font-semibold text-lg">
                                #{{ substr($order->order_number, -3) }}
                            </div>
                            <div class="flex flex-col">
                                <h2 class="font-bold text-lg text-on-surface">
                                    Meja {{ $order->table->table_number ?? '--' }} 
                                    <span class="text-on-surface-variant font-normal text-sm ml-2">• {{ $order->customer_name }}</span>
                                </h2>
                                <p class="text-sm text-on-surface-variant">{{ $order->created_at->format('h:i A') }} • {{ $order->payment_method === 'cash' ? 'Cash' : 'Cashless' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            @if($isPending)
                                <span class="px-3 py-1 bg-yellow-50 text-status-pending rounded-full font-semibold text-[12px] uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">schedule</span> Menunggu
                                </span>
                            @elseif($isProcessing)
                                <span class="px-3 py-1 bg-blue-50 text-status-processing rounded-full font-semibold text-[12px] uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">soup_kitchen</span> Diproses
                                </span>
                            @elseif($isReady)
                                <span class="px-3 py-1 bg-teal-50 text-status-ready rounded-full font-semibold text-[12px] uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">room_service</span> Siap
                                </span>
                            @elseif($isCompleted)
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full font-semibold text-[12px] uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span> Selesai
                                </span>
                            @elseif($order->status === 'cancelled')
                                <span class="px-3 py-1 bg-red-50 text-status-cancelled rounded-full font-semibold text-[12px] uppercase tracking-wider flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">cancel</span> Batal
                                </span>
                            @endif
                            <p class="font-bold text-xl text-on-surface">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Items breakdown -->
                    <div class="flex flex-col gap-2 w-full mt-2 pl-16">
                        @foreach($order->orderItems as $item)
                            <div class="flex items-start justify-between w-full">
                                <div class="flex items-start gap-3 w-3/4">
                                    <span class="font-bold text-on-surface">{{ $item->quantity }}x</span>
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-on-surface">{{ $item->menu->name ?? 'Menu Dihapus' }}</p>
                                        @if($item->notes)
                                            <p class="text-sm text-on-surface-variant flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[14px]">info</span> {{ $item->notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-on-surface-variant w-1/4 text-right">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Action triggers -->
                    <div class="flex items-center justify-between w-full mt-4 pt-4 border-t border-surface-dim pl-16">
                        <div class="flex items-center gap-2">
                            <span class="bg-surface-container px-2.5 py-1 rounded text-on-surface-variant font-bold text-[12px] uppercase">{{ $order->payment_method }}</span>
                            
                            @if($order->latestPayment && $order->latestPayment->status === 'approved')
                                <span class="text-status-paid font-bold text-[12px] flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span> Lunas
                                </span>
                            @elseif($order->latestPayment && $order->latestPayment->status === 'pending')
                                <span class="text-status-pending font-bold text-[12px] flex items-center gap-1 animate-pulse">
                                    <span class="material-symbols-outlined text-[16px]">pending</span> Butuh Verifikasi
                                </span>
                            @else
                                <span class="text-on-surface-variant font-bold text-[12px] flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">hourglass_empty</span> Belum Lunas
                                </span>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <a href="{{ route('orders.show', $order->id) }}" class="h-10 px-4 text-primary font-bold hover:bg-surface-container rounded-xl transition-colors flex items-center justify-center text-decoration-none">
                                Lihat Detail
                            </a>

                            <!-- Action button inside card -->
                            @if(auth()->user()->role === 'admin')
                                @if($isPending)
                                    @if($order->payment_method === 'cash')
                                        <!-- Verify Cash direct payment -->
                                        <form action="{{ route('orders.verify-payment', $order->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="payment_status" value="approved">
                                            <button type="submit" class="h-10 px-5 bg-primary text-on-primary font-bold rounded-xl flex items-center gap-2 hover:bg-on-primary-fixed transition-colors shadow-sm">
                                                <span class="material-symbols-outlined text-[18px]">receipt_long</span> Terima Bayar
                                            </button>
                                        </form>
                                    @else
                                        <!-- QRIS/Transfer needs details review -->
                                        <a href="{{ route('orders.show', $order->id) }}" class="h-10 px-5 bg-primary text-on-primary font-bold rounded-xl flex items-center gap-2 hover:bg-on-primary-fixed transition-colors shadow-sm text-decoration-none">
                                            <span class="material-symbols-outlined text-[18px]">gavel</span> Verifikasi Bukti
                                        </a>
                                    @endif
                                @elseif($order->status === 'paid')
                                    <form action="{{ route('admin.kds.process', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="h-10 px-5 bg-status-processing text-white font-bold rounded-xl flex items-center gap-2 hover:opacity-90 transition-colors shadow-sm">
                                            <span class="material-symbols-outlined text-[18px]">play_arrow</span> Mulai Masak
                                        </button>
                                    </form>
                                @elseif($order->status === 'processing')
                                    <form action="{{ route('admin.kds.ready', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="h-10 px-5 bg-status-ready text-white font-bold rounded-xl flex items-center gap-2 hover:opacity-90 transition-colors shadow-sm">
                                            <span class="material-symbols-outlined text-[18px]">notifications_active</span> Siap Saji
                                        </button>
                                    </form>
                                @elseif($isReady)
                                    <form action="{{ route('admin.kds.complete', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="h-10 px-5 bg-neutral-700 text-white font-bold rounded-xl flex items-center gap-2 hover:bg-neutral-800 transition-colors shadow-sm">
                                            <span class="material-symbols-outlined text-[18px]">check</span> Selesai
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-surface-container-lowest rounded-xl p-12 text-center text-on-surface-variant shadow-sm">
                    <span class="material-symbols-outlined text-[48px] opacity-40">receipt_long</span>
                    <p class="font-bold mt-2">Tidak Ada Pesanan</p>
                    <p class="text-sm">Belum ada pesanan masuk untuk filter ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Right Side: Mini Dashboard / Kitchen Capacity (4 cols) -->
        <div class="col-span-1 md:col-span-4 flex flex-col gap-card-gap">
            <!-- Kitchen Capacity Card -->
            <div class="bg-surface-container-highest rounded-xl p-container-padding flex flex-col gap-4 shadow-sm">
                <h3 class="font-bold text-lg text-on-surface">Kapasitas Dapur</h3>
                <div class="flex items-center justify-between">
                    <p class="text-sm text-on-surface-variant">Antrean Aktif Saat Ini</p>
                    <p class="font-bold text-2xl text-primary">{{ $countProc }} <span class="text-sm text-on-surface-variant font-normal">pesanan</span></p>
                </div>
                
                <!-- Simple progress visualization -->
                @php
                    $totalActive = $countNew + $countProc + $countReady;
                    $pctNew = $totalActive > 0 ? ($countNew / $totalActive) * 100 : 0;
                    $pctProc = $totalActive > 0 ? ($countProc / $totalActive) * 100 : 0;
                    $pctReady = $totalActive > 0 ? ($countReady / $totalActive) * 100 : 0;
                @endphp
                <div class="w-full h-3 bg-surface-dim rounded-full overflow-hidden mt-2 flex">
                    <div class="h-full bg-status-pending" style="width: {{ $pctNew }}%"></div>
                    <div class="h-full bg-status-processing" style="width: {{ $pctProc }}%"></div>
                    <div class="h-full bg-status-ready" style="width: {{ $pctReady }}%"></div>
                </div>
                
                <div class="flex justify-between w-full mt-1 text-[10px] text-on-surface-variant font-bold">
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-status-pending"></div>
                        <span class="uppercase">Baru ({{ $countNew }})</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-status-processing"></div>
                        <span class="uppercase">Proses ({{ $countProc }})</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-status-ready"></div>
                        <span class="uppercase">Siap ({{ $countReady }})</span>
                    </div>
                </div>
            </div>

            <!-- Ambient Menu Recommendations -->
            <div class="relative w-full h-48 rounded-xl overflow-hidden shadow-sm group">
                <div class="absolute inset-0 bg-primary/30 mix-blend-multiply z-10 group-hover:bg-primary/20 transition-colors"></div>
                <div class="absolute bottom-4 left-4 z-20 flex flex-col">
                    <span class="font-bold text-[10px] text-on-primary bg-surface/30 backdrop-blur-md px-2 py-0.5 rounded w-fit uppercase">Aplikasi Kasir QR</span>
                    <span class="font-bold text-lg text-on-primary mt-1">7°Celcius Cafe MVP</span>
                </div>
                <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=600" alt="Iced Latte Coffee">
            </div>

            <!-- Recent Activity mini-log -->
            <div class="bg-surface-container rounded-xl p-container-padding flex flex-col gap-3 shadow-sm h-full">
                <h3 class="font-bold text-md text-on-surface">Aktivitas Terakhir</h3>
                <ul class="flex flex-col gap-3 mt-2 text-sm">
                    @php
                        $recentCompleted = $orders->filter(fn($o) => $o->status === 'completed')->take(3);
                    @endphp
                    @forelse($recentCompleted as $recent)
                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-status-ready mt-2"></div>
                            <div class="flex flex-col">
                                <span class="font-semibold text-on-surface">Pesanan #{{ substr($recent->order_number, -3) }} Selesai</span>
                                <span class="text-xs text-on-surface-variant">{{ $recent->updated_at->diffForHumans() }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="flex items-start gap-3 text-on-surface-variant text-xs py-2">
                            Belum ada pesanan diselesaikan hari ini.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
