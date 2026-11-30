<?php

namespace App\Http\Controllers;

use App\Models\Website;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function show(string $slug): View
    {
        $website = Website::with(['business', 'sections'])
            ->where('slug', $slug)
            ->firstOrFail();

        if (! $website->isPublished()) {
            abort(404);
        }

        return view('sites.public', [
            'website' => $website,
        ]);
    }
}