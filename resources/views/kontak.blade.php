@extends('layouts.app')

@section('title', 'Hubungi BangunImpian Surabaya: Konsultasi Arsitek & Konstruksi')
@section('meta_description', 'Hubungi studio arsitektur dan kontraktor BangunImpian di Surabaya. Konsultasikan rencana bangun rumah, ruko, atau renovasi bangunan Anda.')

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

    /* Contact Section Layout */
    .contact-main-section {
        padding: 5rem 0;
        background: var(--surface-stone);
    }

    .contact-layout-grid {
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 3rem;
    }

    /* Left Info Cards */
    .contact-info-col {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .info-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.75rem;
    }

    .info-card h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .contact-detail-row {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .contact-detail-row:last-child {
        margin-bottom: 0;
    }

    .detail-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background: #f1f5f9;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .detail-body strong {
        display: block;
        font-size: 0.82rem;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.05em;
        margin-bottom: 0.2rem;
    }

    .detail-body a,
    .detail-body span {
        font-size: 0.95rem;
        color: var(--text-dark);
        text-decoration: none;
        font-weight: 600;
        line-height: 1.4;
    }

    .detail-body a:hover {
        color: var(--accent);
    }

    .detail-body small {
        display: block;
        color: var(--text-muted);
        font-size: 0.82rem;
        margin-top: 0.25rem;
    }

    .office-hours-list {
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
        color: var(--text-body);
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .office-hours-list li {
        display: flex;
        justify-content: space-between;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .office-hours-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    /* Right Form Card */
    .form-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    .form-card h2 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .form-card p.form-subtitle {
        font-size: 0.95rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .form-group-item {
        margin-bottom: 1.5rem;
    }

    .form-label-custom {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.45rem;
    }

    .form-input-custom,
    .form-select-custom,
    .form-textarea-custom {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.95rem;
        color: var(--text-dark);
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-input-custom:focus,
    .form-select-custom:focus,
    .form-textarea-custom:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(184, 148, 63, 0.2);
    }

    .form-row-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    .btn-submit-consultation {
        width: 100%;
        background: var(--primary);
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        padding: 0.95rem 1.5rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        transition: background 0.2s, transform 0.1s;
    }

    .btn-submit-consultation:hover {
        background: var(--primary-mid);
    }

    .btn-submit-consultation:active {
        transform: scale(0.99);
    }

    .form-privacy-note {
        font-size: 0.8rem;
        color: var(--text-muted);
        text-align: center;
        margin-top: 1rem;
        line-height: 1.5;
    }

    @media (max-width: 991px) {
        .contact-layout-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .form-row-two {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .form-card {
            padding: 1.5rem;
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
            <span aria-current="page">Kontak Kami</span>
        </nav>
        <h1>Hubungi Studio BangunImpian Surabaya</h1>
        <p>Konsultasikan kebutuhan desain arsitektur, perhitungan RAB, atau pelaksanaan konstruksi fisik proyek Anda secara langsung.</p>
    </div>
</header>

<!-- Main Contact Section -->
<section class="contact-main-section" aria-labelledby="contact-heading">
    <div class="content-container">
        <h2 id="contact-heading" class="sr-only">Informasi Kontak & Formulir Konsultasi</h2>

        <div class="contact-layout-grid">
            <!-- Left Info Column -->
            <div class="contact-info-col">
                <div class="info-card">
                    <h2>
                        <i class="fas fa-address-book text-primary" aria-hidden="true"></i>
                        Informasi Kantor & Kontak
                    </h2>

                    <!-- Phone / WhatsApp -->
                    <div class="contact-detail-row">
                        <div class="detail-icon-box" aria-hidden="true">
                            <i class="fab fa-whatsapp text-success"></i>
                        </div>
                        <div class="detail-body">
                            <strong>WhatsApp / Telepon</strong>
                            <a href="https://wa.me/6285733867375" target="_blank" rel="noopener noreferrer">+62 857 3386 7375</a>
                            <small>Respon cepat untuk tanya jawab teknis dan jadwal survey</small>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-detail-row">
                        <div class="detail-icon-box" aria-hidden="true">
                            <i class="fas fa-envelope text-primary"></i>
                        </div>
                        <div class="detail-body">
                            <strong>Email Resmi</strong>
                            <a href="mailto:infobangunimpian@gmail.com">infobangunimpian@gmail.com</a>
                            <small>Kirim lampiran denah, sertifikat, atau dokumen pendukung</small>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="contact-detail-row">
                        <div class="detail-icon-box" aria-hidden="true">
                            <i class="fas fa-map-location-dot text-danger"></i>
                        </div>
                        <div class="detail-body">
                            <strong>Alamat Studio</strong>
                            <span>Jl. Pakis 2 No 16, Surabaya, Jawa Timur 60186</span>
                            <small>Wilayah operasional: Surabaya, Sidoarjo, Gresik, & Jawa Timur</small>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="info-card">
                    <h2>
                        <i class="fas fa-clock text-primary" aria-hidden="true"></i>
                        Jam Kerja Operasional
                    </h2>
                    <ul class="office-hours-list">
                        <li>
                            <span>Senin - Jumat</span>
                            <strong>08.00 - 17.00 WIB</strong>
                        </li>
                        <li>
                            <span>Sabtu</span>
                            <strong>08.00 - 15.00 WIB</strong>
                        </li>
                        <li>
                            <span>Minggu / Hari Libur</span>
                            <span class="text-muted">Janji Temu Khusus</span>
                        </li>
                    </ul>
                </div>

                <!-- Fast WhatsApp Action Box -->
                <div class="info-card" style="background: var(--primary); color: #ffffff; border-color: var(--accent);">
                    <h3 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 0.5rem; font-weight: 700;">
                        Butuh Diskusi Langsung di Lokasi?
                    </h3>
                    <p style="color: rgba(255, 255, 255, 0.8); font-size: 0.88rem; line-height: 1.6; margin-bottom: 1.25rem;">
                        Hubungi arsitek lapangan kami langsung via WhatsApp untuk menjadwalkan inspeksi atau survey lahan.
                    </p>
                    <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20ingin%20jadwalkan%20konsultasi%20langsung%20untuk%20proyek%20saya."
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-hero-primary"
                       style="display: flex; justify-content: center;">
                        <i class="fab fa-whatsapp me-1" aria-hidden="true"></i> Chat WhatsApp Sekarang
                    </a>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="form-card">
                <h2>Formulir Rencana Proyek</h2>
                <p class="form-subtitle">
                    Isi rincian kebutuhan bangunan Anda. Tim teknis BangunImpian akan mempelajari dan menghubungi Anda kembali dalam waktu maksimal 24 jam kerja.
                </p>

                <form method="POST" action="{{ route('kontak.store') }}">
                    @csrf

                    <div class="form-group-item">
                        <label for="nama" class="form-label-custom">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               class="form-input-custom @error('nama') is-invalid @enderror"
                               placeholder="Nama Anda"
                               value="{{ old('nama') }}"
                               required
                               autocomplete="name">
                        @error('nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row-two">
                        <div class="form-group-item">
                            <label for="telepon" class="form-label-custom">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel"
                                   id="telepon"
                                   name="telepon"
                                   class="form-input-custom @error('telepon') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx"
                                   value="{{ old('telepon') }}"
                                   required
                                   autocomplete="tel">
                            @error('telepon') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group-item">
                            <label for="email" class="form-label-custom">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-input-custom @error('email') is-invalid @enderror"
                                   placeholder="email@domain.com"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email">
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group-item">
                        <label for="jenis_proyek" class="form-label-custom">Kebutuhan Jasa / Jenis Proyek <span class="text-danger">*</span></label>
                        <select id="jenis_proyek"
                                name="jenis_proyek"
                                class="form-select-custom @error('jenis_proyek') is-invalid @enderror"
                                required>
                            <option value="">Pilih Jenis Layanan</option>
                            <option value="Desain Arsitektur Baru" {{ old('jenis_proyek') === 'Desain Arsitektur Baru' ? 'selected' : '' }}>Desain Arsitektur Baru</option>
                            <option value="Konstruksi Rumah Tinggal" {{ old('jenis_proyek') === 'Konstruksi Rumah Tinggal' ? 'selected' : '' }}>Konstruksi Rumah Tinggal</option>
                            <option value="Bangunan Komersial / Ruko / Kafe" {{ old('jenis_proyek') === 'Bangunan Komersial / Ruko / Kafe' ? 'selected' : '' }}>Bangunan Komersial / Ruko / Kafe</option>
                            <option value="Renovasi & Perluasan Bangunan" {{ old('jenis_proyek') === 'Renovasi & Perluasan Bangunan' ? 'selected' : '' }}>Renovasi & Perluasan Bangunan</option>
                            <option value="Desain Interior & Tata Ruang" {{ old('jenis_proyek') === 'Desain Interior & Tata Ruang' ? 'selected' : '' }}>Desain Interior & Tata Ruang</option>
                            <option value="Fasilitas Publik / Masjid" {{ old('jenis_proyek') === 'Fasilitas Publik / Masjid' ? 'selected' : '' }}>Fasilitas Publik / Masjid</option>
                        </select>
                        @error('jenis_proyek') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group-item">
                        <label for="pesan" class="form-label-custom">Deskripsi Proyek (Lokasi, Ukuran Lahan, Perkiraan Waktu Mulai) <span class="text-danger">*</span></label>
                        <textarea id="pesan"
                                  name="pesan"
                                  class="form-textarea-custom @error('pesan') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Contoh: Rencana membangun rumah 2 lantai ukuran tanah 8x15 meter di daerah Surabaya Timur. Ingin estimasi biaya desain dan pembangunan..."
                                  required>{{ old('pesan') }}</textarea>
                        @error('pesan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn-submit-consultation">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>Kirim Pesan Konsultasi</span>
                    </button>

                    <p class="form-privacy-note">
                        <i class="fas fa-lock me-1" aria-hidden="true"></i> Data kontak Anda terjamin kerahasiaannya dan hanya digunakan untuk menindaklanjuti rencana proyek ini.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
