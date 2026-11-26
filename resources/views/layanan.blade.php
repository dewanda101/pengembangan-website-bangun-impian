@extends('layouts.app')

@section('title', 'Layanan Jasa Arsitektur dan Konstruksi Surabaya: BangunImpian')
@section('meta_description', 'Layanan lengkap BangunImpian: Desain arsitektur, perhitungan struktur, konstruksi gedung baru, renovasi hunian, dan desain interior di Surabaya.')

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

    /* Services List */
    .services-catalog {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .services-catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .catalog-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2.25rem 2rem;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .catalog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .catalog-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        background: var(--primary);
        color: var(--accent-lt);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 1.5rem;
    }

    .catalog-card h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .catalog-card p {
        font-size: 0.92rem;
        color: var(--text-muted);
        line-height: 1.65;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .catalog-features {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem;
        border-top: 1px solid #f1f5f9;
        padding-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        font-size: 0.88rem;
    }

    .catalog-features li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-body);
    }

    .catalog-features i {
        color: #1b7a43;
        font-size: 0.8rem;
    }

    .catalog-actions {
        display: flex;
        gap: 0.5rem;
        flex-direction: column;
    }

    .btn-wa-service {
        background: #25d366;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.65rem 1rem;
        border-radius: 6px;
        text-align: center;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background 0.2s;
    }

    .btn-wa-service:hover {
        background: #1eb857;
        color: #ffffff;
    }

    /* Deliverables Section */
    .deliverables-section {
        padding: 5rem 0;
        background: #ffffff;
        border-top: 1px solid var(--border-subtle);
    }

    .deliverables-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .deliverable-box {
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 1.75rem 1.5rem;
    }

    .deliverable-box h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .deliverable-box p {
        font-size: 0.88rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* Real FAQ Section */
    .faq-section {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .faq-list {
        max-width: 820px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .faq-item {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        overflow: hidden;
    }

    .faq-question {
        width: 100%;
        padding: 1.25rem 1.5rem;
        background: none;
        border: none;
        text-align: left;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .faq-question:hover {
        background: #f8fafc;
    }

    .faq-answer {
        padding: 0 1.5rem 1.25rem;
        font-size: 0.95rem;
        color: var(--text-body);
        line-height: 1.7;
    }

    @media (max-width: 991px) {
        .services-catalog-grid,
        .deliverables-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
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
            <span aria-current="page">Layanan Jasa</span>
        </nav>
        <h1>Paket Jasa Arsitektur & Pelaksanaan Konstruksi</h1>
        <p>Solusi teknis fleksibel sesuai kebutuhan ruang, kondisi tapak lahan, dan sasaran anggaran investasi Anda di Surabaya dan Jawa Timur.</p>
    </div>
</header>

<!-- Services Catalog -->
<section class="services-catalog" aria-labelledby="catalog-title">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Spesifikasi Layanan</span>
            <h2 id="catalog-title" class="section-title">Pilihan Paket Jasa Konstruksi</h2>
            <p class="section-desc">Pilih paket layanan terpisah atau integrasikan seluruh alur mulai dari desain hingga fisik bangunan berdiri.</p>
        </div>

        <div class="services-catalog-grid">
            @php
                $layanans = \App\Models\Layanan::all();
            @endphp

            @if($layanans->isNotEmpty())
                @foreach($layanans as $item)
                    <article class="catalog-card">
                        <div class="catalog-icon-wrap" aria-hidden="true">
                            <i class="fas fa-city"></i>
                        </div>
                        <h2>{{ $item->judul }}</h2>
                        <p>{{ $item->deskripsi }}</p>

                        <ul class="catalog-features">
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $item->fitur_1 }}</li>
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $item->fitur_2 }}</li>
                            <li><i class="fas fa-check" aria-hidden="true"></i> {{ $item->fitur_3 }}</li>
                        </ul>

                        @if($item->harga_dasar > 0)
                            <div style="margin: 0.85rem 0 0.5rem; font-size: 0.95rem; font-weight: 700; color: var(--primary);">
                                Mulai dari: <span style="color: var(--accent); font-size: 1.1rem;">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span> / {{ $item->satuan }}
                            </div>
                        @endif

                        <div class="catalog-actions">
                            <a href="{{ route('pesanan.create', ['layanan_id' => $item->id]) }}"
                               class="btn-wa-service" style="background: var(--accent); color: #000; font-weight: 700; border: none; margin-bottom: 0.5rem;">
                                <i class="fas fa-file-signature" aria-hidden="true"></i> Pesan & Buat Estimasi
                            </a>
                            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20berkonsultasi%20mengenai%20layanan%20{{ urlencode($item->judul) }}."
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-wa-service">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i> Tanya via WhatsApp
                            </a>
                            <a href="{{ route('kontak') }}" class="service-card-action text-center mt-2">
                                Ajukan Formulir Konsultasi <i class="fas fa-arrow-right fa-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <article class="catalog-card">
                    <div class="catalog-icon-wrap"><i class="fas fa-drafting-compass"></i></div>
                    <h2>Desain Arsitektur & DED</h2>
                    <p>Perencanaan ruang berestetika tinggi dan fungsional dilengkapi gambar kerja siap bangun dan visualisasi 3D.</p>
                    <ul class="catalog-features">
                        <li><i class="fas fa-check"></i> Denah 2D & Gambar Kerja Arsitektur</li>
                        <li><i class="fas fa-check"></i> Visual 3D Render Eksterior & Interior</li>
                        <li><i class="fas fa-check"></i> Rencana Anggaran Biaya (RAB) Rinci</li>
                    </ul>
                    <div class="catalog-actions">
                        <a href="{{ route('kontak') }}" class="btn-wa-service"><i class="fab fa-whatsapp"></i> Konsultasi via WhatsApp</a>
                    </div>
                </article>
            @endif
        </div>
    </div>
</section>

<!-- Deliverables Section -->
<section class="deliverables-section" aria-labelledby="deliverables-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Hasil Nyata</span>
            <h2 id="deliverables-heading" class="section-title">Dokumen Teknis yang Anda Terima</h2>
            <p class="section-desc">Kepastian hukum dan teknis yang menyertai setiap kontrak kerja sama dengan BangunImpian.</p>
        </div>

        <div class="deliverables-grid">
            <div class="deliverable-box">
                <h3><i class="fas fa-book-open text-primary" aria-hidden="true"></i> Gambar DED Lengkap</h3>
                <p>Dokumen cetak dan digital berisikan detail pondasi, pembesian sloof/kolom, denah sanitasi, dan jalur instalasi listrik.</p>
            </div>

            <div class="deliverable-box">
                <h3><i class="fas fa-table-list text-primary" aria-hidden="true"></i> File RAB Transparan</h3>
                <p>Lembar perhitungan terbuka berisikan volume meter persegi, harga satuan bahan, upah tukang, dan spesifikasi merk.</p>
            </div>

            <div class="deliverable-box">
                <h3><i class="fas fa-signature text-primary" aria-hidden="true"></i> SPK Bermaterai Resmi</h3>
                <p>Surat Perjanjian Kerja berkekuatan hukum yang merinci hak, kewajiban, jadwal termin, dan penalti keterlambatan.</p>
            </div>

            <div class="deliverable-box">
                <h3><i class="fas fa-certificate text-primary" aria-hidden="true"></i> Sertifikat Garansi</h3>
                <p>Dokumen jaminan masa retensi pemeliharaan struktur dan kebocoran atap setelah serah terima bangunan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Real Questions Section -->
<section class="faq-section" aria-labelledby="faq-heading">
    <div class="content-container">
        <div class="section-header-block">
            <span class="section-tag">Tanya Jawab</span>
            <h2 id="faq-heading" class="section-title">Pertanyaan yang Kerap Diajukan Klien</h2>
            <p class="section-desc">Jawaban langsung terkait alur kerja sama, sistem pembayaran, dan operasional proyek.</p>
        </div>

        <div class="faq-list">
            <details class="faq-item" open>
                <summary class="faq-question">
                    <span>Apakah bisa memesan jasa desain arsitektur saja tanpa pelaksanaan konstruksi?</span>
                </summary>
                <div class="faq-answer">
                    Bisa. Kami melayani jasa perencanaan desain arsitektur mandiri. Anda akan menerima paket gambar konseptual 3D, gambar kerja detail (DED) lengkap, dan dokumen Rencana Anggaran Biaya (RAB) yang siap ditenderkan ke kontraktor pilihan Anda.
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Bagaimana mekanisme pembayaran untuk pelaksanaan pembangunan fisik?</span>
                </summary>
                <div class="faq-answer">
                    Pembayaran tidak dilakukan penuh di muka. Kami menerapkan sistem pembayaran termin bertahap sesuai persentase progres fisik nyata yang telah diverifikasi di lapangan (misalnya: DP awal, termin penyelesaian struktur, termin dinding/atap, termin finishing, dan retensi garansi).
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Apakah BangunImpian melayani proyek di luar kota Surabaya?</span>
                </summary>
                <div class="faq-answer">
                    Ya. Selain wilayah Kota Surabaya, kami secara rutin menangani proyek di wilayah Sidoarjo, Gresik, Mojokerto, Pasuruan, Malang, dan area Jawa Timur sekitarnya.
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span>Bagaimana jika terjadi revisi desain selama proses perancangan?</span>
                </summary>
                <div class="faq-answer">
                    Pada tahap perencanaan arsitektur, kami memberikan kesempatan konsultasi dan revisi denah serta fasad hingga mencapai kesepakatan final sebelum masuk ke tahap penerbitan gambar kerja teknis (DED).
                </div>
            </details>
        </div>
    </div>
</section>
@endsection
