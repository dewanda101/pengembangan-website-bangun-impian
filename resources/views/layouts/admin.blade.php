<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - BangunImpian Surabaya</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/50/ffffff/home.png">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Accessibility Suite -->
    <link rel="stylesheet" href="{{ asset('css/accessibility.css') }}">

    <style>
        :root {
            --primary: #0e1b2e;
            --primary-mid: #162a45;
            --primary-light: #1f3a5f;
            --accent: #b8943f;
            --accent-light: #e6c875;
            --bg-body: #f8f9fa;
            --bg-surface: #ffffff;
            --text-dark: #1a1a1a;
            --text-muted: #5a6a80;
            --border-color: #e2e8f0;
            --sidebar-width: 260px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            min-height: 100vh;
            margin: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease-in-out;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #ffffff;
        }

        .sidebar-brand-badge {
            width: 38px;
            height: 38px;
            background: var(--accent);
            color: #000000;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.15rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-brand-text {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .sidebar-brand-text span {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--accent-light);
        }

        .sidebar-nav {
            padding: 1.25rem 0.75rem;
            flex-grow: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .nav-section-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.45);
            padding: 0.5rem 0.75rem 0.25rem;
            margin-top: 0.5rem;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.85rem;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar-nav-link i.nav-icon {
            width: 20px;
            font-size: 1rem;
            text-align: center;
            color: var(--accent-light);
            transition: color 0.2s ease;
        }

        .sidebar-nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.07);
        }

        .sidebar-nav-link.active {
            color: #ffffff;
            background: var(--primary-mid);
            border-left: 4px solid var(--accent);
        }

        .sidebar-nav-link.active i.nav-icon {
            color: var(--accent);
        }

        .sidebar-badge {
            margin-left: auto;
            background: #b91c1c;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.2rem 0.55rem;
            border-radius: 12px;
        }

        .sidebar-user {
            padding: 1rem 1.25rem;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            overflow: hidden;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent);
            color: #000000;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .user-details {
            overflow: hidden;
            line-height: 1.3;
        }

        .user-name {
            font-size: 0.88rem;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .logout-btn {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            padding: 0.4rem;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }

        .logout-btn:hover {
            color: #ff6b6b;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Main Content Container */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
        }

        /* Top Navbar */
        .admin-topbar {
            height: 64px;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .mobile-sidebar-toggle {
            display: none;
            background: none;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-dark);
            padding: 0.45rem 0.65rem;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .page-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.88rem;
            color: var(--text-muted);
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .page-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .page-breadcrumb a:hover {
            color: var(--accent);
        }

        .page-breadcrumb .active {
            color: var(--text-dark);
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-web-preview {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            background: #eef2f6;
            border: 1px solid #d0d7de;
            padding: 0.45rem 0.85rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-web-preview:hover {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        /* Content Area */
        .admin-content-area {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Standardized Cards */
        .admin-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .admin-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .admin-card-header h2,
        .admin-card-header h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-card-body {
            padding: 1.5rem;
        }

        /* Buttons Standard */
        .btn-brand {
            background: var(--primary);
            color: #ffffff;
            font-weight: 600;
            border: 1px solid var(--primary);
            padding: 0.55rem 1.15rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-brand:hover {
            background: var(--primary-mid);
            color: #ffffff;
            border-color: var(--primary-mid);
        }

        .btn-brand-accent {
            background: var(--accent);
            color: #000000;
            font-weight: 700;
            border: 1px solid var(--accent);
            padding: 0.55rem 1.15rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-brand-accent:hover {
            background: var(--accent-light);
            color: #000000;
        }

        /* Backdrop for Mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1030;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .mobile-sidebar-toggle {
                display: flex;
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .admin-content-area {
                padding: 1.25rem 1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <a href="#admin-main-content" class="skip-to-content">Loncat ke konten utama</a>

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" tabindex="-1" aria-hidden="true"></div>

    <!-- Admin Sidebar -->
    <aside id="adminSidebar" class="admin-sidebar" aria-label="Menu Navigasi Administrator">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-badge" aria-hidden="true">BI</div>
            <div class="sidebar-brand-text">
                BangunImpian
                <span>Panel Administrasi</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}">
                <i class="fas fa-gauge-high nav-icon" aria-hidden="true"></i>
                <span>Ringkasan Dashboard</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('admin.pesanan.*') ? 'page' : 'false' }}">
                <i class="fas fa-file-invoice-dollar nav-icon" aria-hidden="true"></i>
                <span>Transaksi Pesanan</span>
                @php
                    $pendingOrderCount = \App\Models\Pesanan::where('status', 'menunggu_verifikasi')->count();
                @endphp
                @if($pendingOrderCount > 0)
                    <span class="sidebar-badge" style="background:#eab308;color:#000;" title="{{ $pendingOrderCount }} pesanan perlu verifikasi">{{ $pendingOrderCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.kontak.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('admin.kontak.*') ? 'page' : 'false' }}">
                <i class="fas fa-inbox nav-icon" aria-hidden="true"></i>
                <span>Pesan Kontak Masuk</span>
                @php
                    $unreadCount = \App\Models\Kontak::where('status', 'baru')->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="sidebar-badge" title="{{ $unreadCount }} pesan baru">{{ $unreadCount }}</span>
                @endif
            </a>

            <div class="nav-section-title">Kelola Konten</div>

            <a href="{{ route('admin.portfolio.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('admin.portfolio.*') ? 'page' : 'false' }}">
                <i class="fas fa-city nav-icon" aria-hidden="true"></i>
                <span>Galeri Portofolio</span>
            </a>

            <a href="{{ route('admin.layanan.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}"
               aria-current="{{ request()->routeIs('admin.layanan.*') ? 'page' : 'false' }}">
                <i class="fas fa-layer-group nav-icon" aria-hidden="true"></i>
                <span>Layanan Konstruksi</span>
            </a>

            <div class="nav-section-title">Akses Luar</div>

            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="sidebar-nav-link">
                <i class="fas fa-arrow-up-right-from-square nav-icon" aria-hidden="true"></i>
                <span>Kunjungi Website</span>
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="user-info">
                <div class="user-avatar" aria-hidden="true">
                    {{ substr(Auth::user()->name ?? 'Admin', 0, 1) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="user-role">{{ Auth::user()->email ?? 'admin@bangunimpian.com' }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn" title="Keluar dari akun admin" aria-label="Keluar dari akun">
                    <i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Admin Main -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <button type="button"
                        id="sidebarToggleBtn"
                        class="mobile-sidebar-toggle"
                        aria-label="Buka navigasi sidebar"
                        aria-expanded="false"
                        aria-controls="adminSidebar">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>

                <nav aria-label="Breadcrumb">
                    <ol class="page-breadcrumb">
                        <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li><i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i></li>
                        <li class="active" aria-current="page">@yield('page_title', 'Dashboard')</li>
                    </ol>
                </nav>
            </div>

            <div class="topbar-right">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn-web-preview">
                    <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Lihat Website</span>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main id="admin-main-content" class="admin-content-area" tabindex="-1">
            <!-- Global Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-bold mb-1"><i class="fas fa-circle-exclamation me-1" aria-hidden="true"></i> Mohon periksa kembali formulir berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Accessibility Suite Component -->
    <x-accessibility-panel />

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Accessibility Suite Script -->
    <script src="{{ asset('js/accessibility.js') }}"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggleBtn && sidebar && backdrop) {
                function openSidebar() {
                    sidebar.classList.add('show');
                    backdrop.classList.add('show');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                }

                function closeSidebar() {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }

                toggleBtn.addEventListener('click', () => {
                    const isOpen = sidebar.classList.contains('show');
                    if (isOpen) closeSidebar();
                    else openSidebar();
                });

                backdrop.addEventListener('click', closeSidebar);

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                        closeSidebar();
                        toggleBtn.focus();
                    }
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
