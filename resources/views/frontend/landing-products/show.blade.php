@extends('layouts.frontend.app')

@section('title', $landing['title'].' — সরাসরি অর্ডার')

@push('meta')
    <meta name="description" content="{{ $landing['description'] }}">
    <meta property="og:title" content="{{ $landing['title'] }} | {{ setting('site_title') ?: 'উলিয়াবাজার' }}">
    <meta property="og:description" content="{{ $landing['description'] }}">
    <meta property="og:image" content="{{ $product->hero_image_url }}">
@endpush

@push('css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap');

        .ulia-landing {
            --landing-accent: {{ $landing['accent'] === 'ghee' ? '#bd8b2f' : '#bb7921' }};
            --landing-ink: #29251f;
            --landing-muted: #71695d;
            --landing-line: #eee7dc;
            color: var(--landing-ink);
            font-family: 'Hind Siliguri', 'Noto Sans Bengali', 'Nirmala UI', sans-serif;
            margin: 0 auto;
            max-width: 1240px;
            padding: 28px 0 70px;
        }
        .ulia-landing * { box-sizing: border-box; }
        .ulia-landing a { color: inherit; text-decoration: none; }
        .ulia-landing-hero {
            align-items: center;
            background: linear-gradient(120deg, #fffaf0 0%, #f8f0df 100%);
            border: 1px solid #f0e5d1;
            border-radius: 30px;
            display: grid;
            gap: clamp(30px, 6vw, 82px);
            grid-template-columns: minmax(0, 1.04fr) minmax(300px, .96fr);
            overflow: hidden;
            padding: clamp(28px, 6vw, 76px);
        }
        .ulia-landing-eyebrow {
            color: var(--landing-accent);
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .08em;
            margin: 0 0 14px;
        }
        .ulia-landing h1 {
            font-size: clamp(3rem, 5.4vw, 5rem);
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.12;
            margin: 0 0 10px;
        }
        .ulia-landing-subtitle {
            color: var(--landing-accent);
            font-size: clamp(1.2rem, 2vw, 1.6rem);
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 18px;
        }
        .ulia-landing-copy {
            color: var(--landing-muted);
            font-size: clamp(1rem, 1.5vw, 1.15rem);
            line-height: 1.9;
            margin: 0;
            max-width: 620px;
        }
        .ulia-landing-cta {
            background: var(--landing-accent);
            border: 0;
            border-radius: 999px;
            color: #fff !important;
            display: inline-flex;
            font-size: 1rem;
            font-weight: 800;
            justify-content: center;
            margin-top: 28px;
            padding: 15px 28px;
            transition: transform .2s, box-shadow .2s;
        }
        .ulia-landing-cta:hover { box-shadow: 0 12px 28px #bd8b2f38; transform: translateY(-2px); }
        .ulia-landing-hero-image {
            aspect-ratio: 1.04 / 1;
            background: #fff;
            border: 9px solid #fff;
            border-radius: 25px;
            box-shadow: 0 22px 60px #44320e1c;
            overflow: hidden;
        }
        .ulia-landing-hero-image img { height: 100%; object-fit: cover; width: 100%; }
        .ulia-landing-image-note {
            color: var(--landing-muted);
            font-size: .78rem;
            margin: 10px 0 0;
            text-align: center;
        }
        .ulia-landing-gallery { display: flex; gap: 12px; margin-top: 14px; }
        .ulia-landing-thumb {
            background: #fff;
            border: 2px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            height: 72px;
            overflow: hidden;
            padding: 0;
            width: 72px;
        }
        .ulia-landing-thumb[aria-current="true"] { border-color: var(--landing-accent); }
        .ulia-landing-thumb img { height: 100%; object-fit: cover; width: 100%; }
        .ulia-landing-thumb:focus-visible, .ulia-landing-cta:focus-visible,
        .ulia-landing-submit:focus-visible { outline: 3px solid #29251f; outline-offset: 3px; }
        .ulia-landing-highlights {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin: 26px 0 0;
            padding: 0;
        }
        .ulia-landing-highlights li {
            background: #fff;
            border: 1px solid #eee2cc;
            border-radius: 13px;
            color: #50483d;
            font-size: .82rem;
            font-weight: 700;
            line-height: 1.5;
            list-style: none;
            padding: 12px 9px;
            text-align: center;
        }
        .ulia-landing-section { padding: clamp(48px, 8vw, 92px) 0 0; }
        .ulia-landing-section-heading { margin: 0 auto 34px; max-width: 700px; text-align: center; }
        .ulia-landing-section-heading h2 { font-size: clamp(1.9rem, 3.2vw, 2.9rem); margin: 0 0 12px; }
        .ulia-landing-section-heading p { color: var(--landing-muted); line-height: 1.8; margin: 0; }
        .ulia-landing-highlights-grid { display: grid; gap: 18px; grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .ulia-landing-highlight-card {
            background: linear-gradient(155deg, #fff 0%, #fffaf1 100%);
            border: 1px solid var(--landing-line);
            border-radius: 18px;
            min-height: 190px;
            padding: 23px 20px;
            transition: box-shadow .2s, transform .2s;
        }
        .ulia-landing-highlight-card:hover { box-shadow: 0 16px 34px #44320e12; transform: translateY(-3px); }
        .ulia-landing-highlight-index {
            align-items: center;
            background: #f5ead5;
            border-radius: 50%;
            color: var(--landing-accent);
            display: inline-flex;
            font-size: .8rem;
            font-weight: 800;
            height: 37px;
            justify-content: center;
            margin-bottom: 18px;
            width: 37px;
        }
        .ulia-landing-highlight-card h3 { font-size: 1.1rem; margin: 0 0 8px; }
        .ulia-landing-highlight-card p { color: var(--landing-muted); font-size: .92rem; line-height: 1.75; margin: 0; }
        .ulia-landing-order {
            background: #fcfaf6;
            border: 1px solid var(--landing-line);
            border-radius: 26px;
            display: grid;
            gap: clamp(28px, 6vw, 70px);
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
            padding: clamp(24px, 5vw, 56px);
        }
        .ulia-landing-order-summary { align-self: start; position: sticky; top: 24px; }
        .ulia-landing-order-summary h2 { font-size: 2rem; margin: 0 0 12px; }
        .ulia-landing-order-summary p { color: var(--landing-muted); line-height: 1.8; }
        .ulia-landing-option {
            align-items: center;
            background: #fff;
            border: 1px solid var(--landing-line);
            border-radius: 15px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            margin: 11px 0;
            padding: 16px;
        }
        .ulia-landing-option:has(input:checked) { border-color: var(--landing-accent); box-shadow: 0 0 0 2px #bd8b2f1c; }
        .ulia-landing-option:has(input:disabled) { cursor: not-allowed; opacity: .58; }
        .ulia-landing-option:focus-within { outline: 2px solid var(--landing-accent); outline-offset: 2px; }
        .ulia-landing-option-label { align-items: center; display: flex; gap: 11px; }
        .ulia-landing-option input { accent-color: var(--landing-accent); height: 18px; width: 18px; }
        .ulia-landing-price { font-size: 1.1rem; font-weight: 800; white-space: nowrap; }
        .ulia-landing-stock { color: #a54b37; display: block; font-size: .78rem; font-weight: 700; margin-top: 3px; }
        .ulia-landing-field { margin-bottom: 16px; }
        .ulia-landing-field label { display: block; font-size: .9rem; font-weight: 700; margin-bottom: 7px; }
        .ulia-landing-field input, .ulia-landing-field textarea {
            background: #fff;
            border: 1px solid #ddd5c8;
            border-radius: 11px;
            font: inherit;
            min-height: 50px;
            padding: 12px 14px;
            width: 100%;
        }
        .ulia-landing-field textarea { min-height: 94px; resize: vertical; }
        .ulia-landing-field input:focus, .ulia-landing-field textarea:focus { border-color: var(--landing-accent); outline: 2px solid #bd8b2f25; }
        .ulia-landing .form-group { margin-bottom: 16px; }
        .ulia-landing .form-control { border-radius: 11px; min-height: 50px; }
        @media (max-width: 900px) {
            body.landing-page .lux-footer .footer-grid > .footer-col { min-width: 0; }
            body.landing-page .lux-footer .footer-brand .footer-logo-row,
            body.landing-page .lux-footer .footer-newsletter { max-width: 100%; min-width: 0; }
            body.landing-page .lux-footer .footer-brand .footer-logo-row img { max-width: 100%; object-fit: contain; object-position: left; }
        }
        .ulia-landing-submit {
            background: var(--landing-accent);
            border: 0;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 1.05rem;
            font-weight: 800;
            margin-top: 12px;
            min-height: 56px;
            width: 100%;
        }
        .ulia-landing-submit:disabled { background: #a8a39a; cursor: not-allowed; }
        .ulia-landing-note { color: var(--landing-muted); font-size: .85rem; line-height: 1.7; margin: 13px 0 0; }
        @media (max-width: 760px) {
            .ulia-landing { padding-top: 14px; }
            .ulia-landing-hero, .ulia-landing-order { grid-template-columns: 1fr; }
            .ulia-landing-hero { gap: 26px; padding: 24px; }
            .ulia-landing-hero-image { grid-row: 1; }
            .ulia-landing-highlights-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ulia-landing-order-summary { position: static; }
        }
        @media (max-width: 480px) {
            .ulia-landing-hero { border-radius: 22px; padding: 18px; }
            .ulia-landing-hero-image { aspect-ratio: 4 / 3; border-width: 6px; border-radius: 19px; }
            .ulia-landing h1 { font-size: clamp(2.5rem, 12vw, 3.2rem); }
            .ulia-landing-highlights { gap: 7px; grid-template-columns: 1fr; margin-top: 20px; }
            .ulia-landing-highlights li { font-size: .85rem; padding: 10px; }
            .ulia-landing-highlights-grid { grid-template-columns: 1fr; }
            .ulia-landing-highlight-card { min-height: 0; }
            .ulia-landing-order { border-radius: 20px; padding: 19px; }
        }
    </style>
@endpush

@section('content')
    @php
        $currency = setting('CURRENCY_CODE_MIN') ?: '৳';
        $hasAvailableVariant = $variants->contains(fn ($variant) => (int) $variant->qnty > 0);
        $heroImage = $product->hero_image_url;
        $galleryImages = $product->gallery_image_urls;
    @endphp

    <div class="ulia-landing">
        <section class="ulia-landing-hero" aria-labelledby="landing-title">
            <div>
                <p class="ulia-landing-eyebrow">{{ $landing['eyebrow'] }}</p>
                <h1 id="landing-title">{{ $landing['title'] }}</h1>
                <p class="ulia-landing-subtitle">{{ $landing['headline'] }}</p>
                <p class="ulia-landing-copy">{{ $landing['description'] }}</p>
                <ul class="ulia-landing-highlights">
                    @foreach ($landing['trust'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
                <a class="ulia-landing-cta" href="#order-form">প্যাক বেছে অর্ডার করুন</a>
            </div>
            <div>
                <div class="ulia-landing-hero-image">
                    <img id="landing-hero-image" src="{{ $heroImage }}" alt="{{ $landing['image_alt'] }}" fetchpriority="high">
                </div>
                <p class="ulia-landing-image-note">ছবিটি পণ্যের ব্যবহারের ধারণামূলক ছবি</p>
                @if ($galleryImages->isNotEmpty())
                    <div class="ulia-landing-gallery" aria-label="পণ্যের আরও ছবি">
                        <button class="ulia-landing-thumb" type="button" aria-current="true" data-image="{{ $heroImage }}">
                            <img src="{{ $heroImage }}" alt="{{ $landing['title'] }} — প্রধান ছবি">
                        </button>
                        @foreach ($galleryImages as $image)
                            <button class="ulia-landing-thumb" type="button" aria-current="false" data-image="{{ $image }}">
                                <img src="{{ $image }}" alt="{{ $landing['title'] }} — গ্যালারি ছবি {{ $loop->iteration }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="ulia-landing-section" aria-labelledby="uses-title">
            <div class="ulia-landing-section-heading">
                <p class="ulia-landing-eyebrow">আপনার রান্নাঘরের জন্য</p>
                <h2 id="uses-title">{{ $landing['title'] }} কেন বেছে নেবেন</h2>
                <p>দৈনন্দিন ব্যবহার, পছন্দের রেসিপি আর পরিবারের প্রয়োজন—সবকিছু মাথায় রেখে সহজ প্যাক নির্বাচন।</p>
            </div>
            <div class="ulia-landing-highlights-grid">
                @foreach ($landing['highlights'] as $highlight)
                    <article class="ulia-landing-highlight-card">
                        <span class="ulia-landing-highlight-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $highlight['title'] }}</h3>
                        <p>{{ $highlight['copy'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="ulia-landing-section" id="order-form" aria-labelledby="order-title">
            <div class="ulia-landing-order">
                <div class="ulia-landing-order-summary">
                    <p class="ulia-landing-eyebrow">সহজ ও নিরাপদ অর্ডার</p>
                    <h2 id="order-title">{{ $landing['title'] }} অর্ডার করুন</h2>
                    <p>আপনার পছন্দের প্যাক ও ডেলিভারির তথ্য দিন। অ্যাকাউন্ট খোলার প্রয়োজন নেই। জেলা অনুযায়ী ডেলিভারি চার্জ অর্ডারে যোগ হবে।</p>

                    @foreach ($variants as $variant)
                        <label class="ulia-landing-option">
                            <span class="ulia-landing-option-label">
                                <input type="radio" name="variant" value="{{ $variant->slug }}" form="landing-order-form"
                                    @checked(old('variant') === $variant->slug)
                                    @disabled((int) $variant->qnty < 1)>
                                <span>
                                    <strong>{{ $variant->name }}</strong>
                                    @if ((int) $variant->qnty < 1)
                                        <span class="ulia-landing-stock">এই প্যাকটি আপাতত স্টকে নেই</span>
                                    @endif
                                </span>
                            </span>
                            <span class="ulia-landing-price">{{ $currency }} {{ number_format((float) $variant->price) }}</span>
                        </label>
                    @endforeach
                    @error('variant')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    @unless ($hasAvailableVariant)
                        <p class="ulia-landing-note" role="status">দুঃখিত, সব প্যাকের মজুত শেষ। নতুন মজুত এলে অর্ডার নেওয়া হবে।</p>
                    @endunless
                </div>

                <form id="landing-order-form" method="POST" action="{{ route('landing.order', ['product' => $landing['accent']]) }}">
                    @csrf
                    <div class="ulia-landing-field">
                        <label for="first_name">আপনার নাম <span aria-hidden="true">*</span></label>
                        <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" autocomplete="name" required maxlength="100">
                        @error('first_name')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="ulia-landing-field">
                        <label for="phone">মোবাইল নম্বর <span aria-hidden="true">*</span></label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" required maxlength="20">
                        @error('phone')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    @if (setting('sms_config_status') == 1)
                        <div class="ulia-landing-field" id="otp_wrap">
                            <label for="checkout_otp">OTP কোড <span aria-hidden="true">*</span></label>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <input type="text" id="checkout_otp" inputmode="numeric" autocomplete="one-time-code" placeholder="মোবাইলে পাঠানো OTP লিখুন" style="flex:1;min-width:150px">
                                <button type="button" id="checkout_otp_send" class="btn btn-secondary"
                                    data-send-url="{{ route('checkout.otp.send') }}" data-verify-url="{{ route('checkout.otp.verify') }}">OTP পাঠান</button>
                                <button type="button" id="checkout_otp_verify" class="btn btn-primary" disabled>ভেরিফাই করুন</button>
                            </div>
                            <small id="checkout_otp_msg" class="form-text"></small>
                        </div>
                    @endif

                    @include('frontend.partial.checkout.district_field')

                    <div class="ulia-landing-field">
                        <label for="address">সম্পূর্ণ ঠিকানা <span aria-hidden="true">*</span></label>
                        <textarea id="address" name="address" autocomplete="street-address" required maxlength="255">{{ old('address') }}</textarea>
                        @error('address')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <button class="ulia-landing-submit" id="checkout_submit_btn" type="submit"
                        @disabled(! $hasAvailableVariant || setting('sms_config_status') == 1)>
                        @if ($hasAvailableVariant) অর্ডার নিশ্চিত করুন @else মজুত শেষ @endif
                    </button>
                    <p class="ulia-landing-note">অর্ডার পাওয়ার পর আমাদের প্রতিনিধি ফোনে আপনার তথ্য নিশ্চিত করবেন।</p>
                </form>
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('.ulia-landing-thumb').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('landing-hero-image').src = this.dataset.image;
                document.querySelectorAll('.ulia-landing-thumb').forEach(function (thumb) {
                    thumb.setAttribute('aria-current', thumb === button ? 'true' : 'false');
                });
            });
        });
    </script>
@endsection

@push('js')
    @if (setting('sms_config_status') == 1)
        <script src="{{ asset('assets/frontend/js/checkout-otp.js') }}"></script>
    @endif
@endpush
