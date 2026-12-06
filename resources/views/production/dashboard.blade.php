@extends('layouts.public')

@section('content')
<style>
    .production-home { max-width: 1080px; }
    .production-hero { background: linear-gradient(115deg, #22577a, #4f8fb3, #8fc6d9); border-radius: 20px; color: #fff; overflow: hidden; padding: clamp(1.5rem, 4vw, 3rem); position: relative; }
    .production-hero:after { border: 1px solid rgba(255,255,255,.12); border-radius: 50%; content: ''; height: 260px; position: absolute; right: -100px; top: -120px; width: 260px; }
    .production-kicker { color: #8ee3ae; font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .production-hero h1 { font-weight: 800; letter-spacing: -.04em; }
    .production-action { background: #fff; border: 1px solid #dce8e0; border-radius: 16px; box-shadow: 0 10px 25px rgba(21,55,36,.06); color: #17231d; display: block; height: 100%; padding: 1.35rem; text-decoration: none; transition: transform .2s ease, box-shadow .2s ease; }
    .production-action:hover { box-shadow: 0 15px 30px rgba(21,55,36,.12); color: #177245; transform: translateY(-3px); }
    .production-icon { align-items: center; background: #dff3e7; border-radius: 12px; color: #177245; display: inline-flex; height: 44px; justify-content: center; width: 44px; }
    .production-action p { color: #6b7a70; font-size: .9rem; }
    .production-workspace-note { color: #b7791f; font-weight: 600; }
    .production-logout { color: #7d3027; }
</style>

<div class="container production-home py-4 py-lg-5">
    <section class="production-hero mb-4">
        <div class="production-kicker mb-2">Production control</div>
        <h1 class="display-6 mb-2">Good to see you, {{ Auth::user()->name }}</h1>
        <p class="lead mb-0 opacity-75">Set up products, record output, and keep the workshop moving.</p>
    </section>

    <div class="align-items-center d-flex justify-content-between mb-3">
        <div>
            <h2 class="h4 mb-1">Production workspace</h2>
            <p class="mb-0 production-workspace-note">Choose a task to get started.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link production-logout text-decoration-none">
                <i class="bi bi-box-arrow-right me-1"></i> Sign out
            </button>
        </form>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <a href="{{ route('production.products.create') }}" class="production-action">
                <span class="production-icon mb-3"><i class="bi bi-box-seam fs-5"></i></span>
                <h3 class="h5">Add product</h3>
                <p class="mb-0">Create a new product type for the catalogue.</p>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('production.sizes') }}" class="production-action">
                <span class="production-icon mb-3"><i class="bi bi-rulers fs-5"></i></span>
                <h3 class="h5">Manage sizes</h3>
                <p class="mb-0">Add the sizes and dimensions your products use.</p>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('production.record') }}" class="production-action">
                <span class="production-icon mb-3"><i class="bi bi-clipboard2-plus fs-5"></i></span>
                <h3 class="h5">Record production</h3>
                <p class="mb-0">Log today's completed production by size.</p>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('production.daily') }}" class="production-action">
                <span class="production-icon mb-3"><i class="bi bi-bar-chart-line fs-5"></i></span>
                <h3 class="h5">Production history</h3>
                <p class="mb-0">Review, filter, and update production records.</p>
            </a>
        </div>
    </div>
</div>
@endsection