<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Services\WebsiteGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function __construct(
        private readonly WebsiteGeneratorService $generatorService,
    ) {
    }

    public function show(Website $website): View
    {
        $website->load(['business.files', 'sections']);

        return view('websites.show', [
            'website' => $website,
        ]);
    }

    public function update(Request $request, Website $website): RedirectResponse
    {
        $rawSlug = Str::slug((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:160',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('websites', 'slug')->ignore($website->id),
            ],
            'primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $theme = $website->theme_config ?? [];
        if (filled($validated['primary_color'] ?? null)) {
            $theme['primary_color'] = $validated['primary_color'];
        }
        if (filled($validated['accent_color'] ?? null)) {
            $theme['accent_color'] = $validated['accent_color'];
        }

        $website->update([
            'title' => $validated['title'],
            'tagline' => $validated['tagline'] ?? null,
            'slug' => $validated['slug'],
            'theme_config' => $theme,
        ]);

        return redirect()
            ->route('websites.show', $website)
            ->with('success', 'Website settings updated.');
    }

    public function regenerate(Request $request, Website $website): RedirectResponse
    {
        $overwriteEdited = $request->boolean('overwrite_edited', false);
        $this->generatorService->generateWebsite($website->business, $overwriteEdited);

        $message = $overwriteEdited
            ? 'Entire website regenerated (including previously edited sections).'
            : 'Website regenerated while preserving your manually edited sections.';

        return redirect()
            ->route('websites.show', $website)
            ->with('success', $message);
    }

    public function publish(Website $website): RedirectResponse
    {
        if (blank($website->slug)) {
            $website->slug = Website::generateUniqueSlug($website->title, $website->business?->city, $website->id);
        }

        $website->update([
            'slug' => $website->slug,
            'status' => Website::STATUS_PUBLISHED,
            'published_at' => $website->published_at ?? now(),
        ]);

        return redirect()
            ->route('websites.show', $website)
            ->with('success', 'Website published! Public URL is now live.');
    }

    public function unpublish(Website $website): RedirectResponse
    {
        $website->update([
            'status' => Website::STATUS_DRAFT,
        ]);

        return redirect()
            ->route('websites.show', $website)
            ->with('success', 'Website unpublished and moved back to Draft.');
    }
    public function destroy(Request $request, Website $website): RedirectResponse
    {
        $websiteTitle = $website->title;
        $websiteId = $website->id;
        $website->delete();

        $previousPath = (string) parse_url((string) url()->previous(), PHP_URL_PATH);
        $target = ($previousPath === "/websites/{$websiteId}")
            ? redirect()->route('websites.index')
            : redirect()->back();

        return $target->with('success', "Website '{$websiteTitle}' was deleted.");
    }
}