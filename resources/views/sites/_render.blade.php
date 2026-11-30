@php
    $theme = $website->theme_config ?? [];
    $primary = $theme['primary_color'] ?? '#1f2937';
    $accent = $theme['accent_color'] ?? '#2563eb';
    $sections = $website->sections->where('is_visible', true)->sortBy('sort_order');
    $hero = $sections->firstWhere('section_key', 'hero');
    $logoUrl = $hero?->content['logo_url'] ?? null;
@endphp

<div class="generated-site bg-white" style="--site-primary: {{ $primary }}; --site-accent: {{ $accent }};">
    <header class="border-bottom py-3 px-4 bg-white">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $website->title }} logo" style="height: 36px; width: 36px; object-fit: cover; border-radius: 6px;">
                @endif
                <span class="fw-bold fs-5" style="color: var(--site-primary);">{{ $website->title }}</span>
            </div>
            <nav class="d-flex flex-wrap gap-3 small fw-medium">
                @foreach($sections as $navSec)
                    @if($navSec->section_key !== 'hero')
                        <a href="#sec-{{ $navSec->section_key }}" class="text-decoration-none text-secondary">{{ $navSec->title }}</a>
                    @endif
                @endforeach
            </nav>
        </div>
    </header>

    @foreach($sections as $sec)
        @php $c = $sec->content ?? []; @endphp

        @if($sec->section_key === 'hero')
            <section id="sec-hero" class="py-5 px-4 border-bottom" style="background-color: #f8fafc;">
                <div class="container py-3">
                    @if(!empty($c['badge']))
                        <p class="small fw-semibold text-uppercase mb-2" style="color: var(--site-accent); letter-spacing: 0.04em;">{{ $c['badge'] }}</p>
                    @endif
                    <h1 class="display-5 fw-bold mb-3" style="color: var(--site-primary);">{{ $c['heading'] ?? $website->title }}</h1>
                    @if(!empty($c['subheading']))
                        <p class="lead text-secondary mb-4" style="max-width: 660px;">{{ $c['subheading'] }}</p>
                    @endif
                    <a href="#sec-contact" class="btn text-white fw-medium px-4 py-2" style="background-color: var(--site-accent); border-radius: 6px;">
                        {{ $c['cta_text'] ?? 'Contact Us' }}
                    </a>
                </div>
            </section>

        @elseif($sec->section_key === 'about')
            <section id="sec-about" class="py-5 px-4">
                <div class="container">
                    <div class="row align-items-start g-4">
                        <div class="col-lg-8">
                            <h2 class="h3 fw-bold mb-3" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h2>
                            <p class="text-secondary mb-0" style="white-space: pre-line; line-height: 1.7;">{{ $c['body'] ?? '' }}</p>
                        </div>
                        @if(!empty($c['highlights']))
                            <div class="col-lg-4">
                                <div class="p-4 rounded-2 bg-light border">
                                    <h6 class="fw-bold text-uppercase small text-secondary mb-3">Details</h6>
                                    <ul class="list-unstyled mb-0 vstack gap-2">
                                        @foreach($c['highlights'] as $hl)
                                            <li class="small text-dark"><i class="bi bi-check2 me-2" style="color: var(--site-accent);"></i>{{ $hl }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'services')
            <section id="sec-services" class="py-5 px-4 bg-light border-top border-bottom">
                <div class="container">
                    <h2 class="h3 fw-bold mb-2" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h2>
                    @if(!empty($c['intro']))
                        <p class="text-secondary mb-4">{{ $c['intro'] }}</p>
                    @endif
                    <div class="row g-3">
                        @foreach(($c['items'] ?? []) as $item)
                            <div class="col-md-6 col-lg-4">
                                <div class="bg-white p-4 rounded-2 border h-100">
                                    <h5 class="h6 fw-bold mb-2">{{ $item['name'] ?? '' }}</h5>
                                    @if(!empty($item['description']))
                                        <p class="text-secondary small mb-0">{{ $item['description'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'pricing' && !empty($c['items']))
            <section id="sec-pricing" class="py-5 px-4">
                <div class="container">
                    <h2 class="h3 fw-bold mb-2" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h2>
                    @if(!empty($c['intro']))
                        <p class="text-secondary mb-4">{{ $c['intro'] }}</p>
                    @endif
                    <div class="table-responsive border rounded-2">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item / Service</th>
                                    <th>Price</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($c['items'] as $item)
                                    <tr>
                                        <td class="fw-medium">{{ $item['name'] ?? '' }}</td>
                                        <td class="fw-bold" style="color: var(--site-accent);">{{ $item['price'] ?? '' }}</td>
                                        <td class="small text-secondary">{{ $item['note'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'gallery' && !empty($c['images']))
            <section id="sec-gallery" class="py-5 px-4 bg-light border-top">
                <div class="container">
                    <h2 class="h3 fw-bold mb-4" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h2>
                    <div class="row g-3">
                        @foreach($c['images'] as $img)
                            <div class="col-6 col-md-4">
                                <div class="rounded-2 overflow-hidden border bg-white h-100">
                                    <img src="{{ $img['url'] ?? '' }}" alt="{{ $img['caption'] ?? $website->title }}" class="w-100" style="height: 210px; object-fit: cover;">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'contact')
            <section id="sec-contact" class="py-5 px-4 border-top">
                <div class="container">
                    <div class="p-4 p-md-5 rounded-2 text-white" style="background: var(--site-primary);">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-7">
                                <h2 class="h3 fw-bold mb-2">{{ $c['heading'] ?? $sec->title }}</h2>
                                @if(!empty($c['note']))
                                    <p class="text-white-50 mb-4">{{ $c['note'] }}</p>
                                @endif
                                <div class="vstack gap-2 small">
                                    @if(!empty($c['phone']))
                                        <div><i class="bi bi-telephone me-2"></i><a href="tel:{{ $c['phone'] }}" class="text-white text-decoration-none">{{ $c['phone'] }}</a></div>
                                    @endif
                                    @if(!empty($c['email']))
                                        <div><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $c['email'] }}" class="text-white text-decoration-none">{{ $c['email'] }}</a></div>
                                    @endif
                                    @if(!empty($c['address']))
                                        <div><i class="bi bi-geo-alt me-2"></i>{{ $c['address'] }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-5">
                                @php $social = array_filter((array) ($c['social_links'] ?? [])); @endphp
                                @if(!empty($social))
                                    <div class="small text-white-50 mb-2">Links</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($social as $label => $url)
                                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light text-capitalize">{{ str_replace('_', ' ', $label) }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        @elseif($sec->section_key === 'location')
            <section id="sec-location" class="py-4 px-4 bg-light border-top">
                <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h4 class="h5 fw-bold mb-1" style="color: var(--site-primary);">{{ $c['heading'] ?? $sec->title }}</h4>
                        <p class="text-secondary mb-0 small">{{ $c['address'] ?? ($c['note'] ?? '') }}</p>
                    </div>
                    @if(!empty($c['google_business_url']))
                        <a href="{{ $c['google_business_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-map me-1"></i> Open in Google Maps
                        </a>
                    @endif
                </div>
            </section>
        @endif
    @endforeach

    <footer class="py-3 px-4 border-top text-center small text-secondary bg-white">
        &copy; {{ date('Y') }} {{ $website->title }} &middot; Built with DemoSite
    </footer>
</div>