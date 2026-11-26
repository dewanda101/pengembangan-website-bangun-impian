<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BangunImpian: Jasa Arsitek dan Konstruksi Profesional Surabaya')</title>
    <meta name="description" content="@yield('meta_description', 'BangunImpian melayani perencanaan arsitektur, pelaksanaan konstruksi bangunan, renovasi, dan interior di Surabaya dan Jawa Timur.')">
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/50/ffffff/home.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Accessibility Suite CSS -->
    <link rel="stylesheet" href="{{ asset('css/accessibility.css') }}">

    <style>
        :root {
            --primary: #0e1b2e;
            --primary-mid: #162a45;
            --primary-light: #1f3a5f;
            --accent: #b8943f;
            --accent-lt: #e6c875;
            --surface-white: #ffffff;
            --surface-stone: #f8f6f2;
            --surface-muted: #f1f3f7;
            --text-dark: #121824;
            --text-body: #374151;
            --text-muted: #64748b;
            --border-subtle: #e2e8f0;
            --border-accent: rgba(184, 148, 63, 0.35);
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface-white);
            color: var(--text-body);
            line-height: 1.65;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Notification Bar */
        .top-bar {
            background-color: #08111d;
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.82rem;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .top-bar-inner {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .top-bar-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .top-bar-info a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: color 0.2s;
        }

        .top-bar-info a:hover {
            color: var(--accent-lt);
        }

        .top-bar-actions a {
            color: var(--accent-lt);
            text-decoration: none;
            font-weight: 600;
        }

        /* Main Navigation */
        #site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(14, 27, 46, 0.98);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transition: background 0.3s;
        }

        .nav-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
            gap: 1rem;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: #ffffff;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .brand-emblem {
            width: 40px;
            height: 40px;
            background: var(--accent);
            color: #000000;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 800;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
            white-space: nowrap;
        }

        .brand-title span {
            color: var(--accent-lt);
        }

        .brand-subtitle {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.72rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.65);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        /* Nav links */
        .nav-links-wrapper {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: nowrap;
        }

        .nav-links-wrapper li {
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .nav-links-wrapper a {
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem 0.8rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            white-space: nowrap;
            display: inline-block;
        }

        .nav-links-wrapper a:hover {
            color: var(--accent-lt);
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-links-wrapper a.active {
            color: #000000;
            background: var(--accent-lt);
            font-weight: 700;
        }

        .btn-consult-nav {
            background: var(--accent) !important;
            color: #000000 !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 0.55rem 1.15rem !important;
            margin-left: 0.5rem;
            white-space: nowrap !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.4rem;
            box-shadow: 0 2px 10px rgba(184, 148, 63, 0.3);
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s !important;
        }

        .btn-consult-nav:hover {
            background: var(--accent-lt) !important;
            color: #000000 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(184, 148, 63, 0.45);
        }

        /* Hamburger button */
        .mobile-nav-toggle {
            display: none;
            background: none;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            font-size: 1.2rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Main Content Container */
        #main-content {
            flex-grow: 1;
        }

        /* Standardized Section Container */
        .content-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Footer */
        .site-footer {
            background: #08111d;
            color: rgba(255, 255, 255, 0.75);
            padding: 4.5rem 0 2rem;
            border-top: 3px solid var(--accent);
            margin-top: auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 3rem;
            margin-bottom: 3.5rem;
        }

        .footer-brand p {
            margin-top: 1rem;
            font-size: 0.92rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-col h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.04em;
            margin-bottom: 1.25rem;
            text-transform: uppercase;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--accent);
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: var(--accent-lt);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .footer-contact-item i {
            color: var(--accent);
            margin-top: 0.25rem;
            font-size: 1rem;
        }

        .footer-contact-item a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
        }

        .footer-contact-item a:hover {
            color: var(--accent-lt);
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.85rem;
        }

        .footer-bottom-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            margin-left: 1rem;
        }

        .footer-bottom-links a:hover {
            color: var(--accent-lt);
        }

        /* Floating Multi-Topic WhatsApp Consultation Drawer */
        .wa-floating-btn {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 9998;
            background: #25d366;
            color: #ffffff;
            border: none;
            border-radius: 30px;
            padding: 0.65rem 1.15rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 4px 16px rgba(37, 211, 102, 0.35);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .wa-floating-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
        }

        .wa-popup-drawer {
            position: fixed;
            bottom: 84px;
            left: 24px;
            z-index: 9998;
            width: 340px;
            max-width: calc(100vw - 48px);
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border-subtle);
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: a11yFadeIn 0.2s ease-out;
        }

        .wa-popup-drawer.is-open {
            display: flex;
        }

        .wa-drawer-header {
            background: var(--primary);
            color: #ffffff;
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .wa-drawer-header h3 {
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0;
            color: #ffffff;
        }

        .wa-online-status {
            font-size: 0.75rem;
            color: #86efac;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.15rem;
        }

        .wa-drawer-close {
            background: none;
            border: none;
            color: #ffffff;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 0.2rem;
            line-height: 1;
        }

        .wa-drawer-body {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            max-height: 380px;
            overflow-y: auto;
        }

        .wa-topic-tile {
            background: #f8fafc;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 0.75rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-dark);
            transition: all 0.2s;
        }

        .wa-topic-tile:hover {
            background: #f0fdf4;
            border-color: #86efac;
            transform: translateX(3px);
        }

        .wa-tile-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .wa-tile-text strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .wa-tile-text small {
            font-size: 0.75rem;
            color: var(--text-muted);
            line-height: 1.2;
        }

        /* Responsive Styles */
        @media (max-width: 1060px) {
            .mobile-nav-toggle {
                display: block;
            }

            .nav-links-wrapper {
                position: fixed;
                top: 76px;
                left: 0;
                right: 0;
                background: #0e1b2e;
                flex-direction: column;
                align-items: stretch;
                padding: 1.5rem;
                gap: 0.5rem;
                border-bottom: 2px solid var(--accent);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
                display: none;
            }

            .nav-links-wrapper.is-open {
                display: flex;
            }

            .nav-links-wrapper li {
                width: 100%;
            }

            .nav-links-wrapper a {
                width: 100%;
                padding: 0.75rem 1rem;
            }

            .btn-consult-nav {
                margin-left: 0 !important;
                margin-top: 0.5rem;
                justify-content: center;
                text-align: center;
                width: 100%;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 575px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .top-bar-info {
                display: none;
            }
            .top-bar-inner {
                justify-content: center;
            }
            .wa-floating-btn span {
                display: none;
            }
            .wa-floating-btn {
                width: 48px;
                height: 48px;
                padding: 0;
                justify-content: center;
                border-radius: 50%;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <a href="#main-content" class="skip-to-content">Loncat ke konten utama</a>

    <!-- Top Informational Bar -->
    <aside class="top-bar" aria-label="Informasi Kontak Langsung">
        <div class="top-bar-inner">
            <div class="top-bar-info">
                <span><i class="fas fa-location-dot text-warning me-1" aria-hidden="true"></i> Jl. Pakis 2 No 16, Surabaya</span>
                <a href="tel:+6285733867375"><i class="fas fa-phone text-warning me-1" aria-hidden="true"></i> +62 857 3386 7375</a>
                <a href="mailto:infobangunimpian@gmail.com"><i class="fas fa-envelope text-warning me-1" aria-hidden="true"></i> infobangunimpian@gmail.com</a>
            </div>
            <div class="top-bar-actions">
                <span>Jam Kerja: Senin - Sabtu 08.00 - 17.00 WIB</span>
            </div>
        </div>
    </aside>

    <!-- Main Navigation Header -->
    <header id="site-header">
        <nav class="nav-inner" aria-label="Navigasi Utama">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="BangunImpian Surabaya Beranda">
                <div class="brand-emblem" aria-hidden="true">BI</div>
                <div>
                    <div class="brand-title">Bangun<span>Impian</span></div>
                    <span class="brand-subtitle">Arsitektur & Konstruksi</span>
                </div>
            </a>

            <button type="button"
                    id="navToggleBtn"
                    class="mobile-nav-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mainNavLinks">
                <i class="fas fa-bars" id="navToggleIcon" aria-hidden="true"></i>
            </button>

            <ul id="mainNavLinks" class="nav-links-wrapper">
                <li>
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('tentang') }}"
                       class="{{ request()->routeIs('tentang') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('tentang') ? 'page' : 'false' }}">
                        Tentang Kami
                    </a>
                </li>
                <li>
                    <a href="{{ route('layanan') }}"
                       class="{{ request()->routeIs('layanan') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('layanan') ? 'page' : 'false' }}">
                        Layanan
                    </a>
                </li>
                <li>
                    <a href="{{ route('portofolio') }}"
                       class="{{ request()->routeIs('portofolio') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('portofolio') ? 'page' : 'false' }}">
                        Portofolio
                    </a>
                </li>
                <li>
                    <a href="{{ route('pesanan.tracking') }}"
                       class="{{ request()->routeIs('pesanan.tracking*') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('pesanan.tracking*') ? 'page' : 'false' }}">
                        Lacak Proyek
                    </a>
                </li>
                <li>
                    <a href="{{ route('kontak') }}"
                       class="{{ request()->routeIs('kontak') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('kontak') ? 'page' : 'false' }}">
                        Kontak
                    </a>
                </li>
                <li>
                    <a href="{{ route('pesanan.create') }}" class="btn-consult-nav">
                        <i class="fas fa-file-signature me-1"></i> Pesan Layanan
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main Content Area -->
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <!-- Site Footer -->
    <footer class="site-footer">
        <div class="content-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="brand-logo mb-2">
                        <div class="brand-emblem" aria-hidden="true">BI</div>
                        <div>
                            <div class="brand-title">Bangun<span>Impian</span></div>
                            <span class="brand-subtitle">Arsitektur & Konstruksi Surabaya</span>
                        </div>
                    </div>
                    <p>
                        Mitra terpercaya jasa desain arsitektur, perencanaan struktur, renovasi, dan pelaksanaan konstruksi bangunan di Surabaya dan sekitarnya. Berkomitmen pada ketepatan mutu, transparansi anggaran, dan kepuasan pemilik bangunan.
                    </p>
                </div>

                <div class="footer-col">
                    <h3>Navigasi</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Beranda</a></li>
                        <li><a href="{{ route('tentang') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Profil Perusahaan</a></li>
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Layanan Jasa</a></li>
                        <li><a href="{{ route('portofolio') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Galeri Proyek</a></li>
                        <li><a href="{{ route('kontak') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Layanan</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Desain Arsitektur</a></li>
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Konstruksi Bangunan</a></li>
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Renovasi Rumah</a></li>
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Desain Interior</a></li>
                        <li><a href="{{ route('layanan') }}"><i class="fas fa-angle-right fa-xs" aria-hidden="true"></i> Bangunan Komersial</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Kontak Kantor</h3>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <div>
                            <strong>Alamat Studio:</strong><br>
                            Jl. Pakis 2 No 16, Surabaya, Jawa Timur 60186
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <div>
                            <strong>Telepon / WhatsApp:</strong><br>
                            <a href="tel:+6285733867375">+62 857 3386 7375</a>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <div>
                            <strong>Email Resmi:</strong><br>
                            <a href="mailto:infobangunimpian@gmail.com">infobangunimpian@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} BangunImpian Surabaya. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="footer-bottom-links">
                    <a href="{{ route('admin.login') }}"><i class="fas fa-lock fa-xs me-1" aria-hidden="true"></i> Portal Administrator</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Multi-Topic WhatsApp Consultation Drawer -->
    <button type="button"
            id="waTriggerBtn"
            class="wa-floating-btn"
            aria-label="Buka opsi konsultasi WhatsApp cepat"
            aria-expanded="false"
            aria-controls="waPopupDrawer">
        <i class="fab fa-whatsapp fa-lg" aria-hidden="true"></i>
        <span>Konsultasi WhatsApp</span>
    </button>

    <div id="waPopupDrawer" class="wa-popup-drawer" role="region" aria-label="Pilihan Konsultasi WhatsApp Cepat" aria-hidden="true">
        <div class="wa-drawer-header">
            <div>
                <h3>Studio BangunImpian</h3>
                <div class="wa-online-status">
                    <i class="fas fa-circle fa-2xs" style="color: #4ade80;" aria-hidden="true"></i> Online Respon Cepat
                </div>
            </div>
            <button type="button" id="waDrawerClose" class="wa-drawer-close" aria-label="Tutup jendela konsultasi">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="wa-drawer-body">
            <p class="small text-muted mb-1 px-1">Pilih topik kebutuhan rencana bangunan Anda:</p>

            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20konsultasi%20mengenai%20perencanaan%20Desain%20Arsitektur%20dan%20Denah%203D."
               target="_blank" rel="noopener noreferrer" class="wa-topic-tile">
                <div class="wa-tile-icon"><i class="fas fa-drafting-compass"></i></div>
                <div class="wa-tile-text">
                    <strong>Desain Arsitektur & 3D</strong>
                    <small>Konsultasi denah & fasad rumah</small>
                </div>
            </a>

            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20menanyakan%20perhitungan%20estimasi%20RAB%20transparan%20untuk%20rencana%20proyek%20saya."
               target="_blank" rel="noopener noreferrer" class="wa-topic-tile">
                <div class="wa-tile-icon"><i class="fas fa-calculator"></i></div>
                <div class="wa-tile-text">
                    <strong>Perhitungan Rincian RAB</strong>
                    <small>Estimasi biaya transparan per m²</small>
                </div>
            </a>

            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20menjadwalkan%20inspeksi%20atau%20survey%20lokasi%20lahan%20di%20Surabaya/sekitarnya."
               target="_blank" rel="noopener noreferrer" class="wa-topic-tile">
                <div class="wa-tile-icon"><i class="fas fa-map-location-dot"></i></div>
                <div class="wa-tile-text">
                    <strong>Jadwal Survey Lokasi</strong>
                    <small>Inspeksi lahan di Surabaya & Jatim</small>
                </div>
            </a>

            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20konsultasi%20jasa%20renovasi%20dan%20perluasan%20bangunan."
               target="_blank" rel="noopener noreferrer" class="wa-topic-tile">
                <div class="wa-tile-icon"><i class="fas fa-hammer"></i></div>
                <div class="wa-tile-text">
                    <strong>Renovasi & Perluasan</strong>
                    <small>Tambah lantai atau perbaikan fasad</small>
                </div>
            </a>
        </div>
    </div>

    <!-- Accessibility Suite Component -->
    <x-accessibility-panel />

    <!-- Accessibility Suite Script -->
    <script src="{{ asset('js/accessibility.js') }}"></script>

    <!-- Mobile Nav & WhatsApp Drawer Scripts -->
    <script>
        (function() {
            // Mobile Nav
            const toggle = document.getElementById('navToggleBtn');
            const links = document.getElementById('mainNavLinks');
            const icon = document.getElementById('navToggleIcon');

            if (toggle && links) {
                toggle.addEventListener('click', () => {
                    const isOpen = links.classList.contains('is-open');
                    links.classList.toggle('is-open', !isOpen);
                    toggle.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
                    if (icon) {
                        icon.className = !isOpen ? 'fas fa-times' : 'fas fa-bars';
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && links.classList.contains('is-open')) {
                        links.classList.remove('is-open');
                        toggle.setAttribute('aria-expanded', 'false');
                        if (icon) icon.className = 'fas fa-bars';
                        toggle.focus();
                    }
                });
            }

            // WhatsApp Consultation Drawer
            const waBtn = document.getElementById('waTriggerBtn');
            const waDrawer = document.getElementById('waPopupDrawer');
            const waClose = document.getElementById('waDrawerClose');

            if (waBtn && waDrawer) {
                waBtn.addEventListener('click', () => {
                    const open = waDrawer.classList.contains('is-open');
                    waDrawer.classList.toggle('is-open', !open);
                    waBtn.setAttribute('aria-expanded', !open ? 'true' : 'false');
                    waDrawer.setAttribute('aria-hidden', open ? 'true' : 'false');
                });

                if (waClose) {
                    waClose.addEventListener('click', () => {
                        waDrawer.classList.remove('is-open');
                        waBtn.setAttribute('aria-expanded', 'false');
                        waDrawer.setAttribute('aria-hidden', 'true');
                    });
                }

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && waDrawer.classList.contains('is-open')) {
                        waDrawer.classList.remove('is-open');
                        waBtn.setAttribute('aria-expanded', 'false');
                        waDrawer.setAttribute('aria-hidden', 'true');
                    }
                });
            }
        })();
    </script>

    @yield('extra-js')
</body>
</html>
