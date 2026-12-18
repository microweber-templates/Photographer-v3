@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Photographer .navigation-holder,
    body.Photographer #footer-layout,
    body.Photographer .mw-powered-by { display: none !important; }
    .lens { color: #fff; background: #111; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .lens a { color: inherit; text-decoration: none; }
    .lens-header { background: #000; position: sticky; top: 0; z-index: 5; }
    .lens-bar { max-width: 1180px; margin: 0 auto; padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
    .lens-wordmark { color: #fff; font-weight: 700; letter-spacing: 0.08em; font-size: 20px; }
    .lens-nav { display: flex; gap: 18px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .lens-nav a { color: #fff; font-size: 14px; }
    .lens-orange { display: inline-block; background: #ff7a00; color: #1a1a1a; border: 0; border-radius: 999px; padding: 12px 22px; font-weight: 700; }
    .lens-orange:hover { background: #e06600; color: #1a1a1a; }
    .lens-hero { position: relative; min-height: 640px; display: grid; }
    .lens-hero img { width: 100%; height: 640px; object-fit: cover; grid-area: 1 / 1; }
    .lens-hero-copy { grid-area: 1 / 1; align-self: center; justify-self: center; text-align: center; max-width: 640px; padding: 24px; background: rgba(0,0,0,0.35); }
    .lens-hero h1 { margin: 0 0 12px; font-size: 42px; font-weight: 500; }
    .lens-hero p { margin: 0 0 18px; }
    .lens-gallery { display: grid; grid-template-columns: repeat(3, 1fr); }
    .lens-gallery img { width: 100%; height: 280px; object-fit: cover; display: block; }
    .lens-footer { background: #000; padding: 28px 22px; }
    .lens-footer-bar { max-width: 1180px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
    .lens-footer ul { display: flex; gap: 14px; list-style: none; margin: 8px 0 0; padding: 0; }
    .lens-copy { margin: 0; text-align: center; color: #bbb; background: #111; padding: 12px; font-size: 13px; }
    @media (max-width: 800px) {
        .lens-bar, .lens-footer-bar { display: block; }
        .lens-nav { margin-top: 12px; flex-wrap: wrap; }
        .lens-gallery { grid-template-columns: 1fr 1fr; }
        .lens-hero, .lens-hero img { min-height: 480px; height: 480px; }
        .lens-hero h1 { font-size: 32px; }
    }
</style>
@endsection

@section('content')
<div class="lens" id="top">
    <header class="lens-header">
        <div class="lens-bar">
            <a class="lens-wordmark" href="#top">PHOTOGRAPHER</a>
            <nav aria-label="Primary">
                <ul class="lens-nav">
                    <li><a href="#top">Home</a></li>
                    <li><a href="#gallery">Home - Masonry</a></li>
                    <li><a href="#gallery">Home - Small-Width</a></li>
                    <li><a href="#gallery">About us</a></li>
                    <li><a href="#gallery">Blog</a></li>
                    <li><a class="lens-orange" href="#gallery">Get a Discount</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="lens-hero">
        <img src="{{ template_asset('img/dune/hiker.jpg') }}" alt="Hiker walking up a sand dune in daylight">
        <div class="lens-hero-copy">
            <h1>Your Awesome Title Here</h1>
            <p>Leave application now and get -20% discount for your first repair.</p>
            <a class="lens-orange" href="#gallery">Get a Discount</a>
        </div>
    </section>

    <section class="lens-gallery" id="gallery" aria-label="Gallery">
        <img src="{{ template_asset('img/dune/ridge.jpg') }}" alt="Sand dune ridges">
        <img src="{{ template_asset('img/dune/coast.jpg') }}" alt="Rocky coastline">
        <img src="{{ template_asset('img/dune/forest.jpg') }}" alt="Forest path">
        <img src="{{ template_asset('img/dune/lake.jpg') }}" alt="Mountain lake">
        <img src="{{ template_asset('img/dune/arch.jpg') }}" alt="Sandstone arch">
        <img src="{{ template_asset('img/dune/bridge.jpg') }}" alt="City bridge over a river">
    </section>

    <footer class="lens-footer">
        <div class="lens-footer-bar">
            <div>
                <strong>PHOTOGRAPHER</strong>
                <p>Leave application now and get -20% discount for your first repair.</p>
            </div>
            <ul>
                <li><a href="#top">Home</a></li>
                <li><a href="#gallery">About us</a></li>
                <li><a href="#gallery">Blog</a></li>
            </ul>
        </div>
    </footer>
    <p class="lens-copy">© All Rights Reserved. PHOTOGRAPHER</p>
</div>
@endsection
