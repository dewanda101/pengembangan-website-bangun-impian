@extends('layouts.admin')

@section('title', 'Kelola Portofolio')
@section('page_title', 'Galeri Portofolio Proyek')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h2>
            <i class="fas fa-city me-2" aria-hidden="true"></i>
            Daftar Portofolio Proyek BangunImpian
        </h2>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-brand">
            <i class="fas fa-plus-circle me-1" aria-hidden="true"></i> Tambah Proyek Baru
        </a>
    </div>

    <!-- Live Search & Filter Bar -->
    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-1 flex-wrap" role="group" aria-label="Filter kategori">
            <button type="button" class="btn btn-sm btn-outline-dark active pf-cat-filter" data-cat="all">Semua</button>
            <button type="button" class="btn btn-sm btn-outline-secondary pf-cat-filter" data-cat="Residensial">Residensial</button>
            <button type="button" class="btn btn-sm btn-outline-secondary pf-cat-filter" data-cat="Komersial">Komersial</button>
            <button type="button" class="btn btn-sm btn-outline-secondary pf-cat-filter" data-cat="Renovasi">Renovasi</button>
            <button type="button" class="btn btn-sm btn-outline-secondary pf-cat-filter" data-cat="Fasilitas Publik">Fasilitas Publik</button>
        </div>

        <div class="input-group input-group-sm" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="fas fa-search text-muted" aria-hidden="true"></i></span>
            <input type="search"
                   id="pfSearchInput"
                   class="form-control"
                   placeholder="Cari proyek, judul, tahun..."
                   aria-label="Cari portofolio secara langsung">
        </div>
    </div>

    <div class="admin-card-body p-0">
        @if($portfolios->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-images fa-3x text-muted mb-3 opacity-50" aria-hidden="true"></i>
                <h4 class="h6 text-muted mb-1">Belum Ada Proyek Portofolio</h4>
                <p class="small text-muted mb-3">Tambahkan dokumentasi proyek arsitektur dan konstruksi pertama Anda.</p>
                <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Tambah Proyek
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="portfolioTable">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">No</th>
                            <th scope="col">Visual</th>
                            <th scope="col">Nama & Judul Proyek</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Spesifikasi (Luas / Tahun)</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portfolios as $index => $item)
                            <tr class="pf-row"
                                data-cat="{{ $item->kategori }}"
                                data-search="{{ strtolower($item->nama_proyek . ' ' . $item->judul . ' ' . $item->kategori . ' ' . $item->tahun . ' ' . $item->luas) }}">
                                <td class="ps-4 text-muted fw-semibold">{{ $portfolios->firstItem() + $index }}</td>
                                <td style="width: 80px;">
                                    @if($item->gambar)
                                        <img src="{{ Storage::url($item->gambar) }}"
                                             alt="{{ $item->nama_proyek }}"
                                             class="rounded-2 border"
                                             style="width: 64px; height: 48px; object-fit: cover;">
                                    @else
                                        <div class="rounded-2 border bg-light d-flex align-items-center justify-content-center text-muted"
                                             style="width: 64px; height: 48px; font-size: 0.75rem;">
                                            <i class="fas fa-image" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama_proyek }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 250px;">
                                        {{ $item->judul }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $item->kategori }}</span>
                                </td>
                                <td>
                                    <div class="small text-dark"><i class="fas fa-ruler-combined fa-xs me-1 text-primary" aria-hidden="true"></i>{{ $item->luas }}</div>
                                    <div class="small text-muted"><i class="fas fa-calendar fa-xs me-1" aria-hidden="true"></i>Tahun {{ $item->tahun }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.portfolio.show', $item) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Rincian proyek">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            <span class="sr-only">Rincian</span>
                                        </a>

                                        <a href="{{ route('admin.portfolio.edit', $item) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit proyek">
                                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                                            <span class="sr-only">Edit</span>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.portfolio.destroy', $item) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek {{ addslashes($item->nama_proyek) }}?');"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus proyek"
                                                    aria-label="Hapus proyek {{ $item->nama_proyek }}">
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
                {{ $portfolios->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const searchInput = document.getElementById('pfSearchInput');
        const filterBtns = document.querySelectorAll('.pf-cat-filter');
        const rows = document.querySelectorAll('.pf-row');

        let currentCat = 'all';
        let currentQuery = '';

        function applyFilters() {
            rows.forEach(row => {
                const rowCat = row.getAttribute('data-cat');
                const rowSearch = row.getAttribute('data-search') || '';

                const matchesCat = (currentCat === 'all') || (rowCat === currentCat);
                const matchesQuery = !currentQuery || rowSearch.includes(currentQuery);

                if (matchesCat && matchesQuery) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                currentQuery = e.target.value.toLowerCase().trim();
                applyFilters();
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('active', 'btn-outline-dark');
                    b.classList.add('btn-outline-secondary');
                });
                btn.classList.add('active', 'btn-outline-dark');
                btn.classList.remove('btn-outline-secondary');
                currentCat = btn.getAttribute('data-cat');
                applyFilters();
            });
        });
    })();
</script>
@endpush
