@extends('layouts.app')

@section('title', 'Surat Pesanan & Invoice: ' . $pesanan->kode_pesanan . ' - BangunImpian')
@section('meta_description', 'Detail transaksi pesanan dan konfirmasi pembayaran jasa konstruksi BangunImpian Surabaya.')

@section('extra-css')
<style>
    .invoice-wrapper {
        background: #f8fafc;
        padding: 3.5rem 0 5rem;
    }
    .invoice-box {
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .invoice-card {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-subtle);
        padding: 3rem;
        margin-bottom: 2rem;
    }
    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 2rem;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }
    .invoice-brand {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }
    .invoice-emblem {
        width: 48px;
        height: 48px;
        background: var(--accent);
        color: #000;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 1.4rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .invoice-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--primary);
    }
    .invoice-meta {
        text-align: right;
    }
    .invoice-meta .code {
        font-family: monospace;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
        background: #f1f5f9;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 0.35rem;
    }
    .status-tracker {
        display: flex;
        justify-content: space-between;
        margin: 2.5rem 0;
        position: relative;
    }
    .status-tracker::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 40px;
        right: 40px;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
    }
    .step-item {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }
    .step-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
        font-weight: 700;
        font-size: 1.05rem;
        transition: all 0.3s;
    }
    .step-item.active .step-circle {
        background: var(--accent);
        color: #000;
        box-shadow: 0 0 0 5px rgba(184, 148, 63, 0.25);
    }
    .step-item.completed .step-circle {
        background: #10b981;
        color: #fff;
    }
    .step-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
    }
    .step-item.active .step-label {
        color: var(--primary);
        font-weight: 700;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        margin-bottom: 2.5rem;
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 10px;
    }
    .info-block h4 {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }
    .info-block p {
        margin: 0.25rem 0;
        font-size: 0.95rem;
        color: var(--text-dark);
    }
    .table-details {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2rem;
    }
    .table-details th {
        background: var(--primary);
        color: #ffffff;
        padding: 0.85rem 1rem;
        font-size: 0.85rem;
        text-align: left;
    }
    .table-details td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.92rem;
    }
    .table-totals {
        width: 100%;
        max-width: 420px;
        margin-left: auto;
        border-collapse: collapse;
    }
    .table-totals td {
        padding: 0.65rem 0.5rem;
        font-size: 0.95rem;
    }
    .table-totals .grand-row {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary);
        border-top: 2px solid var(--accent);
    }
    .badge-status {
        padding: 0.35rem 0.85rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
    }
    .badge-warning { background: #fef3c7; color: #92400e; }
    .badge-info { background: #e0f2fe; color: #0369a1; }
    .badge-success { background: #dcfce7; color: #166534; }
    .badge-purple { background: #f3e8ff; color: #6b21a8; }
    .badge-danger { background: #fee2e2; color: #991b1b; }

    .payment-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-subtle);
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    .bank-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 1.25rem;
        margin-bottom: 1rem;
    }
    @media (max-width: 768px) {
        .invoice-card { padding: 1.5rem; }
        .info-grid { grid-template-columns: 1fr; gap: 1rem; }
        .invoice-header { flex-direction: column; }
        .invoice-meta { text-align: left; }
    }
</style>
@endsection

@section('content')
<div class="invoice-wrapper">
    <div class="invoice-box">

        <!-- Notification Flash -->
        @if(session('success'))
        <div style="background:#dcfce7;border-left:4px solid #10b981;padding:1.25rem;border-radius:8px;margin-bottom:2rem;color:#166534;">
            <div style="font-weight:700;"><i class="fas fa-circle-check"></i> Berhasil!</div>
            <p style="margin:0.25rem 0 0;font-size:0.95rem;">{{ session('success') }}</p>
        </div>
        @endif

        <!-- Action Bar -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;">
            <a href="{{ route('pesanan.tracking', ['q' => $pesanan->kode_pesanan]) }}" style="color:var(--text-muted);text-decoration:none;font-size:0.9rem;">
                <i class="fas fa-arrow-left"></i> Lacak Proyek Lain
            </a>
            <div style="display:flex;gap:0.75rem;">
                <button onclick="window.print()" style="background:#ffffff;border:1px solid #cbd5e1;padding:0.5rem 1rem;border-radius:6px;cursor:pointer;font-weight:600;display:inline-flex;align-items:center;gap:0.4rem;">
                    <i class="fas fa-print"></i> Cetak Invoice
                </button>
            </div>
        </div>

        <!-- Main Invoice Document -->
        <div class="invoice-card" id="printableArea">
            <!-- Header -->
            <div class="invoice-header">
                <div>
                    <div class="invoice-brand">
                        <div class="invoice-emblem">BI</div>
                        <div>
                            <div class="invoice-title">PT BANGUN IMPIAN KONSTRUKSI</div>
                            <p style="margin:0;font-size:0.85rem;color:#64748b;">Jasa Perencanaan Arsitektur, Kontraktor & Desain Interior Surabaya</p>
                        </div>
                    </div>
                </div>
                <div class="invoice-meta">
                    <div class="code">{{ $pesanan->kode_pesanan }}</div>
                    <div style="font-size:0.88rem;color:#64748b;">Tanggal: {{ $pesanan->created_at->format('d F Y, H:i') }} WIB</div>
                    <div style="margin-top:0.4rem;">
                        @if($pesanan->status == 'menunggu_pembayaran')
                            <span class="badge-status badge-warning"><i class="fas fa-clock"></i> Menunggu Pembayaran DP</span>
                        @elseif($pesanan->status == 'menunggu_verifikasi')
                            <span class="badge-status badge-info"><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi Bukti Bayar</span>
                        @elseif($pesanan->status == 'diverifikasi')
                            <span class="badge-status badge-success"><i class="fas fa-check-double"></i> Terverifikasi / Disetujui</span>
                        @elseif($pesanan->status == 'dalam_pengerjaan')
                            <span class="badge-status badge-purple"><i class="fas fa-helmet-safety"></i> Proyek Dalam Pengerjaan</span>
                        @elseif($pesanan->status == 'selesai')
                            <span class="badge-status badge-success"><i class="fas fa-circle-check"></i> Proyek Selesai Lunas</span>
                        @else
                            <span class="badge-status badge-danger">{{ $pesanan->status_label }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Progress Tracker -->
            @php
                $statusList = ['menunggu_pembayaran', 'menunggu_verifikasi', 'diverifikasi', 'dalam_pengerjaan', 'selesai'];
                $currentIndex = array_search($pesanan->status, $statusList);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp
            <div class="status-tracker">
                <div class="step-item {{ $currentIndex >= 0 ? ($currentIndex > 0 ? 'completed' : 'active') : '' }}">
                    <div class="step-circle"><i class="fas {{ $currentIndex > 0 ? 'fa-check' : 'fa-file-lines' }}"></i></div>
                    <div class="step-label">1. Surat Pesanan</div>
                </div>
                <div class="step-item {{ $currentIndex >= 1 ? ($currentIndex > 1 ? 'completed' : 'active') : '' }}">
                    <div class="step-circle"><i class="fas {{ $currentIndex > 1 ? 'fa-check' : 'fa-receipt' }}"></i></div>
                    <div class="step-label">2. Pembayaran DP</div>
                </div>
                <div class="step-item {{ $currentIndex >= 2 ? ($currentIndex > 2 ? 'completed' : 'active') : '' }}">
                    <div class="step-circle"><i class="fas {{ $currentIndex > 2 ? 'fa-check' : 'fa-clipboard-check' }}"></i></div>
                    <div class="step-label">3. Verifikasi Tim</div>
                </div>
                <div class="step-item {{ $currentIndex >= 3 ? ($currentIndex > 3 ? 'completed' : 'active') : '' }}">
                    <div class="step-circle"><i class="fas {{ $currentIndex > 3 ? 'fa-check' : 'fa-trowel-bricks' }}"></i></div>
                    <div class="step-label">4. Pelaksanaan</div>
                </div>
                <div class="step-item {{ $currentIndex >= 4 ? 'completed active' : '' }}">
                    <div class="step-circle"><i class="fas fa-flag-checkered"></i></div>
                    <div class="step-label">5. Serah Terima</div>
                </div>
            </div>

            <!-- Info Klien & Proyek -->
            <div class="info-grid">
                <div class="info-block">
                    <h4>Informasi Klien</h4>
                    <p><strong>Nama:</strong> {{ $pesanan->nama_klien }}</p>
                    <p><strong>No. WhatsApp / HP:</strong> {{ $pesanan->no_telepon }}</p>
                    <p><strong>Email:</strong> {{ $pesanan->email_klien }}</p>
                </div>
                <div class="info-block">
                    <h4>Informasi Proyek</h4>
                    <p><strong>Kategori:</strong> {{ $pesanan->jenis_proyek }}</p>
                    <p><strong>Lokasi Lahan:</strong> {{ $pesanan->alamat_proyek }}</p>
                    <p><strong>Rencana Mulai:</strong> {{ $pesanan->tanggal_mulai_rencana ? $pesanan->tanggal_mulai_rencana->format('d F Y') : '-' }}</p>
                </div>
            </div>

            <!-- Detail Transaksi Multi-Item -->
            <h3 style="font-size:1.15rem;font-weight:700;color:var(--primary);margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-list-check" style="color:var(--accent);"></i> Rincian Paket Pekerjaan Konstruksi (Item Transaksi)
            </h3>
            <div style="overflow-x:auto;">
                <table class="table-details">
                    <thead>
                        <tr>
                            <th style="width:5%;">No</th>
                            <th style="width:40%;">Deskripsi Lingkup Pekerjaan</th>
                            <th style="width:15%;text-align:center;">Volume</th>
                            <th style="width:20%;text-align:right;">Tarif Satuan (Rp)</th>
                            <th style="width:20%;text-align:right;">Subtotal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->details as $idx => $detail)
                        <tr>
                            <td style="font-weight:600;color:#64748b;">{{ $idx + 1 }}</td>
                            <td>
                                <strong style="color:var(--primary);display:block;">{{ $detail->nama_layanan }}</strong>
                                @if($detail->spesifikasi_khusus)
                                    <span style="font-size:0.82rem;color:#64748b;"><i class="fas fa-info-circle"></i> {{ $detail->spesifikasi_khusus }}</span>
                                @endif
                            </td>
                            <td style="text-align:center;">{{ number_format($detail->volume, 2) }} {{ $detail->satuan }}</td>
                            <td style="text-align:right;">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td style="text-align:right;font-weight:700;color:var(--primary);">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Financial Settlement Calculation -->
            <table class="table-totals">
                <tr>
                    <td>Total Rencana Anggaran (RAB):</td>
                    <td style="text-align:right;font-weight:600;">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Pembayaran Terverifikasi:</td>
                    <td style="text-align:right;font-weight:700;color:#16a34a;">Rp {{ number_format($pesanan->total_terbayar, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand-row">
                    <td>Sisa Kewajiban Pembayaran:</td>
                    <td style="text-align:right;color:{{ $pesanan->sisa_pembayaran > 0 ? '#dc2626' : '#16a34a' }};">
                        Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Section Pembayaran & Konfirmasi -->
        <div class="payment-card">
            <h3 style="font-size:1.25rem;font-weight:700;color:var(--primary);margin-bottom:1.5rem;display:flex;align-items:center;gap:0.65rem;">
                <i class="fas fa-credit-card" style="color:var(--accent);"></i> Transaksi Pembayaran & Konfirmasi Transfer
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:1.5rem;margin-bottom:2rem;">
                <div class="bank-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                        <span style="font-weight:800;color:#003366;font-size:1.1rem;">BANK BCA</span>
                        <i class="fas fa-building-columns" style="color:#003366;"></i>
                    </div>
                    <div style="font-family:monospace;font-size:1.2rem;font-weight:700;letter-spacing:1px;color:#1e293b;">829-019-2819</div>
                    <div style="font-size:0.85rem;color:#64748b;margin-top:0.25rem;">a.n. PT BANGUN IMPIAN KONSTRUKSI</div>
                </div>

                <div class="bank-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                        <span style="font-weight:800;color:#0b3b60;font-size:1.1rem;">BANK MANDIRI</span>
                        <i class="fas fa-building-columns" style="color:#0b3b60;"></i>
                    </div>
                    <div style="font-family:monospace;font-size:1.2rem;font-weight:700;letter-spacing:1px;color:#1e293b;">142-00-9876543-1</div>
                    <div style="font-size:0.85rem;color:#64748b;margin-top:0.25rem;">a.n. PT BANGUN IMPIAN KONSTRUKSI</div>
                </div>
            </div>

            <!-- Riwayat Catatan Pembayaran -->
            <h4 style="font-size:1rem;font-weight:700;color:var(--primary);margin-bottom:1rem;">
                <i class="fas fa-clock-rotate-left"></i> Riwayat Pembayaran / Termin
            </h4>
            <div style="overflow-x:auto;margin-bottom:2.5rem;">
                <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                    <thead>
                        <tr style="background:#f1f5f9;border-bottom:2px solid #cbd5e1;">
                            <th style="padding:0.75rem;text-align:left;">Kode Tagihan</th>
                            <th style="padding:0.75rem;text-align:left;">Termin</th>
                            <th style="padding:0.75rem;text-align:left;">Metode</th>
                            <th style="padding:0.75rem;text-align:right;">Nominal (Rp)</th>
                            <th style="padding:0.75rem;text-align:center;">Bukti</th>
                            <th style="padding:0.75rem;text-align:center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan->pembayarans as $bayar)
                        <tr style="border-bottom:1px solid #e2e8f0;">
                            <td style="padding:0.75rem;font-family:monospace;font-weight:700;">{{ $bayar->kode_pembayaran }}</td>
                            <td style="padding:0.75rem;">Termin {{ $bayar->termin_ke }} ({{ $bayar->termin_ke == 1 ? 'DP 30%' : 'Tahap ' . $bayar->termin_ke }})</td>
                            <td style="padding:0.75rem;">{{ $bayar->metode_label }}</td>
                            <td style="padding:0.75rem;text-align:right;font-weight:700;">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                            <td style="padding:0.75rem;text-align:center;">
                                @if($bayar->bukti_transfer)
                                    <a href="{{ asset('storage/' . $bayar->bukti_transfer) }}" target="_blank" style="color:var(--accent);text-decoration:none;font-weight:600;">
                                        <i class="fas fa-image"></i> Lihat Bukti
                                    </a>
                                @else
                                    <span style="color:#94a3b8;font-size:0.82rem;">Belum diunggah</span>
                                @endif
                            </td>
                            <td style="padding:0.75rem;text-align:center;">
                                @if($bayar->status_pembayaran == 'valid')
                                    <span class="badge-status badge-success"><i class="fas fa-check"></i> Valid / Lunas</span>
                                @elseif($bayar->status_pembayaran == 'pending')
                                    <span class="badge-status badge-warning"><i class="fas fa-hourglass-start"></i> Menunggu Verifikasi</span>
                                @else
                                    <span class="badge-status badge-danger"><i class="fas fa-xmark"></i> Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:1.5rem;text-align:center;color:#64748b;">Belum ada tagihan pembayaran tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Form Upload Bukti Transfer -->
            @if($pesanan->sisa_pembayaran > 0 || $pesanan->pembayarans->where('status_pembayaran', 'pending')->count() > 0)
            <div style="background:#f8fafc;border:2px dashed #cbd5e1;border-radius:12px;padding:2rem;">
                <h4 style="font-size:1.05rem;font-weight:700;color:var(--primary);margin-bottom:0.5rem;display:flex;align-items:center;gap:0.5rem;">
                    <i class="fas fa-cloud-arrow-up" style="color:var(--accent);"></i> Unggah Bukti Transfer Pembayaran
                </h4>
                <p style="font-size:0.88rem;color:#64748b;margin-bottom:1.5rem;">
                    Setelah melakukan transfer melalui M-Banking atau ATM, silakan foto bukti struk dan upload di sini untuk segera diverifikasi oleh tim kami.
                </p>

                <form action="{{ route('pesanan.upload-pembayaran', $pesanan->kode_pesanan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:1rem;margin-bottom:1.25rem;">
                        <div>
                            <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.35rem;">Metode Bank Tujuan</label>
                            <select name="metode_pembayaran" class="form-select" style="width:100%;padding:0.65rem;border-radius:8px;border:1px solid #cbd5e1;" required>
                                <option value="transfer_bca">BCA (PT Bangun Impian Konstruksi)</option>
                                <option value="transfer_mandiri">Mandiri (PT Bangun Impian Konstruksi)</option>
                                <option value="transfer_bri">BRI (PT Bangun Impian Konstruksi)</option>
                                <option value="tunai">Setor Tunai Kantor</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.35rem;">Nominal yang Ditransfer (Rp)</label>
                            @php
                                $dpDefault = round($pesanan->total_biaya * 0.30);
                            @endphp
                            <input type="number" name="jumlah_bayar" class="form-input" style="width:100%;padding:0.65rem;border-radius:8px;border:1px solid #cbd5e1;" 
                                   value="{{ $pesanan->total_terbayar == 0 ? $dpDefault : $pesanan->sisa_pembayaran }}" required min="10000">
                        </div>
                        <div>
                            <label style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.35rem;">File Foto Bukti Transfer (JPG, PNG, PDF)</label>
                            <input type="file" name="bukti_transfer" class="form-input" style="width:100%;padding:0.5rem;border-radius:8px;border:1px solid #cbd5e1;background:#fff;" required accept="image/*,application/pdf">
                        </div>
                    </div>

                    <button type="submit" style="background:var(--primary);color:#fff;border:none;padding:0.85rem 2rem;border-radius:8px;font-weight:700;font-size:0.95rem;cursor:pointer;display:inline-flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-paper-plane"></i> Kirim Konfirmasi Pembayaran
                    </button>
                </form>
            </div>
            @else
            <div style="background:#dcfce7;color:#166534;padding:1.5rem;border-radius:10px;text-align:center;font-weight:700;">
                <i class="fas fa-circle-check" style="font-size:1.5rem;display:block;margin-bottom:0.5rem;"></i>
                Seluruh kewajiban pembayaran telah lunas diverifikasi. Proyek berjalan sesuai jadwal kontrak.
            </div>
            @endif
        </div>

    </div>
</div>
@endsection
