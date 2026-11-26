@extends('layouts.app')

@section('title', 'Tentang BangunImpian: Profil Studio Arsitektur dan Konstruksi Surabaya')
@section('meta_description', 'Profil BangunImpian: tim perencana arsitektur, insinyur struktur, dan kontraktor berpengalaman yang melayani Surabaya dan Jawa Timur.')

@section('extra-css')
<style>
    .page-hero-banner {
        background: var(--primary);
        color: #ffffff;
        padding: 4.5rem 0 3.5rem;
        border-bottom: 2px solid var(--accent);
    }

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 1rem;
    }

    .breadcrumb-nav a {
        color: var(--accent-lt);
        text-decoration: none;
    }

    .page-hero-banner h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .page-hero-banner p {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.85);
        max-width: 650px;
        line-height: 1.6;
        margin: 0;
    }

    /* About Story */
    .about-story-section {
        padding: 5rem 0;
        background: #ffffff;
    }

    .about-grid-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3.5rem;
        align-items: center;
    }

    .about-img-box {
        position: relative;
    }

    .about-img-box img {
        width: 100%;
        height: 440px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid var(--border-subtle);
    }

    .about-badge-card {
        position: absolute;
        bottom: -1rem;
        right: -1rem;
        background: var(--primary);
        color: #ffffff;
        padding: 1.25rem 1.75rem;
        border-radius: 8px;
        border: 2px solid var(--accent);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .about-badge-card strong {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        color: var(--accent-lt);
        display: block;
        line-height: 1.1;
    }

    .about-badge-card span {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgba(255, 255, 255, 0.75);
    }

    .about-story-text h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1.25rem;
        line-height: 1.25;
    }

    .about-story-text p {
        color: var(--text-body);
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 1.25rem;
    }

    .story-points {
        list-style: none;
        padding: 0;
        margin: 1.5rem 0 2rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .story-points li {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        font-size: 0.95rem;
        color: var(--text-dark);
    }

    .story-points i {
        color: var(--accent);
        margin-top: 0.25rem;
    }

    /* Core Values */
    .values-section {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .value-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2.25rem 2rem;
        border-top: 4px solid var(--accent);
    }

    .value-card h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .value-card p {
        font-size: 0.92rem;
        color: var(--text-muted);
        line-height: 1.65;
        margin: 0;
    }

    /* Operational Principles */
    .workflow-section {
        padding: 5rem 0;
        background: #ffffff;
    }

    .workflow-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .workflow-item {
        padding: 1.75rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        background: #fafafa;
    }

    .workflow-num {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--accent);
        margin-bottom: 0.5rem;
    }

    .workflow-item h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .workflow-item p {
        font-size: 0.88rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 991px) {
        .about-grid-two,
        .values-grid,
        .workflow-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<header class="page-hero-banner">
    <div class="content-container">
        <nav class="breadcrumb-nav" aria-label="Navigasi Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
            <span aria-current="page">Tentang Kami</span>
        </nav>
        <h1>Profil BangunImpian Surabaya</h1>
        <p>Studio perencanaan arsitektur, perhitungan struktur, dan kontraktor pelaksana berdedikasi tinggi di Surabaya dan Jawa Timur.</p>
    </div>
</header>

<!-- Story Section -->
<section class="about-story-section" aria-labelledby="story-title">
    <div class="content-container">
        <div class="about-grid-two">
            <div class="about-img-box">
                <img src="/images/hero-bg.jpg" alt="Aktivitas teknis perencanaan arsitektur BangunImpian" loading="lazy">
                <div class="about-badge-card">
                    <strong>Surabaya</strong>
                    <span>Basis Operasional & Studio</span>
                </div>
            </div>

            <div class="about-story-text">
                <h2 id="story-title">Membangun Dengan Kejujuran Teknis dan Ketepatan Mutu</h2>
                <p>
                    BangunImpian didirikan dengan satu komitmen mendasar: menghilangkan ketidakpastian dalam proses pembangunan. Kami menyadari bahwa membangun rumah, ruko, atau fasilitas komersial merupakan salah satu investasi terbesar dalam hidup klien kami.
                </p>
                <p>
                    Oleh karena itu, kami menolak pendekatan estimasi biaya yang samar atau pengerjaan yang tidak terukur. Setiap garis denah yang kami gambar memiliki perhitungan struktural yang dapat dipertanggungjawabkan, dan setiap angka dalam RAB kami dapat diverifikasi secara transparan.
                </p>

                <ul class="story-points">
                    <li>
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <span><strong>Tim Ahli Terpadu:</strong> Kolaborasi erat antara arsitek konseptual, drafter teknis, insinyur sipil, dan mandor lapangan.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <span><strong>Material Sesuai Spesifikasi:</strong> Tidak ada penurunan mutu material tanpa persetujuan tertulis dari pemilik bangunan.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <span><strong>Laporan Kerja Berkala:</strong> Dokumentasi foto progres mingguan dan pencatatan volume fisik yang transparan.</span>
                    </li>
                </ul>

                <div>
                    <a href="{{ route('kontak') }}" class="btn-hero-primary" style="background: var(--primary); color: #ffffff;">
                        <i class="fas fa-handshake me-1" aria-hidden="true"></i> Konsultasikan Proyek Anda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="values-section" aria-labelledby="values-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Prinsip Kerja</span>
            <h2 id="values-heading" class="section-title">Nilai Utama yang Kami Pegang</h2>
            <p class="section-desc">Standar operasional yang kami terapkan pada setiap proyek yang kami tangani.</p>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <h3><i class="fas fa-file-invoice-dollar text-primary" aria-hidden="true"></i> Transparansi Biaya</h3>
                <p>Rincian Anggaran Biaya (RAB) dibuat per item pekerjaan lengkap dengan satuan volume dan merk material, sehingga tidak ada pembengkakan biaya mendadak.</p>
            </div>

            <div class="value-card">
                <h3><i class="fas fa-ruler-combined text-primary" aria-hidden="true"></i> Presisi Struktur</h3>
                <p>Kekuatan pondasi, balok, dan kolom dihitung cermat sesuai beban gedung serta karakteristik tanah setempat di wilayah Surabaya dan sekitarnya.</p>
            </div>

            <div class="value-card">
                <h3><i class="fas fa-shield-halved text-primary" aria-hidden="true"></i> Garansi Purna Jual</h3>
                <p>Pemberian masa retensi pemeliharaan setelah serah terima kunci untuk memastikan tidak ada kebocoran atap, keretakan rambut, atau kendala instalasi.</p>
            </div>
        </div>
    </div>
</section>

<!-- Practical Workflow -->
<section class="workflow-section" aria-labelledby="workflow-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Tahapan Kolaborasi</span>
            <h2 id="workflow-heading" class="section-title">Bagaimana Kami Bekerja Sama dengan Anda</h2>
            <p class="section-desc">Empat tahapan terstruktur mulai dari pertemuan pertama hingga gedung siap ditempati.</p>
        </div>

        <div class="workflow-grid">
            <div class="workflow-item">
                <div class="workflow-num" aria-hidden="true">01</div>
                <h4>Survey & Analisis Lahan</h4>
                <p>Kami mengunjungi lokasi proyek, mengukur batas lahan, mengecek arah matahari, serta mempelajari akses jalan.</p>
            </div>

            <div class="workflow-item">
                <div class="workflow-num" aria-hidden="true">02</div>
                <h4>Desain & Pengesahan RAB</h4>
                <p>Penyusunan gambar denah 2D, visual 3D, dan perhitungan RAB hingga disepakati bersama oleh pemilik.</p>
            </div>

            <div class="workflow-item">
                <div class="workflow-num" aria-hidden="true">03</div>
                <h4>Kontrak SPK & Konstruksi</h4>
                <p>Penandatanganan Surat Perjanjian Kerja resmi dengan jadwal termin pembayaran bertahap sesuai progres fisik.</p>
            </div>

            <div class="workflow-item">
                <div class="workflow-num" aria-hidden="true">04</div>
                <h4>Inspeksi Akhir & Serah Terima</h4>
                <p>Pengecekan bersama seluruh fungsi kelistrikan, sanitasi, dan finishing sebelum penyerahan kunci resmi.</p>
            </div>
        </div>
    </div>
</section>
@endsection
