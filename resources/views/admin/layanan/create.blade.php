@extends('layouts.admin')

@section('title', 'Tambah Layanan Baru')
@section('page_title', 'Tambah Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-plus-circle me-2" aria-hidden="true"></i>
                    Tambah Paket Layanan Baru
                </h2>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.layanan.store') }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="judul" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul') }}"
                                   placeholder="Contoh: Desain Arsitektur & Perencanaan Struktur"
                                   required>
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="icon_color" class="form-label fw-semibold">Warna Aksen <span class="text-danger">*</span></label>
                            <select class="form-select @error('icon_color') is-invalid @enderror" id="icon_color" name="icon_color" required>
                                @foreach($colors as $val => $label)
                                    <option value="{{ $val }}" {{ old('icon_color') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('icon_color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Layanan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi"
                                  name="deskripsi"
                                  rows="4"
                                  placeholder="Jelaskan cakupan pekerjaan, target klien, dan keunggulan teknis dari layanan ini..."
                                  required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block">Tiga Fitur / Lingkup Kerja Utama <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_1') is-invalid @enderror"
                                       name="fitur_1"
                                       value="{{ old('fitur_1') }}"
                                       placeholder="Fitur 1: Gambar 3D & DED"
                                       required>
                                @error('fitur_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_2') is-invalid @enderror"
                                       name="fitur_2"
                                       value="{{ old('fitur_2') }}"
                                       placeholder="Fitur 2: Rencana Anggaran Biaya (RAB)"
                                       required>
                                @error('fitur_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_3') is-invalid @enderror"
                                       name="fitur_3"
                                       value="{{ old('fitur_3') }}"
                                       placeholder="Fitur 3: Pengawasan Berkala"
                                       required>
                                @error('fitur_3') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1" aria-hidden="true"></i> Simpan Layanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
