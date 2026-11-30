<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\BusinessResearchService;
use App\Services\WebsiteGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WebsiteGenerationController extends Controller
{
    public function __construct(
        private readonly BusinessResearchService $researchService,
        private readonly WebsiteGeneratorService $generatorService,
    ) {
    }

    public function research(Business $business): RedirectResponse
    {
        $summary = $this->researchService->run($business);

        $message = ! empty($summary['conflicts']) || ! empty($summary['disambiguation_candidates'])
            ? 'Research finished. Please review and confirm the flagged conflicts or matching businesses below.'
            : 'Research completed using verified sources.';

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', $message);
    }

    public function resolveClarifications(Request $request, Business $business): RedirectResponse
    {
        $resolved = $request->input('resolved', []);
        $selectedCandidate = $request->input('selected_candidate');

        $this->researchService->resolveClarifications(
            $business,
            is_array($resolved) ? $resolved : [],
            $selectedCandidate !== null ? (string) $selectedCandidate : null
        );

        return redirect()
            ->route('businesses.show', $business)
            ->with('success', 'Clarifications confirmed and saved to your business profile.');
    }

    public function generate(Request $request, Business $business): RedirectResponse
    {
        $overwriteEdited = $request->boolean('overwrite_edited', false);
        $website = $this->generatorService->generateWebsite($business, $overwriteEdited);

        $modeLabel = $website->generation_mode === 'ai'
            ? 'Website generated using live AI!'
            : 'Website generated in Demo Mode (no live AI key configured or API unavailable).';

        return redirect()
            ->route('websites.show', $website)
            ->with('success', $modeLabel);
    }
}