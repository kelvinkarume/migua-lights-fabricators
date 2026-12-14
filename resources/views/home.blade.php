@extends('layouts.public')

@section('title', 'Lighting and Electrical Products')
@section('description', 'Discover Migua Fabricators lighting, electrical products and fabrication. Browse our products and place an order online.')

@section('content')
<style>
    .landing-container {
        min-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 30px;
        padding: 50px 15px;
    }

    .landing-logo img {
        max-width: 200px;
        height: auto;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        transition: transform 0.3s;
    }

    .landing-logo img:hover {
        transform: scale(1.05);
    }

    .landing-text h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #320b8b;
    }

    .landing-text p {
        font-size: 1.2rem;
        color: #caa80f;
        max-width: 600px;
        margin: 0 auto;
    }

    .product-section {
        margin-top: 30px;
    }

    /* 🔥 IMPROVED VISIBILITY SECTION */
    .product-section p {
        font-size: 1.4rem;              /* Bigger text */
        font-weight: 700;               /* Bold */
        color: #1a0772;                 /* White text */
        background-color: #a8c7eb;      /* Strong purple background */
        padding: 20px;
        border-radius: 12px;
        max-width: 750px;
        margin: 0 auto 25px auto;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.4); /* Makes it visible from far */
        line-height: 1.6;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .btn-products {
        background-color: #caa80f;
        color: #000;
        padding: 14px 35px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 30px;
        transition: 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .btn-products:hover {
        background-color: #320b8b;
        color: #fff;
        transform: translateY(-4px);
    }

    @media (max-width: 768px) {
        .landing-logo img {
            max-width: 150px;
        }

        .landing-text h1 {
            font-size: 2rem;
        }

        .landing-text p {
            font-size: 1rem;
        }

        .product-section p {
            font-size: 1.1rem;
        }
    }
</style>

<div class="container landing-container">

    <!-- Logo -->
    <div class="landing-logo">
        <picture><source srcset="{{ asset('images/migua_logo.webp') }}" type="image/webp"><img src="{{ asset('images/migua_logo.jpg') }}" alt="Migua Fabricators logo" width="300" height="291" fetchpriority="high"></picture>
    </div>

    <!-- Main Text -->
    <div class="landing-text">
    <h1>Migua Management System</h1>
    <p>
        Your trusted partner in providing and supplying quality products. Explore our wide range of products 
        and conveniently place your orders online through our secure and easy-to-use platform.
    </p>
</div>

    <!-- Product Section -->
    <div class="product-section">
        <p>
            We offer various products. View the products to place your orders and
            explore our available products designed with quality and durability.
        </p>

        <a href="{{ route('company.dashboard') }}" class="btn-products">
            View Our Products
        </a>
    </div>

</div>

@endsection
