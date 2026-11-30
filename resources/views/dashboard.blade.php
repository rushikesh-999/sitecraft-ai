@extends('layouts.app')

@section('title', 'DemoSite | Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Welcome to DemoSite</h2>
        <p class="text-secondary mb-0">Build, edit, and publish verified business websites using AI.</p>
    </div>
    <a href="{{ route('businesses.create') }}" class="btn btn-sc">
        <i class="bi bi-plus-lg me-1"></i> Create New Website
    </a>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="sc-card p-4 h-100">
            <div class="text-secondary small fw-semibold text-uppercase">Total Websites</div>
            <div class="display-6 fw-bold my-2">{{ $totalWebsites }}</div>
            <small class="text-secondary">Created websites saved in MySQL</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="sc-card p-4 h-100">
            <div class="text-secondary small fw-semibold text-uppercase">Published</div>
            <div class="display-6 fw-bold text-success my-2">{{ $publishedWebsites }}</div>
            <small class="text-secondary">Live public URLs</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="sc-card p-4 h-100">
            <div class="text-secondary small fw-semibold text-uppercase">Drafts</div>
            <div class="display-6 fw-bold text-warning my-2">{{ $draftWebsites }}</div>
            <small class="text-secondary">Websites in progress</small>
        </div>
    </div>
</div>

@if($pendingBusinesses->isNotEmpty())
<div class="mb-5">
    <h5 class="fw-bold mb-3">Businesses Ready for Generation</h5>
    <div class="row g-3">
        @foreach($pendingBusinesses as $business)
            <div class="col-md-6 col-xl-4">
                <div class="sc-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">{{ $business->name }}</h5>
                            <span class="badge bg-info-subtle text-info">Needs Website</span>
                        </div>
                        <p class="text-secondary small mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $business->city }}
                            @if($business->category)
                                &middot; {{ $business->category }}
                            @endif
                        </p>
                    </div>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <a href="{{ route('businesses.show', $business) }}" class="btn btn-sm btn-sc">Open Project</a>
                        <a href="{{ route('businesses.edit', $business) }}" class="btn btn-sm btn-outline-secondary">Edit Info</a>
                        <form action="{{ route('businesses.destroy', $business) }}" method="POST" class="ms-auto" onsubmit="return confirm('Delete this ongoing business project and all its uploaded files?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete ongoing project">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div>
    <h4 class="fw-bold mb-3">My Websites</h4>

    @if($websites->isEmpty())
        <div class="sc-card p-5 text-center">
            <h5 class="fw-bold">No websites created yet</h5>
            <p class="text-secondary mb-4">Start by adding your business information, links, PDFs, or photos.</p>
            <a href="{{ route('businesses.create') }}" class="btn btn-sc">
                Create Your First Website
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($websites as $website)
                <div class="col-md-6 col-xl-4">
                    <div class="sc-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="fw-bold mb-0">{{ $website->title }}</h5>
                                @if($website->isPublished())
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </div>

                            <p class="text-secondary small mb-2">
                                <i class="bi bi-geo-alt me-1"></i>{{ $website->business?->city }}
                                @if($website->business?->category)
                                    &middot; {{ $website->business->category }}
                                @endif
                            </p>

                            <div class="mb-3">
                                <span class="badge {{ $website->generation_mode === 'ai' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                                    {{ $website->generation_mode === 'ai' ? 'AI Generated' : 'Demo Mode' }}
                                </span>
                                <span class="small text-muted ms-2">/sites/{{ $website->slug }}</span>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                            <a href="{{ route('websites.show', $website) }}" class="btn btn-sm btn-sc">
                                <i class="bi bi-pencil-square me-1"></i> Edit &amp; Preview
                            </a>
                            <a href="{{ route('businesses.show', $website->business_id) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-folder2-open me-1"></i> Sources
                            </a>
                            @if($website->isPublished())
                                <a href="{{ route('sites.public', $website->slug) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Live
                                </a>
                            @endif
                            <form action="{{ route('websites.destroy', $website) }}" method="POST" class="ms-auto" onsubmit="return confirm('Delete this generated website?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete website">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection