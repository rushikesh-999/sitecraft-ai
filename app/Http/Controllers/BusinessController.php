<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Http\Requests\UpdateBusinessRequest;
use App\Models\Business;
use App\Services\BusinessFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function __construct(
        private readonly BusinessFileService $fileService,
    ) {
    }

    public function create(): View
    {
        return view('businesses.create');
    }

    public function store(StoreBusinessRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['pdf_files', 'logo_file', 'photo_files']);
        $business = Business::create($data);

        if ($request->hasFile('pdf_files')) {
            $this->fileService->storeBatch($business, $request->file('pdf_files'), 'pdf');
        }

        if ($request->hasFile('logo_file')) {
            $this->fileService->storeUploadedFile($business, $request->file('logo_file'), 'logo');
        }

        if ($request->hasFile('photo_files')) {
            $this->fileService->storeBatch($business, $request->file('photo_files'), 'image');
        }

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', 'Business profile saved! Next, run AI research or upload additional files.');
    }

    public function show(Business $business): View
    {
        $business->load(['files', 'websites.sections']);

        return view('businesses.show', [
            'business' => $business,
            'latestWebsite' => $business->websites->first(),
        ]);
    }

    public function edit(Business $business): View
    {
        return view('businesses.edit', [
            'business' => $business,
        ]);
    }

    public function update(UpdateBusinessRequest $request, Business $business): RedirectResponse
    {
        $business->update($request->validated());

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', 'Business details updated.');
    }

    public function destroy(Business $business): RedirectResponse
    {
        foreach ($business->files as $file) {
            $this->fileService->deleteFile($file);
        }

        $business->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Business project and its websites were deleted.');
    }
}