@extends('layouts.admin')

@section('title', 'Rincian Portofolio Proyek')
@section('page_title', 'Rincian Portofolio')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-city me-2" aria-hidden="true"></i>
                    {{ $portfolio->nama_proyek }}
                </h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-pen-to-square me-1" aria-hidden="true"></i> Edit
                    </a>
                    <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="admin-card-body">
                @if($portfolio->gambar)
                    <div class="mb-4 text-center bg-light rounded-3 p-2 border">
                        <img src="{{ Storage::url($portfolio->gambar) }}"
                             alt="{{ $portfolio->nama_proyek }}"
                             class="rounded-2 img-fluid"
                             style="max-height: 420px; object-fit: cover; width: 100%;">
                    </div>
                @endif

                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-md-3">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Kategori</label>
                        <div><span class="badge bg-primary bg-opacity-10 text-primary fs-6">{{ $portfolio->kategori }}</span></div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Luas</label>
                        <div class="fw-bold text-dark">{{ $portfolio->luas }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Tahun Pelaksanaan</label>
                        <div class="fw-bold text-dark">{{ $portfolio->tahun }}</div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Tanggal Dibuat</label>
                        <div class="text-dark">{{ $portfolio->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Judul Ringkas</label>
                    <div class="fs-5 fw-bold text-dark">{{ $portfolio->judul }}</div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold text-uppercase d-block mb-2">Deskripsi Proyek</label>
                    <div class="p-3 bg-light rounded-3 border text-dark" style="white-space: pre-line; line-height: 1.7;">
                        {{ $portfolio->deskripsi }}
                    </div>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Galeri Portofolio
                    </a>

                    <form method="POST"
                          action="{{ route('admin.portfolio.destroy', $portfolio) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio {{ addslashes($portfolio->nama_proyek) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash me-1" aria-hidden="true"></i> Hapus Portofolio
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
