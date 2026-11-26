@extends('layouts.app')

@section('title', 'Galeri Portofolio Proyek Arsitektur dan Konstruksi: BangunImpian')
@section('meta_description', 'Dokumentasi proyek arsitektur, rumah tinggal, masjid, ruko komersial, dan interior yang dikerjakan oleh BangunImpian di Surabaya dan sekitarnya.')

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

    /* Portfolio Section */
    .portfolio-gallery-section {
        padding: 5rem 0;
        background: #ffffff;
    }

    /* Filter Bar */
    .portfolio-filter-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-bottom: 3.5rem;
    }

    .filter-btn {
        background: #f1f5f9;
        color: var(--text-dark);
        border: 1px solid var(--border-subtle);
        padding: 0.55rem 1.25rem;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn:hover {
        background: #e2e8f0;
    }

    .filter-btn.is-active {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }

    /* Project Cards Grid */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .project-card {
        border-radius: 12px;
        border: 1px solid var(--border-subtle);
        background: #ffffff;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .project-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .project-img-wrap {
        position: relative;
        height: 250px;
        background: #1a2f4a;
        overflow: hidden;
    }

    .project-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .project-card:hover .project-img-wrap img {
        transform: scale(1.04);
    }

    .project-category-tag {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: rgba(14, 27, 46, 0.9);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 4px;
        letter-spacing: 0.05em;
    }

    .project-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .project-card-body h2 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .project-card-body p {
        font-size: 0.9rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 1.25rem;
        flex-grow: 1;
    }

    .project-specs {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }

    .btn-view-project-detail {
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        color: var(--primary);
        font-weight: 700;
        font-size: 0.88rem;
        padding: 0.6rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        transition: all 0.2s;
    }

    .btn-view-project-detail:hover {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }

    /* Modal / Lightbox Styles */
    .project-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(14, 27, 46, 0.75);
        backdrop-filter: blur(4px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .project-modal-backdrop.is-open {
        display: flex;
        animation: modalFadeIn 0.25s ease-out;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }

    .project-modal-card {
        background: #ffffff;
        border-radius: 16px;
        max-width: 720px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
        border: 1px solid var(--border-subtle);
    }

    .modal-close-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 20;
        font-size: 1.1rem;
        color: var(--text-dark);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .modal-close-btn:hover {
        background: #f1f5f9;
        color: #b91c1c;
    }

    .modal-img-wrap {
        width: 100%;
        height: 360px;
        background: #1a2f4a;
        position: relative;
    }

    .modal-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .modal-body-content {
        padding: 2rem;
    }

    .modal-specs-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin: 1.25rem 0 1.5rem;
    }

    .modal-spec-item strong {
        display: block;
        font-size: 0.78rem;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.05em;
        margin-bottom: 0.2rem;
    }

    .modal-spec-item span {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--primary);
    }

    @media (max-width: 991px) {
        .projects-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .projects-grid {
            grid-template-columns: 1fr;
        }
        .modal-specs-grid {
            grid-template-columns: 1fr;
        }
        .modal-img-wrap {
            height: 240px;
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
            <span aria-current="page">Portofolio</span>
        </nav>
        <h1>Galeri Dokumentasi Proyek BangunImpian</h1>
        <p>Rekam jejak pelaksanaan konstruksi nyata: rumah tinggal keluarga, ruko niaga, kafe, masjid, dan hunian sewa di Surabaya dan sekitarnya.</p>
    </div>
</header>

<!-- Portfolio Gallery -->
<section class="portfolio-gallery-section" aria-labelledby="gallery-title">
    <div class="content-container">
        <h2 id="gallery-title" class="sr-only">Daftar Proyek Portofolio</h2>

        <!-- Filter Controls -->
        <div class="portfolio-filter-bar" role="toolbar" aria-label="Filter Kategori Proyek">
            <button type="button" class="filter-btn is-active" data-filter="all" aria-pressed="true">Semua Kategori</button>
            <button type="button" class="filter-btn" data-filter="Residensial" aria-pressed="false">Residensial</button>
            <button type="button" class="filter-btn" data-filter="Komersial" aria-pressed="false">Komersial</button>
            <button type="button" class="filter-btn" data-filter="Renovasi" aria-pressed="false">Renovasi</button>
            <button type="button" class="filter-btn" data-filter="Fasilitas Publik" aria-pressed="false">Fasilitas Publik</button>
            <button type="button" class="filter-btn" data-filter="Interior" aria-pressed="false">Interior</button>
        </div>

        @php
            $portfolios = \App\Models\Portfolio::latest()->get();
        @endphp

        <div class="projects-grid" id="projectsGrid">
            @if($portfolios->isNotEmpty())
                @foreach($portfolios as $item)
                    @php
                        $imgUrl = $item->gambar ? Storage::url($item->gambar) : '/images/hero-bg.jpg';
                    @endphp
                    <article class="project-card" data-category="{{ $item->kategori }}">
                        <div class="project-img-wrap">
                            <span class="project-category-tag">{{ $item->kategori }}</span>
                            @if($item->gambar)
                                <img src="{{ $imgUrl }}" alt="Dokumentasi fisik {{ $item->nama_proyek }}" loading="lazy">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white bg-secondary">
                                    <i class="fas fa-building fa-2x" aria-hidden="true"></i>
                                </div>
                            @endif
                        </div>
                        <div class="project-card-body">
                            <h2>{{ $item->nama_proyek }}</h2>
                            <p>{{ $item->judul }}</p>
                            <div class="project-specs">
                                <span><i class="fas fa-ruler-combined me-1 text-primary" aria-hidden="true"></i> {{ $item->luas }}</span>
                                <span><i class="fas fa-calendar me-1 text-primary" aria-hidden="true"></i> Tahun {{ $item->tahun }}</span>
                            </div>

                            <button type="button"
                                    class="btn-view-project-detail"
                                    data-title="{{ $item->nama_proyek }}"
                                    data-subtitle="{{ $item->judul }}"
                                    data-category="{{ $item->kategori }}"
                                    data-area="{{ $item->luas }}"
                                    data-year="{{ $item->tahun }}"
                                    data-desc="{{ $item->deskripsi }}"
                                    data-img="{{ $imgUrl }}"
                                    aria-label="Lihat rincian lengkap proyek {{ $item->nama_proyek }}">
                                <i class="fas fa-expand me-1" aria-hidden="true"></i> Lihat Spesifikasi & Detail
                            </button>
                        </div>
                    </article>
                @endforeach
            @else
                <!-- Fallback real items from images directory -->
                <article class="project-card" data-category="Komersial">
                    <div class="project-img-wrap">
                        <span class="project-category-tag">Komersial</span>
                        <img src="/images/cafe dog.png" alt="Proyek Kafe Surabaya" loading="lazy">
                    </div>
                    <div class="project-card-body">
                        <h2>Kafe & Resto Modern</h2>
                        <p>Desain arsitektur dan interior ruang usaha komersial berkonsep kontemporer.</p>
                        <div class="project-specs">
                            <span>Luas: 280 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                        <button type="button" class="btn-view-project-detail"
                                data-title="Kafe & Resto Modern"
                                data-subtitle="Desain arsitektur dan interior ruang usaha komersial berkonsep kontemporer."
                                data-category="Komersial"
                                data-area="280 m²"
                                data-year="2024"
                                data-desc="Pengerjaan tata ruang komersial modern di Surabaya dengan sirkulasi pengunjung yang lega, pencahayaan hangat, dan fasad kaca kokoh."
                                data-img="/images/cafe dog.png">
                            <i class="fas fa-expand me-1" aria-hidden="true"></i> Lihat Spesifikasi & Detail
                        </button>
                    </div>
                </article>

                <article class="project-card" data-category="Fasilitas Publik">
                    <div class="project-img-wrap">
                        <span class="project-category-tag">Fasilitas Publik</span>
                        <img src="/images/int masjid.jpg" alt="Interior Masjid Darussalam Surabaya" loading="lazy">
                    </div>
                    <div class="project-card-body">
                        <h2>Interior Masjid Darussalam</h2>
                        <p>Penataan akustik ruang sholat utama, tata cahaya alami, dan ornamen islami presisi.</p>
                        <div class="project-specs">
                            <span>Luas: 450 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                        <button type="button" class="btn-view-project-detail"
                                data-title="Interior Masjid Darussalam"
                                data-subtitle="Penataan akustik ruang sholat utama, tata cahaya alami, dan ornamen islami presisi."
                                data-category="Fasilitas Publik"
                                data-area="450 m²"
                                data-year="2024"
                                data-desc="Pengerjaan interior ruang ibadah dengan plafon akustik khusus, kisi-kisi peredam gema, pencahayaan tersembunyi, dan lantai granit bergaransi."
                                data-img="/images/int masjid.jpg">
                            <i class="fas fa-expand me-1" aria-hidden="true"></i> Lihat Spesifikasi & Detail
                        </button>
                    </div>
                </article>

                <article class="project-card" data-category="Residensial">
                    <div class="project-img-wrap">
                        <span class="project-category-tag">Residensial</span>
                        <img src="/images/kontruksi baru.jpg" alt="Konstruksi Rumah Baru Surabaya" loading="lazy">
                    </div>
                    <div class="project-card-body">
                        <h2>Rumah Tinggal Tropis Modern</h2>
                        <p>Pembangunan rumah tinggal 2 lantai dengan ventilasi silang optimal dan struktur beton SNI.</p>
                        <div class="project-specs">
                            <span>Luas: 220 m²</span>
                            <span>Tahun: 2024</span>
                        </div>
                        <button type="button" class="btn-view-project-detail"
                                data-title="Rumah Tinggal Tropis Modern"
                                data-subtitle="Pembangunan rumah tinggal 2 lantai dengan ventilasi silang optimal dan struktur beton SNI."
                                data-category="Residensial"
                                data-area="220 m²"
                                data-year="2024"
                                data-desc="Konstruksi hunian bertingkat dengan pondasi tiang pancang kokoh, dinding bata ringan rapi, dan atap baja ringan bersertifikat SNI."
                                data-img="/images/kontruksi baru.jpg">
                            <i class="fas fa-expand me-1" aria-hidden="true"></i> Lihat Spesifikasi & Detail
                        </button>
                    </div>
                </article>
            @endif
        </div>
    </div>
</section>

<!-- Callout -->
<section style="background: var(--surface-stone); padding: 4.5rem 0; border-top: 1px solid var(--border-subtle);">
    <div class="content-container text-center" style="max-width: 680px;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--primary); margin-bottom: 0.75rem;">
            Ingin Mengkonsultasikan Proyek Serupa?
        </h2>
        <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.6; margin-bottom: 1.75rem;">
            Diskusikan kebutuhan denah, spesifikasi bahan, dan perkiraan biaya proyek Anda langsung bersama tim teknis kami.
        </p>
        <a href="{{ route('kontak') }}" class="btn-hero-primary" style="background: var(--primary); color: #ffffff;">
            <i class="fas fa-envelope-open-text me-1" aria-hidden="true"></i> Hubungi Studio BangunImpian
        </a>
    </div>
</section>

<!-- INTERACTIVE LIGHTBOX / DETAIL MODAL -->
<div id="projectDetailModal" class="project-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalProjectTitle" aria-hidden="true">
    <div class="project-modal-card">
        <button type="button" id="modalCloseBtn" class="modal-close-btn" aria-label="Tutup jendela rincian proyek">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>

        <div class="modal-img-wrap">
            <img id="modalProjectImg" src="/images/hero-bg.jpg" alt="Pratinjau proyek portofolio">
        </div>

        <div class="modal-body-content">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span id="modalProjectCategory" class="badge bg-primary text-white fs-6 px-3 py-1">Kategori</span>
                <span id="modalProjectYear" class="text-muted small">Tahun 2024</span>
            </div>

            <h3 id="modalProjectTitle" class="fs-3 fw-bold text-dark mb-1">Nama Proyek</h3>
            <p id="modalProjectSubtitle" class="text-muted fs-6 mb-3">Deskripsi ringkas proyek</p>

            <div class="modal-specs-grid">
                <div class="modal-spec-item">
                    <strong>Luas Bangunan</strong>
                    <span id="modalProjectArea">0 m²</span>
                </div>
                <div class="modal-spec-item">
                    <strong>Basis Pelaksanaan</strong>
                    <span>Surabaya & Jatim</span>
                </div>
                <div class="modal-spec-item">
                    <strong>Status Proyek</strong>
                    <span class="text-success"><i class="fas fa-check-circle me-1"></i> Selesai Terpasang</span>
                </div>
            </div>

            <h4 class="h6 fw-bold text-dark mb-2">Konsep & Cakupan Pekerjaan</h4>
            <div id="modalProjectDesc" class="text-body mb-4" style="line-height: 1.7; white-space: pre-line;">
                Rincian pekerjaan proyek.
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a id="modalWhatsAppBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-hero-primary" style="flex: 1; justify-content: center; background: #25d366; color: #ffffff;">
                    <i class="fab fa-whatsapp fa-lg" aria-hidden="true"></i> Konsultasikan Desain Serupa
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    (function() {
        // Category Filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.project-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const category = btn.getAttribute('data-filter');

                filterBtns.forEach(b => {
                    b.classList.remove('is-active');
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.add('is-active');
                btn.setAttribute('aria-pressed', 'true');

                cards.forEach(card => {
                    const cardCat = card.getAttribute('data-category');
                    if (category === 'all' || cardCat === category) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Detail Modal Controller
        const modal = document.getElementById('projectDetailModal');
        const closeBtn = document.getElementById('modalCloseBtn');
        const modalTitle = document.getElementById('modalProjectTitle');
        const modalSubtitle = document.getElementById('modalProjectSubtitle');
        const modalCat = document.getElementById('modalProjectCategory');
        const modalYear = document.getElementById('modalProjectYear');
        const modalArea = document.getElementById('modalProjectArea');
        const modalDesc = document.getElementById('modalProjectDesc');
        const modalImg = document.getElementById('modalProjectImg');
        const modalWaBtn = document.getElementById('modalWhatsAppBtn');

        function openModal(data) {
            modalTitle.textContent = data.title;
            modalSubtitle.textContent = data.subtitle;
            modalCat.textContent = data.category;
            modalYear.textContent = 'Tahun ' + data.year;
            modalArea.textContent = data.area;
            modalDesc.textContent = data.desc;
            modalImg.src = data.img;
            modalImg.alt = 'Dokumentasi ' + data.title;

            const waMsg = encodeURIComponent(
                `Halo BangunImpian Surabaya, saya tertarik dengan portofolio *${data.title}* (${data.category}, luas ${data.area}).\n\n` +
                `Saya ingin berkonsultasi mengenai rencana pembangunan dengan konsep atau spesifikasi serupa.`
            );
            modalWaBtn.href = `https://wa.me/6285733867375?text=${waMsg}`;

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        }

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.btn-view-project-detail').forEach(btn => {
            btn.addEventListener('click', () => {
                openModal({
                    title: btn.getAttribute('data-title'),
                    subtitle: btn.getAttribute('data-subtitle'),
                    category: btn.getAttribute('data-category'),
                    area: btn.getAttribute('data-area'),
                    year: btn.getAttribute('data-year'),
                    desc: btn.getAttribute('data-desc'),
                    img: btn.getAttribute('data-img')
                });
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    })();
</script>
@endsection
