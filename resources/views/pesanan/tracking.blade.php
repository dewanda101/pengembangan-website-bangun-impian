@extends('layouts.app')

@section('title', 'Lacak Proyek & Surat Pesanan: BangunImpian')
@section('meta_description', 'Pantau perkembangan proyek konstruksi dan status pembayaran Anda secara transparan.')

@section('extra-css')
<style>
    .tracking-hero {
        background: var(--primary);
        color: #ffffff;
        padding: 4.5rem 0 3.5rem;
        border-bottom: 2px solid var(--accent);
        text-align: center;
    }
    .tracking-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        margin-bottom: 0.75rem;
    }
    .tracking-section {
        padding: 4rem 0 6rem;
        background: var(--surface-stone);
    }
    .tracking-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .tracking-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-subtle);
    }
    .search-box {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    .search-input {
        flex-grow: 1;
        padding: 0.85rem 1.25rem;
        border: 2px solid #cbd5e1;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        outline: none;
        transition: border-color 0.2s;
    }
    .search-input:focus {
        border-color: var(--accent);
    }
    .search-btn {
        background: var(--accent);
        color: #000;
        font-weight: 700;
        border: none;
        padding: 0.85rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.2s;
    }
    .search-btn:hover {
        background: var(--accent-lt);
    }
    .result-card {
        margin-top: 2rem;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 1.75rem;
    }
</style>
@endsection

@section('content')
<section class="tracking-hero">
    <div class="tracking-container">
        <h1>Lacak Status Proyek & Pesanan</h1>
        <p style="font-size:1.05rem;color:rgba(255,255,255,0.85);max-width:600px;margin:0 auto;">
            Pantau status verifikasi dokumen, pencairan termin, dan progres fisik pekerjaan konstruksi Anda secara real-time.
        </p>
    </div>
</section>

<section class="tracking-section">
    <div class="tracking-container">
        <div class="tracking-card">
            <h2 style="font-size:1.25rem;font-weight:700;color:var(--primary);margin-bottom:0.5rem;">
                <i class="fas fa-magnifying-glass" style="color:var(--accent);"></i> Masukkan Nomor Transaksi / WhatsApp
            </h2>
            <p style="font-size:0.9rem;color:var(--text-muted);margin:0;">
                Ketikkan kode pesanan unik (contoh: <code>TRX-BI-20261125-...</code>) atau nomor HP saat pendaftaran.
            </p>

            <form action="{{ route('pesanan.tracking') }}" method="GET" class="search-box">
                <input type="text" name="q" class="search-input" placeholder="TRX-BI-... atau 0812xxxx" value="{{ $search }}" required>
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Lacak
                </button>
            </form>

            @if($search)
                @if($pesanan)
                    <div class="result-card">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">
                            <div>
                                <span style="font-family:monospace;font-size:1.15rem;font-weight:700;color:var(--primary);">{{ $pesanan->kode_pesanan }}</span>
                                <div style="font-size:0.85rem;color:#64748b;">Klien: <strong>{{ $pesanan->nama_klien }}</strong> ({{ $pesanan->jenis_proyek }})</div>
                            </div>
                            <div>
                                <span style="background:var(--primary);color:#fff;font-size:0.82rem;font-weight:700;padding:0.35rem 0.85rem;border-radius:9999px;">
                                    {{ $pesanan->status_label }}
                                </span>
                            </div>
                        </div>

                        <div style="border-top:1px solid #e2e8f0;padding-top:1rem;margin-top:1rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
                            <div>
                                <div style="font-size:0.82rem;color:#64748b;">Total Kontrak:</div>
                                <div style="font-size:1.1rem;font-weight:800;color:var(--primary);">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</div>
                            </div>
                            <div>
                                <a href="{{ route('pesanan.show', $pesanan->kode_pesanan) }}" class="search-btn" style="text-decoration:none;padding:0.65rem 1.25rem;">
                                    <i class="fas fa-file-invoice"></i> Buka Rincian & Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div style="margin-top:2rem;background:#fef2f2;border:1px solid #fecaca;padding:1.5rem;border-radius:10px;text-align:center;color:#991b1b;">
                        <i class="fas fa-triangle-exclamation" style="font-size:1.5rem;margin-bottom:0.5rem;display:block;"></i>
                        Tidak ditemukan transaksi pesanan dengan kata kunci "<strong>{{ $search }}</strong>". Pastikan nomor transaksi atau nomor HP sudah benar.
                    </div>
                @endif
            @endif

            <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid #f1f3f7;text-align:center;">
                <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:0.75rem;">
                    Belum memiliki pesanan proyek?
                </p>
                <a href="{{ route('pesanan.create') }}" style="color:var(--accent);font-weight:700;text-decoration:none;font-size:0.95rem;">
                    <i class="fas fa-plus-circle"></i> Buat Estimasi & Pesanan Proyek Baru &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
