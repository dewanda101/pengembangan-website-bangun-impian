<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    /**
     * Tampilkan formulir pemesanan jasa / estimasi kontrak proyek (Checkout)
     */
    public function create(Request $request)
    {
        $layanans = Layanan::all();
        $selectedLayananId = $request->query('layanan_id');

        return view('pesanan.create', compact('layanans', 'selectedLayananId'));
    }

    /**
     * Simpan transaksi pemesanan (ACID Transaction DB::transaction)
     * Membuat Header (pesanans), Detail (pesanan_details), dan Tagihan DP (pembayarans)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_klien' => 'required|string|max:255',
            'email_klien' => 'required|email|max:255',
            'no_telepon' => 'required|string|max:30',
            'alamat_proyek' => 'required|string',
            'jenis_proyek' => 'required|string|max:100',
            'tanggal_mulai_rencana' => 'nullable|date',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.layanan_id' => 'required|exists:layanans,id',
            'items.*.volume' => 'required|numeric|min:0.1',
            'items.*.spesifikasi_khusus' => 'nullable|string',
        ], [
            'items.required' => 'Pilih minimal satu layanan pekerjaan konstruksi.',
            'items.*.layanan_id.required' => 'Pilihan jenis layanan wajib diisi.',
            'items.*.volume.min' => 'Volume pekerjaan minimal 0.1.',
        ]);

        $pesanan = DB::transaction(function () use ($validated, $request) {
            // 1. Generate Nomor Transaksi Unik: TRX-BI-YYYYMMDD-XXXX
            $today = date('Ymd');
            $randomStr = strtoupper(Str::random(5));
            $kodePesanan = 'TRX-BI-' . $today . '-' . $randomStr;

            // 2. Buat Header Transaksi (Pesanan)
            $pesanan = Pesanan::create([
                'kode_pesanan' => $kodePesanan,
                'user_id' => Auth::check() ? Auth::id() : null,
                'nama_klien' => $validated['nama_klien'],
                'email_klien' => $validated['email_klien'],
                'no_telepon' => $validated['no_telepon'],
                'alamat_proyek' => $validated['alamat_proyek'],
                'jenis_proyek' => $validated['jenis_proyek'],
                'tanggal_mulai_rencana' => $validated['tanggal_mulai_rencana'] ?? null,
                'total_biaya' => 0,
                'status' => 'menunggu_pembayaran',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // 3. Buat Detail Transaksi (PesananDetail) untuk setiap layanan yang dipilih
            $totalBiaya = 0;
            foreach ($validated['items'] as $item) {
                $layanan = Layanan::findOrFail($item['layanan_id']);
                $volume = (float) $item['volume'];
                $hargaSatuan = (float) ($layanan->harga_dasar > 0 ? $layanan->harga_dasar : 1000000);
                $subtotal = $volume * $hargaSatuan;

                PesananDetail::create([
                    'pesanan_id' => $pesanan->id,
                    'layanan_id' => $layanan->id,
                    'nama_layanan' => $layanan->judul,
                    'volume' => $volume,
                    'satuan' => $layanan->satuan ?: 'm²',
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                    'spesifikasi_khusus' => $item['spesifikasi_khusus'] ?? null,
                ]);

                $totalBiaya += $subtotal;
            }

            // 4. Update akumulasi total biaya pada header pesanan
            $pesanan->update(['total_biaya' => $totalBiaya]);

            // 5. Buat Record Transaksi Pembayaran Awal (Termin 1 / Uang Muka DP 30%)
            $uangMuka = round($totalBiaya * 0.30); // 30% Down Payment
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'kode_pembayaran' => 'PAY-' . $today . '-' . strtoupper(Str::random(6)),
                'termin_ke' => 1,
                'metode_pembayaran' => 'transfer_bca',
                'jumlah_bayar' => $uangMuka > 0 ? $uangMuka : $totalBiaya,
                'status_pembayaran' => 'pending',
                'catatan_admin' => 'Uang Muka (DP 30%) untuk memulai survei teknis & perencanaan awal.',
            ]);

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan->kode_pesanan)
            ->with('success', 'Transaksi pemesanan berhasil dibuat! Silakan lakukan konfirmasi pembayaran DP.');
    }

    /**
     * Tampilkan Surat Pesanan / Invoice & Form Upload Bukti Bayar
     */
    public function show($kode_pesanan)
    {
        $pesanan = Pesanan::with(['details.layanan', 'pembayarans' => function ($q) {
            $q->latest();
        }])->where('kode_pesanan', $kode_pesanan)->firstOrFail();

        return view('pesanan.show', compact('pesanan'));
    }

    /**
     * Upload Bukti Pembayaran oleh Klien
     */
    public function uploadPembayaran(Request $request, $kode_pesanan)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)->firstOrFail();

        $validated = $request->validate([
            'metode_pembayaran' => 'required|string',
            'jumlah_bayar' => 'required|numeric|min:10000',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'catatan_klien' => 'nullable|string',
        ]);

        // Simpan file bukti transfer
        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        // Cari pembayaran pending teratas atau buat baru
        $pembayaran = $pesanan->pembayarans()->where('status_pembayaran', 'pending')->first();

        if ($pembayaran) {
            $pembayaran->update([
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'bukti_transfer' => $path,
                'tanggal_bayar' => now(),
            ]);
        } else {
            $terminBerikutnya = ($pesanan->pembayarans()->max('termin_ke') ?? 0) + 1;
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'kode_pembayaran' => 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'termin_ke' => $terminBerikutnya,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'bukti_transfer' => $path,
                'status_pembayaran' => 'pending',
                'tanggal_bayar' => now(),
            ]);
        }

        // Update status pesanan menjadi menunggu verifikasi
        $pesanan->update(['status' => 'menunggu_verifikasi']);

        return redirect()->route('pesanan.show', $pesanan->kode_pesanan)
            ->with('success', 'Bukti transfer berhasil diunggah! Tim keuangan kami akan memverifikasi dalam 1x24 jam.');
    }

    /**
     * Lacak Pesanan Mandiri (Tracking Page)
     */
    public function tracking(Request $request)
    {
        $search = $request->query('q');
        $pesanan = null;

        if ($search) {
            $pesanan = Pesanan::with(['details', 'pembayarans'])
                ->where('kode_pesanan', trim($search))
                ->orWhere('no_telepon', trim($search))
                ->orWhere('email_klien', trim($search))
                ->latest()
                ->first();
        }

        return view('pesanan.tracking', compact('pesanan', 'search'));
    }
}
