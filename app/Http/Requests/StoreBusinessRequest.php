<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'city' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120', 'required_without:description'],
            'description' => ['nullable', 'string', 'max:3000', 'required_without:category'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'google_business_url' => ['nullable', 'url', 'max:500'],
            'owner_notes' => ['nullable', 'string', 'max:5000'],
            'pdf_files' => ['nullable', 'array', 'max:5'],
            'pdf_files.*' => ['file', 'mimes:pdf', 'max:10240'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'photo_files' => ['nullable', 'array', 'max:10'],
            'photo_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required_without' => 'Please enter a business category or a short business description.',
            'description.required_without' => 'Please enter a business description or a business category.',
            'pdf_files.*.mimes' => 'Documents must be valid PDF files.',
            'pdf_files.*.max' => 'Each PDF file must be 10 MB or smaller.',
            'photo_files.*.image' => 'Business photos must be valid image files (JPG, PNG, or WEBP).',
            'photo_files.*.max' => 'Each photo must be 5 MB or smaller.',
        ];
    }
}