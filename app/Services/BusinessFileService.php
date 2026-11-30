<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BusinessFileService
{
    public function __construct(
        private readonly PdfTextExtractorService $pdfExtractor,
    ) {
    }

    public function storeUploadedFile(Business $business, UploadedFile $file, string $fileType): BusinessFile
    {
        $folder = match ($fileType) {
            'pdf' => 'pdfs',
            'logo' => 'logos',
            default => 'images',
        };

        $disk = 'public';
        $storedPath = $file->store("businesses/{$business->id}/{$folder}", $disk);

        $extractedText = null;
        $extractionStatus = 'not_applicable';

        if ($fileType === 'pdf') {
            $result = $this->pdfExtractor->extract($storedPath, $disk);
            $extractedText = $result['text'];
            $extractionStatus = $result['status'];
        }

        return $business->files()->create([
            'file_type' => $fileType,
            'original_name' => $file->getClientOriginalName(),
            'disk' => $disk,
            'file_path' => $storedPath,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize() ?: 0,
            'extracted_text' => $extractedText,
            'extraction_status' => $extractionStatus,
        ]);
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function storeBatch(Business $business, array $files, string $fileType): int
    {
        $count = 0;
        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $this->storeUploadedFile($business, $file, $fileType);
                $count++;
            }
        }

        return $count;
    }

    public function deleteFile(BusinessFile $businessFile): void
    {
        $disk = $businessFile->disk ?: 'public';
        if (Storage::disk($disk)->exists($businessFile->file_path)) {
            Storage::disk($disk)->delete($businessFile->file_path);
        }

        $businessFile->delete();
    }
}