@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Ringkasan Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat 1: Pesan Masuk -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-card h-100 p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted fw-semibold small text-uppercase">Pesan Masuk</span>
                <div class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-inbox fa-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Kontak::count() }}</h3>
                @php $unread = \App\Models\Kontak::where('status', 'baru')->count(); @endphp
                @if($unread > 0)
                    <span class="badge bg-danger rounded-pill">{{ $unread }} Belum Dibaca</span>
                @else
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Semua Terbaca</span>
                @endif
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.kontak.index') }}" class="small fw-semibold text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                    Buka Kotak Masuk <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Portofolio -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-card h-100 p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted fw-semibold small text-uppercase">Proyek Portofolio</span>
                <div class="p-2 rounded-3 bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-city fa-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Portfolio::count() }}</h3>
                <span class="text-muted small">Karya Konstruksi</span>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.portfolio.index') }}" class="small fw-semibold text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                    Kelola Portofolio <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Layanan -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-card h-100 p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted fw-semibold small text-uppercase">Layanan Konstruksi</span>
                <div class="p-2 rounded-3 bg-success bg-opacity-10 text-success">
                    <i class="fas fa-layer-group fa-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Layanan::count() }}</h3>
                <span class="text-muted small">Paket Tersedia</span>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.layanan.index') }}" class="small fw-semibold text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                    Kelola Layanan <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Transaksi Pesanan & Omzet -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-card h-100 p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted fw-semibold small text-uppercase">Transaksi Pesanan</span>
                <div class="p-2 rounded-3 bg-info bg-opacity-10 text-info">
                    <i class="fas fa-file-invoice-dollar fa-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Pesanan::count() }}</h3>
                @php $pendingTx = \App\Models\Pesanan::where('status', 'menunggu_verifikasi')->count(); @endphp
                @if($pendingTx > 0)
                    <span class="badge bg-warning text-dark rounded-pill">{{ $pendingTx }} Verifikasi</span>
                @else
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Terkendali</span>
                @endif
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.pesanan.index') }}" class="small fw-semibold text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                    Kelola Transaksi <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-12">
        <div class="admin-card mb-4">
            <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h2>
                    <i class="fas fa-receipt me-2" aria-hidden="true"></i>
                    Transaksi Pesanan Proyek Terbaru
                </h2>
                <div>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Seluruh Transaksi <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="admin-card-body p-0">
                @php
                    $latestOrders = \App\Models\Pesanan::with(['details', 'pembayarans'])->latest()->take(5)->get();
                @endphp

                @if($latestOrders->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-file-invoice fa-2x text-muted mb-2 opacity-50" aria-hidden="true"></i>
                        <p class="small text-muted mb-0">Belum ada transaksi pesanan yang masuk.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Kode Transaksi</th>
                                    <th scope="col">Klien & Lokasi</th>
                                    <th scope="col">Rincian Paket</th>
                                    <th scope="col">Total Biaya</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestOrders as $order)
                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-primary">
                                            {{ $order->kode_pesanan }}
                                            <div class="small text-muted fw-normal">{{ $order->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $order->nama_klien }}</div>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width:200px;">{{ $order->alamat_proyek }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $order->details->count() }} Item Pekerjaan</span>
                                        </td>
                                        <td>
                                            <div class="fw-bold">Rp {{ number_format($order->total_biaya, 0, ',', '.') }}</div>
                                        </td>
                                        <td>
                                            @if($order->status == 'menunggu_verifikasi')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Verifikasi</span>
                                            @elseif($order->status == 'dalam_pengerjaan')
                                                <span class="badge bg-info text-dark">Dalam Proyek</span>
                                            @elseif($order->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $order->status_label }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.pesanan.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i> Rincian
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Recent Messages Table -->
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="admin-card-header flex-wrap gap-2">
                <h2>
                    <i class="fas fa-envelope-open-text" aria-hidden="true"></i>
                    Pesan Kontak Terbaru
                </h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.kontak.export') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-file-excel me-1" aria-hidden="true"></i> Ekspor CSV
                    </a>
                    <a href="{{ route('admin.kontak.index') }}" class="btn btn-sm btn-outline-secondary">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <div class="admin-card-body p-0">
                @php
                    $latestKontaks = \App\Models\Kontak::latest()->take(6)->get();
                @endphp

                @if($latestKontaks->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 opacity-50" aria-hidden="true"></i>
                        <h4 class="h6 text-muted mb-1">Belum Ada Pesan Kontak Masuk</h4>
                        <p class="small text-muted mb-0">Semua pesan dari formulir kontak website akan muncul di sini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Pengirim</th>
                                    <th scope="col">Jenis Proyek</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Waktu Masuk</th>
                                    <th scope="col" class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestKontaks as $kontak)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $kontak->nama }}</div>
                                            <small class="text-muted"><i class="fas fa-phone fa-xs me-1" aria-hidden="true"></i>{{ $kontak->telepon }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $kontak->jenis_proyek }}</span>
                                        </td>
                                        <td>
                                            @if($kontak->status === 'baru')
                                                <span class="badge bg-danger">Baru</span>
                                            @elseif($kontak->status === 'dibaca')
                                                <span class="badge bg-secondary">Dibaca</span>
                                            @else
                                                <span class="badge bg-success">Dibalas</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $kontak->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.kontak.show', $kontak) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               aria-label="Buka rincian pesan dari {{ $kontak->nama }}">
                                                <i class="fas fa-eye me-1" aria-hidden="true"></i> Buka
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Quick Actions & Guidelines -->
    <div class="col-lg-4">
        <!-- Quick Actions Card -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-bolt" aria-hidden="true"></i>
                    Aksi Cepat
                </h2>
            </div>
            <div class="admin-card-body d-flex flex-column gap-2">
                <a href="{{ route('admin.portfolio.create') }}" class="btn btn-brand justify-content-between">
                    <span><i class="fas fa-plus-circle me-2" aria-hidden="true"></i>Tambah Portofolio Proyek</span>
                    <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>

                <a href="{{ route('admin.layanan.create') }}" class="btn btn-outline-primary justify-content-between">
                    <span><i class="fas fa-plus-circle me-2" aria-hidden="true"></i>Tambah Layanan Baru</span>
                    <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>

                <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline-secondary justify-content-between">
                    <span><i class="fas fa-envelope-open me-2" aria-hidden="true"></i>Semua Pesan Masuk</span>
                    <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Operating Guide Card -->
        <div class="admin-card" style="border-left: 4px solid var(--accent);">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-circle-info" aria-hidden="true"></i>
                    Petunjuk Operasional
                </h2>
            </div>
            <div class="admin-card-body">
                <p class="small text-muted mb-3" style="line-height: 1.6;">
                    Pastikan setiap formulir kontak pelanggan direspons secara aktif melalui telepon atau WhatsApp resmi dalam waktu maksimal 24 jam kerja.
                </p>
                <div class="p-3 bg-light rounded-3">
                    <div class="small fw-bold text-dark mb-1">Hotline Resmi BangunImpian:</div>
                    <div class="text-primary fw-semibold small mb-1"><i class="fas fa-phone me-1" aria-hidden="true"></i>+62 857 3386 7375</div>
                    <div class="text-muted small"><i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>Jl. Pakis 2 No 16, Surabaya</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
