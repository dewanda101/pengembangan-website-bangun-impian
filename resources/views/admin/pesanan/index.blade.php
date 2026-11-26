@extends('layouts.admin')

@section('title', 'Kelola Transaksi Pesanan Proyek')
@section('page_title', 'Manajemen Transaksi & Kontrak Proyek')

@section('content')
<!-- Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Transaksi</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total_transaksi']) }}</div>
                </div>
                <div class="rounded-circle p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-file-invoice-dollar fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Perlu Verifikasi</div>
                    <div class="fs-4 fw-bold text-warning mt-1">{{ number_format($stats['menunggu_verifikasi']) }}</div>
                </div>
                <div class="rounded-circle p-3 bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-hourglass-half fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Dalam Pengerjaan</div>
                    <div class="fs-4 fw-bold text-info mt-1">{{ number_format($stats['dalam_pengerjaan']) }}</div>
                </div>
                <div class="rounded-circle p-3 bg-info bg-opacity-10 text-info">
                    <i class="fas fa-helmet-safety fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Nilai Kontrak</div>
                    <div class="fs-5 fw-bold text-success mt-1">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</div>
                </div>
                <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success">
                    <i class="fas fa-coins fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Card Tabel Transaksi -->
<div class="admin-card">
    <div class="admin-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h2 class="mb-0">
            <i class="fas fa-receipt me-2" aria-hidden="true"></i>
            Daftar Seluruh Transaksi Pesanan
        </h2>
        
        <!-- Filter & Search Form -->
        <form method="GET" action="{{ route('admin.pesanan.index') }}" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="menunggu_pembayaran" {{ request('status') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="dalam_pengerjaan" {{ request('status') == 'dalam_pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <div class="input-group input-group-sm" style="width: 240px;">
                <input type="text" name="search" class="form-control" placeholder="Cari kode / klien..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            @if(request('status') || request('search'))
                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
            @endif
        </form>
    </div>

    <div class="admin-card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($pesanans->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-file-invoice fa-3x text-muted mb-3 opacity-50" aria-hidden="true"></i>
                <h4 class="h6 text-muted mb-1">Belum Ada Transaksi Ditemukan</h4>
                <p class="small text-muted mb-3">Pesanan yang dibuat oleh klien melalui website akan muncul secara otomatis di sini.</p>
                <a href="{{ route('pesanan.create') }}" target="_blank" class="btn btn-sm btn-brand">
                    <i class="fas fa-external-link-alt me-1"></i> Buat Pesanan Baru di Web
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">No</th>
                            <th scope="col">Kode Pesanan</th>
                            <th scope="col">Klien & Proyek</th>
                            <th scope="col">Paket Pekerjaan</th>
                            <th scope="col">Total Biaya</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanans as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted fw-semibold">{{ $pesanans->firstItem() + $index }}</td>
                                <td>
                                    <a href="{{ route('admin.pesanan.show', $item->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                        {{ $item->kode_pesanan }}
                                    </a>
                                    <div class="small text-muted">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama_klien }}</div>
                                    <div class="small text-muted"><i class="fas fa-phone fa-xs me-1"></i>{{ $item->no_telepon }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 200px;">{{ $item->jenis_proyek }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $item->details->count() }} Item Pekerjaan
                                    </span>
                                    <div class="small text-muted text-truncate mt-1" style="max-width: 180px;">
                                        {{ $item->details->pluck('nama_layanan')->join(', ') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</div>
                                    <div class="small text-success">Terbayar: Rp {{ number_format($item->total_terbayar, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    @if($item->status == 'menunggu_pembayaran')
                                        <span class="badge bg-secondary text-white">Menunggu Bayar</span>
                                    @elseif($item->status == 'menunggu_verifikasi')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-bell me-1"></i>Verifikasi Bukti</span>
                                    @elseif($item->status == 'diverifikasi')
                                        <span class="badge bg-primary text-white">Diverifikasi</span>
                                    @elseif($item->status == 'dalam_pengerjaan')
                                        <span class="badge bg-info text-dark">Dalam Proyek</span>
                                    @elseif($item->status == 'selesai')
                                        <span class="badge bg-success text-white">Selesai</span>
                                    @else
                                        <span class="badge bg-danger text-white">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.pesanan.show', $item->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Rincian & Verifikasi">
                                            <i class="fas fa-eye me-1" aria-hidden="true"></i> Rincian
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.pesanan.destroy', $item->id) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi {{ $item->kode_pesanan }}? Seluruh rincian pekerjaan dan catatan pembayaran akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus transaksi">
                                                <i class="fas fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pesanans->hasPages())
                <div class="p-3 border-top">
                    {{ $pesanans->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
