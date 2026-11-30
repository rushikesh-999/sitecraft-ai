<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;
use Throwable;

class PdfTextExtractorService
{
    /**
     * Extract readable text from a stored PDF file.
     *
     * @return array{status: string, text: ?string, message: ?string}
     */
    public function extract(string $filePath, string $disk = 'public'): array
    {
        $absolutePath = Storage::disk($disk)->path($filePath);

        if (! is_file($absolutePath)) {
            return [
                'status' => 'failed',
                'text' => null,
                'message' => 'Uploaded PDF file could not be located on disk.',
            ];
        }

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($absolutePath);
            $rawText = $pdf->getText();

            $normalized = trim((string) preg_replace("/[ \t]+/", ' ', str_replace(["\r\n", "\r"], "\n", $rawText)));
            $normalized = trim((string) preg_replace("/\n{3,}/", "\n\n", $normalized));

            if ($normalized === '') {
                return [
                    'status' => 'empty',
                    'text' => null,
                    'message' => 'No selectable text was found in this PDF (it may be a scanned image PDF).',
                ];
            }

            if (mb_strlen($normalized) > 100000) {
                $normalized = mb_substr($normalized, 0, 100000);
            }

            return [
                'status' => 'extracted',
                'text' => $normalized,
                'message' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('PDF extraction failed', [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'text' => null,
                'message' => 'Could not parse this PDF file cleanly.',
            ];
        }
    }
}