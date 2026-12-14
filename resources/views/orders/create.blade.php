@extends('layouts.public')

@section('title', 'Place Your Order')
@section('description', 'Place a product order with Migua Fabricators.')
@section('robots', 'noindex,nofollow')

@section('content')

<style>
.product-card {
    border-radius: 14px;
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.product-image {
    height: 160px;
    object-fit: cover;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
}

.total-card {
    border-radius: 14px;
}
</style>

<div class="container my-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-bag-check me-2"></i>Place Your Order</h2>
        <p class="text-muted">Select your preferred products and quantities</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="row g-4">
            @foreach($products as $index => $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100 border-0 shadow-sm">

                    <picture>
                        <source srcset="{{ asset('images/'.pathinfo($product['image'], PATHINFO_FILENAME).'.webp') }}" type="image/webp">
                        <img src="{{ asset('images/'.$product['image']) }}"
                             class="card-img-top product-image"
                             alt="{{ $product['name'] }}"
                             loading="lazy" decoding="async">
                    </picture>

                    <div class="card-body text-center p-3">

                        <h6 class="fw-bold mb-1">{{ $product['name'] }}</h6>

                        <small class="text-muted d-block mb-2">
                            {{ $product['description'] }}
                        </small>

                        <p class="text-success fw-bold mb-2">
                            KES {{ number_format($product['price']) }}
                        </p>

                        <div class="mb-2">
                            <input type="number"
                                   name="products[{{ $product['id'] }}][quantity]"
                                   value="0"
                                   min="0"
                                   class="form-control form-control-sm quantity-input text-center"
                                   data-price="{{ $product['price'] }}">
                        </div>

                        <small class="fw-semibold">
                            Subtotal: KES <span class="subtotal">0</span>
                        </small>

                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Total Section -->
        <div class="card total-card shadow-sm mt-5 border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Total Amount</h5>
                <h4 class="text-success mb-0">
                    KES <span id="totalAmount">0</span>
                </h4>
            </div>
        </div>

       <div class="d-grid gap-2 mt-3">
    
    <button type="submit" class="btn btn-success py-2 fw-bold">
        <i class="bi bi-phone me-1"></i> Place Order &amp; Pay with M-Pesa
    </button>

    <a href="{{ route('my.orders') }}" class="btn btn-outline-primary py-2 fw-semibold">
        View My Orders
    </a>

</div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const quantityInputs = document.querySelectorAll('.quantity-input');
    const totalAmountEl = document.getElementById('totalAmount');

    function updateTotals() {
        let total = 0;
        quantityInputs.forEach(input => {
            const price = parseFloat(input.dataset.price);
            const qty = parseInt(input.value) || 0;
            const subtotal = price * qty;

            input.closest('.card-body')
                 .querySelector('.subtotal')
                 .textContent = subtotal.toLocaleString();

            total += subtotal;
        });

        totalAmountEl.textContent = total.toLocaleString();
    }

    quantityInputs.forEach(input =>
        input.addEventListener('input', updateTotals)
    );

});
</script>

@endsection
