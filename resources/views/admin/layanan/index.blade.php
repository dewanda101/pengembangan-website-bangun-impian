@extends('layouts.admin')

@section('title', 'Kelola Layanan')
@section('page_title', 'Kelola Layanan Konstruksi')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2>
            <i class="fas fa-layer-group me-2" aria-hidden="true"></i>
            Daftar Paket Layanan Konstruksi
        </h2>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-brand">
            <i class="fas fa-plus-circle me-1" aria-hidden="true"></i> Tambah Layanan Baru
        </a>
    </div>

    <div class="admin-card-body p-0">
        @if($layanans->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-layer-group fa-3x text-muted mb-3 opacity-50" aria-hidden="true"></i>
                <h4 class="h6 text-muted mb-1">Belum Ada Layanan Terdaftar</h4>
                <p class="small text-muted mb-3">Tambahkan paket jasa desain dan konstruksi untuk ditampilkan di website.</p>
                <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Tambah Layanan
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">No</th>
                            <th scope="col">Nama Layanan</th>
                            <th scope="col">Fitur Unggulan</th>
                            <th scope="col">Warna Aksen</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($layanans as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted fw-semibold">{{ $layanans->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-bold text-dark fs-6">{{ $item->judul }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 320px;">
                                        {{ $item->deskripsi }}
                                    </div>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0 small">
                                        <li class="text-muted"><i class="fas fa-check fa-xs text-success me-1" aria-hidden="true"></i>{{ $item->fitur_1 }}</li>
                                        <li class="text-muted"><i class="fas fa-check fa-xs text-success me-1" aria-hidden="true"></i>{{ $item->fitur_2 }}</li>
                                        <li class="text-muted"><i class="fas fa-check fa-xs text-success me-1" aria-hidden="true"></i>{{ $item->fitur_3 }}</li>
                                    </ul>
                                </td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 small badge bg-light text-dark border">
                                        <span class="rounded-circle d-inline-block" style="width: 12px; height: 12px; background: {{ $item->icon_color }};"></span>
                                        {{ $item->icon_color }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.layanan.show', $item) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Rincian layanan">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            <span class="sr-only">Rincian</span>
                                        </a>

                                        <a href="{{ route('admin.layanan.edit', $item) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit layanan">
                                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                                            <span class="sr-only">Edit</span>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.layanan.destroy', $item) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan {{ addslashes($item->judul) }}?');"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus layanan"
                                                    aria-label="Hapus layanan {{ $item->judul }}">
                                                <i class="fas fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-center">
                {{ $layanans->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
