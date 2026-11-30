@extends('layouts.app')

@section('title', $business->name . ' | Project | DemoSite')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h2 class="fw-bold mb-0">{{ $business->name }}</h2>
            <span class="badge bg-light text-dark border">{{ $business->city }}</span>
        </div>
        <p class="text-secondary mb-0">
            {{ $business->category ?: 'Business Project' }}
            @if($business->phone) &middot; {{ $business->phone }} @endif
            @if($business->email) &middot; {{ $business->email }} @endif
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('businesses.edit', $business) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i> Edit Details
        </a>
        @if($latestWebsite)
            <a href="{{ route('websites.show', $latestWebsite) }}" class="btn btn-sc">
                <i class="bi bi-eye me-1"></i> Open Website Editor
            </a>
        @endif
        <form action="{{ route('businesses.destroy', $business) }}" method="POST" onsubmit="return confirm('Delete this business project, uploaded files, and any generated websites?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Delete Project
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="sc-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-card-text me-2 text-primary"></i>Submitted Business Information</h5>
                <span class="badge bg-secondary-subtle text-secondary text-uppercase">{{ str_replace('_', ' ', $business->research_status) }}</span>
            </div>

            @if($business->description)
                <p class="mb-3">{{ $business->description }}</p>
            @endif

            <div class="row g-2 small">
                <div class="col-sm-6"><strong>Phone:</strong> {{ $business->phone ?: 'Not provided' }}</div>
                <div class="col-sm-6"><strong>Email:</strong> {{ $business->email ?: 'Not provided' }}</div>
                <div class="col-12"><strong>Address:</strong> {{ $business->address ?: 'Not provided' }}</div>
                <div class="col-12">
                    <strong>Links:</strong>
                    @php
                        $links = array_filter([
                            'Website' => $business->website_url,
                            'Google Business' => $business->google_business_url,
                            'Instagram' => $business->instagram_url,
                            'Facebook' => $business->facebook_url,
                            'LinkedIn' => $business->linkedin_url,
                        ]);
                    @endphp
                    @if(empty($links))
                        <span class="text-muted">None provided</span>
                    @else
                        @foreach($links as $label => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="badge bg-light text-primary border text-decoration-none me-1">{{ $label }}</a>
                        @endforeach
                    @endif
                </div>
                @if($business->owner_notes)
                    <div class="col-12 mt-2">
                        <strong>Owner Notes:</strong>
                        <div class="p-2 bg-light rounded mt-1">{{ $business->owner_notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="sc-card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-search me-2 text-primary"></i>AI Research, Verification &amp; Website Generation</h5>
            <p class="small text-secondary">
                Step 1: Run research to inspect accessible links, search the web (when configured), and detect conflicting facts or blocked social sites.<br>
                Step 2: Resolve any ambiguities, then generate your website strictly from verified facts.
            </p>

            <div class="d-flex flex-wrap gap-2 mb-3">
                @if(Route::has('businesses.research'))
                    <form action="{{ route('businesses.research', $business) }}" method="POST" data-loading="Researching sources...">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-radar me-1"></i> Run Research &amp; Check Facts
                        </button>
                    </form>
                @endif

                @if(Route::has('businesses.generate'))
                    <form action="{{ route('businesses.generate', $business) }}" method="POST" data-loading="Generating website...">
                        @csrf
                        <button type="submit" class="btn btn-sc">
                            <i class="bi bi-file-earmark-code me-1"></i> {{ $latestWebsite ? 'Regenerate Website' : 'Generate Website' }}
                        </button>
                    </form>
                @endif
            </div>

            @php
                $summary = $business->research_summary ?? [];
                $sources = $summary['sources'] ?? [];
                $conflicts = $summary['conflicts'] ?? [];
                $candidates = $summary['disambiguation_candidates'] ?? [];
                $missing = $summary['missing_info'] ?? [];
            @endphp

            @if(!empty($summary))
                <hr>
                <div class="small mb-2">
                    <strong>Last Research Run:</strong> {{ $summary['ran_at'] ?? 'N/A' }}
                    @if(!empty($summary['web_search_note']))
                        <div class="alert alert-info py-2 px-3 mt-2 mb-2 small">{{ $summary['web_search_note'] }}</div>
                    @endif
                </div>

                @if(!empty($sources))
                    <h6 class="fw-bold small text-uppercase text-secondary mt-3">Checked URL Sources</h6>
                    <div class="list-group list-group-flush mb-3">
                        @foreach($sources as $src)
                            <div class="list-group-item px-0 py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold small">{{ $src['label'] ?? 'Source' }}</span>
                                    @if(($src['status'] ?? '') === 'ok')
                                        <span class="badge bg-success-subtle text-success">Accessible</span>
                                    @elseif(($src['status'] ?? '') === 'blocked')
                                        <span class="badge bg-warning-subtle text-warning">Blocked Scraping</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">{{ ucfirst($src['status'] ?? 'error') }}</span>
                                    @endif
                                </div>
                                <div class="small text-muted text-break">{{ $src['url'] ?? '' }}</div>
                                @if(!empty($src['note']))
                                    <div class="small text-secondary mt-1">{{ $src['note'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if((!empty($conflicts) || !empty($candidates)) && Route::has('businesses.resolve'))
                    <form action="{{ route('businesses.resolve', $business) }}" method="POST" class="border rounded-3 p-3 bg-warning-subtle bg-opacity-25 mb-3">
                        @csrf
                        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Clarification Needed (Golden Rule)</h6>

                        @if(!empty($candidates))
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Multiple businesses matched "{{ $business->name }}" in {{ $business->city }}. Confirm yours:</label>
                                @foreach($candidates as $idx => $cand)
                                    <div class="form-check small mb-1">
                                        <input class="form-check-input" type="radio" name="selected_candidate" id="cand_{{ $idx }}" value="{{ $idx }}" {{ ($summary['selected_candidate_index'] ?? null) === $idx ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cand_{{ $idx }}">
                                            <strong>{{ $cand['title'] ?? 'Candidate' }}</strong>
                                            @if(!empty($cand['snippet'])) — {{ $cand['snippet'] }} @endif
                                        </label>
                                    </div>
                                @endforeach
                                <div class="form-check small">
                                    <input class="form-check-input" type="radio" name="selected_candidate" id="cand_none" value="none">
                                    <label class="form-check-label" for="cand_none">None of these — use only my submitted details</label>
                                </div>
                            </div>
                        @endif

                        @foreach($conflicts as $cIdx => $conflict)
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Sources disagree on {{ strtoupper($conflict['field']) }}:</label>
                                @foreach($conflict['options'] as $oIdx => $opt)
                                    <div class="form-check small">
                                        <input class="form-check-input" type="radio" name="resolved[{{ $conflict['field'] }}]" id="conf_{{ $cIdx }}_{{ $oIdx }}" value="{{ $opt['value'] }}">
                                        <label class="form-check-label" for="conf_{{ $cIdx }}_{{ $oIdx }}">
                                            <strong>{{ $opt['value'] }}</strong> <span class="text-muted">({{ $opt['source'] }})</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        <button type="submit" class="btn btn-sm btn-dark">Confirm Selected Facts</button>
                    </form>
                @endif

                @if(!empty($missing))
                    <div class="small text-secondary">
                        <strong>Missing optional details (will be omitted unless added):</strong>
                        {{ implode(', ', $missing) }}.
                    </div>
                @endif
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="sc-card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-cloud-upload me-2 text-primary"></i>Upload PDFs, Logo &amp; Photos</h5>
            <form action="{{ route('businesses.files.store', $business) }}" method="POST" enctype="multipart/form-data" data-loading="Uploading...">
                @csrf
                <div class="mb-3">
                    <label for="file_type" class="form-label fw-semibold">File Type</label>
                    <select name="file_type" id="file_type" class="form-select">
                        <option value="pdf">PDF Document (Menu / Price List / Brochure)</option>
                        <option value="image">Business Photo (Gallery)</option>
                        <option value="logo">Business Logo</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="files" class="form-label fw-semibold">Choose File(s)</label>
                    <input type="file" name="files[]" id="files" multiple required class="form-control">
                </div>
                <button type="submit" class="btn btn-sc w-100">
                    <i class="bi bi-upload me-1"></i> Upload &amp; Process
                </button>
            </form>
        </div>

        <div class="sc-card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-folder2-open me-2 text-primary"></i>Uploaded Files ({{ $business->files->count() }})</h5>

            @if($business->files->isEmpty())
                <p class="text-secondary small mb-0">No files uploaded yet. Upload a PDF price list or business photos above.</p>
            @else
                <div class="vstack gap-3">
                    @foreach($business->files as $file)
                        <div class="border rounded-3 p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary text-uppercase me-1">{{ $file->file_type }}</span>
                                    <strong class="small">{{ $file->original_name }}</strong>
                                    <div class="text-muted small">{{ $file->formatted_size }}</div>
                                </div>
                                <form action="{{ route('businesses.files.destroy', [$business, $file]) }}" method="POST" onsubmit="return confirm('Delete this file?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>

                            @if($file->file_type === 'pdf')
                                <div class="mt-2">
                                    @if($file->extraction_status === 'extracted')
                                        <span class="badge bg-success-subtle text-success mb-1">PDF Text Extracted</span>
                                        <details class="small">
                                            <summary class="text-primary" style="cursor:pointer;">Preview extracted text</summary>
                                            <pre class="bg-light p-2 rounded mt-2 small mb-0" style="max-height: 180px; overflow:auto; white-space: pre-wrap;">{{ \Illuminate\Support\Str::limit($file->extracted_text, 1200) }}</pre>
                                        </details>
                                    @elseif($file->extraction_status === 'empty')
                                        <span class="badge bg-warning-subtle text-warning">Scanned PDF (No extractable text)</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Extraction failed</span>
                                    @endif
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ $file->public_url }}" alt="{{ $file->original_name }}" class="img-fluid rounded border" style="max-height: 130px; object-fit: cover;">
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection