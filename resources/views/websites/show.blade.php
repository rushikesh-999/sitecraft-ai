@extends('layouts.app')

@section('title', 'Edit & Preview: ' . $website->title . ' | DemoSite')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h2 class="fw-bold mb-0">{{ $website->title }}</h2>
            @if($website->isPublished())
                <span class="badge bg-success">Published</span>
            @else
                <span class="badge bg-secondary">Draft</span>
            @endif
            <span class="badge {{ $website->generation_mode === 'ai' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                {{ $website->generation_mode === 'ai' ? 'AI Generated' : 'Demo Mode (No API Key)' }}
            </span>
        </div>
        <p class="text-secondary small mb-0">
            Public Slug: <code>/sites/{{ $website->slug }}</code>
            &middot; <a href="{{ route('businesses.show', $website->business_id) }}">Manage Business &amp; Uploaded Files</a>
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if($website->isPublished())
            <a href="{{ route('sites.public', $website->slug) }}" target="_blank" class="btn btn-success">
                <i class="bi bi-box-arrow-up-right me-1"></i> View Live Site
            </a>
            <form action="{{ route('websites.unpublish', $website) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-warning">Unpublish</button>
            </form>
        @else
            <form action="{{ route('websites.publish', $website) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-rocket-takeoff me-1"></i> Publish Website
                </button>
            </form>
        @endif
    </div>
</div>

@if($website->generation_mode !== 'ai')
    <div class="alert alert-warning rounded-3 small mb-4">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Demo Mode Active:</strong> Generated deterministically from your submitted details, extracted PDF text, and uploaded photos without calling an external LLM API. Add <code>GEMINI_API_KEY</code> in <code>.env</code> to enable live AI generation.
    </div>
@endif

<ul class="nav nav-pills ds-pills mb-4" id="editorTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="preview-tab" data-bs-toggle="pill" data-bs-target="#preview-pane" type="button" role="tab">
            <i class="bi bi-display me-1"></i> Live Preview
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="sections-tab" data-bs-toggle="pill" data-bs-target="#sections-pane" type="button" role="tab">
            <i class="bi bi-sliders me-1"></i> Edit &amp; Regenerate Sections ({{ $website->sections->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="settings-tab" data-bs-toggle="pill" data-bs-target="#settings-pane" type="button" role="tab">
            <i class="bi bi-palette me-1"></i> Site Settings &amp; Full Regenerate
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="preview-pane" role="tabpanel">
        <div class="sc-card overflow-hidden" style="box-shadow: 0 24px 60px -24px rgba(15, 23, 42, 0.22);">
            <div class="bg-light border-bottom px-3 py-2 d-flex justify-content-between align-items-center small text-secondary">
                <div class="d-flex align-items-center gap-2"><span class="rounded-circle bg-danger bg-opacity-75" style="width:10px;height:10px;"></span><span class="rounded-circle bg-warning bg-opacity-75" style="width:10px;height:10px;"></span><span class="rounded-circle bg-success bg-opacity-75" style="width:10px;height:10px;"></span><span class="ms-2 px-3 py-1 rounded-pill bg-white border small text-secondary"><i class="bi bi-lock-fill text-success me-1"></i>{{ url('/sites/' . $website->slug) }}</span></div>
                <span>Responsive Mobile &amp; Desktop View</span>
            </div>
            @include('sites._render', ['website' => $website])
        </div>
    </div>

    <div class="tab-pane fade" id="sections-pane" role="tabpanel">
        <div class="vstack gap-4">
            @foreach($website->sections as $section)
                @php $c = $section->content ?? []; @endphp
                <div class="sc-card p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="fw-bold mb-0">{{ $section->title }}</h5>
                            <span class="badge bg-light text-dark border">{{ $section->section_key }}</span>
                            @if($section->is_user_edited)
                                <span class="badge bg-info-subtle text-info">Manually Edited (Preserved)</span>
                            @endif
                            @if(! $section->is_visible)
                                <span class="badge bg-secondary">Hidden</span>
                            @endif
                        </div>

                        <form action="{{ route('websites.sections.regenerate', [$website, $section]) }}" method="POST" class="d-flex gap-2 align-items-center" data-loading="Regenerating...">
                            @csrf
                            <input type="text" name="instruction" class="form-control form-control-sm" placeholder="Optional instruction (e.g. shorter)" style="width: 220px;">
                            <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">
                                <i class="bi bi-arrow-repeat me-1"></i> Regenerate Section
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('websites.sections.update', [$website, $section]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Section Nav / Display Title</label>
                                <input type="text" name="title" value="{{ $section->title }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="vis_{{ $section->id }}" {{ $section->is_visible ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="vis_{{ $section->id }}">Visible on website</label>
                                </div>
                            </div>

                            @if(array_key_exists('heading', $c))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Heading</label>
                                    <input type="text" name="content[heading]" value="{{ $c['heading'] ?? '' }}" class="form-control form-control-sm">
                                </div>
                            @endif

                            @if(array_key_exists('subheading', $c))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Subheading</label>
                                    <textarea name="content[subheading]" rows="2" class="form-control form-control-sm">{{ $c['subheading'] ?? '' }}</textarea>
                                </div>
                            @endif

                            @if(array_key_exists('badge', $c))
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Badge</label>
                                    <input type="text" name="content[badge]" value="{{ $c['badge'] ?? '' }}" class="form-control form-control-sm">
                                </div>
                            @endif

                            @if(array_key_exists('cta_text', $c))
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Button Label</label>
                                    <input type="text" name="content[cta_text]" value="{{ $c['cta_text'] ?? '' }}" class="form-control form-control-sm">
                                </div>
                            @endif

                            @if(array_key_exists('body', $c))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Body Text</label>
                                    <textarea name="content[body]" rows="4" class="form-control form-control-sm">{{ $c['body'] ?? '' }}</textarea>
                                </div>
                            @endif

                            @if(array_key_exists('intro', $c))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Intro Text</label>
                                    <input type="text" name="content[intro]" value="{{ $c['intro'] ?? '' }}" class="form-control form-control-sm">
                                </div>
                            @endif

                            @if(array_key_exists('note', $c))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Note</label>
                                    <input type="text" name="content[note]" value="{{ $c['note'] ?? '' }}" class="form-control form-control-sm">
                                </div>
                            @endif

                            @if(isset($c['highlights']) && is_array($c['highlights']))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Highlights (one per line)</label>
                                    <textarea name="content[highlights_text]" rows="3" class="form-control form-control-sm">{{ implode("\n", $c['highlights']) }}</textarea>
                                </div>
                            @endif

                            @if(isset($c['items']) && is_array($c['items']))
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">
                                        Items ({{ $section->section_key === 'pricing' ? 'Name | Price | Note' : 'Name | Description' }}, one per line)
                                    </label>
                                    @php
                                        $lines = collect($c['items'])->map(function ($it) use ($section) {
                                            return $section->section_key === 'pricing'
                                                ? implode(' | ', [$it['name'] ?? '', $it['price'] ?? '', $it['note'] ?? ''])
                                                : implode(' | ', [$it['name'] ?? '', $it['description'] ?? '']);
                                        })->implode("\n");
                                    @endphp
                                    <textarea name="content[items_text]" rows="4" class="form-control form-control-sm">{{ $lines }}</textarea>
                                </div>
                            @endif
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-sm btn-sc">Save Section Edits</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="tab-pane fade" id="settings-pane" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-7">
                <form action="{{ route('websites.update', $website) }}" method="POST" class="sc-card p-4">
                    @csrf
                    @method('PUT')
                    <h5 class="fw-bold mb-3">Website Identity &amp; Public Slug</h5>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Site Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $website->title) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="tagline" class="form-label fw-semibold">Tagline</label>
                        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $website->tagline) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Public URL Slug</label>
                        <div class="input-group">
                            <span class="input-group-text">/sites/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $website->slug) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="primary_color" class="form-label fw-semibold">Primary Color</label>
                            <input type="color" id="primary_color" name="primary_color" value="{{ $website->theme_config['primary_color'] ?? '#1f2937' }}" class="form-control form-control-color w-100">
                        </div>
                        <div class="col-6">
                            <label for="accent_color" class="form-label fw-semibold">Accent Color</label>
                            <input type="color" id="accent_color" name="accent_color" value="{{ $website->theme_config['accent_color'] ?? '#2563eb' }}" class="form-control form-control-color w-100">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sc">Save Settings</button>
                </form>
            </div>

            <div class="col-lg-5">
                <form action="{{ route('websites.regenerate', $website) }}" method="POST" class="sc-card p-4" data-loading="Regenerating website...">
                    @csrf
                    <h5 class="fw-bold mb-2">Regenerate Entire Website</h5>
                    <p class="small text-secondary mb-3">
                        Re-run generation using your latest verified business details and uploaded files. Manually edited sections are preserved by default.
                    </p>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="overwrite_edited" value="1" id="overwrite_edited">
                        <label class="form-check-label small" for="overwrite_edited">
                            Overwrite sections I manually edited
                        </label>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i> Regenerate Entire Website
                    </button>
                </form>

                <form action="{{ route('websites.destroy', $website) }}" method="POST" class="sc-card p-4 mt-4 border-danger-subtle" onsubmit="return confirm('Delete this website permanently?')">
                    @csrf
                    @method('DELETE')
                    <h5 class="fw-bold text-danger mb-2">Delete Website</h5>
                    <p class="small text-secondary mb-3">
                        Remove this generated website and unpublish its public URL. Your business profile and uploaded files will remain intact.
                    </p>
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Delete Website
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection