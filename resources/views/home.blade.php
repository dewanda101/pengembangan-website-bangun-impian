@extends('layouts.app')

@section('title', 'BangunImpian: Jasa Arsitek dan Kontraktor Konstruksi Surabaya')
@section('meta_description', 'Jasa arsitektur, konstruksi bangunan baru, renovasi rumah, dan interior di Surabaya. Perencanaan terinci, transparansi RAB, dan garansi pelaksanaan.')

@section('extra-css')
<style>
    /* Hero Section */
    .home-hero {
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
        background-color: var(--primary);
        color: #ffffff;
        padding: 5rem 0;
        overflow: hidden;
    }

    .home-hero-bg {
        position: absolute;
        inset: 0;
        background: url('/images/hero-bg.jpg') center/cover no-repeat;
        opacity: 0.28;
    }

    .home-hero-content {
        position: relative;
        z-index: 2;
        max-width: 720px;
    }

    .hero-eyebrow-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(184, 148, 63, 0.15);
        border: 1px solid var(--accent);
        color: var(--accent-lt);
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 0.4rem 0.85rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
    }

    .home-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.4rem, 5.5vw, 4rem);
        font-weight: 700;
        line-height: 1.15;
        margin-bottom: 1.25rem;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .home-hero h1 span {
        color: var(--accent-lt);
    }

    .home-hero p.lead-text {
        font-size: 1.15rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 2.25rem;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        background: var(--accent);
        color: #000000;
        font-weight: 700;
        padding: 0.85rem 1.75rem;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.2s, transform 0.1s;
    }

    .btn-hero-primary:hover {
        background: var(--accent-lt);
        color: #000000;
    }

    .btn-hero-secondary {
        background: transparent;
        color: #ffffff;
        font-weight: 600;
        padding: 0.85rem 1.75rem;
        border-radius: 6px;
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .btn-hero-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #ffffff;
        color: #ffffff;
    }

    /* Pillars Strip */
    .pillars-section {
        background: #08111d;
        color: #ffffff;
        padding: 2.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .pillar-card {
        border-left: 3px solid var(--accent);
        padding-left: 1rem;
    }

    .pillar-card h2 {
        font-size: 1rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.35rem;
    }

    .pillar-card p {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
        line-height: 1.5;
    }

    /* Section Headers */
    .section-header-block {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 3rem;
    }

    .section-tag {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 0.5rem;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 3.5vw, 2.6rem);
        font-weight: 700;
        color: var(--primary);
        line-height: 1.25;
        letter-spacing: -0.02em;
        margin-bottom: 0.75rem;
    }

    .section-desc {
        font-size: 1.05rem;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* Interactive Cost Estimator */
    .calculator-section {
        padding: 5.5rem 0;
        background: #ffffff;
        border-top: 1px solid var(--border-subtle);
        border-bottom: 1px solid var(--border-subtle);
    }

    .calc-card-container {
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    .calc-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 3rem;
        align-items: start;
    }

    .calc-option-group {
        margin-bottom: 1.75rem;
    }

    .calc-label {
        display: block;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
    }

    .calc-type-selector {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }

    .calc-type-btn {
        background: #ffffff;
        border: 1.5px solid var(--border-subtle);
        border-radius: 8px;
        padding: 0.85rem;
        text-align: left;
        cursor: pointer;
        transition: all 0.2s;
    }

    .calc-type-btn:hover {
        border-color: var(--accent);
        background: #fafafa;
    }

    .calc-type-btn.is-active {
        border-color: var(--primary);
        background: var(--primary);
        color: #ffffff;
    }

    .calc-type-btn.is-active small {
        color: rgba(255, 255, 255, 0.75) !important;
    }

    .calc-slider-box {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 1.25rem 1.5rem;
    }

    .calc-slider-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .calc-range-slider {
        width: 100%;
        accent-color: var(--primary);
        cursor: pointer;
    }

    .calc-tier-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    .calc-tier-btn {
        background: #ffffff;
        border: 1.5px solid var(--border-subtle);
        border-radius: 8px;
        padding: 0.85rem 0.65rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .calc-tier-btn:hover {
        border-color: var(--accent);
    }

    .calc-tier-btn.is-active {
        border-color: var(--accent);
        background: rgba(184, 148, 63, 0.08);
        outline: 2px solid var(--accent);
    }

    /* Result Box */
    .calc-result-box {
        background: var(--primary);
        color: #ffffff;
        border-radius: 12px;
        padding: 2.25rem;
        position: sticky;
        top: 96px;
    }

    .calc-result-box h3 {
        font-size: 1.05rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.75);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .calc-price-display {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 2.6rem);
        font-weight: 800;
        color: var(--accent-lt);
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .calc-breakdown-list {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        padding-top: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        font-size: 0.88rem;
    }

    .calc-breakdown-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: rgba(255, 255, 255, 0.85);
    }

    .calc-breakdown-list strong {
        color: #ffffff;
    }

    .btn-wa-calc {
        width: 100%;
        background: #25d366;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.85rem 1.25rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background 0.2s;
    }

    .btn-wa-calc:hover {
        background: #1eb857;
        color: #ffffff;
    }

    /* Before-After Slider Section */
    .transformation-section {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .ba-slider-container {
        position: relative;
        max-width: 900px;
        margin: 0 auto;
        height: 480px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        user-select: none;
    }

    .ba-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ba-after-wrap {
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 50%;
        overflow: hidden;
    }

    .ba-after-wrap .ba-img {
        width: 900px;
        max-width: none;
    }

    .ba-divider {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 50%;
        width: 4px;
        background: #ffffff;
        cursor: ew-resize;
        z-index: 10;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.4);
    }

    .ba-handle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--primary);
        border: 2px solid #ffffff;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        font-size: 0.9rem;
    }

    .ba-label {
        position: absolute;
        bottom: 1.5rem;
        z-index: 5;
        padding: 0.4rem 0.85rem;
        border-radius: 4px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .ba-label-before {
        right: 1.5rem;
        background: rgba(14, 27, 46, 0.85);
        color: #ffffff;
    }

    .ba-label-after {
        left: 1.5rem;
        background: var(--accent);
        color: #000000;
    }

    /* Services Grid */
    .services-overview {
        padding: 5rem 0;
        background: #ffffff;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .service-item-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2.25rem 2rem;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .service-item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    }

    .service-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        background: var(--primary);
        color: var(--accent-lt);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 1.5rem;
    }

    .service-item-card h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
    }

    .service-item-card p {
        font-size: 0.92rem;
        color: var(--text-muted);
        line-height: 1.65;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .service-features-list {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem;
        border-top: 1px solid #f1f5f9;
        padding-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        font-size: 0.88rem;
        color: var(--text-body);
    }

    .service-features-list li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .service-features-list i {
        color: #1b7a43;
        font-size: 0.8rem;
    }

    .service-card-action {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: color 0.2s;
    }

    .service-card-action:hover {
        color: var(--accent);
    }

    /* Portfolio Section */
    .portfolio-showcase {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .portfolio-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .portfolio-item {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-subtle);
        background: #ffffff;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .portfolio-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .portfolio-thumb {
        position: relative;
        height: 240px;
        background-color: #1a2f4a;
        overflow: hidden;
    }

    .portfolio-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .portfolio-item:hover .portfolio-thumb img {
        transform: scale(1.04);
    }

    .portfolio-category-pill {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: rgba(14, 27, 46, 0.88);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.3rem 0.7rem;
        border-radius: 4px;
        letter-spacing: 0.04em;
    }

    .portfolio-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .portfolio-body h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .portfolio-body p {
        font-size: 0.88rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 1.25rem;
        flex-grow: 1;
    }

    .portfolio-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Process Section */
    .process-section {
        padding: 5rem 0;
        background: #ffffff;
    }

    .process-steps-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .step-box {
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2rem 1.5rem;
        position: relative;
    }

    .step-number {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--accent);
        line-height: 1;
        margin-bottom: 1rem;
    }

    .step-box h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .step-box p {
        font-size: 0.88rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* Consultation Callout */
    .consultation-cta-banner {
        background: var(--primary);
        color: #ffffff;
        padding: 5rem 0;
        position: relative;
        overflow: hidden;
    }

    .cta-inner-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        padding: 3.5rem 2.5rem;
        text-align: center;
        max-width: 840px;
        margin: 0 auto;
    }

    .cta-inner-card h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1rem;
        color: #ffffff;
    }

    .cta-inner-card h2 span {
        color: var(--accent-lt);
    }

    .cta-inner-card p {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.82);
        max-width: 600px;
        margin: 0 auto 2rem;
        line-height: 1.7;
    }

    .cta-buttons-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .pillars-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        .calc-grid {
            grid-template-columns: 1fr;
        }
        .services-grid,
        .portfolio-cards-grid,
        .process-steps-grid {
            grid-template-columns: 1fr;
        }
        .ba-slider-container {
            height: 340px;
        }
    }

    @media (max-width: 575px) {
        .pillars-grid {
            grid-template-columns: 1fr;
        }
        .calc-type-selector,
        .calc-tier-cards {
            grid-template-columns: 1fr;
        }
        .cta-inner-card {
            padding: 2.5rem 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="home-hero" aria-labelledby="hero-main-title">
    <div class="home-hero-bg" aria-hidden="true"></div>
    <div class="content-container">
        <div class="home-hero-content">
            <div class="hero-eyebrow-badge">
                <i class="fas fa-compass-drafting" aria-hidden="true"></i>
                Jasa Arsitektur & Kontraktor Surabaya
            </div>
            <h1 id="hero-main-title">
                Rancang dan Bangun Hunian Idaman Anda <span>Dengan Presisi</span>
            </h1>
            <p class="lead-text">
                Perencanaan arsitektur matang, perhitungan struktur teruji, dan pelaksanaan konstruksi bergaransi. Kami mendampingi proyek Anda dari lahan kosong hingga serah terima kunci.
            </p>
            <div class="hero-actions">
                <a href="#kalkulator-biaya" class="btn-hero-primary">
                    <i class="fas fa-calculator" aria-hidden="true"></i>
                    Simulasi Biaya Bangun
                </a>
                <a href="{{ route('portofolio') }}" class="btn-hero-secondary">
                    <i class="fas fa-images" aria-hidden="true"></i>
                    Lihat Galeri Portofolio
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4 Pillars Section -->
<section class="pillars-section" aria-label="Standar Mutu Pelaksanaan">
    <div class="content-container">
        <div class="pillars-grid">
            <div class="pillar-card">
                <h2>RAB Terbuka & Detail</h2>
                <p>Spesifikasi material dan volume pekerjaan dihitung transparan tanpa biaya tersembunyi.</p>
            </div>
            <div class="pillar-card">
                <h2>Gambar Kerja Lengkap (DED)</h2>
                <p>Rancangan arsitektur, struktur, dan MEP detail sebelum pekerjaan fisik dimulai.</p>
            </div>
            <div class="pillar-card">
                <h2>Pengawasan Lapangan Rutin</h2>
                <p>Mandor dan insinyur lapangan memastikan mutu pasangan sesuai standar teknis.</p>
            </div>
            <div class="pillar-card">
                <h2>Garansi Pemeliharaan</h2>
                <p>Jaminan purna jual dan pemeliharaan berkala setelah serah terima bangunan.</p>
            </div>
        </div>
    </div>
</section>

<!-- INTERACTIVE FEATURE: Realtime Construction Cost Estimator -->
<section class="calculator-section" id="kalkulator-biaya" aria-labelledby="calc-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Fitur Interaktif</span>
            <h2 id="calc-heading" class="section-title">Kalkulator Simulasi Biaya Bangun</h2>
            <p class="section-desc">Hitung perkiraan kasar anggaran pembangunan rumah atau renovasi Anda di Surabaya secara instan dan realistis.</p>
        </div>

        <div class="calc-card-container">
            <div class="calc-grid">
                <!-- Controls Side -->
                <div class="calc-controls">
                    <!-- Type Selector -->
                    <div class="calc-option-group">
                        <label class="calc-label">1. Pilih Jenis Proyek</label>
                        <div class="calc-type-selector" role="group" aria-label="Jenis Proyek">
                            <button type="button" class="calc-type-btn is-active" data-rate-std="3500000" data-rate-mid="4500000" data-rate-lux="6200000" data-duration="4-5">
                                <strong class="d-block">Rumah 1 Lantai</strong>
                                <small class="text-muted">Bangun Baru Standar SNI</small>
                            </button>
                            <button type="button" class="calc-type-btn" data-rate-std="4300000" data-rate-mid="5600000" data-rate-lux="7500000" data-duration="6-7">
                                <strong class="d-block">Rumah 2 Lantai</strong>
                                <small class="text-muted">Struktur Bertingkat Kuat</small>
                            </button>
                            <button type="button" class="calc-type-btn" data-rate-std="3800000" data-rate-mid="5000000" data-rate-lux="6800000" data-duration="5-6">
                                <strong class="d-block">Ruko / Komersial</strong>
                                <small class="text-muted">Ruang Usaha Fleksibel</small>
                            </button>
                            <button type="button" class="calc-type-btn" data-rate-std="2500000" data-rate-mid="3800000" data-rate-lux="5200000" data-duration="2-3">
                                <strong class="d-block">Renovasi Total</strong>
                                <small class="text-muted">Pembaruan Struktur & Fasad</small>
                            </button>
                        </div>
                    </div>

                    <!-- Area Slider -->
                    <div class="calc-option-group">
                        <div class="calc-slider-header">
                            <label for="calcAreaInput" class="calc-label mb-0">2. Rencana Luas Bangunan</label>
                            <span class="fs-5 fw-bold text-primary"><span id="calcAreaDisplay">120</span> m²</span>
                        </div>
                        <div class="calc-slider-box">
                            <input type="range"
                                   id="calcAreaInput"
                                   class="calc-range-slider"
                                   min="36"
                                   max="500"
                                   value="120"
                                   step="2"
                                   aria-label="Geser untuk mengatur luas bangunan dalam meter persegi">
                            <div class="d-flex justify-content-between text-muted small mt-2">
                                <span>36 m² (Kecil)</span>
                                <span>150 m² (Sedang)</span>
                                <span>500 m² (Besar)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Material Tier -->
                    <div class="calc-option-group">
                        <label class="calc-label">3. Kelas Spesifikasi Material</label>
                        <div class="calc-tier-cards" role="group" aria-label="Spesifikasi Material">
                            <button type="button" class="calc-tier-btn" data-tier="std">
                                <div class="fw-bold text-dark">Standar SNI</div>
                                <small class="text-muted d-block mt-1">Granit 60x60, Kusen Alum 3", Rangka Baja Ringan</small>
                            </button>
                            <button type="button" class="calc-tier-btn is-active" data-tier="mid">
                                <div class="fw-bold text-dark">Menengah Favorit</div>
                                <small class="text-muted d-block mt-1">Granit 80x80, Kusen Alum 4", Cat Premium Weather Shield</small>
                            </button>
                            <button type="button" class="calc-tier-btn" data-tier="lux">
                                <div class="fw-bold text-dark">Mewah Eksklusif</div>
                                <small class="text-muted d-block mt-1">Lantai Marmer, Smart Lock, Sanitasi Premium Luxury</small>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Live Results Side -->
                <div class="calc-result-box">
                    <h3>Perkiraan Total Anggaran</h3>
                    <div class="calc-price-display" id="calcPriceDisplay">Rp 540.000.000</div>

                    <ul class="calc-breakdown-list">
                        <li>
                            <span>Jenis Proyek:</span>
                            <strong id="calcProjectTypeDisplay">Rumah 1 Lantai</strong>
                        </li>
                        <li>
                            <span>Luas Bangunan:</span>
                            <strong id="calcBreakdownArea">120 m²</strong>
                        </li>
                        <li>
                            <span>Spesifikasi Material:</span>
                            <strong id="calcTierDisplay">Menengah Favorit</strong>
                        </li>
                        <li>
                            <span>Biaya per Meter:</span>
                            <strong id="calcRatePerM2">Rp 4.500.000 / m²</strong>
                        </li>
                        <li>
                            <span>Estimasi Durasi:</span>
                            <strong id="calcDurationDisplay">4 - 5 Bulan</strong>
                        </li>
                    </ul>

                    <a id="calcWhatsAppBtn"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-wa-calc">
                        <i class="fab fa-whatsapp fa-lg" aria-hidden="true"></i>
                        <span>Kirim Simulasi Ini ke WhatsApp</span>
                    </a>
                    <small class="d-block text-center text-white-50 mt-2" style="font-size: 0.78rem;">
                        *Simulasi merupakan estimasi acuan awal. Anggaran final disusun transparan melalui survey lokasi dan gambar kerja detail.
                    </small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INTERACTIVE FEATURE: Before & After Renovation Transformation Slider -->
<section class="transformation-section" aria-labelledby="transformation-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Transformasi Visual</span>
            <h2 id="transformation-heading" class="section-title">Hasil Renovasi: Sebelum & Sesudah</h2>
            <p class="section-desc">Geser garis pemisah di bawah ini untuk melihat langsung transformasi mutu pengerjaan renovasi bangunan kami.</p>
        </div>

        <div class="ba-slider-container" id="baSlider">
            <!-- Before Image (Underneath) -->
            <img src="/images/kontruksi baru.jpg" alt="Kondisi awal proyek sebelum renovasi" class="ba-img">
            <span class="ba-label ba-label-before">Sebelum Renovasi</span>

            <!-- After Image (Revealed by width) -->
            <div class="ba-after-wrap" id="baAfterWrap">
                <img src="/images/hero-bg.jpg" alt="Hasil akhir proyek setelah renovasi BangunImpian" class="ba-img">
                <span class="ba-label ba-label-after">Hasil BangunImpian</span>
            </div>

            <!-- Divider with Draggable Handle -->
            <div class="ba-divider" id="baDivider" role="slider" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" aria-label="Geser untuk membandingkan sebelum dan sesudah renovasi" tabindex="0">
                <div class="ba-handle" aria-hidden="true">
                    <i class="fas fa-arrows-left-right"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="services-overview" aria-labelledby="services-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Layanan Konstruksi</span>
            <h2 id="services-heading" class="section-title">Solusi Menyeluruh untuk Proyek Bangunan Anda</h2>
            <p class="section-desc">Pilihan layanan fleksibel, dapat disesuaikan dengan skala dan target anggaran yang Anda tentukan.</p>
        </div>

        <div class="services-grid">
            @php
                $dbServices = \App\Models\Layanan::all();
            @endphp

            @if($dbServices->isNotEmpty())
                @foreach($dbServices as $service)
                    <article class="service-item-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>{{ $service->judul }}</h3>
                        <p>{{ $service->deskripsi }}</p>

                        <ul class="service-features-list">
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $service->fitur_1 }}</li>
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $service->fitur_2 }}</li>
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $service->fitur_3 }}</li>
                        </ul>

                        <div>
                            <a href="{{ route('kontak') }}" class="service-card-action">
                                Konsultasikan Layanan Ini <i class="fas fa-arrow-right fa-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <!-- Fallback standard services -->
                <article class="service-item-card">
                    <div class="service-icon-wrap" aria-hidden="true"><i class="fas fa-drafting-compass"></i></div>
                    <h3>Desain Arsitektur & Struktur</h3>
                    <p>Perencanaan denah fungsional, fasad estetis, visualisasi 3D realistis, dan gambar kerja teknis (DED) siap bangun.</p>
                    <ul class="service-features-list">
                        <li><i class="fas fa-check" aria-hidden="true"></i> Denah 2D & Visualisasi 3D</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Perhitungan Struktur Aman</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Estimasi Rincian Anggaran (RAB)</li>
                    </ul>
                    <a href="{{ route('kontak') }}" class="service-card-action">Konsultasikan Layanan Ini <i class="fas fa-arrow-right fa-xs" aria-hidden="true"></i></a>
                </article>

                <article class="service-item-card">
                    <div class="service-icon-wrap" aria-hidden="true"><i class="fas fa-trowel-bricks"></i></div>
                    <h3>Konstruksi Bangunan Baru</h3>
                    <p>Pelaksanaan konstruksi rumah tinggal, ruko, maupun gedung komersial dengan material teruji dan tukang terlatih.</p>
                    <ul class="service-features-list">
                        <li><i class="fas fa-check" aria-hidden="true"></i> Pondasi & Struktur Beton Bertulang</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Pasangan Dinding & Atap Baja Ringan</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Laporan Progres Mingguan Teratur</li>
                    </ul>
                    <a href="{{ route('kontak') }}" class="service-card-action">Konsultasikan Layanan Ini <i class="fas fa-arrow-right fa-xs" aria-hidden="true"></i></a>
                </article>

                <article class="service-item-card">
                    <div class="service-icon-wrap" aria-hidden="true"><i class="fas fa-hammer"></i></div>
                    <h3>Renovasi & Perluasan Ruang</h3>
                    <p>Pembaruan tata ruang, penambahan lantai, perbaikan struktur rusak, serta peremajaan fasad rumah lama.</p>
                    <ul class="service-features-list">
                        <li><i class="fas fa-check" aria-hidden="true"></i> Survey Kondisi Struktur Awal</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Pengerjaan Rapi & Terjadwal</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> Garansi Kebocoran & Finishing</li>
                    </ul>
                    <a href="{{ route('kontak') }}" class="service-card-action">Konsultasikan Layanan Ini <i class="fas fa-arrow-right fa-xs" aria-hidden="true"></i></a>
                </article>
            @endif
        </div>
    </div>
</section>

<!-- Portfolio Showcase Section -->
<section class="portfolio-showcase" aria-labelledby="portfolio-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Portofolio Terpilih</span>
            <h2 id="portfolio-heading" class="section-title">Dokumentasi Hasil Pekerjaan di Lapangan</h2>
            <p class="section-desc">Koleksi dokumentasi proyek residensial dan komersial yang telah kami selesaikan di Surabaya dan Jawa Timur.</p>
        </div>

        <div class="portfolio-cards-grid">
            @php
                $showcaseProjects = \App\Models\Portfolio::latest()->take(3)->get();
            @endphp

            @if($showcaseProjects->isNotEmpty())
                @foreach($showcaseProjects as $project)
                    <article class="portfolio-item">
                        <div class="portfolio-thumb">
                            <span class="portfolio-category-pill">{{ $project->kategori }}</span>
                            @if($project->gambar)
                                <img src="{{ Storage::url($project->gambar) }}"
                                     alt="Dokumentasi fisik {{ $project->nama_proyek }}"
                                     loading="lazy">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white bg-secondary">
                                    <i class="fas fa-building fa-2x" aria-hidden="true"></i>
                                </div>
                            @endif
                        </div>
                        <div class="portfolio-body">
                            <h3>{{ $project->nama_proyek }}</h3>
                            <p>{{ $project->judul }}</p>
                            <div class="portfolio-meta">
                                <span><i class="fas fa-ruler-combined me-1 text-primary" aria-hidden="true"></i> {{ $project->luas }}</span>
                                <span><i class="fas fa-calendar me-1 text-primary" aria-hidden="true"></i> Tahun {{ $project->tahun }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <article class="portfolio-item">
                    <div class="portfolio-thumb">
                        <span class="portfolio-category-pill">Komersial</span>
                        <img src="/images/cafe dog.png" alt="Dokumentasi Kafe Surabaya" loading="lazy">
                    </div>
                    <div class="portfolio-body">
                        <h3>Desain Kafe & Resto Modern</h3>
                        <p>Tata ruang komersial dengan alur sirkulasi efisien dan material industrial hangat.</p>
                        <div class="portfolio-meta">
                            <span>Luas: 280 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                    </div>
                </article>

                <article class="portfolio-item">
                    <div class="portfolio-thumb">
                        <span class="portfolio-category-pill">Fasilitas Publik</span>
                        <img src="/images/int masjid.jpg" alt="Interior Masjid Surabaya" loading="lazy">
                    </div>
                    <div class="portfolio-body">
                        <h3>Interior Masjid Darussalam</h3>
                        <p>Perencanaan akustik ruang, pencahayaan alami, dan ornamen islami kontemporer.</p>
                        <div class="portfolio-meta">
                            <span>Luas: 450 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                    </div>
                </article>

                <article class="portfolio-item">
                    <div class="portfolio-thumb">
                        <span class="portfolio-category-pill">Residensial</span>
                        <img src="/images/kontruksi baru.jpg" alt="Proyek Rumah Surabaya" loading="lazy">
                    </div>
                    <div class="portfolio-body">
                        <h3>Konstruksi Rumah 2 Lantai</h3>
                        <p>Pelaksanaan konstruksi hunian keluarga dengan struktur beton bertulang standar SNI.</p>
                        <div class="portfolio-meta">
                            <span>Luas: 220 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                    </div>
                </article>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('portofolio') }}" class="btn-hero-primary" style="background: var(--primary); color: #ffffff;">
                <i class="fas fa-images me-1" aria-hidden="true"></i> Buka Seluruh Galeri Portofolio
            </a>
        </div>
    </div>
</section>

<!-- Practical Work Process Section -->
<section class="process-section" aria-labelledby="process-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Tahapan Kerja</span>
            <h2 id="process-heading" class="section-title">Alur Pengerjaan Transparan dan Terarah</h2>
            <p class="section-desc">Setiap langkah terdokumentasi rapi agar Anda selalu mengetahui perkembangan fisik maupun anggaran proyek.</p>
        </div>

        <div class="process-steps-grid">
            <div class="step-box">
                <div class="step-number" aria-hidden="true">01</div>
                <h3>Konsultasi & Survey</h3>
                <p>Diskusi kebutuhan ruang, target anggaran, dan inspeksi langsung ukuran lahan eksisting di Surabaya.</p>
            </div>

            <div class="step-box">
                <div class="step-number" aria-hidden="true">02</div>
                <h3>Konsep & RAB Rinci</h3>
                <p>Penyusunan denah arsitektur, visual 3D, serta rincian kebutuhan material dan biaya terperinci.</p>
            </div>

            <div class="step-box">
                <div class="step-number" aria-hidden="true">03</div>
                <h3>Kontrak & Pembangunan</h3>
                <p>Penandatanganan SPK resmi, pengadaan material pilihan, dan pengerjaan tukang dengan mandor tetap.</p>
            </div>

            <div class="step-box">
                <div class="step-number" aria-hidden="true">04</div>
                <h3>Serah Terima & Garansi</h3>
                <p>Pemeriksaan checklist bersama pemilik, serah terima kunci, dan berlakunya masa jaminan pemeliharaan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Consultation CTA Banner -->
<section class="consultation-cta-banner" aria-label="Ajak Konsultasi">
    <div class="content-container">
        <div class="cta-inner-card">
            <h2>Mulai Rencanakan Bangunan Anda <span>Bersama Kami</span></h2>
            <p>
                Ceritakan kebutuhan lahan atau rencana renovasi bangunan Anda. Tim teknis BangunImpian siap membantu perhitungan awal dan survey lokasi.
            </p>
            <div class="cta-buttons-wrap">
                <a href="{{ route('kontak') }}" class="btn-hero-primary">
                    <i class="fas fa-envelope-open-text me-1" aria-hidden="true"></i>
                    Kirim Formulir Konsultasi
                </a>
                <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20berkonsultasi%20mengenai%20rencana%20proyek%20bangunan%20saya."
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-hero-secondary">
                    <i class="fab fa-whatsapp me-1" aria-hidden="true"></i>
                    Chat WhatsApp (+62 857 3386 7375)
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('extra-js')
<script>
    /* =======================================================
       1. REALTIME CONSTRUCTION COST ESTIMATOR SCRIPT
       ======================================================= */
    (function() {
        const typeBtns = document.querySelectorAll('.calc-type-btn');
        const tierBtns = document.querySelectorAll('.calc-tier-btn');
        const areaSlider = document.getElementById('calcAreaInput');
        const areaDisplay = document.getElementById('calcAreaDisplay');
        const priceDisplay = document.getElementById('calcPriceDisplay');
        const typeDisplay = document.getElementById('calcProjectTypeDisplay');
        const areaBreakdown = document.getElementById('calcBreakdownArea');
        const tierDisplay = document.getElementById('calcTierDisplay');
        const rateDisplay = document.getElementById('calcRatePerM2');
        const durationDisplay = document.getElementById('calcDurationDisplay');
        const waBtn = document.getElementById('calcWhatsAppBtn');

        let selectedTypeBtn = document.querySelector('.calc-type-btn.is-active') || typeBtns[0];
        let selectedTier = 'mid'; // std, mid, lux

        function formatRupiah(num) {
            return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateCalculator() {
            if (!areaSlider || !selectedTypeBtn) return;

            const area = parseInt(areaSlider.value, 10);
            const typeName = selectedTypeBtn.querySelector('strong').textContent.trim();
            const duration = selectedTypeBtn.getAttribute('data-duration');

            let rate = parseInt(selectedTypeBtn.getAttribute('data-rate-mid'), 10);
            let tierName = 'Menengah Favorit';

            if (selectedTier === 'std') {
                rate = parseInt(selectedTypeBtn.getAttribute('data-rate-std'), 10);
                tierName = 'Standar SNI';
            } else if (selectedTier === 'lux') {
                rate = parseInt(selectedTypeBtn.getAttribute('data-rate-lux'), 10);
                tierName = 'Mewah Eksklusif';
            }

            const totalPrice = area * rate;

            // Update UI elements
            areaDisplay.textContent = area;
            areaBreakdown.textContent = area + ' m²';
            typeDisplay.textContent = typeName;
            tierDisplay.textContent = tierName;
            rateDisplay.textContent = formatRupiah(rate) + ' / m²';
            priceDisplay.textContent = formatRupiah(totalPrice);
            durationDisplay.textContent = duration + ' Bulan';

            // Generate WhatsApp Consultation Text
            const waText = encodeURIComponent(
                `Halo BangunImpian Surabaya, saya telah melakukan simulasi biaya bangun di website:\n\n` +
                `*Rincian Simulasi:*\n` +
                `- Jenis Proyek: ${typeName}\n` +
                `- Rencana Luas: ${area} m²\n` +
                `- Spesifikasi: ${tierName}\n` +
                `- Estimasi Biaya: ${formatRupiah(totalPrice)}\n` +
                `- Perkiraan Waktu: ${duration} Bulan\n\n` +
                `Saya ingin konsultasi lebih lanjut dan jadwal survey gratis.`
            );

            waBtn.href = `https://wa.me/6285733867375?text=${waText}`;
        }

        typeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                typeBtns.forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                selectedTypeBtn = btn;
                updateCalculator();
            });
        });

        tierBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tierBtns.forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                selectedTier = btn.getAttribute('data-tier');
                updateCalculator();
            });
        });

        if (areaSlider) {
            areaSlider.addEventListener('input', updateCalculator);
        }

        // Run once on load
        updateCalculator();
    })();

    /* =======================================================
       2. BEFORE & AFTER RENOVATION SLIDER SCRIPT
       ======================================================= */
    (function() {
        const slider = document.getElementById('baSlider');
        const afterWrap = document.getElementById('baAfterWrap');
        const divider = document.getElementById('baDivider');

        if (!slider || !afterWrap || !divider) return;

        let isDragging = false;

        function setSliderPosition(percentage) {
            const clamped = Math.max(0, Math.min(100, percentage));
            afterWrap.style.width = clamped + '%';
            divider.style.left = clamped + '%';
            divider.setAttribute('aria-valuenow', Math.round(clamped));
        }

        function onMove(clientX) {
            const rect = slider.getBoundingClientRect();
            const x = clientX - rect.left;
            const percentage = (x / rect.width) * 100;
            setSliderPosition(percentage);
        }

        // Mouse Events
        divider.addEventListener('mousedown', () => { isDragging = true; });
        window.addEventListener('mouseup', () => { isDragging = false; });
        slider.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            onMove(e.clientX);
        });

        // Touch Events
        divider.addEventListener('touchstart', () => { isDragging = true; }, { passive: true });
        window.addEventListener('touchend', () => { isDragging = false; });
        slider.addEventListener('touchmove', (e) => {
            if (!isDragging || !e.touches[0]) return;
            onMove(e.touches[0].clientX);
        }, { passive: true });

        // Keyboard Accessibility (ArrowLeft & ArrowRight)
        divider.addEventListener('keydown', (e) => {
            let current = parseFloat(divider.style.left) || 50;
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                setSliderPosition(current - 5);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                setSliderPosition(current + 5);
            }
        });
    })();
</script>
@endsection
