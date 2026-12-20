@extends('layouts.app')

@section('title', 'Settings | DemoSite')

@section('content')
<div class="mb-4 ds-reveal">
    <h2 class="fw-bold mb-1">AI &amp; Search Configuration</h2>
    <p class="text-secondary mb-0">Secrets are read strictly from environment variables in <code>.env</code> and are never stored in code or displayed here.</p>
</div>

<div class="row g-4">
    <div class="col-md-6 ds-reveal" data-delay="60">
        <div class="sc-card sc-card-hover p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="stat-icon" style="background: rgba(79,70,229,0.1); color:#4f46e5;">
                        <i class="bi bi-cpu"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0">LLM Provider</h5>
                        <div class="small text-secondary">Active: <code>{{ $provider }}</code></div>
                    </div>
                </div>
                @if(($provider === 'gemini' && $geminiConfigured) || ($provider === 'openai' && $openaiConfigured))
                    <span class="badge rounded-pill badge-soft-success px-3 py-1">Live</span>
                @else
                    <span class="badge rounded-pill badge-soft-warning px-3 py-1">Demo Mode</span>
                @endif
            </div>

            <div class="vstack gap-3 pt-2 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold small">Gemini API Key</div>
                        <div class="text-secondary" style="font-size:12px;">Model: <code>{{ $geminiModel ?: 'default' }}</code></div>
                    </div>
                    @if($geminiConfigured)
                        <span class="badge rounded-pill badge-soft-success px-3 py-1"><i class="bi bi-check-circle me-1"></i>Configured</span>
                    @else
                        <span class="badge rounded-pill badge-soft-warning px-3 py-1">Not Set</span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold small">OpenAI API Key</div>
                        <div class="text-secondary" style="font-size:12px;">Model: <code>{{ $openaiModel ?: 'default' }}</code></div>
                    </div>
                    @if($openaiConfigured)
                        <span class="badge rounded-pill badge-soft-success px-3 py-1"><i class="bi bi-check-circle me-1"></i>Configured</span>
                    @else
                        <span class="badge rounded-pill badge-soft-slate px-3 py-1">Not Set</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 ds-reveal" data-delay="120">
        <div class="sc-card sc-card-hover p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="stat-icon" style="background: rgba(6,182,212,0.12); color:#0891b2;">
                        <i class="bi bi-search"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0">Web Research</h5>
                        <div class="small text-secondary">External fact verification</div>
                    </div>
                </div>
                @if($serperConfigured)
                    <span class="badge rounded-pill badge-soft-success px-3 py-1">Enabled</span>
                @else
                    <span class="badge rounded-pill badge-soft-slate px-3 py-1">Optional</span>
                @endif
            </div>

            <div class="pt-2 border-top">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="fw-semibold small">Serper API Key</div>
                    @if($serperConfigured)
                        <span class="badge rounded-pill badge-soft-success px-3 py-1"><i class="bi bi-check-circle me-1"></i>Configured</span>
                    @else
                        <span class="badge rounded-pill badge-soft-slate px-3 py-1">Not Set</span>
                    @endif
                </div>
                <p class="small text-secondary mb-0">Add <code>SERPER_API_KEY</code> in your <code>.env</code> file to enrich business research with live Google search results.</p>
            </div>
        </div>
    </div>

    <div class="col-12 ds-reveal" data-delay="180">
        <div class="sc-card p-4" style="background: linear-gradient(135deg, rgba(79,70,229,0.04), rgba(124,58,237,0.06)); border-color: rgba(79,70,229,0.14);">
            <div class="d-flex align-items-start gap-3">
                <span class="stat-icon flex-shrink-0" style="background: rgba(16,185,129,0.14); color:#059669;">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-1">Security &amp; Golden Rule Notice</h6>
                    <p class="small text-secondary mb-0">API keys remain strictly server-side in your local <code>.env</code> file. When no API key is configured, DemoSite safely runs in deterministic <strong>Demo Mode</strong> so you can design, preview, and publish websites using only your verified business inputs.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
