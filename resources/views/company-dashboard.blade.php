@extends('layouts.public')

@section('title', 'Lighting and Electrical Product Catalogue')
@section('description', 'Browse Migua Fabricators lighting, electrical and hardware products, with descriptions and prices.')

@section('content')
<a href="{{ route('home') }}" class="btn btn-outline-primary floating-back-btn">
    <i class="bi bi-arrow-left-circle"></i> Back to Home
</a>

<!-- AOS Animation CSS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #f8fbff, #eef3f9);
    }

    .section-title {
        font-weight: 700;
        letter-spacing: 1px;
        color: #0d6efd;
    }

    .product-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        background: #ffffff;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(13,110,253,0.15);
    }

    .product-img {
        height: 160px;
        object-fit: cover;
    }

    .price-tag {
        font-weight: bold;
        color: #198754;
        font-size: 16px;
    }

    .order-btn {
        border-radius: 50px;
        padding: 6px 18px;
        font-size: 14px;
        transition: 0.3s ease;
        background-color: #0d6efd;
        color: #fff;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
    }

    .order-btn:hover {
        transform: scale(1.05);
        background-color: #0b5ed7;
    }

    .premium-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .premium-header p {
        color: #555;
        max-width: 600px;
        margin: auto;
    }

    .floating-back-btn {
        position: fixed;
        top: 85px;
        left: 20px;
        z-index: 9999;
        border-radius: 30px;
        padding: 8px 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: 0.3s ease;
    }

    .floating-back-btn:hover {
        transform: translateY(-2px);
    }
</style>

<div class="premium-header" data-aos="fade-down">
    <h2 class="section-title">Our Premium Products</h2>
    <p>
        Migua Fabricators delivers high-quality electrical and hardware products
        designed for durability, safety, and long-term performance.
    </p>
</div>

<div class="row g-4">
    @php
        $products = [
            ['name'=>'Metre Box','price'=>3500,'image'=>'metrebox.jpg','description'=>'Powder-coated durable meter box for safety.'],
            ['name'=>'Adapter Box','price'=>2000,'image'=>'adapterbox.jpg','description'=>'Strong and reliable electrical distribution box.'],
            ['name'=>'Gate Lights','price'=>1200,'image'=>'gatelight.jpg','description'=>'Energy-efficient outdoor lighting solution.'],
            ['name'=>'LED Bulbs','price'=>350,'image'=>'bulbs.jpg','description'=>'Bright, energy-saving LED lighting.'],
            ['name'=>'Cooker Socket','price'=>950,'image'=>'cookersocket.jpg','description'=>'Heavy-duty safe power connection socket.'],
            ['name'=>'Tangit','price'=>600,'image'=>'tangit.jpg','description'=>'Strong adhesive for plumbing installations.'],
            ['name'=>'Full Moon Light','price'=>1800,'image'=>'fullmoon.jpg','description'=>'Stylish modern ceiling illumination.'],
            ['name'=>'Solar Lighting','price'=>4500,'image'=>'solar.jpg','description'=>'Eco-friendly solar lighting systems.'],
            ['name'=>'Solar Floodlights','price'=>6500,'image'=>'solarflood.jpg','description'=>'High-power outdoor solar floodlights for security and compound lighting.'],
            ['name'=>'Half Moon Light','price'=>1500,'image'=>'halfmoon.jpg','description'=>'Modern half-moon wall lighting for stylish indoor decor.'],
            ['name'=>'Single Pendant Light','price'=>2800,'image'=>'singlependant.jpg','description'=>'Elegant hanging light ideal for dining and kitchen areas.'],
            ['name'=>'Chandelier Lighting','price'=>12000,'image'=>'chandelier.jpg','description'=>'Luxury chandelier lighting for living rooms and halls.'],
            ['name'=>'Trunking','price'=>750,'image'=>'trunking.jpg','description'=>'Durable cable trunking for neat and secure wiring installations.'],
            ['name'=>'Wall Bracket','price'=>900,'image'=>'wallbracket.jpg','description'=>'Strong wall mounting brackets for lights and fixtures.'],
            ['name'=>'Pendant Lighting','price'=>3500,'image'=>'pendant.jpg','description'=>'Modern decorative pendant lighting for stylish interiors.'],
            ['name'=>'CCTV Camera','price'=>5500,'image'=>'cctv.jpg','description'=>'High-definition security surveillance cameras for homes and businesses.'],
        ];
    @endphp

    @foreach($products as $product)
        <div class="col-md-3" data-aos="fade-up">
            <div class="card product-card">
                <picture>
                    <source srcset="{{ asset('images/'.pathinfo($product['image'], PATHINFO_FILENAME).'.webp') }}" type="image/webp">
                    <img src="{{ asset('images/'.$product['image']) }}" class="card-img-top product-img" alt="{{ $product['name'] }}" loading="lazy" decoding="async">
                </picture>
                <div class="card-body text-center">
                    <h6>{{ $product['name'] }}</h6>
                    <p class="small">{{ $product['description'] }}</p>
                    <div class="price-tag mb-2">KES {{ number_format($product['price']) }}</div>
                    <button class="order-btn btn" data-bs-toggle="modal" data-bs-target="#checkRegisteredModal">
                        Order Now
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal for "Are you registered?" and phone input -->
<div class="modal fade" id="checkRegisteredModal" tabindex="-1" aria-labelledby="checkRegisteredModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="checkRegisteredModalLabel">Are you registered?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <div class="modal-body text-center" style="color: #0d6efd; font-weight: 600;">
        <p class="mb-3">Have you registered before?</p>
        <div class="d-flex justify-content-between">
            
          <button class="btn btn-success" id="alreadyRegisteredBtn">Yes</button>
          <button class="btn btn-warning" id="notRegisteredBtn">No</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Phone Input Modal -->
<div class="modal fade" id="phoneInputModal" tabindex="-1" aria-labelledby="phoneInputModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="phoneCheckForm" method="POST" action="{{ route('customer.check') }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="phoneInputModalLabel">Enter your phone number</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="phone_number" class="form-control" placeholder="Enter registered phone" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Continue</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('alreadyRegisteredBtn').addEventListener('click', function() {
    var checkModal = new bootstrap.Modal(document.getElementById('phoneInputModal'));
    checkModal.show();
});

document.getElementById('notRegisteredBtn').addEventListener('click', function() {
    window.location.href = "{{ route('customer.register') }}";
});
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

@endsection
