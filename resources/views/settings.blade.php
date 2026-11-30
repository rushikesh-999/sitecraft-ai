@extends('layouts.app')

@section('title', 'Settings | DemoSite')

@section('content')
<h2 class="fw-bold mb-1">AI &amp; Search Configuration</h2>
<p class="text-secondary mb-4">Secrets are read strictly from environment variables in <code>.env</code> and are never stored in code or displayed here.</p>

<div class="row g-4">
    <div class="col-md-6">
        <div class="sc-card p-4">
            <h5 class="fw-bold mb-3">LLM Provider</h5>
            <p class="mb-2"><strong>Active Provider:</strong> <code>{{ $provider }}</code></p>
            <p class="mb-2">
                <strong>Gemini API Key:</strong>
                @if($geminiConfigured)
                    <span class="badge bg-success">Configured</span> ({{ $geminiModel }})
                @else
                    <span class="badge bg-warning text-dark">Not Set (Demo Mode active)</span>
                @endif
            </p>
        
        </div>
    </div>
   
@endsection