@extends('layouts.app')

@section('title', 'Pesan Terkirim: Terima Kasih - BangunImpian')
@section('meta_description', 'Konfirmasi pengiriman formulir konsultasi BangunImpian Surabaya.')

@section('extra-css')
<style>
    .thankyou-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5rem 1.25rem;
        background: var(--surface-stone);
    }

    .thankyou-card {
        background: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 16px;
        max-width: 640px;
        width: 100%;
        padding: 3.5rem 2.5rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .thankyou-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #dcfce7;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 1.75rem;
    }

    .thankyou-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
    }

    .thankyou-card p.lead {
        font-size: 1.05rem;
        color: var(--text-body);
        line-height: 1.7;
        margin-bottom: 2rem;
    }

    .next-steps-box {
        background: #f8fafc;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: left;
        margin-bottom: 2.25rem;
    }

    .next-steps-box h2 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .next-steps-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        font-size: 0.9rem;
        color: var(--text-body);
    }

    .next-steps-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
    }

    .next-steps-list i {
        color: #16a34a;
        margin-top: 0.25rem;
    }

    .thankyou-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
</style>
@endsection

@section('content')
<div class="thankyou-wrapper">
    <div class="thankyou-card">
        <div class="thankyou-icon" aria-hidden="true">
            <i class="fas fa-check"></i>
        </div>

        <h1>Pesan Anda Telah Diterima</h1>
        <p class="lead">
            Terima kasih telah mempercayakan rencana bangunan Anda kepada BangunImpian Surabaya. Data Anda telah tercatat dengan aman pada sistem kami.
        </p>

        <div class="next-steps-box">
            <h2>
                <i class="fas fa-circle-info text-primary" aria-hidden="true"></i>
                Tahapan Selanjutnya
            </h2>
            <ul class="next-steps-list">
                <li>
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>Tim teknis kami akan meninjau rincian kebutuhan dan lokasi proyek dalam waktu maksimal 1x24 jam kerja.</span>
                </li>
                <li>
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>Kami akan menghubungi Anda melalui telepon atau WhatsApp untuk konfirmasi awal dan jadwal survey gratis.</span>
                </li>
                <li>
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>Penyusunan perkiraan konsep awal dan simulasi Rencana Anggaran Biaya (RAB).</span>
                </li>
            </ul>
        </div>

        <div class="thankyou-actions">
            <a href="{{ route('home') }}" class="btn-hero-primary" style="background: var(--primary); color: #ffffff;">
                <i class="fas fa-house me-1" aria-hidden="true"></i> Kembali ke Beranda
            </a>
            <a href="https://wa.me/6285733867375?text=Halo%20BangunImpian,%20saya%20baru%20saja%20mengirimkan%20formulir%20konsultasi%20melalui%20website."
               target="_blank"
               rel="noopener noreferrer"
               class="btn-hero-primary"
               style="background: #25d366; color: #ffffff;">
                <i class="fab fa-whatsapp me-1" aria-hidden="true"></i> Konfirmasi via WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
