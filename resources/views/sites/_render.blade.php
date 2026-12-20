@php
    $theme = $website->theme_config ?? [];
    $primary = $theme['primary_color'] ?? '#0f172a';
    $accent = $theme['accent_color'] ?? '#4f46e5';
    $sections = $website->sections->where('is_visible', true)->sortBy('sort_order');
    $hero = $sections->firstWhere('section_key', 'hero');
    $gallerySection = $sections->firstWhere('section_key', 'gallery');
    $heroImages = $gallerySection?->content['images'] ?? [];
    $heroShowcase = !empty($heroImages[0]['url']) ? $heroImages[0]['url'] : null;
    $logoUrl = $hero?->content['logo_url'] ?? null;
    $serviceIcons = ['bi-lightning-charge', 'bi-gem', 'bi-award', 'bi-stars', 'bi-shield-check', 'bi-compass'];
    $hasContact = $sections->contains(fn ($s) => $s->section_key === 'contact');
@endphp

<style>
    .generated-site {
        --gs-ink: #0f172a;
        --gs-muted: #475569;
        --gs-soft: color-mix(in srgb, var(--site-accent) 9%, #ffffff);
        --gs-soft-border: color-mix(in srgb, var(--site-accent) 22%, #e2e8f0);
        --gs-primary-deep: color-mix(in srgb, var(--site-primary) 86%, #000000);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: var(--gs-ink);
        background: #ffffff;
        position: relative;
        overflow-x: clip;
    }
    .generated-site h1, .generated-site h2, .generated-site h3, .generated-site h4, .generated-site h5, .generated-site .gs-brand-name {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        letter-spacing: -0.028em;
    }
    .generated-site .gs-progress {
        position: sticky; top: 0; left: 0; width: 0%; height: 3px;
        background: linear-gradient(90deg, var(--site-accent), color-mix(in srgb, var(--site-accent) 55%, #38bdf8));
        z-index: 60; transition: width 0.08s linear;
    }
    .generated-site .gs-header {
        position: sticky; top: 0; z-index: 50;
        background: rgba(255,255,255,0.88); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid rgba(15,23,42,0.07); padding: 14px 20px;
        transition: box-shadow 0.25s ease, padding 0.25s ease, background 0.25s ease;
    }
    .generated-site .gs-header.is-scrolled {
        background: rgba(255,255,255,0.97); box-shadow: 0 12px 32px -18px rgba(15,23,42,0.22); padding: 10px 20px;
    }
    .generated-site .gs-brand-name { font-size: 19px; font-weight: 800; color: var(--site-primary); }
    .generated-site .gs-brand-logo { height: 38px; width: 38px; object-fit: cover; border-radius: 10px; box-shadow: 0 6px 16px -6px rgba(15,23,42,0.25); }
    .generated-site .gs-nav-link {
        color: #475569; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 6px 10px; border-radius: 8px;
        transition: color 0.2s ease, background 0.2s ease;
    }
    .generated-site .gs-nav-link:hover { color: var(--site-accent); background: var(--gs-soft); }
    .generated-site .gs-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, var(--site-accent), color-mix(in srgb, var(--site-accent) 78%, #1e1b4b));
        color: #fff; border: none; border-radius: 999px; padding: 13px 28px; font-size: 14.5px; font-weight: 700; text-decoration: none;
        box-shadow: 0 14px 28px -12px color-mix(in srgb, var(--site-accent) 70%, transparent);
        transition: transform 0.22s cubic-bezier(0.22,1,0.36,1), box-shadow 0.22s ease, filter 0.22s ease;
    }
    .generated-site .gs-btn-primary:hover { color: #fff; transform: translateY(-2px); filter: brightness(1.05); }
    .generated-site .gs-btn-ghost {
        display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.1); color: #fff;
        border: 1px solid rgba(255,255,255,0.28); border-radius: 999px; padding: 12px 24px; font-size: 14.5px; font-weight: 600;
        text-decoration: none; backdrop-filter: blur(6px); transition: transform 0.2s ease, background 0.2s ease;
    }
    .generated-site .gs-btn-ghost:hover { color: #fff; background: rgba(255,255,255,0.18); transform: translateY(-2px); }
    .generated-site .gs-btn-nav {
        display: inline-flex; align-items: center; gap: 6px; background: var(--site-primary); color: #fff;
        font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 999px; text-decoration: none;
        transition: transform 0.2s ease, background 0.2s ease;
    }
    .generated-site .gs-btn-nav:hover { color: #fff; background: var(--site-accent); transform: translateY(-1px); }
    .generated-site .gs-hero {
        position: relative; overflow: hidden; color: #fff; padding: 84px 24px 92px;
        background:
            radial-gradient(circle at 82% 18%, color-mix(in srgb, var(--site-accent) 52%, transparent), transparent 40%),
            radial-gradient(circle at 12% 88%, color-mix(in srgb, var(--site-accent) 32%, transparent), transparent 44%),
            linear-gradient(135deg, var(--gs-primary-deep) 0%, var(--site-primary) 58%, color-mix(in srgb, var(--site-primary) 75%, var(--site-accent)) 100%);
    }
    .generated-site .gs-hero::before {
        content: ''; position: absolute; inset: 0;
        background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px);
        background-size: 40px 40px; mask-image: linear-gradient(to bottom, rgba(0,0,0,0.75), transparent 90%); pointer-events: none;
    }
    .generated-site .gs-hero > .container { position: relative; z-index: 2; }
    .generated-site .gs-hero-badge {
        display: inline-flex; align-items: center; gap: 8px; padding: 7px 15px; border-radius: 999px;
        font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #f8fafc;
        background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px); margin-bottom: 22px;
    }
    .generated-site .gs-hero-title { font-size: clamp(2.25rem, 4.6vw, 3.85rem); font-weight: 800; line-height: 1.08; letter-spacing: -0.035em; margin-bottom: 20px; color: #fff; }
    .generated-site .gs-hero-sub { font-size: clamp(1rem, 1.5vw, 1.18rem); line-height: 1.7; color: rgba(241,245,249,0.86); max-width: 600px; margin-bottom: 32px; }
    .generated-site .gs-hero-frame {
        border-radius: 24px; overflow: hidden; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.08);
        padding: 10px; box-shadow: 0 32px 70px -24px rgba(0,0,0,0.55); backdrop-filter: blur(10px); animation: gsFloat 6s ease-in-out infinite;
    }
    .generated-site .gs-hero-frame img { width: 100%; height: 360px; object-fit: cover; border-radius: 16px; display: block; }
    @keyframes gsFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    .generated-site .gs-section { padding: 84px 24px; position: relative; }
    .generated-site .gs-section-tint {
        background: linear-gradient(180deg, #f8fafc 0%, color-mix(in srgb, var(--site-accent) 4%, #f8fafc) 100%);
        border-top: 1px solid rgba(15,23,42,0.05); border-bottom: 1px solid rgba(15,23,42,0.05);
    }
    .generated-site .gs-eyebrow {
        display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.08em; color: var(--site-accent); margin-bottom: 10px;
    }
    .generated-site .gs-eyebrow::before { content: ''; width: 22px; height: 2px; border-radius: 99px; background: var(--site-accent); }
    .generated-site .gs-heading { font-size: clamp(1.75rem, 3vw, 2.45rem); font-weight: 800; color: var(--site-primary); line-height: 1.15; }
    .generated-site .gs-highlight-card { background: var(--gs-soft); border: 1px solid var(--gs-soft-border); border-radius: 20px; padding: 28px; }
    .generated-site .gs-check-dot {
        width: 24px; height: 24px; border-radius: 50%; background: var(--site-accent); color: #fff;
        display: inline-flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; margin-top: 2px;
    }
    .generated-site .gs-service-card {
        background: #fff; border: 1px solid rgba(15,23,42,0.08); border-radius: 20px; padding: 28px; height: 100%;
        position: relative; overflow: hidden; transition: transform 0.28s cubic-bezier(0.22,1,0.36,1), box-shadow 0.28s ease, border-color 0.28s ease;
    }
    .generated-site .gs-service-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, var(--site-accent), var(--site-primary)); opacity: 0; transition: opacity 0.28s ease;
    }
    .generated-site .gs-service-card:hover { transform: translateY(-6px); box-shadow: 0 22px 44px -18px rgba(15,23,42,0.16); border-color: var(--gs-soft-border); }
    .generated-site .gs-service-card:hover::before { opacity: 1; }
    .generated-site .gs-service-icon {
        width: 48px; height: 48px; border-radius: 14px; background: var(--gs-soft); color: var(--site-accent);
        display: inline-flex; align-items: center; justify-content: center; font-size: 21px; margin-bottom: 18px;
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
    }
    .generated-site .gs-service-card:hover .gs-service-icon { background: var(--site-accent); color: #fff; transform: scale(1.06); }
    .generated-site .gs-price-card {
        background: #fff; border: 1px solid rgba(15,23,42,0.08); border-radius: 16px; padding: 20px 22px; height: 100%;
        display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .generated-site .gs-price-card:hover { transform: translateY(-3px); box-shadow: 0 16px 32px -18px rgba(15,23,42,0.18); border-color: var(--gs-soft-border); }
    .generated-site .gs-price-pill {
        background: var(--gs-soft); color: var(--site-accent); font-weight: 800; font-size: 14px; padding: 6px 14px;
        border-radius: 999px; white-space: nowrap; border: 1px solid var(--gs-soft-border);
    }
    .generated-site .gs-gallery-tile {
        position: relative; border-radius: 18px; overflow: hidden; cursor: zoom-in; background: #0f172a;
        box-shadow: 0 12px 28px -16px rgba(15,23,42,0.25);
    }
    .generated-site .gs-gallery-tile img { width: 100%; height: 250px; object-fit: cover; display: block; transition: transform 0.5s cubic-bezier(0.22,1,0.36,1), opacity 0.3s ease; }
    .generated-site .gs-gallery-tile:hover img { transform: scale(1.07); opacity: 0.92; }
    .generated-site .gs-gallery-caption {
        position: absolute; inset: auto 0 0 0; padding: 28px 16px 14px;
        background: linear-gradient(to top, rgba(15,23,42,0.78), transparent); color: #fff; font-size: 13px; font-weight: 500;
        opacity: 0; transform: translateY(6px); transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .generated-site .gs-gallery-tile:hover .gs-gallery-caption { opacity: 1; transform: translateY(0); }
    .generated-site .gs-contact-panel {
        border-radius: 28px; padding: 52px 48px; color: #fff; position: relative; overflow: hidden;
        background: radial-gradient(circle at 90% 10%, color-mix(in srgb, var(--site-accent) 48%, transparent), transparent 44%),
                    linear-gradient(135deg, var(--gs-primary-deep) 0%, var(--site-primary) 100%);
        box-shadow: 0 32px 64px -26px rgba(15,23,42,0.45);
    }
    .generated-site .gs-contact-tile {
        display: flex; align-items: center; gap: 14px; padding: 14px 18px; border-radius: 14px;
        background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); color: #f8fafc; text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
    }
    .generated-site .gs-contact-tile:hover { background: rgba(255,255,255,0.15); color: #fff; transform: translateX(4px); }
    .generated-site .gs-contact-icon {
        width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.14);
        display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;
    }
    .generated-site .gs-reveal { opacity: 0; transform: translateY(26px); transition: opacity 0.7s cubic-bezier(0.22,1,0.36,1), transform 0.7s cubic-bezier(0.22,1,0.36,1); }
    .generated-site .gs-reveal.is-visible { opacity: 1; transform: translateY(0); }
    .generated-site .gs-lightbox {
        display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.9); backdrop-filter: blur(8px);
        z-index: 3000; align-items: center; justify-content: center; padding: 24px;
    }
    .generated-site .gs-lightbox.open { display: flex; }
    .generated-site .gs-lightbox img { max-width: 92vw; max-height: 84vh; border-radius: 16px; box-shadow: 0 30px 70px rgba(0,0,0,0.55); }
    @media (max-width: 767.98px) {
        .generated-site .gs-hero { padding: 56px 18px 64px; }
        .generated-site .gs-section { padding: 56px 18px; }
        .generated-site .gs-contact-panel { padding: 32px 24px; }
        .generated-site .gs-hero-frame img { height: 240px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .generated-site .gs-reveal { opacity: 1; transform: none; transition: none; }
        .generated-site .gs-hero-frame { animation: none; }
    }
</style>

<div class="generated-site" style="--site-primary: {{ $primary }}; --site-accent: {{ $accent }};" data-gs-root>
    <div class="gs-progress" data-gs-progress></div>

    <header class="gs-header" data-gs-header>
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="#sec-hero" class="d-flex align-items-center gap-2 text-decoration-none">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $website->title }} logo" class="gs-brand-logo">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white fw-bold" style="width:36px;height:36px;background:linear-gradient(135deg, var(--site-primary), var(--site-accent));font-size:15px;">
                        {{ strtoupper(substr($website->title, 0, 1)) }}
                    </span>
                @endif
                <span class="gs-brand-name">{{ $website->title }}</span>
            </a>
            <nav class="d-flex flex-wrap align-items-center gap-1 gap-md-2">
                @foreach($sections as $navSec)
                    @if($navSec->section_key !== 'hero' && $navSec->section_key !== 'contact')
                        <a href="#sec-{{ $navSec->section_key }}" class="gs-nav-link d-none d-md-inline-block">{{ $navSec->title }}</a>
                    @endif
                @endforeach
                @if($hasContact)
                    <a href="#sec-contact" class="gs-btn-nav ms-2">Get in Touch <i class="bi bi-arrow-right"></i></a>
                @endif
            </nav>
        </div>
    </header>

    @foreach($sections as $sec)
        @php $c = $sec->content ?? []; @endphp

        @if($sec->section_key === 'hero')
            <section id="sec-hero" class="gs-hero">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="{{ $heroShowcase ? 'col-lg-7' : 'col-lg-9' }}">
                            @if(!empty($c['badge']))
                                <div class="gs-hero-badge">
                                    <span style="width:7px;height:7px;border-radius:50%;background:#38bdf8;"></span>
                                    {{ $c['badge'] }}
                                </div>
                            @endif
                            <h1 class="gs-hero-title">{{ $c['heading'] ?? $website->title }}</h1>
                            @if(!empty($c['subheading']))
                                <p class="gs-hero-sub">{{ $c['subheading'] }}</p>
                            @endif
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <a href="#sec-contact" class="gs-btn-primary">
                                    {{ $c['cta_text'] ?? 'Contact Us' }} <i class="bi bi-arrow-right"></i>
                                </a>
                                @if($sections->firstWhere('section_key', 'services'))
                                    <a href="#sec-services" class="gs-btn-ghost">Explore Services</a>
                                @elseif($sections->firstWhere('section_key', 'about'))
                                    <a href="#sec-about" class="gs-btn-ghost">Learn More</a>
                                @endif
                            </div>
                        </div>
                        @if($heroShowcase)
                            <div class="col-lg-5">
                                <div class="gs-hero-frame">
                                    <img src="{{ $heroShowcase }}" alt="{{ $website->title }}">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'about')
            <section id="sec-about" class="gs-section">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="{{ !empty($c['highlights']) ? 'col-lg-7' : 'col-lg-9' }} gs-reveal">
                            <div class="gs-eyebrow">About Us</div>
                            <h2 class="gs-heading mb-4">{{ $c['heading'] ?? $sec->title }}</h2>
                            <p class="mb-0" style="color: var(--gs-muted); white-space: pre-line; line-height: 1.85; font-size: 16px;">{{ $c['body'] ?? '' }}</p>
                        </div>
                        @if(!empty($c['highlights']))
                            <div class="col-lg-5 gs-reveal" data-delay="120">
                                <div class="gs-highlight-card">
                                    <div class="text-uppercase fw-bold small mb-3" style="color: var(--site-accent); letter-spacing: 0.08em;">Key Highlights</div>
                                    <ul class="list-unstyled mb-0 vstack gap-3">
                                        @foreach($c['highlights'] as $hl)
                                            <li class="d-flex align-items-start gap-3">
                                                <span class="gs-check-dot"><i class="bi bi-check2"></i></span>
                                                <span class="fw-medium" style="color: #1e293b; line-height: 1.5;">{{ $hl }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'services')
            <section id="sec-services" class="gs-section gs-section-tint">
                <div class="container">
                    <div class="text-center mx-auto mb-5 gs-reveal" style="max-width: 680px;">
                        <div class="gs-eyebrow justify-content-center">What We Offer</div>
                        <h2 class="gs-heading mb-3">{{ $c['heading'] ?? $sec->title }}</h2>
                        @if(!empty($c['intro']))
                            <p class="mb-0" style="color: var(--gs-muted); font-size: 16px; line-height: 1.7;">{{ $c['intro'] }}</p>
                        @endif
                    </div>
                    <div class="row g-4">
                        @foreach(($c['items'] ?? []) as $idx => $item)
                            @php $icon = $serviceIcons[$idx % count($serviceIcons)]; @endphp
                            <div class="col-md-6 col-lg-4 gs-reveal" data-delay="{{ ($idx % 3) * 80 }}">
                                <div class="gs-service-card">
                                    <div class="gs-service-icon"><i class="bi {{ $icon }}"></i></div>
                                    <h5 class="fw-bold mb-2" style="color: var(--site-primary); font-size: 18px;">{{ $item['name'] ?? '' }}</h5>
                                    @if(!empty($item['description']))
                                        <p class="mb-0 small" style="color: var(--gs-muted); line-height: 1.7; font-size: 14.5px;">{{ $item['description'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'pricing' && !empty($c['items']))
            <section id="sec-pricing" class="gs-section">
                <div class="container">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 gs-reveal">
                        <div>
                            <div class="gs-eyebrow">Pricing &amp; Menu</div>
                            <h2 class="gs-heading mb-0">{{ $c['heading'] ?? $sec->title }}</h2>
                        </div>
                        @if(!empty($c['intro']))
                            <p class="mb-0" style="color: var(--gs-muted); max-width: 460px;">{{ $c['intro'] }}</p>
                        @endif
                    </div>
                    <div class="row g-3">
                        @foreach($c['items'] as $idx => $item)
                            <div class="col-md-6 gs-reveal" data-delay="{{ ($idx % 2) * 70 }}">
                                <div class="gs-price-card">
                                    <div>
                                        <div class="fw-bold mb-1" style="color: var(--site-primary); font-size: 16px;">{{ $item['name'] ?? '' }}</div>
                                        @if(!empty($item['note']))
                                            <div class="small" style="color: var(--gs-muted);">{{ $item['note'] }}</div>
                                        @endif
                                    </div>
                                    @if(!empty($item['price']))
                                        <span class="gs-price-pill">{{ $item['price'] }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'gallery' && !empty($c['images']))
            <section id="sec-gallery" class="gs-section gs-section-tint">
                <div class="container">
                    <div class="text-center mx-auto mb-5 gs-reveal" style="max-width: 640px;">
                        <div class="gs-eyebrow justify-content-center">Gallery</div>
                        <h2 class="gs-heading mb-0">{{ $c['heading'] ?? $sec->title }}</h2>
                    </div>
                    <div class="row g-4">
                        @foreach($c['images'] as $idx => $img)
                            <div class="col-6 col-md-4 gs-reveal" data-delay="{{ ($idx % 3) * 80 }}">
                                <div class="gs-gallery-tile" data-gs-lightbox-src="{{ $img['url'] ?? '' }}" data-gs-lightbox-alt="{{ $img['caption'] ?? $website->title }}">
                                    <img src="{{ $img['url'] ?? '' }}" alt="{{ $img['caption'] ?? $website->title }}" loading="lazy">
                                    @if(!empty($img['caption']))
                                        <div class="gs-gallery-caption">{{ $img['caption'] }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'contact')
            <section id="sec-contact" class="gs-section">
                <div class="container">
                    <div class="gs-contact-panel gs-reveal">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-6">
                                <div class="d-inline-flex align-items-center gap-2 small text-uppercase fw-bold mb-3" style="letter-spacing:0.08em; color:rgba(255,255,255,0.75);">
                                    <span style="width:20px;height:2px;background:rgba(255,255,255,0.6);border-radius:99px;"></span>
                                    Get In Touch
                                </div>
                                <h2 class="display-6 fw-bold mb-3 text-white">{{ $c['heading'] ?? $sec->title }}</h2>
                                @if(!empty($c['note']))
                                    <p class="mb-4" style="color: rgba(241,245,249,0.8); font-size: 15.5px; line-height: 1.7;">{{ $c['note'] }}</p>
                                @endif
                                @php $social = array_filter((array) ($c['social_links'] ?? [])); @endphp
                                @if(!empty($social))
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        @foreach($social as $label => $url)
                                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-pill px-3 text-capitalize border-opacity-50">
                                                {{ str_replace('_', ' ', $label) }} <i class="bi bi-arrow-up-right ms-1"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-lg-6">
                                <div class="vstack gap-3">
                                    @if(!empty($c['phone']))
                                        <a href="tel:{{ $c['phone'] }}" class="gs-contact-tile">
                                            <span class="gs-contact-icon"><i class="bi bi-telephone"></i></span>
                                            <div><div class="small text-white-50">Phone</div><div class="fw-semibold">{{ $c['phone'] }}</div></div>
                                        </a>
                                    @endif
                                    @if(!empty($c['email']))
                                        <a href="mailto:{{ $c['email'] }}" class="gs-contact-tile">
                                            <span class="gs-contact-icon"><i class="bi bi-envelope"></i></span>
                                            <div><div class="small text-white-50">Email</div><div class="fw-semibold">{{ $c['email'] }}</div></div>
                                        </a>
                                    @endif
                                    @if(!empty($c['address']))
                                        <div class="gs-contact-tile">
                                            <span class="gs-contact-icon"><i class="bi bi-geo-alt"></i></span>
                                            <div><div class="small text-white-50">Address</div><div class="fw-semibold">{{ $c['address'] }}</div></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'location')
            <section id="sec-location" class="py-5 px-4 gs-section-tint">
                <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 gs-reveal">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-4 flex-shrink-0" style="width:48px;height:48px;background:var(--gs-soft);color:var(--site-accent);font-size:20px;">
                            <i class="bi bi-pin-map-fill"></i>
                        </span>
                        <div>
                            <h4 class="h5 fw-bold mb-1" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h4>
                            <p class="mb-0 small" style="color: var(--gs-muted);">{{ $c['address'] ?? ($c['note'] ?? '') }}</p>
                        </div>
                    </div>
                    @if(!empty($c['google_business_url']))
                        <a href="{{ $c['google_business_url'] }}" target="_blank" rel="noopener noreferrer" class="gs-btn-primary" style="padding: 10px 22px; font-size: 13.5px;">
                            <i class="bi bi-map"></i> Open in Google Maps
                        </a>
                    @endif
                </div>
            </section>
        @endif
    @endforeach

    <footer class="py-4 px-4 border-top bg-white">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="color: #64748b;">
            <div><strong style="color: var(--site-primary);">{{ $website->title }}</strong> &middot; &copy; {{ date('Y') }} All rights reserved.</div>
            <div>Crafted with <span style="color: var(--site-accent); font-weight: 600;">SiteCraft Ai</span></div>
        </div>
    </footer>

    <div class="gs-lightbox" data-gs-lightbox>
        <button type="button" class="btn btn-light rounded-circle position-fixed top-0 end-0 m-4 shadow" style="width:44px;height:44px;" aria-label="Close preview" data-gs-lightbox-close>
            <i class="bi bi-x-lg"></i>
        </button>
        <img src="" alt="" data-gs-lightbox-img>
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-gs-root]').forEach(function (root) {
            if (root.dataset.gsInit) return;
            root.dataset.gsInit = '1';
            const header = root.querySelector('[data-gs-header]');
            const bar = root.querySelector('[data-gs-progress]');
            const onScroll = function () {
                const y = window.scrollY;
                if (header) header.classList.toggle('is-scrolled', y > 24);
                if (bar) {
                    const max = document.documentElement.scrollHeight - window.innerHeight;
                    bar.style.width = (max > 0 ? Math.min(100, Math.max(0, (y / max) * 100)) : 0) + '%';
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            const reveals = root.querySelectorAll('.gs-reveal');
            if ('IntersectionObserver' in window && reveals.length) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.style.transitionDelay = (entry.target.getAttribute('data-delay') || '0') + 'ms';
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
                reveals.forEach(function (el) { io.observe(el); });
            } else {
                reveals.forEach(function (el) { el.classList.add('is-visible'); });
            }
            const box = root.querySelector('[data-gs-lightbox]');
            const boxImg = root.querySelector('[data-gs-lightbox-img]');
            const boxClose = root.querySelector('[data-gs-lightbox-close]');
            if (box && boxImg) {
                root.querySelectorAll('[data-gs-lightbox-src]').forEach(function (tile) {
                    tile.addEventListener('click', function () {
                        const src = tile.getAttribute('data-gs-lightbox-src');
                        if (!src) return;
                        boxImg.src = src;
                        boxImg.alt = tile.getAttribute('data-gs-lightbox-alt') || '';
                        box.classList.add('open');
                    });
                });
                const close = function () { box.classList.remove('open'); };
                if (boxClose) boxClose.addEventListener('click', close);
                box.addEventListener('click', function (e) { if (e.target === box) close(); });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
            }
        });
    })();
</script>
