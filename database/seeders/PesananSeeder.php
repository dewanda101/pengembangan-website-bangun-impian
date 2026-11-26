<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Pembayaran;
use App\Models\Layanan;
use App\Models\User;

class PesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan tabel kosong terlebih dahulu untuk seeder ini
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        PesananDetail::truncate();
        Pembayaran::truncate();
        Pesanan::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $user = User::first();
        $layanans = Layanan::all()->keyBy('id');

        // Transaksi 1: Proyek Villa Tropis Dewanda (Status: Dalam Pengerjaan)
        $pesanan1 = Pesanan::create([
            'kode_pesanan' => 'TRX-BI-20261125-DW001',
            'user_id' => $user ? $user->id : null,
            'nama_klien' => 'Dewanda Pratama',
            'email_klien' => 'dewanda@gmail.com',
            'no_telepon' => '081234567890',
            'alamat_proyek' => 'Perumahan CitraLand Bukit Golf Blok D2 No. 18, Surabaya Barat',
            'jenis_proyek' => 'Residensial (Rumah Tinggal / Villa)',
            'tanggal_mulai_rencana' => now()->addDays(5)->toDateString(),
            'total_biaya' => 1627500000,
            'status' => 'dalam_pengerjaan',
            'catatan' => 'Pembangunan villa 2 lantai dengan konsep modern tropis, kolam renang outdoor, dan spesifikasi struktur tahan gempa.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan1->id,
            'layanan_id' => 6, // Perencanaan Arsitektural
            'nama_layanan' => 'Perencanaan Arsitektural & Gambar DED',
            'volume' => 350.00,
            'satuan' => 'm²',
            'harga_satuan' => 150000,
            'subtotal' => 52500000,
            'spesifikasi_khusus' => 'Gambar kerja arsitektur 3D render eksterior/interior, RAB lengkap SNI.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan1->id,
            'layanan_id' => 2, // Pembangunan Hunian Eksklusif
            'nama_layanan' => 'Pembangunan Hunian Eksklusif & Residensial',
            'volume' => 350.00,
            'satuan' => 'm²',
            'harga_satuan' => 4500000,
            'subtotal' => 1575000000,
            'spesifikasi_khusus' => 'Pondasi tiang pancang, beton bertulang K-300, finishing lantai granit 80x80.',
        ]);

        // Pembayaran DP 30% (Valid / Lunas)
        Pembayaran::create([
            'pesanan_id' => $pesanan1->id,
            'kode_pembayaran' => 'PAY-20261125-DP001',
            'termin_ke' => 1,
            'metode_pembayaran' => 'transfer_bca',
            'jumlah_bayar' => 488250000,
            'bukti_transfer' => null,
            'status_pembayaran' => 'valid',
            'catatan_admin' => 'Uang Muka 30% diterima via rekening BCA. Survei tanah dan DED disetujui.',
            'tanggal_bayar' => now()->subDays(2),
        ]);

        // Transaksi 2: Proyek Ruko Komersial (Status: Menunggu Verifikasi Bukti)
        $pesanan2 = Pesanan::create([
            'kode_pesanan' => 'TRX-BI-20261125-KM002',
            'user_id' => null,
            'nama_klien' => 'Ir. Budi Santoso',
            'email_klien' => 'budi.santoso@perusahaan.co.id',
            'no_telepon' => '081987654321',
            'alamat_proyek' => 'Kawasan Industri SIER Kav. 12, Rungkut, Surabaya',
            'jenis_proyek' => 'Komersial (Ruko / Kantor / Kafe)',
            'tanggal_mulai_rencana' => now()->addDays(14)->toDateString(),
            'total_biaya' => 1033000000,
            'status' => 'menunggu_verifikasi',
            'catatan' => 'Pembangunan ruko 3 lantai untuk kantor cabang logistik.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan2->id,
            'layanan_id' => 6,
            'nama_layanan' => 'Perencanaan Arsitektural & Masterplan',
            'volume' => 220.00,
            'satuan' => 'm²',
            'harga_satuan' => 150000,
            'subtotal' => 33000000,
            'spesifikasi_khusus' => 'Desain fasad modern kaca curtain wall & perizinan PBG/SLF.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan2->id,
            'layanan_id' => 4,
            'nama_layanan' => 'Konstruksi Bangunan Komersial & Industri',
            'volume' => 200.00,
            'satuan' => 'm²',
            'harga_satuan' => 5000000,
            'subtotal' => 1000000000,
            'spesifikasi_khusus' => 'Konstruksi baja WF dengan dinding bata ringan dan atap peredam insulasi.',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan2->id,
            'kode_pembayaran' => 'PAY-20261125-DP002',
            'termin_ke' => 1,
            'metode_pembayaran' => 'transfer_mandiri',
            'jumlah_bayar' => 309900000,
            'bukti_transfer' => null,
            'status_pembayaran' => 'pending',
            'catatan_admin' => 'Klien mengonfirmasi transfer via Mandiri. Menunggu pengecekan rekening koran.',
            'tanggal_bayar' => now(),
        ]);

        // Transaksi 3: Renovasi Hunian & Perawatan (Status: Menunggu Pembayaran)
        $pesanan3 = Pesanan::create([
            'kode_pesanan' => 'TRX-BI-20261125-RN003',
            'user_id' => null,
            'nama_klien' => 'Siti Rahmawati, S.E.',
            'email_klien' => 'siti.rahmawati@gmail.com',
            'no_telepon' => '085712349988',
            'alamat_proyek' => 'Jl. Raya Darmo Permai Selatan No. 88, Dukuh Pakis, Surabaya',
            'jenis_proyek' => 'Renovasi & Interior Upgrading',
            'tanggal_mulai_rencana' => now()->addDays(20)->toDateString(),
            'total_biaya' => 214000000,
            'status' => 'menunggu_pembayaran',
            'catatan' => 'Renovasi area dapur bersih, ruang keluarga, dan waterproofing dak atap.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan3->id,
            'layanan_id' => 3,
            'nama_layanan' => 'Renovasi Total & Interior Upgrading',
            'volume' => 85.00,
            'satuan' => 'm²',
            'harga_satuan' => 2500000,
            'subtotal' => 212500000,
            'spesifikasi_khusus' => 'Bongkar pasang keramik, kitchen set HPL Taco, plafon drop ceiling.',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan3->id,
            'layanan_id' => 7,
            'nama_layanan' => 'Manajemen Pemeliharaan & Perawatan Bangunan',
            'volume' => 2.00,
            'satuan' => 'paket',
            'harga_satuan' => 750000,
            'subtotal' => 1500000,
            'spesifikasi_khusus' => 'Inspeksi kebocoran dan pembersihan saluran talang atap.',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan3->id,
            'kode_pembayaran' => 'PAY-20261125-DP003',
            'termin_ke' => 1,
            'metode_pembayaran' => 'transfer_bca',
            'jumlah_bayar' => 64200000,
            'bukti_transfer' => null,
            'status_pembayaran' => 'pending',
            'catatan_admin' => 'Menunggu pembayaran uang muka dari klien.',
        ]);
    }
}
