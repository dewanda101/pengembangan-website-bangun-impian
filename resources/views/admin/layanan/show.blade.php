@extends('layouts.admin')

@section('title', 'Rincian Layanan Konstruksi')
@section('page_title', 'Rincian Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-layer-group me-2" aria-hidden="true"></i>
                    {{ $layanan->judul }}
                </h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-pen-to-square me-1" aria-hidden="true"></i> Edit
                    </a>
                    <a href="{{ route('admin.layanan.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="admin-card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background: {{ $layanan->icon_color }};"></span>
                    <span class="text-muted small">Warna aksen: {{ $layanan->icon_color }}</span>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Deskripsi Lengkap</label>
                    <div class="p-3 bg-light rounded-3 border text-dark" style="white-space: pre-line; line-height: 1.7;">
                        {{ $layanan->deskripsi }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold text-uppercase d-block mb-2">Tiga Fitur Unggulan</label>
                    <ul class="list-group">
                        <li class="list-group-item d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
                            <span>{{ $layanan->fitur_1 }}</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
                            <span>{{ $layanan->fitur_2 }}</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
                            <span>{{ $layanan->fitur_3 }}</span>
                        </li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Daftar Layanan
                    </a>

                    <form method="POST"
                          action="{{ route('admin.layanan.destroy', $layanan) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan {{ addslashes($layanan->judul) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash me-1" aria-hidden="true"></i> Hapus Layanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
