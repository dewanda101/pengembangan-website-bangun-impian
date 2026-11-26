@extends('layouts.admin')

@section('title', 'Tambah Portofolio Proyek')
@section('page_title', 'Tambah Portofolio')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-plus-circle me-2" aria-hidden="true"></i>
                    Unggah Portofolio Proyek Baru
                </h2>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.portfolio.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="nama_proyek" class="form-label fw-semibold">Nama Proyek <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_proyek') is-invalid @enderror"
                                   id="nama_proyek"
                                   name="nama_proyek"
                                   value="{{ old('nama_proyek') }}"
                                   placeholder="Contoh: Rumah Tinggal Modern Pakis"
                                   required>
                            @error('nama_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Residensial" {{ old('kategori') === 'Residensial' ? 'selected' : '' }}>Residensial</option>
                                <option value="Komersial" {{ old('kategori') === 'Komersial' ? 'selected' : '' }}>Komersial</option>
                                <option value="Renovasi" {{ old('kategori') === 'Renovasi' ? 'selected' : '' }}>Renovasi</option>
                                <option value="Interior" {{ old('kategori') === 'Interior' ? 'selected' : '' }}>Interior</option>
                                <option value="Fasilitas Publik" {{ old('kategori') === 'Fasilitas Publik' ? 'selected' : '' }}>Fasilitas Publik</option>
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
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Desain Arsitektur Tropis Minimalis 2 Lantai"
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
                                   value="{{ old('luas') }}"
                                   placeholder="Contoh: 250 m²"
                                   required>
                            @error('luas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tahun" class="form-label fw-semibold">Tahun Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   id="tahun"
                                   name="tahun"
                                   value="{{ old('tahun', date('Y')) }}"
                                   placeholder="Contoh: 2024"
                                   required>
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">Foto Dokumentasi Proyek</label>
                        <input type="file"
                               class="form-control @error('gambar') is-invalid @enderror"
                               id="gambar"
                               name="gambar"
                               accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Format didukung: JPG, PNG, WEBP (maksimal 2MB). Foto akan dioptimalkan untuk tampilan portofolio.</div>
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Lengkap Proyek <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi"
                                  name="deskripsi"
                                  rows="5"
                                  placeholder="Jelaskan konsep arsitektur, kebutuhan pemilik, tantangan lahan, dan spesifikasi material utama..."
                                  required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cloud-arrow-up me-1" aria-hidden="true"></i> Simpan Portofolio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
