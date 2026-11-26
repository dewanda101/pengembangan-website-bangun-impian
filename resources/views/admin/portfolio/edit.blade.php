@extends('layouts.admin')

@section('title', 'Edit Portofolio Proyek')
@section('page_title', 'Edit Portofolio')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-edit me-2" aria-hidden="true"></i>
                    Edit Portofolio: {{ $portfolio->nama_proyek }}
                </h2>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.portfolio.update', $portfolio) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="nama_proyek" class="form-label fw-semibold">Nama Proyek <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_proyek') is-invalid @enderror"
                                   id="nama_proyek"
                                   name="nama_proyek"
                                   value="{{ old('nama_proyek', $portfolio->nama_proyek) }}"
                                   required>
                            @error('nama_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="Residensial" {{ old('kategori', $portfolio->kategori) === 'Residensial' ? 'selected' : '' }}>Residensial</option>
                                <option value="Komersial" {{ old('kategori', $portfolio->kategori) === 'Komersial' ? 'selected' : '' }}>Komersial</option>
                                <option value="Renovasi" {{ old('kategori', $portfolio->kategori) === 'Renovasi' ? 'selected' : '' }}>Renovasi</option>
                                <option value="Interior" {{ old('kategori', $portfolio->kategori) === 'Interior' ? 'selected' : '' }}>Interior</option>
                                <option value="Fasilitas Publik" {{ old('kategori', $portfolio->kategori) === 'Fasilitas Publik' ? 'selected' : '' }}>Fasilitas Publik</option>
                            </select>
                            @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Deskriptif Singkat <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('judul') is-invalid @enderror"
                               id="judul"
                               name="judul"
                               value="{{ old('judul', $portfolio->judul) }}"
                               required>
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="luas" class="form-label fw-semibold">Luas Bangunan / Lahan <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('luas') is-invalid @enderror"
                                   id="luas"
                                   name="luas"
                                   value="{{ old('luas', $portfolio->luas) }}"
                                   required>
                            @error('luas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tahun" class="form-label fw-semibold">Tahun Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   id="tahun"
                                   name="tahun"
                                   value="{{ old('tahun', $portfolio->tahun) }}"
                                   required>
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">Ganti Foto Dokumentasi</label>
                        @if($portfolio->gambar)
                            <div class="mb-2">
                                <img src="{{ Storage::url($portfolio->gambar) }}"
                                     alt="Preview foto saat ini"
                                     class="rounded-2 border"
                                     style="height: 100px; object-fit: cover;">
                                <div class="small text-muted mt-1">Foto aktif saat ini</div>
                            </div>
                        @endif
                        <input type="file"
                               class="form-control @error('gambar') is-invalid @enderror"
                               id="gambar"
                               name="gambar"
                               accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto dokumentasi.</div>
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Lengkap Proyek <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi"
                                  name="deskripsi"
                                  rows="5"
                                  required>{{ old('deskripsi', $portfolio->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1" aria-hidden="true"></i> Perbarui Portofolio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
