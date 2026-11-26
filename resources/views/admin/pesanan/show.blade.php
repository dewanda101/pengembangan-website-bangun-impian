@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $pesanan->kode_pesanan)
@section('page_title', 'Rincian Transaksi Proyek: ' . $pesanan->kode_pesanan)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Transaksi
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pesanan.show', $pesanan->kode_pesanan) }}" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-external-link-alt me-1"></i> Buka Halaman Klien / Cetak Invoice
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Detail Pesanan & Rincian Item Pekerjaan -->
    <div class="col-lg-8">
        <!-- Informasi Klien & Proyek -->
        <div class="admin-card mb-4">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-user-tie me-2"></i> Identitas Klien & Lokasi Proyek</h2>
                <span class="font-monospace fw-bold text-primary">{{ $pesanan->kode_pesanan }}</span>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Nama Klien</div>
                        <div class="fw-bold fs-6">{{ $pesanan->nama_klien }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Kontak WhatsApp / HP</div>
                        <div class="fw-bold">
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $pesanan->no_telepon)) }}" target="_blank" class="text-success text-decoration-none">
                                <i class="fab fa-whatsapp me-1"></i> {{ $pesanan->no_telepon }}
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Alamat Email</div>
                        <div class="fw-semibold">{{ $pesanan->email_klien }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Klasifikasi Proyek</div>
                        <div class="fw-semibold text-primary">{{ $pesanan->jenis_proyek }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Alamat Lahan / Lokasi Pekerjaan</div>
                        <div class="fw-semibold p-2 bg-light rounded mt-1">{{ $pesanan->alamat_proyek }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Rencana Mulai Pekerjaan</div>
                        <div class="fw-semibold">{{ $pesanan->tanggal_mulai_rencana ? $pesanan->tanggal_mulai_rencana->format('d F Y') : 'Segera' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Catatan Klien</div>
                        <div class="small fst-italic">{{ $pesanan->catatan ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Multi-Item Detail Transaksi -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h2><i class="fas fa-cubes me-2"></i> Rincian Paket Pekerjaan (Header - Detail Transaction)</h2>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 5%;">No</th>
                                <th style="width: 40%;">Layanan Konstruksi</th>
                                <th class="text-center" style="width: 15%;">Volume</th>
                                <th class="text-end" style="width: 20%;">Tarif Satuan</th>
                                <th class="text-end pe-3" style="width: 20%;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanan->details as $idx => $detail)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $detail->nama_layanan }}</div>
                                    @if($detail->spesifikasi_khusus)
                                        <div class="small text-muted"><i class="fas fa-tag me-1"></i>{{ $detail->spesifikasi_khusus }}</div>
                                    @endif
                                </td>
                                <td class="text-center font-monospace">{{ number_format($detail->volume, 2) }} {{ $detail->satuan }}</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-end pe-3 fw-bold text-primary">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Total Nilai Kontrak (RAB):</td>
                                <td class="text-end pe-3 fw-bold fs-6 text-dark">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end text-success fw-bold">Total Pembayaran Diverifikasi (Valid):</td>
                                <td class="text-end pe-3 text-success fw-bold fs-6">Rp {{ number_format($pesanan->total_terbayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end text-danger fw-bold">Sisa Kewajiban Pembayaran:</td>
                                <td class="text-end pe-3 text-danger fw-bold fs-6">Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Riwayat Pembayaran & Verifikasi Bukti Transfer -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-credit-card me-2"></i> Verifikasi Pembayaran & Bukti Transfer</h2>
            </div>
            <div class="admin-card-body">
                @if($pesanan->pembayarans->isEmpty())
                    <p class="text-muted small mb-0">Belum ada catatan transaksi pembayaran untuk pesanan ini.</p>
                @else
                    @foreach($pesanan->pembayarans as $bayar)
                    <div class="border rounded-3 p-3 mb-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <div>
                                <span class="font-monospace fw-bold fs-6">{{ $bayar->kode_pembayaran }}</span>
                                <span class="badge bg-secondary ms-1">Termin {{ $bayar->termin_ke }}</span>
                                <span class="text-muted small ms-2">({{ $bayar->metode_label }})</span>
                            </div>
                            <div>
                                @if($bayar->status_pembayaran == 'valid')
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Valid / Diterima</span>
                                @elseif($bayar->status_pembayaran == 'pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu Verifikasi</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Ditolak</span>
                                @endif
                            </div>
                        </div>

                        <div class="row g-2 align-items-center">
                            <div class="col-sm-4">
                                <div class="text-muted small">Nominal Transfer:</div>
                                <div class="fw-bold fs-5 text-primary">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</div>
                                <div class="text-muted small">Waktu: {{ $bayar->tanggal_bayar ? $bayar->tanggal_bayar->format('d/m/Y H:i') : $bayar->created_at->format('d/m/Y H:i') }}</div>
                            </div>

                            <div class="col-sm-4 text-center">
                                @if($bayar->bukti_transfer)
                                    <a href="{{ asset('storage/' . $bayar->bukti_transfer) }}" target="_blank" class="d-inline-block text-decoration-none border rounded p-1 bg-white">
                                        <img src="{{ asset('storage/' . $bayar->bukti_transfer) }}" alt="Bukti Transfer" style="max-height: 80px; max-width: 120px; object-fit: contain;">
                                        <div class="small text-primary mt-1"><i class="fas fa-search-plus"></i> Lihat Bukti</div>
                                    </a>
                                @else
                                    <div class="small text-muted fst-italic">Bukti transfer belum diunggah</div>
                                @endif
                            </div>

                            <div class="col-sm-4">
                                <!-- Form Verifikasi Admin -->
                                <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $bayar->id) }}">
                                    @csrf
                                    <div class="mb-2">
                                        <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Catatan verifikasi (opsional)" value="{{ $bayar->catatan_admin }}">
                                    </div>
                                    <div class="d-flex gap-1">
                                        <button type="submit" name="status_pembayaran" value="valid" class="btn btn-sm btn-success flex-fill" {{ $bayar->status_pembayaran == 'valid' ? 'disabled' : '' }}>
                                            <i class="fas fa-check me-1"></i> Valid
                                        </button>
                                        <button type="submit" name="status_pembayaran" value="ditolak" class="btn btn-sm btn-outline-danger flex-fill" {{ $bayar->status_pembayaran == 'ditolak' ? 'disabled' : '' }}>
                                            <i class="fas fa-times me-1"></i> Tolak
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Status Management & Summary -->
    <div class="col-lg-4">
        <!-- Update Status Pesanan -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h2><i class="fas fa-sliders me-2"></i> Update Status Proyek</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.pesanan.update-status', $pesanan->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status Saat Ini</label>
                        <select name="status" class="form-select">
                            <option value="menunggu_pembayaran" {{ $pesanan->status == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran DP</option>
                            <option value="menunggu_verifikasi" {{ $pesanan->status == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi Bukti</option>
                            <option value="diverifikasi" {{ $pesanan->status == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi / Disetujui</option>
                            <option value="dalam_pengerjaan" {{ $pesanan->status == 'dalam_pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan Proyek</option>
                            <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Proyek Selesai Lunas</option>
                            <option value="dibatalkan" {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan Progress Internal</label>
                        <textarea name="catatan" rows="3" class="form-control" placeholder="Update perkembangan proyek...">{{ $pesanan->catatan }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Ringkasan Finansial -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-calculator me-2"></i> Ringkasan Finansial</h2>
            </div>
            <div class="admin-card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Total Nilai Kontrak</span>
                        <span class="fw-bold">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="small text-muted">DP 30% Diwajibkan</span>
                        <span class="fw-bold text-primary">Rp {{ number_format(round($pesanan->total_biaya * 0.30), 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Sudah Dibayar (Valid)</span>
                        <span class="fw-bold text-success">Rp {{ number_format($pesanan->total_terbayar, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        <span class="fw-bold">Sisa Tagihan</span>
                        <span class="fw-bold text-danger fs-6">Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
