@extends('layouts.admin')

@section('title', 'Edit Data Kontak')
@section('page_title', 'Edit Data Kontak')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-edit me-2" aria-hidden="true"></i>
                    Edit Kontak: {{ $kontak->nama }}
                </h2>
                <a href="{{ route('admin.kontak.show', $kontak) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.kontak.update', $kontak) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $kontak->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $kontak->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon/WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $kontak->telepon) }}" required>
                            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="jenis_proyek" class="form-label fw-semibold">Jenis Proyek <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jenis_proyek') is-invalid @enderror" id="jenis_proyek" name="jenis_proyek" value="{{ old('jenis_proyek', $kontak->jenis_proyek) }}" required>
                            @error('jenis_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status Penanganan <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="baru" {{ old('status', $kontak->status) === 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="dibaca" {{ old('status', $kontak->status) === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                <option value="selesai" {{ old('status', $kontak->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="pesan" class="form-label fw-semibold">Catatan Kebutuhan / Pesan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="5" required>{{ old('pesan', $kontak->pesan) }}</textarea>
                        @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kontak.show', $kontak) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1" aria-hidden="true"></i> Perbarui Kontak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
