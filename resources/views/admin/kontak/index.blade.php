@extends('layouts.admin')

@section('title', 'Kelola Pesan Masuk')
@section('page_title', 'Pesan Kontak Masuk')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h2>
            <i class="fas fa-inbox me-2" aria-hidden="true"></i>
            Daftar Pesan Masuk
        </h2>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2">
                Total: {{ $kontaks->total() }} Pesan
            </span>
            <a href="{{ route('admin.kontak.export') }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" title="Unduh data dalam format CSV Excel">
                <i class="fas fa-file-excel" aria-hidden="true"></i> Ekspor CSV
            </a>
        </div>
    </div>

    <!-- Live Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-1 flex-wrap" role="group" aria-label="Filter status pesan">
            <button type="button" class="btn btn-sm btn-outline-dark active filter-status-btn" data-status="all">Semua</button>
            <button type="button" class="btn btn-sm btn-outline-danger filter-status-btn" data-status="baru">Baru</button>
            <button type="button" class="btn btn-sm btn-outline-secondary filter-status-btn" data-status="dibaca">Dibaca</button>
            <button type="button" class="btn btn-sm btn-outline-success filter-status-btn" data-status="selesai">Dibalas</button>
        </div>

        <div class="input-group input-group-sm" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="fas fa-search text-muted" aria-hidden="true"></i></span>
            <input type="search"
                   id="kontakSearchInput"
                   class="form-control"
                   placeholder="Cari nama, telepon, proyek..."
                   aria-label="Cari pesan kontak secara langsung">
        </div>
    </div>

    <div class="admin-card-body p-0">
        @if($kontaks->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-envelope-open fa-3x text-muted mb-3 opacity-50" aria-hidden="true"></i>
                <h4 class="h6 text-muted mb-1">Belum Ada Pesan Masuk</h4>
                <p class="small text-muted mb-0">Formulir kontak dari website akan otomatis tercatat di sini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="kontakTable">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">No</th>
                            <th scope="col">Nama & Kontak</th>
                            <th scope="col">Jenis Proyek</th>
                            <th scope="col">Ringkasan Pesan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kontaks as $index => $kontak)
                            <tr class="kontak-row"
                                data-status="{{ $kontak->status }}"
                                data-search="{{ strtolower($kontak->nama . ' ' . $kontak->email . ' ' . $kontak->telepon . ' ' . $kontak->jenis_proyek . ' ' . $kontak->pesan) }}">
                                <td class="ps-4 text-muted fw-semibold">{{ $kontaks->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $kontak->nama }}</div>
                                    <div class="small text-muted">
                                        <i class="fas fa-envelope fa-xs me-1" aria-hidden="true"></i>{{ $kontak->email }}
                                    </div>
                                    <div class="small text-muted">
                                        <i class="fas fa-phone fa-xs me-1" aria-hidden="true"></i>{{ $kontak->telepon }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $kontak->jenis_proyek }}</span>
                                </td>
                                <td style="max-width: 240px;">
                                    <div class="small text-muted text-truncate" title="{{ $kontak->pesan }}">
                                        {{ $kontak->pesan }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-dark">{{ $kontak->created_at->format('d M Y') }}</div>
                                    <div class="small text-muted">{{ $kontak->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td>
                                    @if($kontak->status === 'baru')
                                        <span class="badge bg-danger">Baru</span>
                                    @elseif($kontak->status === 'dibaca')
                                        <span class="badge bg-secondary">Dibaca</span>
                                    @else
                                        <span class="badge bg-success">Dibalas</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.kontak.show', $kontak) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Buka rincian pesan">
                                            <i class="fas fa-eye me-1" aria-hidden="true"></i> Buka
                                        </a>

                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $kontak->telepon);
                                            if (str_starts_with($cleanPhone, '0')) {
                                                $cleanPhone = '62' . substr($cleanPhone, 1);
                                            }
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($kontak->nama) }},%20terima%20kasih%20telah%20menghubungi%20BangunImpian.%20Kami%20ingin%20mengonfirmasi%20pertanyaan%20Anda%20terkait%20{{ urlencode($kontak->jenis_proyek) }}."
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-success"
                                           title="Balas via WhatsApp">
                                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                            <span class="sr-only">Balas WhatsApp</span>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.kontak.destroy', $kontak) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan dari {{ addslashes($kontak->nama) }}?');"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus pesan"
                                                    aria-label="Hapus pesan dari {{ $kontak->nama }}">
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
                {{ $kontaks->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const searchInput = document.getElementById('kontakSearchInput');
        const filterBtns = document.querySelectorAll('.filter-status-btn');
        const rows = document.querySelectorAll('.kontak-row');

        let currentStatus = 'all';
        let currentQuery = '';

        function applyFilters() {
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                const rowSearch = row.getAttribute('data-search') || '';

                const matchesStatus = (currentStatus === 'all') || (rowStatus === currentStatus);
                const matchesQuery = !currentQuery || rowSearch.includes(currentQuery);

                if (matchesStatus && matchesQuery) {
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
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentStatus = btn.getAttribute('data-status');
                applyFilters();
            });
        });
    })();
</script>
@endpush
