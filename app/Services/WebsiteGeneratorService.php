<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\Ai\AiManager;
use Illuminate\Support\Facades\DB;

class WebsiteGeneratorService
{
    public function __construct(
        private readonly AiManager $aiManager,
        private readonly BusinessResearchService $researchService,
    ) {
    }

    public function generateWebsite(Business $business, bool $overwriteEdited = false): Website
    {
        $business->loadMissing('files');

        if ($business->research_status === 'pending') {
            $this->researchService->run($business);
            $business->refresh();
        }

        $verifiedFacts = $this->buildVerifiedFacts($business);
        $aiResult = $this->tryAiFullGeneration($verifiedFacts);

        $mode = $aiResult['ok'] ? 'ai' : 'demo';
        $payload = $aiResult['ok']
            ? $aiResult['data']
            : $this->buildDemoPayload($verifiedFacts, $aiResult['error']);

        return DB::transaction(function () use ($business, $verifiedFacts, $payload, $mode, $overwriteEdited): Website {
            $existing = $business->latestWebsite;

            $slug = $existing
                ? $existing->slug
                : Website::generateUniqueSlug($business->name, $business->city);

            $website = $existing ?: new Website();
            $website->fill([
                'business_id' => $business->id,
                'title' => (string) ($payload['site_title'] ?? $business->name),
                'slug' => $slug,
                'tagline' => (string) ($payload['tagline'] ?? ($business->category ?: $business->city)),
                'generation_mode' => $mode,
                'theme_config' => $payload['theme_config'] ?? [
                    'primary_color' => '#1f2937',
                    'accent_color' => '#2563eb',
                ],
                'verified_facts' => $verifiedFacts,
            ]);

            if (! $website->exists) {
                $website->status = Website::STATUS_DRAFT;
            }
            $website->save();

            $sectionsData = $this->normalizeSections($payload['sections'] ?? [], $verifiedFacts);

            foreach ($sectionsData as $index => $sec) {
                $existingSection = $website->sections()
                    ->where('section_key', $sec['section_key'])
                    ->first();

                if ($existingSection && $existingSection->is_user_edited && ! $overwriteEdited) {
                    continue;
                }

                WebsiteSection::updateOrCreate(
                    [
                        'website_id' => $website->id,
                        'section_key' => $sec['section_key'],
                    ],
                    [
                        'title' => $sec['title'],
                        'content' => $sec['content'],
                        'sort_order' => $index + 1,
                        'is_visible' => $sec['is_visible'],
                        'is_user_edited' => false,
                        'last_generated_mode' => $mode,
                    ]
                );
            }

            return $website->load('sections', 'business.files');
        });
    }

    public function regenerateSection(Website $website, WebsiteSection $section, ?string $instruction = null): WebsiteSection
    {
        $website->loadMissing('business.files');
        $business = $website->business;
        $verifiedFacts = $this->buildVerifiedFacts($business);

        $aiResult = $this->tryAiSectionRegeneration($verifiedFacts, $section, $instruction);
        $mode = $aiResult['ok'] ? 'ai' : 'demo';

        if ($aiResult['ok'] && is_array($aiResult['data'])) {
            $newTitle = (string) ($aiResult['data']['title'] ?? $section->title);
            $newContent = (array) ($aiResult['data']['content'] ?? $section->content);
        } else {
            $demoPayload = $this->buildDemoPayload($verifiedFacts, $aiResult['error']);
            $matched = collect($this->normalizeSections($demoPayload['sections'], $verifiedFacts))
                ->firstWhere('section_key', $section->section_key);

            $newTitle = $matched['title'] ?? $section->title;
            $newContent = $matched['content'] ?? $section->content;
        }

        $newContent = $this->enforceVerifiedSectionFacts($section->section_key, $newContent, $verifiedFacts);

        $section->update([
            'title' => $newTitle,
            'content' => $newContent,
            'is_user_edited' => false,
            'last_generated_mode' => $mode,
        ]);

        return $section->fresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function buildVerifiedFacts(Business $business): array
    {
        $business->loadMissing('files');

        $pdfs = [];
        $images = [];
        $logoUrl = null;

        foreach ($business->files as $file) {
            if ($file->file_type === 'pdf') {
                $pdfs[] = [
                    'filename' => $file->original_name,
                    'status' => $file->extraction_status,
                    'text' => $file->extracted_text ? mb_substr($file->extracted_text, 0, 8000) : null,
                ];
            } elseif ($file->file_type === 'logo') {
                $logoUrl = $file->public_url;
            } elseif ($file->file_type === 'image') {
                $images[] = [
                    'url' => $file->public_url,
                    'caption' => pathinfo($file->original_name, PATHINFO_FILENAME),
                ];
            }
        }

        $summary = $business->research_summary ?? [];

        return [
            'business_name' => $business->name,
            'city' => $business->city,
            'category' => $business->category,
            'description' => $business->description,
            'phone' => $business->phone,
            'email' => $business->email,
            'address' => $business->address,
            'owner_notes' => $business->owner_notes,
            'social_links' => array_filter([
                'website' => $business->website_url,
                'google_business' => $business->google_business_url,
                'instagram' => $business->instagram_url,
                'facebook' => $business->facebook_url,
                'linkedin' => $business->linkedin_url,
            ]),
            'logo_url' => $logoUrl,
            'gallery_images' => $images,
            'pdf_documents' => $pdfs,
            'research_snippets' => $summary['accessible_snippets'] ?? [],
            'research_note' => $summary['web_search_note'] ?? null,
        ];
    }

    /**
     * @param  array<string, mixed>  $verifiedFacts
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    private function tryAiFullGeneration(array $verifiedFacts): array
    {
        $provider = $this->aiManager->provider();
        if (! $provider->isConfigured()) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'No live AI API key configured. Generated using Demo Mode.',
            ];
        }

        $systemPrompt = <<<'PROMPT'
You are DemoSite, a factual business website builder.
GOLDEN RULE: Use ONLY facts explicitly present in VERIFIED BUSINESS DATA.
NEVER invent phone numbers, emails, street addresses, prices, opening hours, testimonials, ratings, awards, or unverified claims.
If pricing or services are not explicitly verified, leave items empty or omit them.

Return valid JSON matching this exact structure:
{
  "site_title": "string",
  "tagline": "string",
  "theme_config": { "primary_color": "#1f2937", "accent_color": "#2563eb" },
  "sections": [
    {
      "section_key": "hero",
      "title": "Hero",
      "is_visible": true,
      "content": { "badge": "string", "heading": "string", "subheading": "string", "cta_text": "string" }
    },
    {
      "section_key": "about",
      "title": "About Us",
      "is_visible": true,
      "content": { "heading": "string", "body": "string", "highlights": ["string"] }
    },
    {
      "section_key": "services",
      "title": "Products & Services",
      "is_visible": true,
      "content": { "heading": "string", "intro": "string", "items": [{ "name": "string", "description": "string" }] }
    },
    {
      "section_key": "pricing",
      "title": "Pricing",
      "is_visible": true,
      "content": { "heading": "string", "intro": "string", "items": [{ "name": "string", "price": "string", "note": "string" }] }
    },
    {
      "section_key": "gallery",
      "title": "Gallery",
      "is_visible": true,
      "content": { "heading": "string" }
    },
    {
      "section_key": "contact",
      "title": "Contact Us",
      "is_visible": true,
      "content": { "heading": "string", "note": "string" }
    },
    {
      "section_key": "location",
      "title": "Visit Us",
      "is_visible": true,
      "content": { "heading": "string", "note": "string" }
    }
  ]
}
PROMPT;

        $userPrompt = "VERIFIED BUSINESS DATA:\n".json_encode($verifiedFacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return $provider->generateJson($systemPrompt, $userPrompt);
    }

    /**
     * @param  array<string, mixed>  $verifiedFacts
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    private function tryAiSectionRegeneration(array $verifiedFacts, WebsiteSection $section, ?string $instruction): array
    {
        $provider = $this->aiManager->provider();
        if (! $provider->isConfigured()) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'No live AI API key configured. Regenerated using Demo Mode.',
            ];
        }

        $systemPrompt = <<<'PROMPT'
You are regenerating ONE section of a business website.
GOLDEN RULE: Use ONLY facts from VERIFIED BUSINESS DATA. Never invent phone numbers, addresses, prices, reviews, or unverified claims.
Return valid JSON: { "title": "string", "content": { ... } } preserving the expected keys for this section.
PROMPT;

        $userPrompt = json_encode([
            'section_key' => $section->section_key,
            'current_title' => $section->title,
            'current_content' => $section->content,
            'user_instruction' => $instruction ?: 'Improve clarity and polish using only verified facts.',
            'verified_business_data' => $verifiedFacts,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return $provider->generateJson($systemPrompt, (string) $userPrompt);
    }

    /**
     * Deterministic, zero-hallucination Demo Mode generator used when no API key is configured or API fails.
     *
     * @param  array<string, mixed>  $facts
     * @return array<string, mixed>
     */
    private function buildDemoPayload(array $facts, ?string $notice = null): array
    {
        $name = (string) $facts['business_name'];
        $city = (string) $facts['city'];
        $category = (string) ($facts['category'] ?: 'Local Business');
        $description = trim((string) ($facts['description'] ?: ''));
        $notes = trim((string) ($facts['owner_notes'] ?: ''));

        $pdfLines = $this->extractLinesFromPdfs($facts['pdf_documents'] ?? []);
        $allSourceLines = array_merge(
            $pdfLines,
            $notes !== '' ? preg_split('/\r?\n/', $notes) ?: [] : []
        );

        $pricingItems = [];
        $serviceItems = [];

        foreach ($allSourceLines as $line) {
            $clean = trim((string) $line);
            if ($clean === '' || mb_strlen($clean) < 3) {
                continue;
            }

            if (preg_match('/^(.*?)\s*[-:|]?\s*((?:Rs\.?|INR|₹|\$|USD|EUR)\s*\d[\d,.]*(?:\s*\/\s*\w+)?)$/iu', $clean, $m)) {
                $itemName = trim($m[1], " -:|•\t");
                if ($itemName !== '') {
                    $pricingItems[] = [
                        'name' => $itemName,
                        'price' => trim($m[2]),
                        'note' => 'Verified from uploaded document/notes',
                    ];
                    continue;
                }
            }

            if (count($serviceItems) < 6 && mb_strlen($clean) <= 140) {
                $serviceItems[] = [
                    'name' => mb_substr(trim($clean, " -•\t"), 0, 80),
                    'description' => '',
                ];
            }
        }

        if (empty($serviceItems) && $description !== '') {
            $serviceItems[] = [
                'name' => $category,
                'description' => $description,
            ];
        }

        $aboutBody = $description !== ''
            ? $description
            : "{$name} is a {$category} serving customers in {$city}.";

        if ($notes !== '') {
            $aboutBody .= "\n\n".$notes;
        }

        $highlights = array_values(array_filter([
            "Located in {$city}",
            $category !== '' ? "Category: {$category}" : null,
            ! empty($facts['pdf_documents']) ? 'Includes verified catalog / menu information' : null,
        ]));

        return [
            'site_title' => $name,
            'tagline' => "{$category} in {$city}",
            'theme_config' => [
                'primary_color' => '#1f2937',
                'accent_color' => '#2563eb',
                'demo_notice' => $notice,
            ],
            'sections' => [
                [
                    'section_key' => 'hero',
                    'title' => 'Hero',
                    'is_visible' => true,
                    'content' => [
                        'badge' => "{$category} • {$city}",
                        'heading' => $name,
                        'subheading' => $description !== '' ? $description : "Trusted {$category} in {$city}.",
                        'cta_text' => filled($facts['phone'] ?? null) ? 'Contact Us' : 'Explore Details',
                    ],
                ],
                [
                    'section_key' => 'about',
                    'title' => 'About Us',
                    'is_visible' => true,
                    'content' => [
                        'heading' => "About {$name}",
                        'body' => $aboutBody,
                        'highlights' => $highlights,
                    ],
                ],
                [
                    'section_key' => 'services',
                    'title' => 'Products & Services',
                    'is_visible' => ! empty($serviceItems),
                    'content' => [
                        'heading' => 'What We Offer',
                        'intro' => "Verified offerings from {$name}.",
                        'items' => $serviceItems,
                    ],
                ],
                [
                    'section_key' => 'pricing',
                    'title' => 'Pricing',
                    'is_visible' => ! empty($pricingItems),
                    'content' => [
                        'heading' => 'Verified Price List',
                        'intro' => 'Prices extracted directly from supplied business documents.',
                        'items' => $pricingItems,
                    ],
                ],
                [
                    'section_key' => 'gallery',
                    'title' => 'Gallery',
                    'is_visible' => ! empty($facts['gallery_images']),
                    'content' => [
                        'heading' => 'Photos',
                    ],
                ],
                [
                    'section_key' => 'contact',
                    'title' => 'Contact Us',
                    'is_visible' => true,
                    'content' => [
                        'heading' => "Get in Touch with {$name}",
                        'note' => 'Reach out using the verified contact details below.',
                    ],
                ],
                [
                    'section_key' => 'location',
                    'title' => 'Location',
                    'is_visible' => filled($facts['address'] ?? null) || filled($facts['social_links']['google_business'] ?? null),
                    'content' => [
                        'heading' => "Find Us in {$city}",
                        'note' => filled($facts['address'] ?? null) ? (string) $facts['address'] : "Serving {$city}.",
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rawSections
     * @param  array<string, mixed>  $facts
     * @return array<int, array<string, mixed>>
     */
    private function normalizeSections(array $rawSections, array $facts): array
    {
        $byKey = [];
        foreach ($rawSections as $sec) {
            if (is_array($sec) && isset($sec['section_key'])) {
                $byKey[(string) $sec['section_key']] = $sec;
            }
        }

        $orderedKeys = ['hero', 'about', 'services', 'pricing', 'gallery', 'contact', 'location'];
        $result = [];

        foreach ($orderedKeys as $key) {
            $sec = $byKey[$key] ?? null;
            if (! is_array($sec)) {
                continue;
            }

            $content = $this->enforceVerifiedSectionFacts($key, (array) ($sec['content'] ?? []), $facts);
            $isVisible = (bool) ($sec['is_visible'] ?? true);

            if ($key === 'gallery' && empty($facts['gallery_images'])) {
                $isVisible = false;
            }
            if ($key === 'pricing' && empty($content['items'])) {
                $isVisible = false;
            }
            if ($key === 'location' && blank($facts['address'] ?? null) && blank($facts['social_links']['google_business'] ?? null)) {
                $isVisible = false;
            }

            $result[] = [
                'section_key' => $key,
                'title' => (string) ($sec['title'] ?? ucfirst($key)),
                'is_visible' => $isVisible,
                'content' => $content,
            ];
        }

        return $result;
    }

    /**
     * Force deterministic verified fields (logo, gallery images, phone, email, address, links)
     * so neither AI nor Demo Mode can ever display unverified contacts or URLs.
     *
     * @param  array<string, mixed>  $content
     * @param  array<string, mixed>  $facts
     * @return array<string, mixed>
     */
    private function enforceVerifiedSectionFacts(string $key, array $content, array $facts): array
    {
        if ($key === 'hero') {
            $content['logo_url'] = $facts['logo_url'] ?? null;
        } elseif ($key === 'gallery') {
            $content['images'] = $facts['gallery_images'] ?? [];
        } elseif ($key === 'contact') {
            $content['phone'] = $facts['phone'] ?? null;
            $content['email'] = $facts['email'] ?? null;
            $content['address'] = $facts['address'] ?? null;
            $content['social_links'] = $facts['social_links'] ?? [];
        } elseif ($key === 'location') {
            $content['city'] = $facts['city'];
            $content['address'] = $facts['address'] ?? null;
            $content['google_business_url'] = $facts['social_links']['google_business'] ?? null;
        }

        return $content;
    }

    /**
     * @param  array<int, array<string, mixed>>  $pdfDocuments
     * @return array<int, string>
     */
    private function extractLinesFromPdfs(array $pdfDocuments): array
    {
        $lines = [];
        foreach ($pdfDocuments as $doc) {
            if (filled($doc['text'] ?? null)) {
                $split = preg_split('/\r?\n/', (string) $doc['text']) ?: [];
                foreach ($split as $line) {
                    $lines[] = $line;
                }
            }
        }

        return $lines;
    }
}