@extends('layouts.app')

@section('title', 'SiteCraft Ai | Dashboard')

@section('content')
<!-- Cinematic Hero Banner -->
<section class="ds-hero mb-4 mb-lg-5 ds-reveal">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="ds-pill mb-3">
                <i class="bi bi-stars text-info"></i> AI-Powered Website Studio
            </span>
            <h1 class="display-6 fw-bold mb-2 text-white">Welcome to SiteCraft Ai</h1>
            <p class="mb-4 text-white text-opacity-75" style="max-width: 560px; font-size: 15.5px; line-height: 1.65;">
                Build, customize, and publish modern, verified business websites in minutes — grounded strictly in real business details, PDFs, and photos.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('businesses.create') }}" class="btn btn-sc-white">
                    <i class="bi bi-plus-lg me-1"></i> Create New Website
                </a>
                <a href="{{ route('websites.index') }}" class="btn btn-outline-light rounded-3 px-4 py-2 fw-semibold border-opacity-25">
                    <i class="bi bi-globe2 me-1"></i> Browse Websites
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block">
            <div class="p-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255,255,255,0.06); backdrop-filter: blur(12px);">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle bg-danger bg-opacity-75" style="width:9px;height:9px;"></span>
                    <span class="rounded-circle bg-warning bg-opacity-75" style="width:9px;height:9px;"></span>
                    <span class="rounded-circle bg-success bg-opacity-75" style="width:9px;height:9px;"></span>
                    <span class="ms-2 small text-white-50">sitecraft.ai/live</span>
                </div>
                <div class="p-3 rounded-3 bg-white bg-opacity-10 mb-2">
                    <div class="rounded-pill bg-info bg-opacity-50 mb-2" style="height:8px; width:42%;"></div>
                    <div class="rounded-pill bg-white bg-opacity-75 mb-2" style="height:12px; width:82%;"></div>
                    <div class="rounded-pill bg-white bg-opacity-50" style="height:8px; width:64%;"></div>
                </div>
                <div class="row g-2">
                    <div class="col-6"><div class="p-2 rounded-3 bg-white bg-opacity-10 text-center small text-white-50"><i class="bi bi-shield-check text-success me-1"></i>Verified</div></div>
                    <div class="col-6"><div class="p-2 rounded-3 bg-white bg-opacity-10 text-center small text-white-50"><i class="bi bi-lightning-charge text-warning me-1"></i>Fast Launch</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KPI Stats Row -->
<div class="row g-4 mb-5">
    <div class="col-md-4 ds-reveal" data-delay="60">
        <div class="sc-card sc-card-hover p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase fw-bold small" style="color: #64748b; letter-spacing: 0.06em;">Total Websites</div>
                    <div class="display-5 fw-bold my-2 display-font" style="color: #0f172a;" data-count="{{ $totalWebsites }}">{{ $totalWebsites }}</div>
                    <div class="small text-secondary">Saved projects in your workspace</div>
                </div>
                <span class="stat-icon" style="background: rgba(79,70,229,0.1); color: #4f46e5;">
                    <i class="bi bi-layers"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4 ds-reveal" data-delay="120">
        <div class="sc-card sc-card-hover p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase fw-bold small" style="color: #64748b; letter-spacing: 0.06em;">Published</div>
                    <div class="display-5 fw-bold my-2 display-font" style="color: #059669;" data-count="{{ $publishedWebsites }}">{{ $publishedWebsites }}</div>
                    <div class="small text-secondary">Live &amp; accessible public URLs</div>
                </div>
                <span class="stat-icon" style="background: rgba(16,185,129,0.12); color: #059669;">
                    <i class="bi bi-broadcast"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4 ds-reveal" data-delay="180">
        <div class="sc-card sc-card-hover p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase fw-bold small" style="color: #64748b; letter-spacing: 0.06em;">Drafts</div>
                    <div class="display-5 fw-bold my-2 display-font" style="color: #d97706;" data-count="{{ $draftWebsites }}">{{ $draftWebsites }}</div>
                    <div class="small text-secondary">Websites currently in progress</div>
                </div>
                <span class="stat-icon" style="background: rgba(245,158,11,0.14); color: #d97706;">
                    <i class="bi bi-pencil-square"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Pending Businesses -->
@if($pendingBusinesses->isNotEmpty())
<div class="mb-5 ds-reveal" data-delay="80">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0">Businesses Ready for Generation</h5>
            <p class="text-secondary small mb-0">Projects with details submitted, ready to generate a website.</p>
        </div>
        <span class="badge rounded-pill badge-soft-indigo px-3 py-2">{{ $pendingBusinesses->count() }} pending</span>
    </div>
    <div class="row g-3">
        @foreach($pendingBusinesses as $business)
            <div class="col-md-6 col-xl-4">
                <div class="sc-card sc-card-hover p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h5 class="fw-bold mb-0">{{ $business->name }}</h5>
                            <span class="badge rounded-pill badge-soft-indigo px-2 py-1">Needs Website</span>
                        </div>
                        <p class="text-secondary small mb-2">
                            <i class="bi bi-geo-alt me-1 text-primary"></i>{{ $business->city }}
                            @if($business->category)
                                &middot; {{ $business->category }}
                            @endif
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-top d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('businesses.show', $business) }}" class="btn btn-sm btn-sc">Open Project</a>
                        <a href="{{ route('businesses.edit', $business) }}" class="btn btn-sm btn-outline-secondary">Edit Info</a>
                        <form action="{{ route('businesses.destroy', $business) }}" method="POST" class="ms-auto" onsubmit="return confirm('Delete this ongoing business project and all its uploaded files?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete ongoing project">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Websites Section -->
<div class="ds-reveal" data-delay="120">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-0">My Websites</h4>
            <p class="text-secondary small mb-0">Preview, edit sections, or publish your generated sites.</p>
        </div>
        @if($websites->isNotEmpty())
            <a href="{{ route('websites.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        @endif
    </div>

    @if($websites->isEmpty())
        <div class="sc-card p-5 text-center">
            <div class="stat-icon mx-auto mb-3" style="width:64px;height:64px;border-radius:20px;background:rgba(79,70,229,0.08);color:#4f46e5;font-size:28px;">
                <i class="bi bi-window-plus"></i>
            </div>
            <h5 class="fw-bold mb-1">No websites created yet</h5>
            <p class="text-secondary mb-4 mx-auto" style="max-width:420px;">Start by adding your business information, links, PDFs, or photos and let DemoSite build a modern website for you.</p>
            <a href="{{ route('businesses.create') }}" class="btn btn-sc px-4">
                <i class="bi bi-stars me-1"></i> Create Your First Website
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($websites as $website)
                @php
                    $theme = $website->theme_config ?? [];
                    $cardPrimary = $theme['primary_color'] ?? '#1e1b4b';
                    $cardAccent = $theme['accent_color'] ?? '#4f46e5';
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="sc-card sc-card-hover overflow-hidden h-100 d-flex flex-column">
                        <div class="p-3 position-relative" style="height: 88px; background: linear-gradient(135deg, {{ $cardPrimary }} 0%, {{ $cardAccent }} 100%);">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="badge rounded-pill bg-white bg-opacity-25 text-white border border-white border-opacity-25 px-2 py-1" style="font-size:11px;">
                                    {{ $website->business?->city ?? 'Business' }}
                                </span>
                                @if($website->isPublished())
                                    <span class="badge rounded-pill bg-success text-white px-2 py-1" style="font-size:11px;">
                                        <span class="status-dot live" style="width:6px;height:6px;margin-right:4px;"></span>Published
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-dark bg-opacity-50 text-white px-2 py-1" style="font-size:11px;">Draft</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $website->title }}</h5>
                                @if($website->tagline)
                                    <p class="text-secondary small mb-3">{{ \Illuminate\Support\Str::limit($website->tagline, 85) }}</p>
                                @else
                                    <p class="text-secondary small mb-3">Public URL: <code>/sites/{{ $website->slug }}</code></p>
                                @endif
                            </div>
                            <div class="pt-3 border-top d-flex flex-wrap gap-2 align-items-center">
                                <a href="{{ route('websites.show', $website) }}" class="btn btn-sm btn-sc">
                                    <i class="bi bi-sliders me-1"></i> Edit &amp; Preview
                                </a>
                                @if($website->isPublished())
                                    <a href="{{ route('sites.public', $website->slug) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                @endif
                                <form action="{{ route('websites.destroy', $website) }}" method="POST" class="ms-auto" onsubmit="return confirm('Delete this website?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete website">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
