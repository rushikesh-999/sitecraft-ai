<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiteCraft Ai')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --ds-sidebar: #0b1120;
            --ds-sidebar-elevated: #111a2e;
            --ds-sidebar-hover: rgba(99, 102, 241, 0.14);
            --ds-accent: #4f46e5;
            --ds-accent-2: #7c3aed;
            --ds-accent-dark: #4338ca;
            --ds-accent-soft: rgba(79, 70, 229, 0.08);
            --ds-bg: #f4f6fb;
            --ds-surface: #ffffff;
            --ds-ink: #0f172a;
            --ds-muted: #64748b;
            --ds-border: rgba(15, 23, 42, 0.08);
            --ds-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03);
            --ds-shadow-md: 0 10px 30px -10px rgba(15, 23, 42, 0.12), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
            --ds-shadow-lg: 0 24px 48px -16px rgba(79, 70, 229, 0.22);
            --ds-radius: 16px;
            --ds-radius-sm: 10px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at 92% 4%, rgba(124, 58, 237, 0.07), transparent 34%),
                radial-gradient(circle at 18% 92%, rgba(79, 70, 229, 0.05), transparent 32%),
                var(--ds-bg);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--ds-ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .brand, .display-font {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.025em;
        }

        /* Top Scroll Progress Indicator */
        .ds-scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--ds-accent), var(--ds-accent-2), #06b6d4);
            z-index: 2000;
            transition: width 0.08s linear;
        }

        /* App Shell */
        .ds-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 268px;
            flex-shrink: 0;
            background:
                radial-gradient(circle at 15% 0%, rgba(99, 102, 241, 0.22), transparent 46%),
                radial-gradient(circle at 85% 100%, rgba(124, 58, 237, 0.16), transparent 42%),
                var(--ds-sidebar);
            color: #e2e8f0;
            padding: 24px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 1020;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            padding: 6px 10px;
            margin-bottom: 28px;
            transition: opacity 0.2s ease;
        }

        .brand:hover {
            color: #ffffff;
            opacity: 0.92;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 55%, #06b6d4 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            box-shadow: 0 8px 20px -6px rgba(99, 102, 241, 0.7);
            flex-shrink: 0;
        }

        .sidebar-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0 12px;
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 11px 14px;
            margin-bottom: 6px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            position: relative;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            border: 1px solid transparent;
        }

        .sidebar .nav-link i {
            font-size: 17px;
            color: #94a3b8;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: var(--ds-sidebar-hover);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar .nav-link:hover i {
            color: #a5b4fc;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.92), rgba(124, 58, 237, 0.92));
            color: #ffffff;
            box-shadow: 0 10px 24px -10px rgba(79, 70, 229, 0.8);
            border-color: rgba(255, 255, 255, 0.14);
        }

        .sidebar .nav-link.active i {
            color: #ffffff;
        }

        .sidebar-status-card {
            margin-top: auto;
            padding: 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            position: relative;
        }

        .status-dot.live {
            background: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
            animation: pulseLive 2s infinite;
        }

        .status-dot.demo {
            background: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.18);
        }

        @keyframes pulseLive {
            0%, 100% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25); }
            50% { box-shadow: 0 0 0 7px rgba(16, 185, 129, 0.05); }
        }

        /* Mobile Topbar */
        .mobile-topbar {
            display: none;
            background: var(--ds-sidebar);
            color: #fff;
            padding: 12px 16px;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 32px 40px 56px;
            max-width: 1440px;
            margin: 0 auto;
            width: 100%;
        }

        /* Cards */
        .sc-card {
            background: var(--ds-surface);
            border: 1px solid var(--ds-border);
            border-radius: var(--ds-radius);
            box-shadow: var(--ds-shadow-sm);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.28s ease;
        }

        .sc-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: var(--ds-shadow-md);
            border-color: rgba(79, 70, 229, 0.2);
        }

        /* Hero Banner */
        .ds-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 36px 40px;
            color: #ffffff;
            background:
                radial-gradient(circle at 86% 18%, rgba(56, 189, 248, 0.32), transparent 36%),
                radial-gradient(circle at 18% 92%, rgba(168, 85, 247, 0.35), transparent 40%),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 52%, #312e81 100%);
            box-shadow: 0 24px 50px -20px rgba(15, 23, 42, 0.45);
        }

        .ds-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.65), transparent);
            pointer-events: none;
        }

        .ds-hero > * {
            position: relative;
            z-index: 1;
        }

        .ds-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #e0e7ff;
            backdrop-filter: blur(8px);
        }

        /* Buttons */
        .btn-sc {
            background: linear-gradient(135deg, var(--ds-accent) 0%, var(--ds-accent-2) 100%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border-radius: var(--ds-radius-sm);
            font-weight: 600;
            font-size: 14px;
            padding: 10px 20px;
            box-shadow: 0 8px 20px -8px rgba(79, 70, 229, 0.6);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-sc:hover,
        .btn-sc:focus {
            background: linear-gradient(135deg, var(--ds-accent-dark) 0%, #6d28d9 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -10px rgba(79, 70, 229, 0.7);
            filter: brightness(1.03);
        }

        .btn-sc-white {
            background: #ffffff;
            color: #1e1b4b;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--ds-radius-sm);
            font-weight: 700;
            font-size: 14px;
            padding: 11px 22px;
            box-shadow: 0 12px 26px -10px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-sc-white:hover {
            background: #f8fafc;
            color: #312e81;
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -10px rgba(0, 0, 0, 0.42);
        }

        .btn-outline-secondary,
        .btn-outline-success,
        .btn-outline-danger,
        .btn-outline-warning {
            border-radius: var(--ds-radius-sm);
            font-weight: 500;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-outline-secondary:hover,
        .btn-outline-success:hover,
        .btn-outline-danger:hover {
            transform: translateY(-1px);
        }

        /* Forms */
        .form-control,
        .form-select {
            border-radius: var(--ds-radius-sm);
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
            font-size: 14px;
            background-color: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--ds-accent);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        .form-label {
            font-size: 13px;
            color: #334155;
            margin-bottom: 6px;
        }

        /* Alerts */
        .ds-alert {
            border: none;
            border-radius: 14px;
            box-shadow: var(--ds-shadow-sm);
            padding: 14px 18px;
        }

        /* Stat Icons */
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Modern Nav Pills */
        .nav-pills.ds-pills {
            background: #e2e8f0;
            padding: 5px;
            border-radius: 14px;
            display: inline-flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .nav-pills.ds-pills .nav-link {
            color: #475569;
            font-weight: 600;
            font-size: 13.5px;
            border-radius: 10px;
            padding: 9px 16px;
            transition: all 0.2s ease;
        }

        .nav-pills.ds-pills .nav-link.active {
            background: #ffffff;
            color: var(--ds-ink);
            box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.15);
        }

        /* Tables */
        .table.ds-table thead th {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid var(--ds-border);
            padding: 14px 18px;
        }

        .table.ds-table tbody td {
            padding: 16px 18px;
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            vertical-align: middle;
        }

        .table.ds-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table.ds-table tbody tr:hover {
            background-color: #f8faff;
        }

        .table.ds-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge-soft-success {
            background: rgba(16, 185, 129, 0.12);
            color: #047857;
            font-weight: 600;
        }

        .badge-soft-warning {
            background: rgba(245, 158, 11, 0.14);
            color: #b45309;
            font-weight: 600;
        }

        .badge-soft-indigo {
            background: rgba(79, 70, 229, 0.1);
            color: #4338ca;
            font-weight: 600;
        }

        .badge-soft-slate {
            background: rgba(100, 116, 139, 0.12);
            color: #475569;
            font-weight: 600;
        }

        /* Scroll Reveal Animations */
        .ds-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .ds-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .ds-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
            .status-dot.live {
                animation: none;
            }
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .ds-shell {
                flex-direction: column;
            }
            .mobile-topbar {
                display: flex;
            }
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                transform: translateX(-100%);
                transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
                z-index: 1050;
            }
            .sidebar.open {
                transform: translateX(0);
                box-shadow: 24px 0 48px rgba(0, 0, 0, 0.35);
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.55);
                backdrop-filter: blur(2px);
                z-index: 1040;
            }
            .sidebar-backdrop.open {
                display: block;
            }
            .main-content {
                padding: 20px 16px 40px;
            }
            .ds-hero {
                padding: 26px 22px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="ds-scroll-progress" id="dsScrollProgress"></div>

<div class="mobile-topbar">
    <a href="{{ route('dashboard') }}" class="brand mb-0 p-0">
        <span class="brand-mark"><i class="bi bi-stars"></i></span>
        <span>SiteCraft Ai</span>
    </a>
    <button type="button" class="btn btn-sm btn-outline-light border-opacity-25 rounded-3" id="sidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
    </button>
</div>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="ds-shell">
    <aside class="sidebar" id="dsSidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark"><i class="bi bi-stars"></i></span>
            <span>SiteCraft Ai</span>
        </a>

        <div class="sidebar-label">Workspace</div>
        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('businesses.create') }}" class="nav-link {{ request()->routeIs('businesses.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Create Website
            </a>
            <a href="{{ route('websites.index') }}" class="nav-link {{ request()->routeIs('websites.index') ? 'active' : '' }}">
                <i class="bi bi-globe2"></i> My Websites
            </a>
            <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}">
                <i class="bi bi-sliders2"></i> Settings
            </a>
        </nav>

        <div class="sidebar-status-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small fw-semibold text-white-50">AI Engine</span>
                @if(config('services.ai.provider') === 'gemini' && filled(config('services.ai.gemini.api_key')))
                    <span class="badge rounded-pill bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-2 py-1">
                        <span class="status-dot live"></span>Live
                    </span>
                @elseif(config('services.ai.provider') === 'openai' && filled(config('services.ai.openai.api_key')))
                    <span class="badge rounded-pill bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-2 py-1">
                        <span class="status-dot live"></span>Live
                    </span>
                @else
                    <span class="badge rounded-pill bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 px-2 py-1">
                        <span class="status-dot demo"></span>Demo
                    </span>
                @endif
            </div>
            <div class="small text-white fw-semibold">
                @if(config('services.ai.provider') === 'gemini' && filled(config('services.ai.gemini.api_key')))
                    Gemini Live Mode
                @elseif(config('services.ai.provider') === 'openai' && filled(config('services.ai.openai.api_key')))
                    OpenAI Live Mode
                @else
                    Demo Mode (No API Key)
                @endif
            </div>
            <div class="text-white-50 mt-1" style="font-size: 11.5px;">Verified facts only &middot; Zero hallucination</div>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success ds-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning ds-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>{{ session('warning') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger ds-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-x-circle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger ds-alert mb-4" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Please fix the highlighted errors:</div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        // Loading buttons on form submit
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

        // Mobile sidebar drawer
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('dsSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (toggle && sidebar && backdrop) {
            const closeMenu = function () {
                sidebar.classList.remove('open');
                backdrop.classList.remove('open');
            };
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('open');
            });
            backdrop.addEventListener('click', closeMenu);
        }

        // Scroll progress bar
        const progress = document.getElementById('dsScrollProgress');
        if (progress) {
            window.addEventListener('scroll', function () {
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const pct = docHeight > 0 ? Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100)) : 0;
                progress.style.width = pct + '%';
            }, { passive: true });
        }

        // Scroll reveal observer
        const reveals = document.querySelectorAll('.ds-reveal');
        if ('IntersectionObserver' in window && reveals.length) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay') || '0';
                        entry.target.style.transitionDelay = delay + 'ms';
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
            reveals.forEach(function (el) { observer.observe(el); });
        } else {
            reveals.forEach(function (el) { el.classList.add('is-visible'); });
        }

        // Animated counters
        document.querySelectorAll('[data-count]').forEach(function (el) {
            const target = parseInt(el.getAttribute('data-count'), 10);
            if (isNaN(target) || target === 0) return;
            const duration = 650;
            const start = performance.now();
            const step = function (now) {
                const t = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = Math.round(eased * target);
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
