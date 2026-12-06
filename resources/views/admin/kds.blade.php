@extends('layouts.admin')

@section('content')
<div class="flex flex-col w-full h-full gap-gutter animate-fade-in">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-base">
            <h1 class="font-display text-3xl font-bold text-on-surface">Kitchen Display System</h1>
            <span class="px-3 py-1 rounded-full bg-status-ready/15 text-status-ready font-bold text-[12px] flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-status-ready animate-pulse"></span> Aktif (10s auto-refresh)
            </span>
        </div>
        <div class="flex items-center gap-4 bg-surface-container rounded-lg p-1 text-sm font-bold text-on-surface-variant">
            <span class="px-4 py-2 rounded bg-primary text-on-primary shadow-sm">Grid View</span>
        </div>
    </div>

    @php
        $baruOrders = $orders->filter(fn($o) => $o->status === 'paid');
        $prosesOrders = $orders->filter(fn($o) => $o->status === 'processing');
        $siapOrders = $orders->filter(fn($o) => $o->status === 'ready');
    @endphp

    <!-- Kanban Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter min-h-[calc(100vh-180px)]">
        
        <!-- BARU Column (Paid orders) -->
        <div class="flex flex-col gap-base bg-surface-container-low rounded-xl p-4 shadow-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-status-cancelled/5 to-transparent pointer-events-none"></div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="font-bold text-md text-on-surface tracking-wide">BARU</h2>
                <span class="w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-highest text-on-surface font-bold text-sm">
                    {{ $baruOrders->count() }}
                </span>
            </div>
            
            <div class="flex flex-col gap-card-gap overflow-y-auto pr-1 pb-10 max-h-[calc(100vh-240px)]">
                @forelse($baruOrders as $order)
                    <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute top-0 left-0 w-1 h-full bg-status-cancelled"></div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-bold text-2xl text-on-surface">#{{ substr($order->order_number, -3) }}</span>
                                <p class="text-xs font-bold text-on-surface-variant mt-1">
                                    Meja {{ $order->table->table_number ?? '--' }} • {{ $order->created_at->format('H:i') }}
                                </p>
                            </div>
                            @php
                                $elapsed = $order->created_at->diffInMinutes();
                                $timeBg = $elapsed >= 10 ? 'bg-red-50 text-status-cancelled' : 'bg-surface-container-highest text-on-surface-variant';
                            @endphp
                            <span class="px-2 py-1 rounded {{ $timeBg }} font-bold text-[12px] flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">timer</span> {{ $elapsed }}m
                            </span>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            @foreach($order->orderItems as $item)
                                <div class="flex items-start gap-2 py-1 {{ !$loop->last ? 'border-b border-surface-dim/40' : '' }}">
                                    <span class="font-bold text-md text-primary">{{ $item->quantity }}x</span>
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-sm text-on-surface">{{ $item->menu->name ?? 'Menu Dihapus' }}</span>
                                        @if($item->notes)
                                            <span class="text-xs text-warning font-bold flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[14px]">info</span> {{ $item->notes }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <form action="{{ route('admin.kds.process', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full h-11 bg-primary text-on-primary font-bold text-sm rounded-lg shadow-sm flex items-center justify-center gap-2 hover:bg-primary/95 transition-colors mt-2">
                                <span class="material-symbols-outlined text-[18px]">play_arrow</span> Mulai Proses
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-on-surface-variant text-xs opacity-60">
                        Tidak ada antrean baru.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- DIPROSES Column (Processing orders) -->
        <div class="flex flex-col gap-base bg-surface-container-low rounded-xl p-4 shadow-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-status-processing/5 to-transparent pointer-events-none"></div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="font-bold text-md text-on-surface tracking-wide">DIPROSES</h2>
                <span class="w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-highest text-on-surface font-bold text-sm">
                    {{ $prosesOrders->count() }}
                </span>
            </div>
            
            <div class="flex flex-col gap-card-gap overflow-y-auto pr-1 pb-10 max-h-[calc(100vh-240px)]">
                @forelse($prosesOrders as $order)
                    <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex flex-col gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute top-0 left-0 w-1 h-full bg-status-processing"></div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-bold text-2xl text-on-surface">#{{ substr($order->order_number, -3) }}</span>
                                <p class="text-xs font-bold text-on-surface-variant mt-1">
                                    Meja {{ $order->table->table_number ?? '--' }} • {{ $order->created_at->format('H:i') }}
                                </p>
                            </div>
                            <span class="px-2 py-1 rounded bg-blue-50 text-status-processing font-bold text-[12px] flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] animate-spin" style="animation-duration: 4s;">sync</span> {{ $order->created_at->diffInMinutes() }}m
                            </span>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            @foreach($order->orderItems as $item)
                                <div class="flex items-start gap-2 py-1 {{ !$loop->last ? 'border-b border-surface-dim/40' : '' }}">
                                    <span class="font-bold text-md text-primary">{{ $item->quantity }}x</span>
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-sm text-on-surface">{{ $item->menu->name ?? 'Menu Dihapus' }}</span>
                                        @if($item->notes)
                                            <span class="text-xs text-warning font-bold flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[14px]">info</span> {{ $item->notes }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <form action="{{ route('admin.kds.ready', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full h-11 bg-status-paid text-on-primary font-bold text-sm rounded-lg shadow-sm flex items-center justify-center gap-2 hover:opacity-95 transition-opacity mt-2">
                                <span class="material-symbols-outlined text-[18px]">done_all</span> Tandai Siap
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-on-surface-variant text-xs opacity-60">
                        Tidak ada pesanan diproses.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SIAP Column (Ready orders) -->
        <div class="flex flex-col gap-base bg-surface-container-low rounded-xl p-4 shadow-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-status-paid/5 to-transparent pointer-events-none"></div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="font-bold text-md text-on-surface tracking-wide">SIAP</h2>
                <span class="w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-highest text-on-surface font-bold text-sm">
                    {{ $siapOrders->count() }}
                </span>
            </div>
            
            <div class="flex flex-col gap-card-gap overflow-y-auto pr-1 pb-10 max-h-[calc(100vh-240px)]">
                @forelse($siapOrders as $order)
                    <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm opacity-80 flex flex-col gap-4 relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-status-paid"></div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-bold text-2xl text-on-surface">#{{ substr($order->order_number, -3) }}</span>
                                <p class="text-xs font-bold text-on-surface-variant mt-1">
                                    Meja {{ $order->table->table_number ?? '--' }} • {{ $order->created_at->format('H:i') }}
                                </p>
                            </div>
                            <span class="material-symbols-outlined text-status-paid text-[28px] animate-bounce">room_service</span>
                        </div>
                        
                        <div class="flex flex-col gap-1">
                            <span class="text-xs text-on-surface-variant font-semibold">
                                {{ $order->orderItems->sum('quantity') }} items completed
                            </span>
                        </div>

                        <form action="{{ route('admin.kds.complete', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full h-11 border border-outline-variant text-on-surface font-bold text-sm rounded-lg flex items-center justify-center gap-2 hover:bg-surface-container transition-colors mt-2">
                                Clear
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-on-surface-variant text-xs opacity-60">
                        Tidak ada pesanan siap disajikan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-refresh KDS panel every 10 seconds to pull new orders in real-time
    setTimeout(function() {
        window.location.reload();
    }, 10000);
</script>
@endsection
