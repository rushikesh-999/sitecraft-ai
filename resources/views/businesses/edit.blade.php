@extends('layouts.app')

@section('title', 'Edit ' . $business->name . ' | DemoSite')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2 ds-reveal">
    <div>
        <h2 class="fw-bold mb-1">Edit Business: {{ $business->name }}</h2>
        <p class="text-secondary mb-0">Update verified details before regenerating or publishing.</p>
    </div>
    <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Project
    </a>
</div>

<form action="{{ route('businesses.update', $business) }}" method="POST" class="sc-card p-4 ds-reveal">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Business Name <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $business->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="city" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
            <input type="text" id="city" name="city" value="{{ old('city', $business->city) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="category" class="form-label fw-semibold">Category</label>
            <input type="text" id="category" name="category" value="{{ old('category', $business->category) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label fw-semibold">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $business->phone) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $business->email) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="address" class="form-label fw-semibold">Address</label>
            <input type="text" id="address" name="address" value="{{ old('address', $business->address) }}" class="form-control">
        </div>
        <div class="col-12">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $business->description) }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="website_url" class="form-label fw-semibold">Website URL</label>
            <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $business->website_url) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="google_business_url" class="form-label fw-semibold">Google Business URL</label>
            <input type="url" id="google_business_url" name="google_business_url" value="{{ old('google_business_url', $business->google_business_url) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="instagram_url" class="form-label fw-semibold">Instagram URL</label>
            <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $business->instagram_url) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="facebook_url" class="form-label fw-semibold">Facebook URL</label>
            <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $business->facebook_url) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="linkedin_url" class="form-label fw-semibold">LinkedIn URL</label>
            <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $business->linkedin_url) }}" class="form-control">
        </div>
        <div class="col-12">
            <label for="owner_notes" class="form-label fw-semibold">Extra Pasted Info / Bio / Hours</label>
            <textarea id="owner_notes" name="owner_notes" rows="3" class="form-control">{{ old('owner_notes', $business->owner_notes) }}</textarea>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-sc">Save Changes</button>
        <a href="{{ route('businesses.show', $business) }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection