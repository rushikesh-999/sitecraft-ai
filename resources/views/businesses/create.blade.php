@extends('layouts.app')

@section('title', 'Create Website | DemoSite')

@section('content')
<section class="ds-hero mb-4 ds-reveal" style="padding: 28px 34px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <span class="ds-pill mb-2"><i class="bi bi-magic text-info"></i> New Website Builder</span>
            <h2 class="fw-bold mb-1 text-white">Add Business Details</h2>
            <p class="mb-0 text-white text-opacity-75 small">Share what you have. DemoSite only uses verified facts and never invents details.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light rounded-pill px-3 border-opacity-25">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>
    <div class="d-flex flex-wrap gap-2 pt-3 border-top border-white border-opacity-10 small text-white-50">
        <span class="badge rounded-pill bg-white bg-opacity-25 text-white px-3 py-2"><i class="bi bi-1-circle-fill me-1"></i>Core Details</span>
        <span class="badge rounded-pill bg-white bg-opacity-10 text-white-50 px-3 py-2"><i class="bi bi-2-circle me-1"></i>Online Links</span>
        <span class="badge rounded-pill bg-white bg-opacity-10 text-white-50 px-3 py-2"><i class="bi bi-3-circle me-1"></i>PDFs &amp; Photos</span>
        <span class="badge rounded-pill bg-white bg-opacity-10 text-white-50 px-3 py-2"><i class="bi bi-stars me-1"></i>AI Generate</span>
    </div>
</section>

<form action="{{ route('businesses.store') }}" method="POST" enctype="multipart/form-data" data-loading="Saving business...">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sc-card sc-card-hover p-4 mb-4 ds-reveal">
                <h5 class="fw-bold mb-3"><i class="bi bi-building me-2 text-primary"></i>1. Core Business Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Business Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g., Rahul Artisan Bakery" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control @error('city') is-invalid @enderror" placeholder="e.g., Mumbai" required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="category" class="form-label fw-semibold">Business Category <span class="text-muted small">(required if description blank)</span></label>
                        <input type="text" id="category" name="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" placeholder="e.g., Bakery & Cafe, Dental Clinic, Law Firm">
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g., +91 98200 12345">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Business Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="e.g., hello@rahulbakery.in">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">Full Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Shop No. 4, Hill Road, Bandra West">
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Business Description <span class="text-muted small">(required if category blank)</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Describe what your business offers, specialties, hours, or story...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="sc-card sc-card-hover p-4 mb-4 ds-reveal">
                <h5 class="fw-bold mb-3"><i class="bi bi-link-45deg me-2 text-primary"></i>2. Online Presence &amp; Links (Optional)</h5>
                <p class="small text-secondary mb-3">We inspect accessible websites and search listings. If a social platform blocks automated scraping, we will tell you honestly instead of guessing.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="website_url" class="form-label fw-semibold">Existing Website URL</label>
                        <input type="url" id="website_url" name="website_url" value="{{ old('website_url') }}" class="form-control @error('website_url') is-invalid @enderror" placeholder="https://example.com">
                    </div>
                    <div class="col-md-6">
                        <label for="google_business_url" class="form-label fw-semibold">Google Business / Maps URL</label>
                        <input type="url" id="google_business_url" name="google_business_url" value="{{ old('google_business_url') }}" class="form-control @error('google_business_url') is-invalid @enderror" placeholder="https://maps.google.com/...">
                    </div>
                    <div class="col-md-4">
                        <label for="instagram_url" class="form-label fw-semibold">Instagram URL</label>
                        <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url') }}" class="form-control @error('instagram_url') is-invalid @enderror" placeholder="https://instagram.com/...">
                    </div>
                    <div class="col-md-4">
                        <label for="facebook_url" class="form-label fw-semibold">Facebook URL</label>
                        <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url') }}" class="form-control @error('facebook_url') is-invalid @enderror" placeholder="https://facebook.com/...">
                    </div>
                    <div class="col-md-4">
                        <label for="linkedin_url" class="form-label fw-semibold">LinkedIn URL</label>
                        <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url') }}" class="form-control @error('linkedin_url') is-invalid @enderror" placeholder="https://linkedin.com/company/...">
                    </div>
                    <div class="col-12">
                        <label for="owner_notes" class="form-label fw-semibold">Extra Pasted Info / Bio / Hours (Optional)</label>
                        <textarea id="owner_notes" name="owner_notes" rows="2" class="form-control" placeholder="Paste your Instagram bio, opening hours, or price notes here if your social page is private...">{{ old('owner_notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sc-card sc-card-hover p-4 mb-4 ds-reveal">
                <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-arrow-up me-2 text-primary"></i>3. Upload Documents &amp; Photos</h5>

                <div class="mb-3">
                    <label for="pdf_files" class="form-label fw-semibold">PDF Menus, Price Lists, Brochures</label>
                    <input type="file" id="pdf_files" name="pdf_files[]" accept=".pdf,application/pdf" multiple class="form-control @error('pdf_files.*') is-invalid @enderror">
                    <div class="form-text">Up to 5 PDFs (max 10 MB each). Text is automatically extracted for AI.</div>
                </div>

                <div class="mb-3">
                    <label for="logo_file" class="form-label fw-semibold">Business Logo</label>
                    <input type="file" id="logo_file" name="logo_file" accept="image/jpeg,image/png,image/webp" class="form-control @error('logo_file') is-invalid @enderror">
                    <div class="form-text">JPG, PNG, or WEBP (max 4 MB).</div>
                </div>

                <div class="mb-4">
                    <label for="photo_files" class="form-label fw-semibold">Business Photos</label>
                    <input type="file" id="photo_files" name="photo_files[]" accept="image/jpeg,image/png,image/webp" multiple class="form-control @error('photo_files.*') is-invalid @enderror">
                    <div class="form-text">Up to 10 photos (max 5 MB each) for your gallery.</div>
                </div>

                <button type="submit" class="btn btn-sc w-100 py-2">
                    <i class="bi bi-check2-circle me-1"></i> Save Business &amp; Continue
                </button>
            </div>

            <div class="sc-card p-4 ds-reveal" style="background: linear-gradient(135deg, rgba(16,185,129,0.05), rgba(79,70,229,0.04)); border-color: rgba(16,185,129,0.2);">
                <div class="fw-semibold small mb-1"><i class="bi bi-shield-check text-success me-1"></i>Golden Rule Promise</div>
                <p class="small text-secondary mb-0">
                    DemoSite will never invent phone numbers, addresses, prices, or reviews. Any conflicting or missing info will be flagged for you to confirm.
                </p>
            </div>
        </div>
    </div>
</form>
@endsection