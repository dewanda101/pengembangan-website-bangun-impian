<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Layanan::create([
            'judul' => 'Perencanaan Arsitektural',
            'deskripsi' => 'Desain arsitektur lengkap DED dan 3D',
            'fitur_1' => 'Gambar DED',
            'fitur_2' => 'Visual 3D',
            'fitur_3' => 'RAB',
            'harga_dasar' => 150000,
            'satuan' => 'm²',
        ]);

        Layanan::create([
            'judul' => 'Pembangunan Hunian Eksklusif',
            'deskripsi' => 'Pembangunan rumah tinggal SNI',
            'fitur_1' => 'Garansi 10 Tahun',
            'fitur_2' => 'Material SNI',
            'fitur_3' => 'Mandor Berpengalaman',
            'harga_dasar' => 4500000,
            'satuan' => 'm²',
        ]);
    }
    public function test_can_view_order_creation_page(): void
    {
        $response = $this->get('/pesan-layanan');
        $response->assertStatus(200);
        $response->assertSee('Pemesanan Jasa');
        $response->assertSee('Rincian Paket Pekerjaan');
    }

    public function test_can_create_multi_item_transaction(): void
    {
        $layanan1 = Layanan::first();
        $layanan2 = Layanan::skip(1)->first();

        $payload = [
            'nama_klien' => 'Bapak Test Transaksi',
            'email_klien' => 'test@bangunimpian.com',
            'no_telepon' => '081299998888',
            'alamat_proyek' => 'Jl. Kertajaya Indah No. 10, Surabaya',
            'jenis_proyek' => 'Residensial (Rumah Tinggal / Villa)',
            'tanggal_mulai_rencana' => '2026-12-01',
            'catatan' => 'Pekerjaan pondasi cakar ayam dan struktur',
            'items' => [
                [
                    'layanan_id' => $layanan1->id,
                    'volume' => 100,
                    'spesifikasi_khusus' => 'Tahap 1 Desain',
                ],
                [
                    'layanan_id' => $layanan2->id,
                    'volume' => 150,
                    'spesifikasi_khusus' => 'Tahap 2 Konstruksi',
                ]
            ]
        ];

        $response = $this->post('/pesan-layanan', $payload);

        $this->assertDatabaseHas('pesanans', [
            'nama_klien' => 'Bapak Test Transaksi',
            'no_telepon' => '081299998888',
        ]);

        $pesanan = Pesanan::where('nama_klien', 'Bapak Test Transaksi')->first();
        $this->assertNotNull($pesanan);
        $this->assertEquals(2, $pesanan->details()->count());
        $this->assertGreaterThan(0, $pesanan->total_biaya);
        $this->assertEquals(1, $pesanan->pembayarans()->count());

        $response->assertRedirect(route('pesanan.show', $pesanan->kode_pesanan));
    }

    private function createSampleOrder(): Pesanan
    {
        $pesanan = Pesanan::create([
            'kode_pesanan' => 'TRX-BI-20261125-SAMPLE',
            'nama_klien' => 'Klien Contoh',
            'email_klien' => 'contoh@gmail.com',
            'no_telepon' => '081234567890',
            'alamat_proyek' => 'Jl. Pemuda No. 1, Surabaya',
            'jenis_proyek' => 'Residensial',
            'total_biaya' => 500000000,
            'status' => 'menunggu_pembayaran',
        ]);

        PesananDetail::create([
            'pesanan_id' => $pesanan->id,
            'layanan_id' => Layanan::first()->id,
            'nama_layanan' => Layanan::first()->judul,
            'volume' => 100,
            'satuan' => 'm²',
            'harga_satuan' => 5000000,
            'subtotal' => 500000000,
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-20261125-SAMPLE',
            'termin_ke' => 1,
            'metode_pembayaran' => 'transfer_bca',
            'jumlah_bayar' => 150000000,
            'status_pembayaran' => 'pending',
        ]);

        return $pesanan;
    }

    public function test_can_view_invoice_and_tracking(): void
    {
        $pesanan = $this->createSampleOrder();

        $response = $this->get('/pesanan/' . $pesanan->kode_pesanan);
        $response->assertStatus(200);
        $response->assertSee($pesanan->kode_pesanan);
        $response->assertSee('PT BANGUN IMPIAN KONSTRUKSI');

        $trackingResponse = $this->get('/pesanan/lacak?q=' . $pesanan->kode_pesanan);
        $trackingResponse->assertStatus(200);
        $trackingResponse->assertSee($pesanan->kode_pesanan);
    }

    public function test_admin_can_view_and_manage_orders(): void
    {
        $admin = User::create([
            'name' => 'Admin Dewo',
            'email' => 'admin_test@bangunimpian.com',
            'password' => bcrypt('password'),
            'is_admin' => 1,
        ]);

        $pesanan = $this->createSampleOrder();

        // Admin index
        $response = $this->actingAs($admin)->get('/admin/pesanan');
        $response->assertStatus(200);
        $response->assertSee('Daftar Seluruh Transaksi Pesanan');

        // Admin show
        $detailResponse = $this->actingAs($admin)->get('/admin/pesanan/' . $pesanan->id);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($pesanan->kode_pesanan);

        // Update status
        $updateResponse = $this->actingAs($admin)->post('/admin/pesanan/' . $pesanan->id . '/status', [
            'status' => 'dalam_pengerjaan',
            'catatan' => 'Progres 25%',
        ]);
        $updateResponse->assertRedirect('/admin/pesanan/' . $pesanan->id);

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status' => 'dalam_pengerjaan',
        ]);
    }
}
