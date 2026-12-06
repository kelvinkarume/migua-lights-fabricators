@extends('layouts.public')

@section('content')
<style>
    .production-shell { max-width: 1080px; }
    .production-kicker { color: #177245; font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .production-title { color: #17231d; font-weight: 800; letter-spacing: -.03em; }
    .production-panel { background: #fff; border: 1px solid #dce8e0; border-radius: 18px; box-shadow: 0 14px 35px rgba(21, 55, 36, .08); }
    .production-panel-header { background: #17231d; border-radius: 18px 18px 0 0; color: #fff; padding: 1.5rem 1.75rem; }
    .production-panel-body { padding: 1.75rem; }
    .production-icon { align-items: center; background: #dff3e7; border-radius: 12px; color: #177245; display: inline-flex; height: 42px; justify-content: center; width: 42px; }
    .production-input { border: 1px solid #cbd9cf; border-radius: 10px; min-height: 50px; }
    .production-input:focus { border-color: #177245; box-shadow: 0 0 0 .2rem rgba(23, 114, 69, .14); }
    .production-product { border-bottom: 1px solid #e7eee9; padding: 1rem 0; }
    .production-product:last-child { border-bottom: 0; padding-bottom: 0; }
    .production-badge { background: #edf7f0; border-radius: 999px; color: #177245; font-size: .75rem; font-weight: 700; padding: .35rem .65rem; }
</style>

<div class="container production-shell py-4 py-lg-5">
    <div class="align-items-center d-flex justify-content-between mb-4">
        <div>
            <div class="production-kicker mb-2">Product catalogue</div>
            <h1 class="h2 production-title mb-1">Add a product</h1>
            <p class="mb-0 text-muted">Create a product type, then add its production sizes.</p>
        </div>
        <a href="{{ route('production.dashboard') }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="production-panel h-100">
                <div class="production-panel-header">
                    <div class="production-icon mb-3"><i class="bi bi-box-seam fs-5"></i></div>
                    <h2 class="h4 mb-1">Product details</h2>
                    <p class="mb-0 opacity-75">Give this product a clear name your team will recognise.</p>
                </div>
                <div class="production-panel-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('production.products.store') }}">
                        @csrf
                        <label for="name" class="form-label fw-semibold">Product name</label>
                        <input type="text" id="name" name="name" class="form-control production-input mb-2"
                               value="{{ old('name') }}" placeholder="e.g. metrebox" required autofocus>
                        <p class="small text-muted mb-4">Use a short name such as <strong>metrebox</strong> or <strong>adapterbox</strong>.</p>

                        <button class="btn btn-success px-4" type="submit">
                            <i class="bi bi-plus-lg me-1"></i> Create product
                        </button>
                        <a href="{{ route('production.sizes') }}" class="btn btn-light border ms-2">
                            <i class="bi bi-rulers me-1"></i> Manage sizes
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="production-panel h-100">
                <div class="production-panel-body">
                    <div class="align-items-center d-flex justify-content-between mb-2">
                        <h2 class="h5 mb-0 production-title">Current products</h2>
                        <span class="production-badge">{{ $productTypes->count() }} total</span>
                    </div>
                    <p class="small text-muted mb-3">Products already available for production.</p>

                    @forelse($productTypes as $productType)
                        <div class="align-items-center d-flex justify-content-between production-product">
                            <div class="align-items-center d-flex gap-3">
                                <span class="production-icon"><i class="bi bi-box"></i></span>
                                <span class="fw-semibold">{{ ucfirst($productType->name) }}</span>
                            </div>
                            <span class="small text-muted">{{ $productType->sizes->count() }} sizes</span>
                        </div>
                    @empty
                        <div class="py-4 text-center text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No products yet
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection