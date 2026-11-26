@extends('layouts.admin')

@section('title', 'Tambah Kontak Manual')
@section('page_title', 'Tambah Kontak Manual')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>
                    <i class="fas fa-plus-circle me-2" aria-hidden="true"></i>
                    Catat Kontak Pelanggan Baru
                </h2>
                <a href="{{ route('admin.kontak.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                </a>
            </div>

            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.kontak.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon/WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon') }}" required>
                            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_proyek" class="form-label fw-semibold">Jenis Proyek <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis_proyek') is-invalid @enderror" id="jenis_proyek" name="jenis_proyek" required>
                            <option value="">Pilih Jenis Layanan</option>
                            <option value="Desain Arsitektur" {{ old('jenis_proyek') === 'Desain Arsitektur' ? 'selected' : '' }}>Desain Arsitektur</option>
                            <option value="Konstruksi Bangunan Baru" {{ old('jenis_proyek') === 'Konstruksi Bangunan Baru' ? 'selected' : '' }}>Konstruksi Bangunan Baru</option>
                            <option value="Renovasi & Perluasan" {{ old('jenis_proyek') === 'Renovasi & Perluasan' ? 'selected' : '' }}>Renovasi & Perluasan</option>
                            <option value="Desain Interior" {{ old('jenis_proyek') === 'Desain Interior' ? 'selected' : '' }}>Desain Interior</option>
                            <option value="Bangunan Komersial / Toko" {{ old('jenis_proyek') === 'Bangunan Komersial / Toko' ? 'selected' : '' }}>Bangunan Komersial / Toko</option>
                        </select>
                        @error('jenis_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="pesan" class="form-label fw-semibold">Catatan Kebutuhan / Pesan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="5" required>{{ old('pesan') }}</textarea>
                        @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1" aria-hidden="true"></i> Simpan Kontak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
