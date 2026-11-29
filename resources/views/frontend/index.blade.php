@extends('layouts.frontend.app')
@push('meta')
    <meta property="og:image" content="{{ asset('uploads/setting/' . setting('auth_logo')) }}" />
@endpush
{{-- @section('title', setting('site_title')) --}}

@section('content')

    @php
        $pop = App\Models\Slider::where('is_pop', '1')->orderBy('id', 'desc')->first();
    @endphp

    @if (setting('SLIDER_LAYOUT_STATUS') != 0 || setting('SLIDER_LAYOUT_STATUS') == '')
        @if (!empty(setting('SLIDER_LAYOUT')))
            <!--================ slider Area =================-->
            @include('frontend.partial.slider_style_' . setting('SLIDER_LAYOUT'))
        @else
            @include('frontend.partial.slider_style_1')
            <!--================ / slider Area =================-->
        @endif
    @endif




    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap');



        .slick-dots {
            padding: 10px;
        }

        /* =========================
                   Global Luxury Home Spacing
                ========================= */
        .lux-section-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 24px;
            color: #111;
        }

        /* =========================
                   Category Section
                ========================= */
        .lux-category {
            padding: 52px 0 28px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f8f8 100%);
            border-bottom: 1px solid #eee;
        }

        .lux-category .container {
            max-width: 1180px;
        }

        .lux-category-wrap {
            display: flex;
            gap: 18px;
            overflow-x: auto;
            scrollbar-width: none;
            justify-content: flex-start;
        }

        .lux-category-wrap::-webkit-scrollbar {
            display: none;
        }

        .lux-cat-item {
            min-width: 220px;
            text-align: center;
            text-decoration: none;
            color: #000;
            transition: all 0.3s ease;
        }

        .lux-cat-item:hover {
            transform: translateY(-5px);
        }

        .lux-cat-img {
            width: 220px;
            height: 220px;
            overflow: hidden;
            border-radius: 12px;
            background: #f5f5f5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .lux-cat-item:hover .lux-cat-img {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .lux-cat-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .lux-cat-item:hover img {
            transform: scale(1.05);
        }

        .lux-cat-item span {
            display: block;
            margin-top: 16px;
            font-size: 15px;
            font-weight: 600;
            color: #111;
            letter-spacing: 0.5px;
            text-transform: capitalize;
        }

        /* =========================
                   Shop Header
                ========================= */
        .lux-shop-header {
            padding: 72px 20px 52px;
            text-align: center;
            background: #fff;
        }

        .lux-shop-header p {
            margin: 0 0 18px;
            color: #707070;
            font-size: 12px;
            letter-spacing: 7px;
            font-weight: 400;
        }

        .lux-shop-header h1 {
            margin: 0;
            color: #111;
            font-family: 'Cinzel Decorative', Georgia, serif;
            font-size: 52px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* =========================
                   Premium Product Section
                ========================= */
        .lux-products {
            width: 100%;
            padding: 0 0 66px;
            background: #fff;
        }

        .lux-products . {
            padding-left: 34px;
            padding-right: 34px;
        }

        /* Per-category sections: same lux card, laid out as a responsive grid. */
        .lux-product-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            padding: 0 16px 40px;
        }

        @media (min-width: 640px) {
            .lux-product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .lux-product-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 24px;
                padding: 0 34px 50px;
            }
        }

        .product-slider .slick-slide {
            padding: 0 10px;
        }

        .product-slider .slick-list {
            margin: 0 -10px;
        }

        .lux-product-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        .lux-product-thumb {
            position: relative;
            height: 540px;
            overflow: hidden;
            border-radius: 7px;
            background: #f5f5f5;
        }

        .lux-product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .lux-product-info {
            padding: 13px 0 0;
        }

        .lux-info-top-row,
        .lux-variants-row,
        .lux-purchase-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .lux-info-top-row {
            align-items: flex-start;
        }

        .lux-category-label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            color: #707070;
        }

        .lux-product-name {
            max-width: 210px;
            margin: 0;
            font-size: 19px;
            font-weight: 500;
            line-height: 1.16;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lux-product-name a {
            color: #111;
            text-decoration: none;
        }

        .lux-wishlist-btn {
            margin-top: 3px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #000;
            font-size: 12px;
            line-height: 1.2;
            white-space: nowrap;
            cursor: pointer;
        }

        .lux-variants-row {
            align-items: center;
            margin-top: 8px;
        }

        .lux-rating {
            color: #fbc831;
            font-size: 17px;
            line-height: 1;
            letter-spacing: -1px;
        }

        .lux-rating-count {
            margin-left: 4px;
            color: #707070;
            font-size: 12px;
        }

        .lux-color-variants {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .lux-color {
            width: 19px;
            height: 19px;
            display: inline-block;
            border-radius: 50%;
            border: 2px solid #eee;
        }

        .lux-purchase-row {
            align-items: center;
            margin-top: 12px;
        }

        .lux-product-price {
            margin: 0;
            color: #111;
            font-size: 19px;
            font-weight: 500;
        }

        @keyframes rainbow-border {
            0% {
                border-color: #ff0000;
                box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
            }

            16.67% {
                border-color: #ff7f00;
                box-shadow: 0 0 10px rgba(255, 127, 0, 0.5);
            }

            33.33% {
                border-color: #ffff00;
                box-shadow: 0 0 10px rgba(255, 255, 0, 0.5);
            }

            50% {
                border-color: #00ff00;
                box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
            }

            66.67% {
                border-color: #0000ff;
                box-shadow: 0 0 10px rgba(0, 0, 255, 0.5);
            }

            83.33% {
                border-color: #4b0082;
                box-shadow: 0 0 10px rgba(75, 0, 130, 0.5);
            }

            100% {
                border-color: #9400d3;
                box-shadow: 0 0 10px rgba(148, 0, 211, 0.5);
            }
        }

        .lux-add-to-cart {
            padding: 9px 18px;
            border: 1px solid #000;
            border-radius: 7px;
            background: #000;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s ease;
            animation: rainbow-border 3s infinite;
        }

        .lux-add-to-cart:hover {
            background: #333;
        }

        /* =========================
                   Old Homepage Category Product Slider Support
                ========================= */
        .slick-slides .slick-slide {
            padding: 0 12px;
        }

        /* =========================
                   Video Section
                ========================= */
        .lux-video-section {
            padding: 80px 0 !important;
            margin: 0 !important;
            background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%) !important;
        }

        .lux-video-wrap {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            display: flex;
            align-items: center;
            gap: 60px;
            padding: 0 40px;
        }

        .lux-video-box-container {
            flex: 1;
            min-width: 0;
        }

        .lux-video-box {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
        }

        .lux-video-box:hover {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            transform: translateY(-8px);
        }

        .lux-video-card {
            padding: 0 !important;
            flex: 1;
            text-align: left;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .lux-video-card h2 {
            margin: 0 0 20px;
            font-size: 42px;
            font-weight: 700;
            color: #111;
            font-family: 'Cinzel Decorative', Georgia, serif;
            letter-spacing: 1px;
            line-height: 1.2;
        }

        .lux-video-card p {
            max-width: none;
            margin: 0 0 32px;
            color: #666;
            font-size: 16px;
            line-height: 1.7;
            letter-spacing: 0.3px;
        }

        .lux-video-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .lux-video-btn {
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid;
            text-decoration: none;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        .lux-video-btn-primary {
            background: #000;
            color: #fff;
            border-color: #000;
        }

        .lux-video-btn-primary:hover {
            background: #333;
            border-color: #333;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .lux-video-btn-secondary {
            background: transparent;
            color: #000;
            border-color: #000;
        }

        .lux-video-btn-secondary:hover {
            background: #f0f0f0;
            color: #000;
            border-color: #000;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 1024px) {
            .lux-video-wrap {
                flex-direction: column;
                gap: 40px;
                padding: 0 20px;
            }

            .lux-video-card h2 {
                font-size: 32px;
            }

            .lux-video-box video {
                height: 400px;
            }
        }

        @media (max-width: 640px) {
            .lux-video-section {
                padding: 40px 0 !important;
            }

            .lux-video-wrap {
                padding: 0 16px;
                gap: 24px;
            }

            .lux-video-card h2 {
                font-size: 24px;
            }

            .lux-video-card p {
                font-size: 14px;
            }

            .lux-video-buttons {
                flex-direction: column;
            }

            .lux-video-btn {
                width: 100%;
                text-align: center;
            }

            .lux-video-box video {
                height: 300px;
            }
        }

        /* =========================
           Premium Banner Showcase
        ========================= */
        .lux-banner-showcase {
            padding: 0 !important;
            margin: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            margin-left: calc(50% - 50vw) !important;
            margin-right: calc(50% - 50vw) !important;
        }
        .lux-banner-showcase-inner { width: 100%; margin: 0; }
        .lux-banner-card {
            position: relative;
            display: block;
            overflow: hidden;
            margin: 0;
            border-radius: 0;
            background: #0a0a0a;
        }
        .lux-banner-card img {
            width: 100%;
            min-height: 640px;
            display: block;
            object-fit: cover;
            transition: transform 0.9s ease;
        }
        .lux-banner-card:hover img { transform: scale(1.04); }
        .lux-banner-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg, rgba(0,0,0,.80) 0%, rgba(0,0,0,.44) 55%, rgba(0,0,0,.10) 100%);
            z-index: 1;
        }
        .lux-banner-content {
            position: absolute;
            top: 50%;
            left: 8%;
            transform: translateY(-50%);
            max-width: 540px;
            color: #fff;
            z-index: 2;
        }
        .lux-banner-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 22px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #c9a96e;
        }
        .lux-banner-eyebrow::before,
        .lux-banner-eyebrow::after {
            content: '';
            display: block;
            width: 28px;
            height: 1px;
            background: #c9a96e;
            opacity: 0.65;
        }
        .lux-banner-content h2 {
            margin: 0 0 18px;
            font-size: 60px;
            font-weight: 800;
            line-height: 1.04;
            font-family: 'Cinzel Decorative', Georgia, serif;
            letter-spacing: 1px;
            text-shadow: 0 2px 24px rgba(0,0,0,.45);
        }
        .lux-banner-desc {
            display: block;
            max-width: 380px;
            margin: 0 0 38px;
            font-size: 16px;
            line-height: 1.68;
            opacity: .86;
            font-weight: 300;
            letter-spacing: .3px;
        }
        .lux-banner-buttons { display: flex; gap: 14px; flex-wrap: wrap; }
        .lux-banner-buttons .btn-primary-glow {
            padding: 15px 34px;
            border: none;
            border-radius: 7px;
            background: linear-gradient(135deg, #e8651a, #c9531a);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 4px 22px rgba(232,101,26,.42);
            text-transform: uppercase;
        }
        .lux-banner-buttons .btn-primary-glow:hover {
            background: linear-gradient(135deg, #ff7a30, #e8651a);
            box-shadow: 0 8px 30px rgba(232,101,26,.6);
            transform: translateY(-2px);
        }
        .lux-banner-buttons .btn-ghost-white {
            padding: 14px 32px;
            border: 1.5px solid rgba(255,255,255,.55);
            border-radius: 7px;
            background: rgba(255,255,255,.06);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all .3s ease;
            backdrop-filter: blur(8px);
            text-transform: uppercase;
        }
        .lux-banner-buttons .btn-ghost-white:hover {
            background: rgba(255,255,255,.15);
            border-color: rgba(255,255,255,.9);
            transform: translateY(-2px);
        }

        /* =========================
           Premium Newsletter — full-width
        ========================= */
        .lux-newsletter-section {
            position: relative;
            padding: 100px 24px;
            background: #080808 !important;
            overflow: hidden;
            text-align: center;
            /* break out of site-inner padding */
            width: 100vw !important;
            max-width: 100vw !important;
            margin-left: calc(50% - 50vw) !important;
            margin-right: calc(50% - 50vw) !important;
            margin-top: 64px !important;
            margin-bottom: 64px !important;
        }
        /* warm amber glow at centre */
        .lux-newsletter-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 900px;
            height: 600px;
            background: radial-gradient(ellipse at center, rgba(201,169,110,.09) 0%, transparent 65%);
            pointer-events: none;
            z-index: 0;
        }
        /* top gold hairline */
        .lux-newsletter-section::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(201,169,110,.4) 50%, transparent 100%);
        }
        .lux-newsletter-inner {
            position: relative;
            max-width: 580px;
            margin: 0 auto;
            z-index: 1;
        }
        .lux-newsletter-tag {
            display: inline-block;
            margin-bottom: 20px;
            padding: 5px 18px;
            border: 1px solid rgba(201,169,110,.38);
            border-radius: 100px;
            font-size: 10px;
            letter-spacing: 3.5px;
            text-transform: uppercase;
            color: #c9a96e;
        }
        .lux-newsletter-inner h2 {
            margin: 0 0 14px;
            font-size: 46px;
            font-weight: 700;
            color: #fff !important;
            font-family: 'Cinzel Decorative', Georgia, serif;
            line-height: 1.15;
            letter-spacing: .5px;
        }
        .lux-newsletter-inner > p {
            margin: 0 0 36px;
            font-size: 15px;
            color: rgba(255,255,255,.46) !important;
            line-height: 1.75;
        }
        .lux-newsletter-form {
            display: flex;
            max-width: 460px;
            margin: 0 auto 14px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(201,169,110,.22);
            background: rgba(255,255,255,.04);
            box-shadow: 0 0 60px rgba(201,169,110,.07), inset 0 1px 0 rgba(255,255,255,.04);
        }
        .lux-newsletter-input {
            flex: 1;
            padding: 15px 18px;
            background: transparent;
            border: none;
            outline: none;
            color: #fff !important;
            font-size: 14px;
            min-width: 0;
        }
        .lux-newsletter-input::placeholder { color: rgba(255,255,255,.26); }
        .lux-newsletter-input:focus { background: rgba(255,255,255,.04); }
        .lux-newsletter-submit {
            padding: 15px 26px;
            background: linear-gradient(135deg, #e8651a 0%, #bf4c10 100%);
            border: none;
            color: #fff !important;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all .3s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .lux-newsletter-submit:hover {
            background: linear-gradient(135deg, #ff7830 0%, #e8651a 100%);
            box-shadow: 0 0 24px rgba(232,101,26,.45);
        }
        .lux-newsletter-note {
            font-size: 11.5px;
            color: rgba(255,255,255,.2) !important;
            margin: 0;
            letter-spacing: .3px;
        }
        /* bottom gold hairline separator before footer */
        .lux-newsletter-bottom-line {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.06) 50%, transparent 100%);
        }

        /* Premium footer styles live in layouts/frontend/partials/lux-footer.blade.php */

        /* =========================
           Responsive
        ========================= */
        @media (max-width: 900px) {
            .lux-product-thumb { height: 360px; }
            .lux-banner-content h2 { font-size: 44px; }
        }

        @media (max-width: 768px) {
            .lux-category { padding: 24px 0 10px; }
            .lux-category-wrap { padding: 0 10px; gap: 12px; }
            .lux-cat-item { min-width: 118px; }
            .lux-cat-img { width: 118px; height: 118px; }
            .lux-shop-header { padding: 50px 16px 38px; }
            .lux-shop-header p { font-size: 11px; letter-spacing: 4px; }
            .lux-shop-header h1 { font-size: 34px; }
            .lux-products { padding: 0 20px 50px; }
            .lux-products . { padding-left: 0; padding-right: 0; }
            .lux-product-thumb { height: 520px; }
            .lux-product-name { max-width: 220px; font-size: 24px; }
            .lux-rating { font-size: 18px; }
            .lux-color { width: 22px; height: 22px; }
            .lux-product-price { font-size: 22px; }
            .lux-add-to-cart { padding: 11px 22px; font-size: 14px; }
            .lux-video-section { padding: 35px 12px; }
            .lux-video-card { padding: 22px; border-width: 3px; }
            .lux-video-card h2 { font-size: 24px; }
            /* Banner */
            .lux-banner-card img { min-height: 480px; }
            .lux-banner-content { left: 5%; right: 5%; max-width: none; }
            .lux-banner-content h2 { font-size: 30px; }
            .lux-banner-desc { font-size: 14px; margin-bottom: 28px; }
            .lux-banner-buttons { flex-direction: column; max-width: 220px; }
            .lux-banner-buttons button { width: 100%; text-align: center; }
            /* Newsletter */
            .lux-newsletter-section { padding: 72px 20px; margin-top: 36px !important; margin-bottom: 36px !important; }
            .lux-newsletter-inner h2 { font-size: 28px; }
            .lux-newsletter-form { flex-direction: column; border-radius: 8px; }
            .lux-newsletter-submit { padding: 14px; border-radius: 0 0 8px 8px; }
        }

        @media (max-width: 480px) {
            .shop-category .cat-row .cat-item { width: 24%; }
            .lux-newsletter-inner h2 { font-size: 24px; }
            .lux-banner-content h2 { font-size: 26px; }
            .lux-banner-eyebrow { font-size: 9px; letter-spacing: 3px; }
        }

        @media (max-width: 768px) {

            .hero-slider,
            .hero-slider .slider,
            .hero-slider .slider img,
            .slider,
            .slider img {
                height: 58vh !important;
                max-height: 520px !important;
            }

            .lux-product-thumb {
                height: 390px !important;
            }
        }

        @media (max-width: 450px) {

            .hero-slider,
            .hero-slider .slider,
            .hero-slider .slider img,
            .slider,
            .slider img {
                height: 50vh !important;
                max-height: 420px !important;
            }

            .lux-product-thumb {
                height: 340px !important;
            }
        }

        @media (max-width: 768px) {
            .brand-banner-area .hero-slider,
            .brand-banner-area .hero-slider .slider,
            .brand-banner-area .hero-slider .slider img,
            .brand-banner-area .slider,
            .brand-banner-area .slider img {
                height: auto !important;
                max-height: none !important;
            }
        }

        /* ===== FULL WIDTH VIDEO SECTION ===== */
        .homepage-video-section,
        .video-section,
        .home-video-wrapper {
            background: transparent !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            max-width: 100% !important;
        }

        .homepage-video-section .container,
        .video-section .container,
        .home-video-wrapper .container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .homepage-video-section video,
        .video-section video,
        .home-video-wrapper video,
        .homepage-video-section iframe,
        .video-section iframe,
        .home-video-wrapper iframe {
            width: 100% !important;
            display: block !important;
            border-radius: 0 !important;
        }

        /* keep category menu normal font */
        .nav-categories>li>a,
        .nav-categories>li>button.link-like {
            font-family: inherit !important;
        }

        /* active menu color */
        .main-header .nav-categories>li>a.active {
            color: #e7c873 !important;
        }


        /* ===== FINAL FULL WIDTH VIDEO + BANNER FIX ===== */
        .lux-video-section,
        .lux-banner-showcase {
            width: 100vw !important;
            max-width: 100vw !important;
            margin-left: calc(50% - 50vw) !important;
            margin-right: calc(50% - 50vw) !important;
        }

        .lux-video-box,
        .lux-video-box video,
        .lux-banner-showcase-inner,
        .lux-banner-card,
        .lux-banner-card img {
            width: 100% !important;
            max-width: 100% !important;
        }


        /* ===== HOME CATEGORY + PRODUCT FULL WIDTH FIX ===== */
        .lux-category-section,
        .lux-product-section,
        .category-section,
        .product-section {
            width: 100vw !important;
            max-width: 100vw !important;
            margin-left: calc(50% - 50vw) !important;
            margin-right: calc(50% - 50vw) !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .lux-category-section .container,
        .lux-product-section .container,
        .category-section .container,
        .product-section .container {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .lux-products-grid,
        .lux-category-grid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }


        /* ===== FORCE HOME CONTENT EDGE TO EDGE ===== */
        body:has(.lux-product-card) .container,
        body:has(.lux-product-card) . {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .lux-category-wrapper,
        .lux-products-wrapper,
        .lux-product-grid,
        .lux-products-grid,
        .lux-category-grid,
        .lux-product-card {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .lux-product-grid,
        .lux-products-grid {
            gap: 0 !important;
        }

        .home-page,
        .home-page .main-header,
        .home-page .site-footer .lux-footer,
        .home-page .alw-menu-overlay {
            font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif !important;
        }

        .home-page .lux-section-title,
        .home-page .lux-shop-header h1,
        .home-page .lux-product-name,
        .home-page .lux-video-card h2,
        .home-page .lux-banner-content h2,
        .home-page .lux-newsletter-inner h2 {
            font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif !important;
            letter-spacing: 0;
            text-transform: none;
        }

        .home-page .lux-section-title {
            font-size: 21px;
        }

        .home-page .lux-shop-header {
            padding: 36px 16px 26px;
        }

        .home-page .lux-shop-header p {
            margin-bottom: 8px;
            font-size: 14px;
            letter-spacing: 0;
        }

        .home-page .lux-shop-header h1 {
            font-size: clamp(24px, 4vw, 36px);
            line-height: 1.3;
        }

        .home-page .lux-product-name {
            max-width: 100%;
            font-size: 17px !important;
            line-height: 1.35;
        }

        .home-page .lux-newsletter-tag {
            font-size: 13px;
            letter-spacing: 0;
            text-transform: none;
        }

        .home-page .lux-newsletter-inner h2 {
            font-size: clamp(23px, 3.5vw, 34px);
            line-height: 1.35;
        }

        .home-page .lux-newsletter-inner > p {
            font-size: 15px;
        }

        .lux-blog-section {
            padding: 38px 24px 64px;
            background: #f8f8f5;
            font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif;
        }

        .lux-blog-inner {
            max-width: 1180px;
            margin: 0 auto;
        }

        .lux-blog-section .lux-shop-header {
            padding: 18px 16px 26px;
            text-align: center;
        }

        .lux-blog-section .lux-shop-header h2 {
            margin: 0;
            color: #17231b;
            font-size: clamp(24px, 4vw, 36px);
            line-height: 1.3;
        }

        .lux-blog-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
        }

        .lux-blog-card {
            overflow: hidden;
            color: #17231b;
            text-decoration: none;
            background: #fff;
            border: 1px solid #e8e9e2;
            border-radius: 14px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .lux-blog-card:hover {
            color: #17231b;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(27, 45, 31, .1);
        }

        .lux-blog-card-image {
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f1f1ec;
        }

        .lux-blog-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .lux-blog-card-body {
            padding: 16px;
        }

        .lux-blog-card-body h3 {
            display: -webkit-box;
            min-height: 48px;
            margin: 8px 0;
            overflow: hidden;
            color: #17231b;
            font-size: 18px;
            line-height: 1.4;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .lux-blog-card-body p {
            display: -webkit-box;
            min-height: 63px;
            margin: 0 0 12px;
            overflow: hidden;
            color: #667067;
            font-size: 14px;
            line-height: 1.5;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .lux-blog-read-more {
            color: #376b43;
            font-size: 14px;
            font-weight: 700;
        }

        .lux-blog-view-all {
            display: table;
            margin: 28px auto 0;
            padding: 10px 22px;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            background: #376b43;
            border-radius: 999px;
        }

        .lux-blog-view-all:hover {
            color: #fff;
            background: #285535;
        }

        @media (max-width: 1024px) {
            .lux-blog-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .lux-blog-section {
                padding: 28px 16px 44px;
            }

            .lux-blog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .lux-blog-card-body {
                padding: 12px;
            }

            .lux-blog-card-body h3 {
                font-size: 16px;
            }
        }

        @media (max-width: 380px) {
            .lux-blog-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- CATEGORY SECTION --}}
    <section class="lux-category">
        <div class="container">

            {{-- CATEGORY TITLE --}}
            <h3 class="lux-section-title text-center">
                {{ __('homepage.home.categories_heading', [], 'bn') }}
            </h3>

            <div class="lux-category-wrap">

                @foreach ($categories as $category)
                    @php
                        $categoryTranslationKey = 'homepage.categories.' . $category->slug;
                        $categoryLabel = \Illuminate\Support\Facades\Lang::has($categoryTranslationKey, 'bn')
                            ? __($categoryTranslationKey, [], 'bn')
                            : $category->name;
                    @endphp
                    <a href="{{ route('category.product', $category->slug) }}" class="lux-cat-item">

                        <div class="lux-cat-img">
                            <img src="{{ asset('uploads/category/' . $category->cover_photo) }}" alt="{{ $categoryLabel }}">
                        </div>

                        <span>{{ $categoryLabel }}</span>

                    </a>
                @endforeach

            </div>
        </div>
    </section>


    <!--Product area starts-->

    <!-- Product area starts -->
    @if (setting('LATEST_PRODUCT_STATUS') != 0 || setting('LATEST_PRODUCT_STATUS') == '')
        <section class="lux-products">
            <div class="lux-shop-header">
                <p>{{ __('homepage.home.products_eyebrow', [], 'bn') }}</p>
                <h1>{{ __('homepage.home.products_heading', [], 'bn') }}</h1>
            </div>
            <div class=" px-4">

                <div class="product-slider">
                    @foreach ($products as $product)
                        <x-lux-product-card :product="$product" :home-locale="true" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (isset($blogs) && $blogs->isNotEmpty())
        <section class="lux-blog-section">
            <div class="lux-blog-inner">
                <div class="lux-shop-header">
                    <p>{{ __('homepage.home.blogs_eyebrow', [], 'bn') }}</p>
                    <h2>{{ __('homepage.home.blogs_heading', [], 'bn') }}</h2>
                </div>
                <div class="lux-blog-grid">
                    @foreach ($blogs as $blog)
                        <a class="lux-blog-card" href="{{ route('blog.show', ['blog' => $blog->id]) }}">
                            <div class="lux-blog-card-image">
                                <img src="{{ asset('uploads/blogs/' . $blog->thumbnail) }}" alt="{{ $blog->title }}" loading="lazy">
                            </div>
                            <div class="lux-blog-card-body">
                                <h3>{{ $blog->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 135) }}</p>
                                <span class="lux-blog-read-more">{{ __('homepage.home.blogs_read_more', [], 'bn') }} &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
                <a class="lux-blog-view-all" href="{{ route('blogs') }}">{{ __('homepage.home.blogs_view_all', [], 'bn') }}</a>
            </div>
        </section>
    @endif

    @if (!empty($video))
        <section class="lux-video-section">
            <div class="lux-video-wrap">
                <div class="lux-video-box-container">
                    <div class="lux-video-box">
                        <video id="luxHomeVideo" controls playsinline preload="metadata" poster="{{ $video->thumbnail ? asset('storage/' . $video->thumbnail) : '' }}">
                            <source src="{{ asset('storage/' . $video->video) }}">
                        </video>
                    </div>
                </div>

                <div class="lux-video-card">
                    <h2>{{ $video->title }}</h2>

                    @if ($video->description)
                        <p>{{ $video->description }}</p>
                    @endif

                    <div class="lux-video-buttons">
                        <button type="button" class="lux-video-btn lux-video-btn-primary" onclick="luxPlayHomeVideo()">{{ __('homepage.home.watch_video', [], 'bn') }}</button>
                        <button type="button" class="lux-video-btn lux-video-btn-secondary" onclick="window.location='{{ route('product') }}'">{{ __('homepage.home.learn_more', [], 'bn') }}</button>
                    </div>
                </div>
            </div>
        </section>
        <script>
            function luxPlayHomeVideo() {
                var v = document.getElementById('luxHomeVideo');
                if (!v) return;
                v.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (v.play) { var p = v.play(); if (p && p.catch) p.catch(function () {}); }
            }
        </script>
    @endif

    @if (!empty($banners) && $banners->count())
        <section class="lux-banner-showcase">
            <div class="lux-banner-showcase-inner">
                @foreach ($banners as $banner)
                    <a href="{{ $banner->url ?: 'javascript:void(0)' }}" class="lux-banner-card">
                        <img src="{{ asset('uploads/banner/' . $banner->image) }}" alt="{{ __('homepage.home.banner_alt', [], 'bn') }}">
                        <div class="lux-banner-content">
                            <div class="lux-banner-eyebrow">{{ __('homepage.home.banner_eyebrow', [], 'bn') }}</div>
                            <h2>{{ __('homepage.home.banner_heading', [], 'bn') }}</h2>
                            <span class="lux-banner-desc">{{ __('homepage.home.banner_description', [], 'bn') }}</span>
                            <div class="lux-banner-buttons">
                                <button type="button" class="btn-primary-glow" onclick="window.location='{{ route('product') }}'">{{ __('homepage.home.shop_now', [], 'bn') }}</button>
                                <button type="button" class="btn-ghost-white" onclick="window.location='{{ route('categories_all') }}'">{{ __('homepage.home.explore_collection', [], 'bn') }}</button>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Premium Newsletter --}}
    <section class="lux-newsletter-section">
        <div class="lux-newsletter-inner">
            <span class="lux-newsletter-tag">{{ __('homepage.home.newsletter_tag', [], 'bn') }}</span>
            <h2>{{ __('homepage.home.newsletter_heading', [], 'bn') }}</h2>
            <p>{{ __('homepage.home.newsletter_description', [], 'bn') }}</p>
            <form id="subs" action="{{ route('subscription') }}" method="POST">
                @csrf
                <div class="lux-newsletter-form">
                    <input type="email" name="email" class="lux-newsletter-input" placeholder="{{ __('homepage.home.email_placeholder', [], 'bn') }}" required>
                    <button type="submit" class="lux-newsletter-submit">{{ __('homepage.home.subscribe', [], 'bn') }}</button>
                </div>
            </form>
            <p class="lux-newsletter-note">{{ __('homepage.home.newsletter_note', [], 'bn') }}</p>
        </div>
        <div class="lux-newsletter-bottom-line"></div>
    </section>

    <x-add-cart-modal />
    @include('components.cart-modal-attri')

    {{-- Catgory Collups and Expand System --}}
    @push('internal_css')
        .superCatHomeToggle{height:330px;overflow-y:hidden;}.superCatHomeToggle
        #superCatViewAll{bottom:0;}#superCatViewAll{position:absolute;bottom:-1.5rem;left:0;right:0;background:var(--MAIN_MENU_BG);color:var(--MAIN_MENU_ul_li_color);z-index:999;outline:none;}
    @endpush
    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // var buttonElement = document.createElement('button');
                // buttonElement.id = 'superCatViewAll';
                // buttonElement.innerText = 'View All';
                var superCatElement = document.getElementById('superCat');
                // superCatElement.appendChild(buttonElement);

                superCatElement.classList.add('superCatHomeToggle');

                superCatElement.addEventListener('mouseenter', function() {
                    superCatElement.classList.remove('superCatHomeToggle');
                });

                superCatElement.addEventListener('mouseleave', function() {
                    superCatElement.classList.add('superCatHomeToggle');
                });

                // buttonElement.addEventListener('click', function () {
                //     superCatElement.classList.toggle('superCatHomeToggle');
                //     if (buttonElement.innerText === 'View All') {
                //         buttonElement.innerText = 'Close';
                //     } else {
                //         buttonElement.innerText = 'View All';
                //     }
                // });
            });
        </script>
    @endpush
    {{-- / Catgory Collups and Expand System --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.ajax-lux-cart-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();

                    let form = document.getElementById(btn.getAttribute('data-form-id'));
                    if (!form) return;

                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new FormData(form)
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.count !== undefined && window.updateCartCount) {
                                window.updateCartCount(data.count);
                            }
                        })
                        .catch(err => console.log(err));
                });
            });
        });
    </script>

@endsection



@push('js')
    <script>
        $(document).ready(function() {
            $('.value-plus').on('click', function() {
                var divUpd = $(this).parent().find('.value'),
                    newVal = parseInt(divUpd.val(), 10) + 1;
                divUpd.val(newVal);
                $('input#qty').val(newVal);
            });

            $('.value-minus').on('click', function() {
                var divUpd = $(this).parent().find('.value'),
                    newVal = parseInt(divUpd.val(), 10) - 1;
                if (newVal >= 1) {
                    divUpd.val(newVal);
                    $('input#qty').val(newVal);
                }

            });
            $(document).ready(function() {

                if ($('.product-slider').length) {

                    $('.product-slider').slick({
                        slidesToShow: 4,
                        slidesToScroll: 1,
                        rows: 1,
                        autoplay: true,
                        autoplaySpeed: 2500,
                        arrows: true,
                        prevArrow: '<button type="button" class="slick-prev" aria-label="{{ __('homepage.nav.previous_products', [], 'bn') }}"></button>',
                        nextArrow: '<button type="button" class="slick-next" aria-label="{{ __('homepage.nav.next_products', [], 'bn') }}"></button>',
                        dots: false,
                        speed: 600,
                        infinite: true,
                        cssEase: 'ease-in-out',

                        responsive: [{
                                breakpoint: 1200,
                                settings: {
                                    slidesToShow: 4,
                                    rows: 2
                                }
                            },
                            {
                                breakpoint: 992,
                                settings: {
                                    slidesToShow: 3,
                                    rows: 2
                                }
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 1,
                                    rows: 1
                                }
                            }
                        ]
                    });

                }

            });

            $(document).on('submit', '#addToCart', function(e) {
                e.preventDefault();

                let url = $(this).attr('action');
                let type = $(this).attr('method');
                let btn = $(this);
                let formData = $(this).serialize();

                $.ajax({
                    type: type,
                    url: url,
                    data: formData,
                    dataType: 'JSON',
                    beforeSend: function() {
                        $(btn).attr('disabled', true);
                    },
                    success: function(response) {
                        if (response.alert != 'Congratulations') {

                            $.toast({
                                heading: '{{ __('homepage.card.warning', [], 'bn') }}',
                                text: '{{ __('homepage.card.cart_failed', [], 'bn') }}',
                                icon: 'warning',
                                position: 'top-right',
                                stack: false
                            });
                        } else {

                            // Hridoy
                            loadCartOnCanvas()

                            $('span#total-cart-amount').text(response.subtotal);

                            $.toast({
                                heading: '{{ __('homepage.card.success', [], 'bn') }}',
                                text: '{{ __('homepage.card.cart_added', [], 'bn') }}',
                                icon: 'success',
                                position: 'top-right',
                                stack: false
                            });

                            $('#cart-modal').modal('hide');
                        }

                    },
                    complete: function() {
                        $(btn).attr('disabled', false);
                    },
                    error: function(xhr) {
                        $.toast({
                            heading: '{{ __('homepage.card.warning', [], 'bn') }}',
                            text: '{{ __('homepage.card.cart_failed', [], 'bn') }}',
                            icon: 'error',
                            position: 'top-right',
                            stack: false
                        });
                    }
                });
            });
            $(document).on('submit', '#subs', function(e) {
                e.preventDefault();

                let url = $(this).attr('action');
                let type = $(this).attr('method');
                let btn = $(this);
                let formData = $(this).serialize();

                $.ajax({
                    type: type,
                    url: url,
                    data: formData,
                    dataType: 'JSON',
                    beforeSend: function() {
                        $(btn).attr('disabled', true);
                    },
                    success: function(response) {
                        if (response.alert != 'Congratulations') {

                            $.toast({
                                heading: '{{ __('homepage.card.warning', [], 'bn') }}',
                                text: '{{ __('homepage.footer.subscription_error', [], 'bn') }}',
                                icon: 'warning',
                                position: 'top-right',
                                stack: false
                            });
                        } else {
                            $('span#total-cart-amount').text(response.subtotal);

                            $.toast({
                                heading: '{{ __('homepage.card.success', [], 'bn') }}',
                                text: '{{ __('homepage.footer.subscription_success', [], 'bn') }}',
                                icon: 'success',
                                position: 'top-right',
                                stack: false
                            });

                            $('#cart-modal').modal('hide');
                        }

                    },
                    complete: function() {
                        $(btn).attr('disabled', false);
                    },
                    error: function(xhr) {
                        $.toast({
                            heading: '{{ __('homepage.card.warning', [], 'bn') }}',
                            text: '{{ __('homepage.footer.subscription_error', [], 'bn') }}',
                            icon: 'error',
                            position: 'top-right',
                            stack: false
                        });
                    }
                });
            })

        });

        $('.slider').slick({
            autoplay: true,
            autoplaySpeed: 4000,
            speed: 1200,
            fade: true,
            cssEase: 'ease-in-out',
            arrows: false,
            dots: false,
            pauseOnHover: false,
            infinite: true
        });



        $('.catplay').slick({
            slidesToShow: 7,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2500,
            arrows: false,
            speed: 500,
            infinite: true,
            cssEase: 'ease-in-out',
            touchThreshold: 100,
            responsive: [

                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 2,
                    }
                },

            ]
        });
    </script>

    @if (env('FIREBASE_ON') == 1)
        <script src="https://www.gstatic.com/firebasejs/8.2.0/firebase.js"></script>
        <script>
            var firebaseConfig = {
                apiKey: env('FIREBASAE_apiKey'),
                authDomain: env('FIREBASAE_authDomain'),
                projectId: env('FIREBASAE_projectId'),
                storageBucket: env('FIREBASAE_storageBucket'),
                messagingSenderId: env('FIREBASAE_messagingSenderId'),
                appId: env('FIREBASAE_appId')
            };

            firebase.initializeApp(firebaseConfig);
            const messaging = firebase.messaging();


            messaging
                .requestPermission()
                .then(function() {
                    return messaging.getToken()
                })
                .then(function(token) {
                    console.log(token);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: '{{ route('save-token') }}',
                        type: 'POST',
                        data: {
                            token: token
                        },
                        dataType: 'JSON',
                        success: function(response) {
                            alert('Token saved successfully.');
                        },
                        error: function(err) {
                            console.log('User Chat Token Error' + err);
                        },
                    });

                }).catch(function(err) {
                    console.log('User Chat Token Error' + err);
                });


            messaging.onMessage(function(payload) {
                const noteTitle = payload.notification.title;
                const noteOptions = {
                    body: payload.notification.body,
                    icon: payload.notification.icon,
                };
                new Notification(noteTitle, noteOptions);
            });
        </script>
    @endif

    <script type="text/javascript">
        $(window).on('load', function() {
            $('#myModal').modal('show');
        });
    </script>
@endpush
