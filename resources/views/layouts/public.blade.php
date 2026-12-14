<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php($pageTitle = trim($__env->yieldContent('title')) ?: 'Migua Fabricators')
    @php($pageDescription = trim($__env->yieldContent('description')) ?: 'Explore Migua Fabricators lighting, electrical products, fabrication and customer orders.')
    <title>{{ $pageTitle }}@if($pageTitle !== 'Migua Fabricators') | Migua Fabricators @endif</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Migua Fabricators">
    <meta property="og:title" content="{{ $pageTitle }}@if($pageTitle !== 'Migua Fabricators') | Migua Fabricators @endif">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/migua_logo.webp') }}">
    <meta name="twitter:card" content="summary">
    <script type="application/ld+json">
        {"@context":"https://schema.org","@type":"Organization","name":"Migua Fabricators","url":"{{ route('home') }}","logo":"{{ asset('images/migua_logo.webp') }}"}
    </script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Fading Green Background -->
    <style>
        body {
            background: linear-gradient(120deg, #1f3b1f, #2e7d32, #a5d6a7);
            color: #fff;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Migua System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
 <li class="nav-item">
                        <a class="nav-link" href="{{ route('company.dashboard') }}">Home</a>
                    </li>
                <li class="nav-item">
                {{-- Guest Links --}}
                @guest

                <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Signup</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    
                @endguest

               

                {{-- Public Links --}}
                 
                    <a class="nav-link" href="{{ route('about') }}">About us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact us</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    @yield('content')
</main>

<footer class="footer text-center mt-auto">
    <div class="container">
        <p class="mb-0">© {{ date('Y') }} Migua Fabricators. All rights reserved.</p>
    </div>
</footer>

{{-- Logout Form --}}
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
