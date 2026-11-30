<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Website;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalWebsites = Website::count();
        $publishedWebsites = Website::where('status', Website::STATUS_PUBLISHED)->count();
        $draftWebsites = Website::where('status', Website::STATUS_DRAFT)->count();

        $websites = Website::with('business')
            ->latest()
            ->get();

        $pendingBusinesses = Business::doesntHave('websites')
            ->latest()
            ->get();

        return view('dashboard', [
            'totalWebsites' => $totalWebsites,
            'publishedWebsites' => $publishedWebsites,
            'draftWebsites' => $draftWebsites,
            'websites' => $websites,
            'pendingBusinesses' => $pendingBusinesses,
        ]);
    }

    public function websites(): View
    {
        $websites = Website::with(['business', 'sections'])
            ->latest()
            ->get();

        $pendingBusinesses = Business::doesntHave('websites')
            ->latest()
            ->get();

        return view('websites.index', [
            'websites' => $websites,
            'pendingBusinesses' => $pendingBusinesses,
        ]);
    }

    public function settings(): View
    {
        $provider = (string) config('services.ai.provider', 'gemini');
        $geminiConfigured = filled(config('services.ai.gemini.api_key'));
        $openaiConfigured = filled(config('services.ai.openai.api_key'));
        $serperConfigured = filled(config('services.web_search.serper_api_key'));

        return view('settings', [
            'provider' => $provider,
            'geminiModel' => config('services.ai.gemini.model'),
            'openaiModel' => config('services.ai.openai.model'),
            'geminiConfigured' => $geminiConfigured,
            'openaiConfigured' => $openaiConfigured,
            'serperConfigured' => $serperConfigured,
        ]);
    }
}