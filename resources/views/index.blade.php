@extends('templates.base::layouts.master')

@section('head')
<title>Home</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;700&display=swap" rel="stylesheet">
<script>document.title = 'Home';</script>
<style>
    body.Photographer .navigation-holder,
    body.Photographer #footer-layout,
    body.Photographer .mw-powered-by { display: none !important; }
    body.Photographer { margin: 0; background: #232323; }
    .lens, .lens * { box-sizing: border-box; }
    .lens { color: #fff; background: #232323; font-family: Jost, "Segoe UI", "Helvetica Neue", Arial, sans-serif; overflow-x: hidden; }
    .lens a { color: inherit; text-decoration: none; }
    .lens-header {
        background: rgba(0, 0, 0, 0.72);
        height: 105px;
        padding: 0 72px 0 36px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .lens-wordmark { color: #fff; font-size: 20px; line-height: 1; font-weight: 400; }
    .lens-wordmark span { font-size: 30px; font-weight: 400; line-height: 45px; color: #fff; }
    .lens-wordmark b { font-weight: 700; }
    .lens-burger {
        width: 25px;
        height: 25px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #fff;
        display: block;
        flex: 0 0 25px;
        cursor: pointer;
    }
    .lens-burger svg { width: 25px; height: 25px; display: block; }
    .lens-burger path { fill: none; stroke: #fff; stroke-width: 5.5; }
    .lens-hero { position: relative; height: 1000px; overflow: hidden; background: #232323; }
    .lens-hero video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .lens-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.65); }
    .lens-hero-copy {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 1;
        width: max-content;
        max-width: calc(100% - 36px);
        text-align: center;
    }
    .lens-hero h2 {
        margin: 0 0 8px;
        font-size: 52px;
        font-weight: 400;
        line-height: 78px;
        color: #fff;
        text-align: left;
        white-space: nowrap;
    }
    .lens-hero p {
        margin: 0 0 64px;
        font-size: 16px;
        font-weight: 400;
        line-height: 24px;
        color: #fff;
        text-align: left;
    }
    .lens a.lens-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: rgb(244, 162, 97);
        color: #fff;
        border: 2px solid rgb(244, 162, 97);
        border-radius: 33px;
        padding: 15px 24px;
        font-size: 16px;
        font-weight: 400;
        line-height: 24px;
        min-height: 58px;
    }
    .lens-btn svg { width: 16px; height: 16px; display: block; flex: 0 0 16px; }
    .lens-gallery {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        width: calc(100% + 24px);
        margin-left: -12px;
    }
    .lens-gallery img { width: 100%; height: 500px; object-fit: cover; display: block; }
    .lens-gallery img:nth-child(4),
    .lens-gallery img:nth-child(5),
    .lens-gallery img:nth-child(6) { height: 286px; }
    .lens-footer {
        background: rgb(49, 49, 49);
        min-height: 96px;
        display: flex;
        align-items: center;
        padding: 0 24px 0 75px;
        color: #fff;
    }
    .lens-footer small { font-size: 14px; line-height: 14px; font-weight: 400; }
    @media (max-width: 700px) {
        .lens-header { height: 113px; padding: 0 44px 0 8px; }
        .lens-hero h2 { font-size: 32px; line-height: 48px; }
        .lens-footer { min-height: 116px; padding-left: 18px; }
        .lens-gallery { grid-template-columns: 1fr; }
        .lens-gallery img,
        .lens-gallery img:nth-child(4),
        .lens-gallery img:nth-child(5),
        .lens-gallery img:nth-child(6) { height: 266px; }
        .lens-gallery img:nth-child(1),
        .lens-gallery img:nth-child(7),
        .lens-gallery img:nth-child(8) { height: 500px; }
    }
</style>
@endsection

@section('content')
<div class="lens" id="top">
    <header class="lens-header">
        <a class="lens-wordmark" href="#top"><span><b>PHOTO</b>GRAPHER</span></a>
        <button class="lens-burger" type="button" aria-label="Menu">
            <svg viewBox="0 0 100 100" aria-hidden="true">
                <path d="m 70,33 h -40 c 0,0 -6,1.368796 -6,8.5 0,7.131204 6,8.5013 6,8.5013 l 20,-0.0013"></path>
                <path d="m 70,50 h -40"></path>
                <path d="m 69.575405,67.073826 h -40 c -5.592752,0 -6.873604,-9.348582 1.371031,-9.348582 8.244634,0 19.053564,21.797129 19.053564,12.274756 l 0,-40"></path>
            </svg>
        </button>
    </header>

    <section class="lens-hero">
        <video autoplay muted loop playsinline src="{{ template_asset('img/demo/photographer.mp4') }}"></video>
        <div class="lens-overlay"></div>
        <div class="lens-hero-copy">
            <h2>Your Awesome Title Here</h2>
            <p>Leave application now and get -20% discount <br>for your first repair</p>
            <a class="lens-btn" href="#gallery">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6"></circle>
                    <path d="M12 7.5v8M8.6 12.4 12 15.8l3.4-3.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Get a Discount
            </a>
        </div>
    </section>

    <section class="lens-gallery" id="gallery" aria-label="Gallery">
        <img src="{{ template_asset('img/demo/usgs-4mmgxltyznw-unsplash.jpg') }}" alt="Cliff and green water">
        <img src="{{ template_asset('img/demo/nadine-shaabana-2jjdztll6ea-unsplash.jpg') }}" alt="Portrait in warm light">
        <img src="{{ template_asset('img/demo/saulius-sutkus-oinghjna1rg-unsplash.jpg') }}" alt="Street photograph">
        <img src="{{ template_asset('img/demo/tobias-keller-73f4pkoukm0-unsplash.jpg') }}" alt="Mountain ridge">
        <img src="{{ template_asset('img/demo/luca-bravo-zajdgnxsmeg-unsplash.jpg') }}" alt="Forest canopy">
        <img src="{{ template_asset('img/demo/jimmy-conover-cqkc4f3k7p8-unsplash.jpg') }}" alt="Coast path">
        <img src="{{ template_asset('img/demo/jc-gellidon-khqmo4t-rs0-unsplash.jpg') }}" alt="City night">
        <img src="{{ template_asset('img/demo/eulauretta-44xot-6mfhy-unsplash.jpg') }}" alt="Hands and fabric">
        <img src="{{ template_asset('img/demo/annie-spratt-vwfiburck8s-unsplash.jpg') }}" alt="Tabletop still life">
    </section>

    <footer class="lens-footer">
        <small>© All Rights Reserved.</small>
    </footer>
</div>
@endsection
