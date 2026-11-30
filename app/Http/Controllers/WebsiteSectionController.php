<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\WebsiteGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WebsiteSectionController extends Controller
{
    public function __construct(
        private readonly WebsiteGeneratorService $generatorService,
    ) {
    }

    public function update(Request $request, Website $website, WebsiteSection $section): RedirectResponse
    {
        if ($section->website_id !== $website->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'is_visible' => ['nullable', 'boolean'],
            'content' => ['nullable', 'array'],
        ]);

        $existingContent = $section->content ?? [];
        $incomingContent = $validated['content'] ?? [];

        foreach ($incomingContent as $key => $value) {
            if ($key === 'highlights_text') {
                $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $value) ?: [])));
                $existingContent['highlights'] = $lines;
            } elseif ($key === 'items_text') {
                $existingContent['items'] = $this->parseItemsLines($section->section_key, (string) $value);
            } else {
                $existingContent[$key] = $value;
            }
        }

        $section->update([
            'title' => $validated['title'],
            'is_visible' => $request->boolean('is_visible', true),
            'content' => $existingContent,
            'is_user_edited' => true,
        ]);

        return redirect()
            ->route('websites.show', $website)
            ->with('success', "Section '{$section->title}' updated and marked as manually edited.");
    }

    public function regenerate(Request $request, Website $website, WebsiteSection $section): RedirectResponse
    {
        if ($section->website_id !== $website->id) {
            abort(404);
        }

        $instruction = $request->input('instruction');
        $this->generatorService->regenerateSection(
            $website,
            $section,
            is_string($instruction) ? trim($instruction) : null
        );

        return redirect()
            ->route('websites.show', $website)
            ->with('success', "Section '{$section->title}' regenerated.");
    }

    /**
     * Parse "Name | Description" or "Name | Price | Note" lines from textarea editing.
     *
     * @return array<int, array<string, string>>
     */
    private function parseItemsLines(string $sectionKey, string $raw): array
    {
        $lines = preg_split('/\r?\n/', $raw) ?: [];
        $items = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $trimmed));
            if ($sectionKey === 'pricing') {
                $items[] = [
                    'name' => $parts[0] ?? '',
                    'price' => $parts[1] ?? '',
                    'note' => $parts[2] ?? '',
                ];
            } else {
                $items[] = [
                    'name' => $parts[0] ?? '',
                    'description' => $parts[1] ?? '',
                ];
            }
        }

        return $items;
    }
}