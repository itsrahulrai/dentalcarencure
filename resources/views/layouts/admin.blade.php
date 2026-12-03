@php
    $adminSettings = \App\Models\Setting::allMap();
    $adminSiteName = $adminSettings['site_name'] ?? "Dental Care 'N' Cure";
    $adminLogoPath = $adminSettings['logo'] ?? 'images/logo.png';
    $adminFaviconPath = $adminSettings['favicon'] ?? 'images/favicon.ico';
    $unreadCount = \App\Models\Inquiry::where('is_read', false)->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ $adminSiteName }}</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset($adminFaviconPath) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        :root {
            --clinic-navy: #0a1628;
            --clinic-navy-light: #13233d;
            --clinic-blue: #0284c7;
            --clinic-cyan: #0ea5e9;
            --clinic-orange: #f97316;
            --clinic-orange-dark: #ea580c;
            --admin-bg: #f1f5f9;
            --admin-surface: #ffffff;
            --admin-border: #e2e8f0;
            --admin-text: #0f172a;
            --admin-muted: #64748b;
        }

        body {
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--clinic-navy);
            color: #cbd5e1;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            transition: transform 0.22s ease;
        }

        .sidebar-logo-wrap {
            padding: 16px 16px 12px;
        }

        .sidebar-logo-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        .sidebar-logo-card img {
            max-height: 44px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
        }

        .sidebar-nav {
            padding: 6px 14px 18px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-section {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 14px 10px 6px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 10px 14px;
            margin-bottom: 3px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13.5px;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 13.5px;
            color: #94a3b8;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.07);
        }

        .sidebar .nav-link:hover i {
            color: #ffffff;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            font-weight: 600;
            background: linear-gradient(135deg, var(--clinic-orange) 0%, var(--clinic-orange-dark) 100%);
            box-shadow: 0 6px 16px -4px rgba(249, 115, 22, 0.45);
        }

        .sidebar .nav-link.active i {
            color: #ffffff;
        }

        .sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 11.5px;
            color: #64748b;
        }

        /* Main Wrapper */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--admin-border);
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .topbar-title {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--admin-text);
            letter-spacing: -0.01em;
            margin: 0;
        }

        .live-site-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: all 0.15s ease;
        }

        .live-site-pill:hover {
            background: #fff7ed;
            border-color: #fb923c;
            color: #c2410c;
            box-shadow: 0 3px 8px rgba(249, 115, 22, 0.12);
        }

        .topbar-cache-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 9px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .topbar-cache-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #0369a1;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.10);
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 6px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--admin-border);
            transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .user-pill:hover,
        .user-pill[aria-expanded="true"] {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .user-pill::after {
            display: none !important;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: linear-gradient(135deg, var(--clinic-blue), var(--clinic-cyan));
            color: #fff;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .content-area {
            padding: 24px 28px 36px;
            flex: 1;
            max-width: 1460px;
            width: 100%;
        }

        /* Surfaces & Buttons */
        .card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--admin-border);
        }

        .btn-primary {
            background-color: var(--clinic-blue);
            border-color: var(--clinic-blue);
        }

        .btn-primary:hover {
            background-color: #0369a1;
            border-color: #0369a1;
        }

        .btn-orange {
            background: linear-gradient(135deg, var(--clinic-orange), var(--clinic-orange-dark));
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-orange:hover {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: #fff;
        }

        .btn {
            font-weight: 600;
            border-radius: 9px;
        }

        .nav-pills .nav-link.active {
            background-color: var(--clinic-blue);
        }

        .table > :not(caption) > * > * {
            padding: 0.85rem 1rem;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 22, 40, 0.55);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .main-wrapper { margin-left: 0; }
            .topbar, .content-area { padding-left: 16px; padding-right: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-logo-wrap">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo-card">
                <img src="{{ asset($adminLogoPath) }}" alt="{{ $adminSiteName }}">
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section pt-1">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-section">Communication</div>
            <a href="{{ route('admin.inquiries.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope-open-text"></i>
                <span>Inquiries</span>
                @if ($unreadCount > 0)
                    <span class="badge rounded-pill bg-danger ms-auto">{{ $unreadCount }} New</span>
                @endif
            </a>

            <div class="sidebar-section">Content</div>
            <a href="{{ route('admin.pages.index') }}" class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Pages</span>
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i>
                <span>Blogs</span>
            </a>
            <a href="{{ route('admin.patient-speaks.index') }}" class="nav-link {{ request()->routeIs('admin.patient-speaks.*') ? 'active' : '' }}">
                <i class="fa-solid fa-video"></i>
                <span>Patient Speaks</span>
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-doctor"></i>
                <span>Doctors / Team</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i>
                <span>Site Settings</span>
            </a>

            <div class="sidebar-section">Website</div>
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="nav-link">
                <i class="fa-solid fa-sitemap"></i>
                <span>Sitemap.xml</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0 mb-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; padding: 7px 12px; font-weight: 500;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
            <div class="d-flex align-items-center justify-content-between">
                <span>Clinic CMS</span>
                <span class="text-success"><i class="fa-solid fa-circle me-1" style="font-size: 7px;"></i>Online</span>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.cache.clear') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="topbar-cache-btn" title="Clear Laravel Cache">
                        <i class="fa-solid fa-broom text-primary"></i>
                        <span class="d-none d-sm-inline">Clear Cache</span>
                    </button>
                </form>
                <a href="{{ url('/') }}" target="_blank" class="live-site-pill d-none d-sm-inline-flex">
                    <span class="rounded-circle bg-success d-inline-block" style="width:7px;height:7px;"></span>
                    <span>Live Website</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-muted" style="font-size:10px;"></i>
                </a>
                @php
                    $adminName = auth()->user()->name ?? 'Admin';
                    $initials = collect(explode(' ', trim($adminName)))->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('') ?: 'A';
                @endphp
                <div class="dropdown">
                    <button type="button" class="user-pill dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
                        <span class="user-avatar">{{ $initials }}</span>
                        <div class="d-none d-md-block lh-1 text-start">
                            <div class="fw-bold text-dark" style="font-size:12.5px;">{{ $adminName }}</div>
                            <div class="text-muted" style="font-size:10.5px;">Administrator</div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-muted ms-1" style="font-size:10px;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2" style="min-width: 190px; border-radius: 12px; padding: 6px;">
                        <li>
                            <a class="dropdown-item rounded-2 py-2 small fw-semibold" href="{{ route('admin.settings.index') }}">
                                <i class="fa-solid fa-sliders me-2 text-primary"></i>Site Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 small fw-semibold" href="{{ route('admin.settings.index') }}#change-password">
                                <i class="fa-solid fa-key me-2 text-warning"></i>Change Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 py-2 small fw-semibold text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>
    </div>

    {{-- Floating Toast Notifications --}}
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
        @if (session('success'))
            <div class="toast align-items-center border-0 shadow-lg admin-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" style="background:#0a1628;color:#fff;border-left:4px solid #10b981 !important;border-radius:10px;">
                <div class="d-flex align-items-center px-3 py-2">
                    <i class="fa-solid fa-circle-check text-success me-2 fs-6"></i>
                    <div class="toast-body px-1 py-2 small fw-medium">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="toast align-items-center border-0 shadow-lg admin-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000" style="background:#0a1628;color:#fff;border-left:4px solid #ef4444 !important;border-radius:10px;">
                <div class="d-flex align-items-center px-3 py-2">
                    <i class="fa-solid fa-triangle-exclamation text-danger me-2 fs-6"></i>
                    <div class="toast-body px-1 py-2 small fw-medium">{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="toast align-items-center border-0 shadow-lg admin-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="6000" style="background:#0a1628;color:#fff;border-left:4px solid #ef4444 !important;border-radius:10px;">
                <div class="d-flex align-items-start px-3 py-2">
                    <i class="fa-solid fa-circle-exclamation text-danger me-2 mt-2 fs-6"></i>
                    <div class="toast-body px-1 py-2 small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto mt-1" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        (function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!toggle || !sidebar || !backdrop) return;

            const closeMenu = () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            };
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', closeMenu);
        })();

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.admin-toast').forEach(function (el) {
                new bootstrap.Toast(el).show();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
