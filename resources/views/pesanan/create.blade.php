@extends('layouts.app')

@section('title', 'Pemesanan Jasa & Estimasi Kontrak Konstruksi: BangunImpian')
@section('meta_description', 'Formulir pemesanan jasa arsitektur, konstruksi gedung, renovasi hunian terpadu di Surabaya.')

@section('extra-css')
<style>
    .order-hero-banner {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-mid) 100%);
        color: #ffffff;
        padding: 4.5rem 0 3.5rem;
        border-bottom: 2px solid var(--accent);
    }
    .order-hero-banner h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .order-section {
        padding: 4rem 0;
        background: var(--surface-stone);
    }
    .order-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .order-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-subtle);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 2.5rem;
        margin-bottom: 2rem;
    }
    .order-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f1f3f7;
    }
    .order-section-title i {
        color: var(--accent);
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    .form-group-full {
        grid-column: span 2;
    }
    .form-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.4rem;
    }
    .form-label span.req {
        color: #e53e3e;
    }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: inherit;
        color: var(--text-dark);
        background: #fafafa;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: var(--accent);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(184, 148, 63, 0.2);
    }
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
        margin-bottom: 1.5rem;
    }
    .items-table th {
        background: #f8fafc;
        padding: 0.85rem 1rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--primary);
        text-align: left;
        border-bottom: 2px solid #e2e8f0;
    }
    .items-table td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .item-row:hover {
        background: #fafbfc;
    }
    .btn-add-item {
        background: #f1f5f9;
        color: var(--primary);
        border: 1px dashed #cbd5e1;
        padding: 0.65rem 1.25rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-add-item:hover {
        background: #e2e8f0;
        color: var(--primary-mid);
    }
    .btn-remove-item {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }
    .btn-remove-item:hover {
        background: #fca5a5;
    }
    .cost-summary-box {
        background: #0e1b2e;
        color: #ffffff;
        border-radius: 12px;
        padding: 2rem;
        margin-top: 1.5rem;
    }
    .cost-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.95rem;
    }
    .cost-row.grand-total {
        border-bottom: none;
        border-top: 2px solid var(--accent);
        padding-top: 1.25rem;
        margin-top: 0.5rem;
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--accent-lt);
    }
    .btn-submit-order {
        background: var(--accent);
        color: #000000;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 10px;
        font-size: 1.05rem;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        justify-content: center;
        margin-top: 1.5rem;
        box-shadow: 0 4px 15px rgba(184, 148, 63, 0.35);
        transition: transform 0.2s, background 0.2s;
    }
    .btn-submit-order:hover {
        background: var(--accent-lt);
        transform: translateY(-2px);
    }
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-group-full {
            grid-column: span 1;
        }
        .order-card {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="order-hero-banner">
    <div class="order-container">
        <nav class="breadcrumb-nav" aria-label="Breadcrumb" style="display:flex;gap:0.5rem;font-size:0.85rem;color:rgba(255,255,255,0.7);margin-bottom:0.75rem;">
            <a href="{{ route('home') }}" style="color:var(--accent-lt);text-decoration:none;">Beranda</a>
            <span>/</span>
            <a href="{{ route('layanan') }}" style="color:var(--accent-lt);text-decoration:none;">Layanan</a>
            <span>/</span>
            <span>Formulir Pemesanan & Estimasi Kontrak</span>
        </nav>
        <h1>Pemesanan Jasa & Kontrak Konstruksi</h1>
        <p style="font-size:1.05rem;color:rgba(255,255,255,0.85);max-width:700px;">
            Rencanakan pembangunan hunian, renovasi, atau gedung komersial Anda secara transparan. Dapatkan rincian biaya pekerjaan resmi berstandar SNI dengan sistem pembayaran termin terpadu.
        </p>
    </div>
</section>

<!-- Form Order Section -->
<section class="order-section">
    <div class="order-container">

        @if($errors->any())
        <div style="background:#fee2e2;border-left:4px solid #dc2626;padding:1.25rem;border-radius:8px;margin-bottom:2rem;color:#991b1b;">
            <div style="font-weight:700;margin-bottom:0.5rem;"><i class="fas fa-circle-exclamation"></i> Terdapat kesalahan pengisian formulir:</div>
            <ul style="margin-left:1.5rem;font-size:0.9rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('pesanan.store') }}" method="POST" id="orderForm">
            @csrf

            <!-- Card 1: Data Klien & Lokasi Proyek -->
            <div class="order-card">
                <h2 class="order-section-title">
                    <i class="fas fa-user-tie"></i> 1. Identitas Klien & Lokasi Pekerjaan
                </h2>
                <div class="form-grid">
                    <div>
                        <label class="form-label" for="nama_klien">Nama Lengkap Klien <span class="req">*</span></label>
                        <input type="text" id="nama_klien" name="nama_klien" class="form-input" required 
                               value="{{ old('nama_klien', Auth::user()->name ?? '') }}" placeholder="Contoh: Dewanda Pratama">
                    </div>
                    <div>
                        <label class="form-label" for="no_telepon">Nomor WhatsApp / HP Aktif <span class="req">*</span></label>
                        <input type="text" id="no_telepon" name="no_telepon" class="form-input" required 
                               value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890">
                    </div>
                    <div>
                        <label class="form-label" for="email_klien">Alamat Email <span class="req">*</span></label>
                        <input type="email" id="email_klien" name="email_klien" class="form-input" required 
                               value="{{ old('email_klien', Auth::user()->email ?? '') }}" placeholder="klien@gmail.com">
                    </div>
                    <div>
                        <label class="form-label" for="jenis_proyek">Klasifikasi Jenis Proyek <span class="req">*</span></label>
                        <select id="jenis_proyek" name="jenis_proyek" class="form-select" required>
                            <option value="">-- Pilih Kategori Proyek --</option>
                            <option value="Residensial (Rumah Tinggal / Villa)" {{ old('jenis_proyek') == 'Residensial (Rumah Tinggal / Villa)' ? 'selected' : '' }}>Residensial (Rumah Tinggal / Villa)</option>
                            <option value="Komersial (Ruko / Kantor / Kafe)" {{ old('jenis_proyek') == 'Komersial (Ruko / Kantor / Kafe)' ? 'selected' : '' }}>Komersial (Ruko / Kantor / Kafe)</option>
                            <option value="Renovasi & Interior Upgrading" {{ old('jenis_proyek') == 'Renovasi & Interior Upgrading' ? 'selected' : '' }}>Renovasi & Interior Upgrading</option>
                            <option value="Sarana Publik / Rumah Ibadah" {{ old('jenis_proyek') == 'Sarana Publik / Rumah Ibadah' ? 'selected' : '' }}>Sarana Publik / Rumah Ibadah</option>
                            <option value="Perencanaan & Konsultasi Arsitektur" {{ old('jenis_proyek') == 'Perencanaan & Konsultasi Arsitektur' ? 'selected' : '' }}>Perencanaan & Konsultasi Arsitektur</option>
                        </select>
                    </div>
                    <div class="form-group-full">
                        <label class="form-label" for="alamat_proyek">Alamat Lengkap Lokasi Proyek / Lahan <span class="req">*</span></label>
                        <textarea id="alamat_proyek" name="alamat_proyek" class="form-textarea" rows="2" required 
                                  placeholder="Contoh: Jl. Raya Darmo Permai III No. 45, Sukomanunggal, Surabaya">{{ old('alamat_proyek') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label" for="tanggal_mulai_rencana">Target Mulai Pekerjaan (Opsional)</label>
                        <input type="date" id="tanggal_mulai_rencana" name="tanggal_mulai_rencana" class="form-input" 
                               value="{{ old('tanggal_mulai_rencana', date('Y-m-d', strtotime('+7 days'))) }}">
                    </div>
                    <div>
                        <label class="form-label" for="catatan">Catatan / Kebutuhan Khusus Proyek</label>
                        <input type="text" id="catatan" name="catatan" class="form-input" 
                               value="{{ old('catatan') }}" placeholder="Contoh: Desain minimalis modern tropis 2 lantai">
                    </div>
                </div>
            </div>

            <!-- Card 2: Rincian Paket Layanan (Header - Detail Transaction) -->
            <div class="order-card">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">
                    <h2 class="order-section-title" style="margin-bottom:0;border-bottom:none;padding-bottom:0;">
                        <i class="fas fa-cubes"></i> 2. Rincian Paket Pekerjaan (Item Transaksi)
                    </h2>
                    <button type="button" class="btn-add-item" id="btnAddItem">
                        <i class="fas fa-plus-circle"></i> Tambah Item Pekerjaan
                    </button>
                </div>
                <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:1.5rem;">
                    Anda dapat memesan beberapa lingkup pekerjaan sekaligus (misal: Perencanaan Arsitektur + Konstruksi Residensial + Interior).
                </p>

                <div style="overflow-x:auto;">
                    <table class="items-table" id="itemsTable">
                        <thead>
                            <tr>
                                <th style="width: 35%;">Layanan Konstruksi</th>
                                <th style="width: 15%;">Volume</th>
                                <th style="width: 12%;">Satuan</th>
                                <th style="width: 18%;">Tarif Satuan (Rp)</th>
                                <th style="width: 15%;">Subtotal (Rp)</th>
                                <th style="width: 5%; text-align:center;">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            <!-- Baris item dinamis akan dimuat oleh JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Ringkasan Biaya Transaksi -->
                <div class="cost-summary-box">
                    <div class="cost-row">
                        <span>Total Rencana Anggaran Biaya (RAB Estimasi):</span>
                        <span id="labelTotalBiaya" style="font-weight:700;font-size:1.15rem;">Rp 0</span>
                    </div>
                    <div class="cost-row">
                        <span>Skema Uang Muka (Termin 1 / DP 30%):</span>
                        <span id="labelUangMuka" style="color:var(--accent-lt);font-weight:700;">Rp 0</span>
                    </div>
                    <div class="cost-row">
                        <span>Sisa Termin Pelaksanaan (70%):</span>
                        <span id="labelSisaBiaya" style="color:#cbd5e1;">Rp 0</span>
                    </div>
                    <div class="cost-row grand-total">
                        <span>Total Nilai Kontrak Pekerjaan:</span>
                        <span id="labelGrandTotal">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit-order">
                    <i class="fas fa-file-signature"></i> Terbitkan Surat Pesanan & Dapatkan Invoice
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Data Layanan JSON untuk dynamic selector -->
<script>
    const availableLayanans = @json($layanans);
    const selectedLayananId = @json($selectedLayananId);

    let rowIndex = 0;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
    }

    function addItemRow(initialLayananId = null, initialVolume = 100) {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.id = `row-${rowIndex}`;

        let optionsHtml = '';
        availableLayanans.forEach(l => {
            const isSelected = initialLayananId && initialLayananId == l.id ? 'selected' : '';
            const harga = l.harga_dasar > 0 ? l.harga_dasar : 1000000;
            optionsHtml += `<option value="${l.id}" data-harga="${harga}" data-satuan="${l.satuan || 'm²'}" ${isSelected}>${l.judul}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][layanan_id]" class="form-select item-layanan-select" required onchange="calculateRow(${rowIndex})">
                    ${optionsHtml}
                </select>
                <input type="text" name="items[${rowIndex}][spesifikasi_khusus]" class="form-input" style="margin-top:0.5rem;font-size:0.85rem;" placeholder="Catatan spesifikasi (opsional)">
            </td>
            <td>
                <input type="number" step="0.1" min="0.1" name="items[${rowIndex}][volume]" class="form-input item-volume" value="${initialVolume}" required oninput="calculateRow(${rowIndex})">
            </td>
            <td>
                <span class="item-satuan" style="font-weight:600;color:var(--text-muted);">-</span>
            </td>
            <td>
                <span class="item-harga" style="font-weight:600;color:var(--text-dark);">-</span>
            </td>
            <td>
                <span class="item-subtotal" style="font-weight:700;color:var(--primary);">-</span>
            </td>
            <td style="text-align:center;">
                <button type="button" class="btn-remove-item" onclick="removeRow(${rowIndex})" title="Hapus item">
                    <i class="fas fa-trash-can"></i>
                </button>
            </td>
        `;

        tbody.appendChild(tr);
        calculateRow(rowIndex);
        rowIndex++;
    }

    function removeRow(idx) {
        const tbody = document.getElementById('itemsBody');
        if (tbody.children.length <= 1) {
            alert('Minimal harus terdapat satu item layanan pekerjaan.');
            return;
        }
        const row = document.getElementById(`row-${idx}`);
        if (row) {
            row.remove();
            calculateGrandTotal();
        }
    }

    function calculateRow(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (!row) return;

        const select = row.querySelector('.item-layanan-select');
        const selectedOpt = select.options[select.selectedIndex];
        const harga = parseFloat(selectedOpt.getAttribute('data-harga')) || 0;
        const satuan = selectedOpt.getAttribute('data-satuan') || 'm²';

        const volumeInput = row.querySelector('.item-volume');
        const volume = parseFloat(volumeInput.value) || 0;

        const subtotal = volume * harga;

        row.querySelector('.item-satuan').innerText = satuan;
        row.querySelector('.item-harga').innerText = formatRupiah(harga);
        row.querySelector('.item-subtotal').innerText = formatRupiah(subtotal);

        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let grandTotal = 0;
        const rows = document.querySelectorAll('.item-row');

        rows.forEach(r => {
            const select = r.querySelector('.item-layanan-select');
            if (select) {
                const opt = select.options[select.selectedIndex];
                const harga = parseFloat(opt.getAttribute('data-harga')) || 0;
                const volume = parseFloat(r.querySelector('.item-volume').value) || 0;
                grandTotal += (volume * harga);
            }
        });

        const dp = Math.round(grandTotal * 0.30);
        const sisa = grandTotal - dp;

        document.getElementById('labelTotalBiaya').innerText = formatRupiah(grandTotal);
        document.getElementById('labelUangMuka').innerText = formatRupiah(dp);
        document.getElementById('labelSisaBiaya').innerText = formatRupiah(sisa);
        document.getElementById('labelGrandTotal').innerText = formatRupiah(grandTotal);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('btnAddItem').addEventListener('click', () => {
            addItemRow();
        });

        // Inisialisasi baris pertama
        if (selectedLayananId) {
            addItemRow(selectedLayananId, 150);
        } else {
            addItemRow(availableLayanans.length > 0 ? availableLayanans[0].id : null, 100);
        }
    });
</script>
@endsection
