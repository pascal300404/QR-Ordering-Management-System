@extends('layouts.customer')

@section('content')
<div class="py-3">
    <!-- Back to Menu -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('customer.menu') }}" class="text-dark me-3" style="font-size: 1.2rem;">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">Keranjang</h4>
    </div>

    @if(empty($cart))
        <div class="text-center py-5">
            <div class="mb-4 text-muted">
                <i class="fa-solid fa-basket-shopping fa-3x" style="opacity: 0.3;"></i>
            </div>
            <h5 class="fw-bold">Keranjang Anda Kosong</h5>
            <p class="text-muted small px-4">Anda belum menambahkan menu apapun ke dalam keranjang belanja Anda.</p>
            <a href="{{ route('customer.menu') }}" class="btn btn-accent px-4 py-2 mt-2" style="border-radius: 12px;">
                Kembali ke Menu
            </a>
        </div>
    @else
        <!-- Cart Items -->
        <div class="mb-4">
            @foreach($cart as $item)
                <div class="card border-0 mb-3" style="box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03); border-radius: 16px; overflow: hidden;">
                    <div class="row g-0 align-items-center">
                        <div class="col-3">
                            <img src="{{ $item['photo'] ?? 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=600&q=80' }}" class="img-fluid h-100" style="object-fit: cover; min-height: 80px;" alt="{{ $item['name'] }}">
                        </div>
                        <div class="col-9">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1" style="font-size: 0.95rem;">{{ $item['name'] }}</h6>
                                        @if($item['notes'])
                                            <p class="text-muted mb-2" style="font-size: 0.8rem; line-height: 1.2;"><i class="fa-regular fa-comment-dots text-warning me-1"></i> "{{ $item['notes'] }}"</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('customer.cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item['id'] }}">
                                        <button type="submit" class="btn btn-link text-danger p-0 border-0">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="price-text" style="font-size: 0.95rem;">Rp{{ number_format($item['price'], 0, ',', '.') }}</span>
                                    
                                    <!-- Inline Qty Editor -->
                                    <form action="{{ route('customer.cart.update') }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item['id'] }}">
                                        <div class="d-flex align-items-center" style="background-color: #f1f3f5; border-radius: 20px; padding: 2px;">
                                            <button type="button" class="btn btn-sm p-0 d-flex align-items-center justify-content-center" onclick="updateQty(this, -1)" style="width: 24px; height: 24px; border-radius: 50%; background-color: white; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                                <i class="fa-solid fa-minus text-dark" style="font-size: 0.7rem;"></i>
                                            </button>
                                            <input type="number" name="quantity" class="form-control text-center bg-transparent border-0 fw-bold px-0 mx-1 qty-input" value="{{ $item['quantity'] }}" min="1" readonly style="width: 30px; font-size: 0.85rem; padding: 0; height: auto;">
                                            <button type="button" class="btn btn-sm p-0 d-flex align-items-center justify-content-center" onclick="updateQty(this, 1)" style="width: 24px; height: 24px; border-radius: 50%; background-color: white; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                                <i class="fa-solid fa-plus text-dark" style="font-size: 0.7rem;"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Order Summary Card -->
        @php
            $subtotal = 0;
            foreach($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
        @endphp
        <div class="card border-0 p-4 mb-4" style="background-color: #f8f9fa; border-radius: 16px;">
            <h6 class="fw-bold mb-3">Ringkasan Pembayaran</h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Subtotal</span>
                <span class="fw-semibold">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Pajak (PB1 10%)</span>
                <span class="fw-semibold">Rp0 (Sudah Termasuk)</span>
            </div>
            <hr class="my-3 text-muted">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Pembayaran</span>
                <span class="price-text fs-5">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Checkout Buttons -->
        <div class="d-grid gap-2">
            <a href="{{ route('customer.checkout') }}" class="btn btn-accent py-3" style="border-radius: 15px; font-weight: 600; font-size: 1rem;">
                Lanjutkan Ke Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
            <a href="{{ route('customer.menu') }}" class="btn btn-light py-2" style="border-radius: 12px; color: var(--primary-color);">
                Tambah Menu Lain
            </a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function updateQty(button, amount) {
        const form = button.closest('form');
        const qtyInput = form.querySelector('.qty-input');
        let currentQty = parseInt(qtyInput.value);
        let newQty = currentQty + amount;

        if (newQty >= 1) {
            qtyInput.value = newQty;
            // Submit form automatically to update cart in session
            form.submit();
        }
    }
</script>
@endsection
