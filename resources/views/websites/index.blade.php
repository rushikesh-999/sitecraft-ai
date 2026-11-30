@extends('layouts.app')

@section('title', 'My Websites | DemoSite')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="fw-bold mb-1">My Websites</h2>
        <p class="text-secondary mb-0">Manage generated websites, ongoing projects, and public URLs.</p>
    </div>
    <a href="{{ route('businesses.create') }}" class="btn btn-sc">
        <i class="bi bi-plus-lg me-1"></i> Create New Website
    </a>
</div>

@if($websites->isEmpty())
    <div class="sc-card p-5 text-center mb-4">
        <h5 class="fw-bold">No websites generated yet</h5>
        <p class="text-secondary mb-3">Add a business first or open an ongoing business project to generate a website.</p>
        <a href="{{ route('businesses.create') }}" class="btn btn-sc">Create Business</a>
    </div>
@else
    <div class="sc-card p-0 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Website</th>
                        <th>Business &amp; City</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th>Public URL</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($websites as $website)
                        <tr>
                            <td class="fw-semibold">{{ $website->title }}</td>
                            <td class="small text-secondary">{{ $website->business?->name }} ({{ $website->business?->city }})</td>
                            <td>
                                <span class="badge {{ $website->generation_mode === 'ai' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                                    {{ strtoupper($website->generation_mode) }}
                                </span>
                            </td>
                            <td>
                                @if($website->isPublished())
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td class="small"><code>/sites/{{ $website->slug }}</code></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 align-items-center">
                                    <a href="{{ route('websites.show', $website) }}" class="btn btn-sm btn-sc">Edit &amp; Preview</a>
                                    @if($website->isPublished())
                                        <a href="{{ route('sites.public', $website->slug) }}" target="_blank" class="btn btn-sm btn-outline-success">Open</a>
                                    @endif
                                    <form action="{{ route('websites.destroy', $website) }}" method="POST" onsubmit="return confirm('Delete this website?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete website">
                                            <i class="bi bi-trash"></i> Delete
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
    <h4 class="fw-bold mb-3">Ongoing Projects (Not Yet Generated)</h4>
    <div class="sc-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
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
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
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
@endsection