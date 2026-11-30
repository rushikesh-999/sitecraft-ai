<?php

namespace Tests\Feature;

use App\Models\Business;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessAndUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_business_create_page_load(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('DemoSite');
        $this->get('/business/create')->assertStatus(200)->assertSee('Add Business Details');
        $this->get('/websites')->assertStatus(200);
        $this->get('/settings')->assertStatus(200);
    }

    public function test_business_creation_requires_name_city_and_category_or_description(): void
    {
        $response = $this->post('/businesses', [
            'name' => '',
            'city' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'city', 'category', 'description']);
    }

    public function test_business_creation_and_pdf_image_upload_work(): void
    {
        Storage::fake('public');

        $pdfBytes = $this->buildSimplePdf('Croissant Rs 120 Sourdough Bread Rs 250');
        $pdfFile = UploadedFile::fake()->createWithContent('menu.pdf', $pdfBytes);
        $photoFile = UploadedFile::fake()->image('shop.jpg', 800, 600);

        $response = $this->post('/businesses', [
            'name' => 'Rahul Bakery',
            'city' => 'Mumbai',
            'category' => 'Bakery & Cafe',
            'phone' => '+91 98200 11223',
            'pdf_files' => [$pdfFile],
            'photo_files' => [$photoFile],
        ]);

        $business = Business::firstOrFail();
        $response->assertRedirect(route('businesses.show', $business));

        $this->assertDatabaseHas('businesses', [
            'name' => 'Rahul Bakery',
            'city' => 'Mumbai',
            'category' => 'Bakery & Cafe',
        ]);

        $this->assertCount(2, $business->files);
        $pdfRecord = $business->files()->where('file_type', 'pdf')->firstOrFail();
        $this->assertSame('extracted', $pdfRecord->extraction_status);
        $this->assertStringContainsString('Croissant', (string) $pdfRecord->extracted_text);

        $this->get(route('businesses.show', $business))
            ->assertStatus(200)
            ->assertSee('Rahul Bakery')
            ->assertSee('menu.pdf')
            ->assertSee('PDF Text Extracted');
    }

    private function buildSimplePdf(string $text): string
    {
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 12 Tf 72 720 Td ({$escaped}) Tj ET";
        $len = strlen($stream);

        $objects = [
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n",
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n",
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n",
            "4 0 obj << /Length {$len} >> stream\n{$stream}\nendstream endobj\n",
            "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}