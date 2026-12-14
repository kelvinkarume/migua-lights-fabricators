@extends('layouts.public')

@section('content')
<div class="container mt-5">
    <h1 class="display-4">MIGUA Products</h1>
    <p class="lead">Explore our products below.</p>

    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card">
                <picture><source srcset="{{ asset('images/metrebox.webp') }}" type="image/webp"><img src="{{ asset('images/metrebox.jpg') }}" class="card-img-top" alt="Migua metre box" width="612" height="816" loading="lazy" decoding="async"></picture>
                <div class="card-body">
                    <h5 class="card-title">Metre Box</h5>
                    <p class="card-text">
                        Metre box is used for ... (you can add your own description)
                    </p>
                    <a href="#" class="btn btn-custom">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <picture><source srcset="{{ asset('images/adapterbox.webp') }}" type="image/webp"><img src="{{ asset('images/adapterbox.jpg') }}" class="card-img-top" alt="Migua adapter box" width="786" height="1280" loading="lazy" decoding="async"></picture>
                <div class="card-body">
                    <h5 class="card-title">Adapter Box</h5>
                    <p class="card-text">
                        Adapter box is used for ... (you can add your own description)
                    </p>
                    <a href="#" class="btn btn-custom">Learn More</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
