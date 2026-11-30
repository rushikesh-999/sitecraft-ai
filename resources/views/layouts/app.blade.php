<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DemoSite')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --ds-sidebar: #1f2937;
            --ds-sidebar-hover: #374151;
            --ds-accent: #2563eb;
            --ds-accent-dark: #1d4ed8;
            --ds-bg: #f8fafc;
        }

        body {
            background: var(--ds-bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #111827;
        }

        .sidebar {
            background: var(--ds-sidebar);
            min-height: 100vh;
            color: #ffffff;
            padding: 24px 16px;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                min-height: auto;
                padding: 16px;
            }
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.2px;
            margin-bottom: 28px;
            display: block;
            color: #ffffff;
            text-decoration: none;
            padding: 0 12px;
        }

        .sidebar .nav-link {
            color: #d1d5db;
            padding: 10px 12px;
            margin-bottom: 4px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: var(--ds-sidebar-hover);
            color: #ffffff;
        }

        .main-content {
            padding: 28px 32px;
        }

        @media (max-width: 767.98px) {
            .main-content {
                padding: 18px 14px;
            }
        }

        .sc-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }

        .btn-sc {
            background: var(--ds-accent);
            border-color: var(--ds-accent);
            color: #ffffff;
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 16px;
        }

        .btn-sc:hover,
        .btn-sc:focus {
            background: var(--ds-accent-dark);
            border-color: var(--ds-accent-dark);
            color: #ffffff;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            border-color: #d1d5db;
            padding: 8px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--ds-accent);
            box-shadow: 0 0 0 0.18rem rgba(37, 99, 235, 0.15);
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar">
            <a href="{{ route('dashboard') }}" class="brand">DemoSite</a>

            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('businesses.create') }}" class="nav-link {{ request()->routeIs('businesses.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> Create Website
                </a>
                <a href="{{ route('websites.index') }}" class="nav-link {{ request()->routeIs('websites.index') ? 'active' : '' }}">
                    <i class="bi bi-globe2"></i> My Websites
                </a>
                <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </nav>

            <div class="mt-4 pt-3 border-top border-secondary small text-white-50 px-2">
                <div>AI Mode</div>
                @if(config('services.ai.provider') === 'gemini' && filled(config('services.ai.gemini.api_key')))
                    <span class="badge bg-success mt-1">Gemini Live</span>
                @elseif(config('services.ai.provider') === 'openai' && filled(config('services.ai.openai.api_key')))
                    <span class="badge bg-success mt-1">OpenAI Live</span>
                @else
                    <span class="badge bg-secondary mt-1">Demo Mode (No API Key)</span>
                @endif
            </div>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div class="fw-semibold mb-1">Please fix the highlighted errors:</div>
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                const label = form.getAttribute('data-loading') || 'Processing...';
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>' + label;
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>