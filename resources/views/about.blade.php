@extends('layouts.public')

@section('title', 'About Migua Fabricators')
@section('description', 'Learn about Migua Fabricators and our lighting, electrical products, fabrication and installation support.')

@section('content')
<style>
    body { background: #f4f8f6; color: #17231d; }
    .about-shell { max-width: 1160px; }
    .about-hero { background: linear-gradient(115deg, #173f5f, #286b87 55%, #79b8bf); border-radius: 24px; color: #fff; overflow: hidden; padding: clamp(2rem, 6vw, 5rem); position: relative; }
    .about-hero:before { border: 1px solid rgba(255,255,255,.2); border-radius: 50%; content: ''; height: 360px; position: absolute; right: -110px; top: -150px; width: 360px; }
    .about-hero:after { background: rgba(255,255,255,.1); border-radius: 50%; bottom: -90px; content: ''; height: 220px; position: absolute; right: 22%; width: 220px; }
    .about-hero-content { max-width: 670px; position: relative; z-index: 1; }
    .about-eyebrow { color: #bde9db; font-size: .75rem; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
    .about-hero h1 { font-size: clamp(2.35rem, 5vw, 4.5rem); font-weight: 800; letter-spacing: -.05em; line-height: 1; }
    .about-hero p { color: rgba(255,255,255,.85); font-size: 1.1rem; max-width: 610px; }
    .about-logo { background: #fff; border-radius: 16px; box-shadow: 0 14px 35px rgba(8,39,55,.2); height: 78px; object-fit: contain; padding: .5rem; width: 78px; }
    .about-btn { border-radius: 10px; font-weight: 700; padding: .8rem 1.15rem; }
    .about-btn-light { background: #fff; color: #173f5f; }
    .about-btn-light:hover { background: #edf8f3; color: #173f5f; }
    .about-btn-outline { border-color: rgba(255,255,255,.6); color: #fff; }
    .about-btn-outline:hover { background: #fff; color: #173f5f; }
    .about-section-label { color: #177245; font-size: .75rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .about-heading { color: #17231d; font-weight: 800; letter-spacing: -.04em; }
    .about-copy { color: #5d6d65; font-size: 1.05rem; line-height: 1.75; }
    .about-stat { border-left: 3px solid #d5a72c; padding-left: 1rem; }
    .about-stat strong { color: #173f5f; display: block; font-size: 1.65rem; }
    .about-stat span { color: #6c7b73; font-size: .9rem; }
    .about-service { background: #fff; border: 1px solid #dce8e0; border-radius: 16px; box-shadow: 0 10px 28px rgba(21,55,36,.06); height: 100%; padding: 1.5rem; }
    .about-icon { align-items: center; background: #e0f2ec; border-radius: 12px; color: #177245; display: inline-flex; height: 46px; justify-content: center; margin-bottom: 1rem; width: 46px; }
    .about-service h3 { font-size: 1.1rem; font-weight: 750; }
    .about-service p { color: #6b7a70; font-size: .94rem; line-height: 1.65; margin-bottom: 0; }
    .about-product-band { background: #eaf3f6; border-radius: 20px; overflow: hidden; }
    .about-product-image { height: 100%; min-height: 270px; object-fit: cover; width: 100%; }
    .about-product-list { color: #4d6258; list-style: none; padding: 0; }
    .about-product-list li { margin-bottom: .75rem; }
    .about-product-list i { color: #177245; margin-right: .5rem; }
    .about-cta { background: #173f5f; border-radius: 20px; color: #fff; padding: clamp(1.75rem, 4vw, 3rem); }
    .about-cta p { color: rgba(255,255,255,.75); }
    @media (max-width: 767px) {
        .about-hero { border-radius: 16px; }
        .about-stat { margin-top: 1rem; }
    }
</style>

<div class="container about-shell py-4 py-lg-5">
    <section class="about-hero mb-5">
        <div class="about-hero-content">
            <picture><source srcset="{{ asset('images/migua_logo.webp') }}" type="image/webp"><img src="{{ asset('images/migua_logo.jpg') }}" alt="Migua Fabricators" class="about-logo mb-4" width="300" height="291" loading="lazy" decoding="async"></picture>
            <div class="about-eyebrow mb-3">About Migua Fabricators</div>
            <h1 class="mb-3">Building practical solutions for better spaces.</h1>
            <p class="mb-4">Migua Fabricators brings together dependable fabrication, electrical products, lighting, and installation support for homes, businesses, and building projects.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('company.dashboard') }}" class="about-btn about-btn-light btn">Explore products <i class="bi bi-arrow-right ms-1"></i></a>
                <a href="{{ route('contact') }}" class="about-btn about-btn-outline btn">Talk to Migua <i class="bi bi-chat-dots ms-1"></i></a>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="about-section-label mb-2">Who we are</div>
                <h2 class="about-heading display-6 mb-3">Made for the work that keeps places running.</h2>
                <p class="about-copy mb-0">Migua is a practical, quality-minded fabrication and supply business. We help customers find the right electrical and lighting products, while giving projects the reliable components and support they need from planning through installation.</p>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6"><div class="about-stat"><strong>Quality</strong><span>Products selected for dependable daily use</span></div></div>
                    <div class="col-6"><div class="about-stat"><strong>Practical</strong><span>Solutions shaped around real project needs</span></div></div>
                    <div class="col-6"><div class="about-stat"><strong>Reliable</strong><span>Clear service from enquiry to delivery</span></div></div>
                    <div class="col-6"><div class="about-stat"><strong>Local</strong><span>A team close to the customers we serve</span></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="mb-4 text-center">
            <div class="about-section-label mb-2">What we do</div>
            <h2 class="about-heading h1 mb-2">Services with a useful outcome</h2>
            <p class="about-copy mb-0 mx-auto" style="max-width: 650px;">From a single replacement item to a complete project supply list, Migua keeps the process straightforward.</p>
        </div>
        <div class="row g-3">
            <div class="col-md-4"><div class="about-service"><span class="about-icon"><i class="bi bi-tools fs-5"></i></span><h3>Fabrication</h3><p>Strong, functional fabricated products designed for protection, access, and long-term service.</p></div></div>
            <div class="col-md-4"><div class="about-service"><span class="about-icon"><i class="bi bi-lightbulb fs-5"></i></span><h3>Lighting solutions</h3><p>Indoor, outdoor, decorative, security, and solar lighting to make spaces safer and more useful.</p></div></div>
            <div class="col-md-4"><div class="about-service"><span class="about-icon"><i class="bi bi-box-seam fs-5"></i></span><h3>Product supply</h3><p>Quality electrical, hardware, and installation products supplied for homes, businesses, and contractors.</p></div></div>
        </div>
    </section>

    <section class="about-product-band mb-5">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-5"><picture><source srcset="{{ asset('images/metrebox.webp') }}" type="image/webp"><img src="{{ asset('images/metrebox.jpg') }}" alt="Migua fabricated electrical products" class="about-product-image" width="612" height="816" loading="lazy" decoding="async"></picture></div>
            <div class="col-lg-7 p-4 p-lg-5">
                <div class="about-section-label mb-2">Our product range</div>
                <h2 class="about-heading h1 mb-3">The essentials for building, powering, and protecting spaces.</h2>
                <p class="about-copy mb-4">Our range combines products we fabricate with trusted electrical, lighting, security, and installation supplies.</p>
                <ul class="about-product-list mb-0">
                    <li><i class="bi bi-check-circle-fill"></i> Meter boxes, adapter boxes, trunking, and wall brackets</li>
                    <li><i class="bi bi-check-circle-fill"></i> LED bulbs, cooker sockets, and electrical accessories</li>
                    <li><i class="bi bi-check-circle-fill"></i> Gate lights, solar lighting, floodlights, and indoor fixtures</li>
                    <li><i class="bi bi-check-circle-fill"></i> CCTV cameras and practical security solutions</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-cta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <div class="about-eyebrow mb-2">Start a conversation</div>
            <h2 class="h2 mb-2">Have a project in mind?</h2>
            <p class="mb-0">Tell us what you need and let Migua help you find a dependable way forward.</p>
        </div>
        <a href="{{ route('contact') }}" class="about-btn about-btn-light btn flex-shrink-0">Contact Migua <i class="bi bi-arrow-up-right ms-1"></i></a>
    </section>
</div>
@endsection
