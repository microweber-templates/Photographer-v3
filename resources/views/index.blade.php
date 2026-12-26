@extends('templates.base::layouts.master')

@section('head')
{!! meta_tags_head() !!}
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
    .lens-burger path { fill: none; stroke: #fff; stroke-width: 2; stroke-linecap: butt; }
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
        line-height: 62px;
        color: #fff;
        text-align: center;
        letter-spacing: 0.5px;
    }
    .lens-hero h2 b { font-weight: 700; }
    .lens-hero p {
        margin: 0 0 28px;
        font-size: 16px;
        font-weight: 400;
        line-height: 24px;
        color: #fff;
        text-align: center;
    }
    a.lens-down {
        width: 46px;
        height: 46px;
        min-height: 46px;
        padding: 0;
        border-radius: 50%;
        border: 2px solid #fff;
        background: transparent;
        color: #fff;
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
        width: 100%;
        margin-left: 0;
    }
    .lens-gallery figure { position: relative; margin: 0; }
    .lens-gallery img { width: 100%; height: 500px; object-fit: cover; display: block; }
    .lens-gallery figure:nth-child(4) img,
    .lens-gallery figure:nth-child(5) img,
    .lens-gallery figure:nth-child(6) img { height: 286px; }
    .lens-gallery figcaption {
        position: absolute;
        left: 20px;
        right: 20px;
        bottom: 14px;
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        line-height: 16px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .lens-gallery figcaption small {
        display: block;
        margin-top: 4px;
        font-size: 11px;
        font-weight: 400;
        letter-spacing: 0.02em;
    }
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
        .lens-hero { height: 944px; }
        .lens-hero h2 { font-size: 32px; line-height: 48px; }
        .lens-footer { min-height: 116px; padding: 0; justify-content: center; }
        .lens-gallery { grid-template-columns: 1fr; }
        .lens-gallery img,
        .lens-gallery figure:nth-child(4) img,
        .lens-gallery figure:nth-child(5) img,
        .lens-gallery figure:nth-child(6) img { height: 266px; }
        .lens-gallery figure:nth-child(1) img,
        .lens-gallery figure:nth-child(7) img,
        .lens-gallery figure:nth-child(8) img { height: 500px; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="lens" id="top">
    <header class="lens-header">
        <a class="lens-wordmark" href="#top"><span><b>PHOTO</b>GRAPHER</span></a>
        <button class="lens-burger" type="button" aria-label="Menu">
            <svg viewBox="0 0 25 25" aria-hidden="true">
                <path d="M3 6.5h19"></path>
                <path d="M3 12.5h19"></path>
                <path d="M3 18.5h19"></path>
            </svg>
        </button>
    </header>

    <section class="lens-hero">
        <video autoplay muted loop playsinline src="{{ template_asset('img/demo/photographer.mp4') }}"></video>
        <div class="lens-overlay"></div>
        <div class="lens-hero-copy">
            <h2><b>WELCOME TO</b> PHOTOGRAPHER</h2>
            <p>PHOTOGRAPHY CSS TEMPLATE by Microweber<br>with full-width image gallery</p>
            <a class="lens-btn lens-down" href="#gallery" aria-label="Gallery">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 6.5v9M8.2 12.2 12 16l3.8-3.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
    </section>

    <section class="lens-gallery" id="gallery" aria-label="Gallery">
        <figure><img src="{{ template_asset('img/demo/usgs-4mmgxltyznw-unsplash.jpg') }}" alt="BIODISEL SQUID"><figcaption>BIODISEL SQUID</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/nadine-shaabana-2jjdztll6ea-unsplash.jpg') }}" alt="RACLETTE TAXIDERMY"><figcaption>RACLETTE TAXIDERMY</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/saulius-sutkus-oinghjna1rg-unsplash.jpg') }}" alt="HUMBLERAG BRUNCH"><figcaption>HUMBLERAG BRUNCH</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/tobias-keller-73f4pkoukm0-unsplash.jpg') }}" alt="SUCCULENTS CHAMBRAY"><figcaption>SUCCULENTS CHAMBRAY</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/luca-bravo-zajdgnxsmeg-unsplash.jpg') }}" alt="FREEGAN AESTETHIC"><figcaption>FREEGAN AESTETHIC<small>AWESOME SUBTITLE GOES HERE</small></figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/jimmy-conover-cqkc4f3k7p8-unsplash.jpg') }}" alt="TAYAKI VEGAN"><figcaption>TAYAKI VEGAN</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/jc-gellidon-khqmo4t-rs0-unsplash.jpg') }}" alt="THUNDERCATS SANTO"><figcaption>THUNDERCATS SANTO</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/eulauretta-44xot-6mfhy-unsplash.jpg') }}" alt="WAYFARERS YUCCIE"><figcaption>WAYFARERS YUCCIE</figcaption></figure>
        <figure><img src="{{ template_asset('img/demo/annie-spratt-vwfiburck8s-unsplash.jpg') }}" alt="DISRUPT STREET"><figcaption>DISRUPT STREET</figcaption></figure>
    </section>

    <footer class="lens-footer">
        <small>© All Rights Reserved.</small>
    </footer>
</div>
</div>
@endsection
