<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPesananController extends Controller
{
    /**
     * Tampilkan daftar transaksi pesanan & statistik ringkasan
     */
    public function index(Request $request)
    {
        $query = Pesanan::with(['details', 'pembayarans'])->latest();

        // Filter status jika ada
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan kode, nama klien, atau nomor telepon
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhere('nama_klien', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('jenis_proyek', 'like', "%{$search}%");
            });
        }

        $pesanans = $query->paginate(10)->withQueryString();

        // Ringkasan Statistik
        $stats = [
            'total_transaksi' => Pesanan::count(),
            'menunggu_verifikasi' => Pesanan::where('status', 'menunggu_verifikasi')->count(),
            'dalam_pengerjaan' => Pesanan::where('status', 'dalam_pengerjaan')->count(),
            'selesai' => Pesanan::where('status', 'selesai')->count(),
            'total_omzet' => (float) Pesanan::whereIn('status', ['diverifikasi', 'dalam_pengerjaan', 'selesai'])->sum('total_biaya'),
        ];

        return view('admin.pesanan.index', compact('pesanans', 'stats'));
    }

    /**
     * Detail lengkap transaksi pesanan
     */
    public function show($id)
    {
        $pesanan = Pesanan::with(['details.layanan', 'pembayarans', 'user'])->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    /**
     * Update status pengerjaan proyek / pesanan
     */
    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:menunggu_pembayaran,menunggu_verifikasi,diverifikasi,dalam_pengerjaan,selesai,dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        $pesanan->update([
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? $pesanan->catatan,
        ]);

        return redirect()->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Status pesanan berhasil diperbarui menjadi: ' . $pesanan->status_label);
    }

    /**
     * Verifikasi Pembayaran (Validasi / Tolak Bukti Transfer)
     */
    public function verifikasiPembayaran(Request $request, $pembayaran_id)
    {
        $pembayaran = Pembayaran::with('pesanan')->findOrFail($pembayaran_id);

        $validated = $request->validate([
            'status_pembayaran' => 'required|in:valid,ditolak,pending',
            'catatan_admin' => 'nullable|string',
        ]);

        DB::transaction(function () use ($pembayaran, $validated) {
            $pembayaran->update([
                'status_pembayaran' => $validated['status_pembayaran'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'tanggal_bayar' => $validated['status_pembayaran'] === 'valid' && !$pembayaran->tanggal_bayar ? now() : $pembayaran->tanggal_bayar,
            ]);

            // Jika pembayaran valid, otomatis update status pesanan
            if ($validated['status_pembayaran'] === 'valid') {
                if (in_array($pembayaran->pesanan->status, ['menunggu_pembayaran', 'menunggu_verifikasi'])) {
                    $pembayaran->pesanan->update(['status' => 'diverifikasi']);
                }
            } elseif ($validated['status_pembayaran'] === 'ditolak') {
                $pembayaran->pesanan->update(['status' => 'menunggu_pembayaran']);
            }
        });

        return redirect()->route('admin.pesanan.show', $pembayaran->pesanan_id)
            ->with('success', 'Status pembayaran ' . $pembayaran->kode_pembayaran . ' berhasil diperbarui!');
    }

    /**
     * Hapus Transaksi Pesanan
     */
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Data transaksi pesanan berhasil dihapus.');
    }
}
