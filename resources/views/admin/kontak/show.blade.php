@extends('layouts.admin')

@section('title', 'Rincian Pesan Kontak')
@section('page_title', 'Rincian Pesan Kontak')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-envelope-open me-2" aria-hidden="true"></i>
                    Informasi Pesan dari {{ $kontak->nama }}
                </h2>
                <div>
                    @if($kontak->status === 'baru')
                        <span class="badge bg-danger fs-6 px-3 py-2">Status: Baru</span>
                    @elseif($kontak->status === 'dibaca')
                        <span class="badge bg-secondary fs-6 px-3 py-2">Status: Dibaca</span>
                    @else
                        <span class="badge bg-success fs-6 px-3 py-2">Status: Dibalas</span>
                    @endif
                </div>
            </div>

            <div class="admin-card-body">
                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Nama Lengkap</label>
                        <div class="fs-5 fw-bold text-dark">{{ $kontak->nama }}</div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Jenis Proyek</label>
                        <div><span class="badge bg-light text-dark border fs-6">{{ $kontak->jenis_proyek }}</span></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Nomor Telepon</label>
                        <div class="fw-semibold text-dark">
                            <i class="fas fa-phone fa-xs text-primary me-1" aria-hidden="true"></i>
                            <a href="tel:{{ $kontak->telepon }}" class="text-decoration-none text-dark">{{ $kontak->telepon }}</a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Alamat Email</label>
                        <div class="fw-semibold text-dark">
                            <i class="fas fa-envelope fa-xs text-primary me-1" aria-hidden="true"></i>
                            <a href="mailto:{{ $kontak->email }}" class="text-decoration-none text-dark">{{ $kontak->email }}</a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold text-uppercase d-block mb-1">Tanggal Masuk</label>
                        <div class="text-dark">{{ $kontak->created_at->format('d F Y, H:i') }} WIB ({{ $kontak->created_at->diffForHumans() }})</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold text-uppercase d-block mb-2">Isi Pesan Pelanggan</label>
                    <div class="p-3 bg-light rounded-3 border text-dark" style="white-space: pre-line; line-height: 1.7;">
                        {{ $kontak->pesan }}
                    </div>
                </div>

                <!-- Update Status Form -->
                <div class="p-3 rounded-3 border bg-light mb-4">
                    <h3 class="h6 fw-bold text-dark mb-3">Perbarui Status Penanganan</h3>
                    <form method="POST" action="{{ route('admin.kontak.update', $kontak) }}" class="row g-2 align-items-center">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="nama" value="{{ $kontak->nama }}">
                        <input type="hidden" name="email" value="{{ $kontak->email }}">
                        <input type="hidden" name="telepon" value="{{ $kontak->telepon }}">
                        <input type="hidden" name="jenis_proyek" value="{{ $kontak->jenis_proyek }}">
                        <input type="hidden" name="pesan" value="{{ $kontak->pesan }}">

                        <div class="col-sm-8 col-md-6">
                            <select name="status" class="form-select" aria-label="Ubah status respon pesan">
                                <option value="baru" {{ $kontak->status === 'baru' ? 'selected' : '' }}>Baru (Belum Ditindaklanjuti)</option>
                                <option value="dibaca" {{ $kontak->status === 'dibaca' ? 'selected' : '' }}>Dibaca (Sedang Ditinjau)</option>
                                <option value="selesai" {{ $kontak->status === 'selesai' ? 'selected' : '' }}>Selesai (Sudah Dibalas)</option>
                            </select>
                        </div>
                        <div class="col-sm-4 col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-check me-1" aria-hidden="true"></i> Simpan Status
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Quick Action Buttons -->
                <div class="d-flex flex-wrap gap-2 justify-content-between pt-3 border-top">
                    <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Kotak Masuk
                    </a>

                    <div class="d-flex gap-2">
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $kontak->telepon);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($kontak->nama) }},%20kami%20dari%20BangunImpian%20ingin%20merespons%20pesan%20Anda."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-success">
                            <i class="fab fa-whatsapp me-1" aria-hidden="true"></i> Balas via WhatsApp
                        </a>

                        <form method="POST"
                              action="{{ route('admin.kontak.destroy', $kontak) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini? Data tidak dapat dikembalikan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash me-1" aria-hidden="true"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
