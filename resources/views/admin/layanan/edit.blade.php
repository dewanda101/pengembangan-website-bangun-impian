@extends('layouts.admin')

@section('title', 'Edit Layanan Konstruksi')
@section('page_title', 'Edit Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-edit me-2" aria-hidden="true"></i>
                    Edit Layanan: {{ $layanan->judul }}
                </h2>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.layanan.update', $layanan) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="judul" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul', $layanan->judul) }}"
                                   required>
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="icon_color" class="form-label fw-semibold">Warna Aksen <span class="text-danger">*</span></label>
                            <select class="form-select @error('icon_color') is-invalid @enderror" id="icon_color" name="icon_color" required>
                                @foreach($colors as $val => $label)
                                    <option value="{{ $val }}" {{ old('icon_color', $layanan->icon_color) === $val ? 'selected' : '' }}>{{ $label }}</option>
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
                                  required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block">Tiga Fitur / Lingkup Kerja Utama <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_1') is-invalid @enderror"
                                       name="fitur_1"
                                       value="{{ old('fitur_1', $layanan->fitur_1) }}"
                                       required>
                                @error('fitur_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_2') is-invalid @enderror"
                                       name="fitur_2"
                                       value="{{ old('fitur_2', $layanan->fitur_2) }}"
                                       required>
                                @error('fitur_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control @error('fitur_3') is-invalid @enderror"
                                       name="fitur_3"
                                       value="{{ old('fitur_3', $layanan->fitur_3) }}"
                                       required>
                                @error('fitur_3') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1" aria-hidden="true"></i> Perbarui Layanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
