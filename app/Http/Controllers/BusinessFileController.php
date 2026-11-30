<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessFile;
use App\Services\BusinessFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessFileController extends Controller
{
    public function __construct(
        private readonly BusinessFileService $fileService,
    ) {
    }

    public function store(Request $request, Business $business): RedirectResponse
    {
        $validated = $request->validate([
            'file_type' => ['required', 'in:pdf,image,logo'],
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => [
                'required',
                'file',
                $request->input('file_type') === 'pdf'
                    ? 'mimes:pdf'
                    : 'mimes:jpg,jpeg,png,webp',
                $request->input('file_type') === 'pdf'
                    ? 'max:10240'
                    : 'max:5120',
            ],
        ], [
            'files.*.mimes' => 'Please upload valid PDF documents or JPG/PNG/WEBP images matching the selected type.',
        ]);

        $uploadedCount = $this->fileService->storeBatch(
            $business,
            $request->file('files', []),
            $validated['file_type']
        );

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', "{$uploadedCount} file(s) uploaded and processed.");
    }

    public function destroy(Business $business, BusinessFile $file): RedirectResponse
    {
        if ($file->business_id !== $business->id) {
            abort(404);
        }

        $this->fileService->deleteFile($file);

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', 'File removed.');
    }
}