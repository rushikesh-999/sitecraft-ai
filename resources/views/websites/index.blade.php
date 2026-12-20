@extends('layouts.app')

@section('title', 'My Websites | DemoSite')

@section('content')
<section class="ds-hero mb-4 ds-reveal" style="padding: 28px 34px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <span class="ds-pill mb-2"><i class="bi bi-globe2 text-info"></i> Website Portfolio</span>
            <h2 class="fw-bold mb-1 text-white">My Websites</h2>
            <p class="mb-0 text-white text-opacity-75 small">Manage generated websites, live URLs, and ongoing business projects.</p>
        </div>
        <a href="{{ route('businesses.create') }}" class="btn btn-sc-white">
            <i class="bi bi-plus-lg me-1"></i> Create New Website
        </a>
    </div>
    <div class="row g-3 pt-3 border-top border-white border-opacity-10">
        <div class="col-4">
            <div class="small text-white-50">Total Sites</div>
            <div class="fs-4 fw-bold text-white display-font">{{ $websites->count() }}</div>
        </div>
        <div class="col-4">
            <div class="small text-white-50">Published</div>
            <div class="fs-4 fw-bold text-success display-font">{{ $websites->filter->isPublished()->count() }}</div>
        </div>
        <div class="col-4">
            <div class="small text-white-50">Ongoing Projects</div>
            <div class="fs-4 fw-bold text-info display-font">{{ $pendingBusinesses->count() }}</div>
        </div>
    </div>
</section>

@if($websites->isEmpty())
    <div class="sc-card p-5 text-center mb-5 ds-reveal">
        <div class="stat-icon mx-auto mb-3" style="width:60px;height:60px;border-radius:18px;background:rgba(79,70,229,0.08);color:#4f46e5;font-size:26px;">
            <i class="bi bi-globe2"></i>
        </div>
        <h5 class="fw-bold mb-1">No websites generated yet</h5>
        <p class="text-secondary mb-4">Add a business profile to generate your first modern website.</p>
        <a href="{{ route('businesses.create') }}" class="btn btn-sc">Create Website</a>
    </div>
@else
    <div class="sc-card overflow-hidden mb-5 ds-reveal" data-delay="60">
        <div class="table-responsive">
            <table class="table ds-table mb-0">
                <thead>
                    <tr>
                        <th>Website</th>
                        <th>Business</th>
                        <th>Status</th>
                        <th>Public URL</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($websites as $website)
                        @php
                            $theme = $website->theme_config ?? [];
                            $dotPrimary = $theme['primary_color'] ?? '#1e1b4b';
                            $dotAccent = $theme['accent_color'] ?? '#4f46e5';
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="rounded-3 flex-shrink-0" style="width:36px;height:36px;background:linear-gradient(135deg, {{ $dotPrimary }}, {{ $dotAccent }});"></span>
                                    <div>
                                        <div class="fw-bold">{{ $website->title }}</div>
                                        <div class="small text-secondary">{{ $website->sections->count() }} sections</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small text-secondary">{{ $website->business?->name ?? '—' }}</td>
                            <td>
                                @if($website->isPublished())
                                    <span class="badge rounded-pill badge-soft-success px-3 py-1">
                                        <span class="status-dot live" style="width:6px;height:6px;margin-right:4px;"></span>Published
                                    </span>
                                @else
                                    <span class="badge rounded-pill badge-soft-slate px-3 py-1">Draft</span>
                                @endif
                            </td>
                            <td class="small"><code class="px-2 py-1 rounded bg-light">/sites/{{ $website->slug }}</code></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 align-items-center">
                                    <a href="{{ route('websites.show', $website) }}" class="btn btn-sm btn-sc">Edit &amp; Preview</a>
                                    @if($website->isPublished())
                                        <a href="{{ route('sites.public', $website->slug) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Open
                                        </a>
                                    @endif
                                    <form action="{{ route('websites.destroy', $website) }}" method="POST" onsubmit="return confirm('Delete this website?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete website">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if($pendingBusinesses->isNotEmpty())
    <div class="ds-reveal" data-delay="120">
        <h4 class="fw-bold mb-3">Ongoing Projects <span class="text-secondary fw-normal fs-6">(Not Yet Generated)</span></h4>
        <div class="sc-card overflow-hidden">
            <div class="table-responsive">
                <table class="table ds-table mb-0">
                    <thead>
                        <tr>
                            <th>Business Name</th>
                            <th>City</th>
                            <th>Category</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingBusinesses as $business)
                            <tr>
                                <td class="fw-semibold">{{ $business->name }}</td>
                                <td class="small text-secondary">{{ $business->city }}</td>
                                <td class="small text-secondary">{{ $business->category ?: '—' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2 align-items-center">
                                        <a href="{{ route('businesses.show', $business) }}" class="btn btn-sm btn-sc">Open Project</a>
                                        <a href="{{ route('businesses.edit', $business) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="{{ route('businesses.destroy', $business) }}" method="POST" onsubmit="return confirm('Delete this ongoing project and its uploaded files?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete ongoing project">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
