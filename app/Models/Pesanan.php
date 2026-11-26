<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'nama_klien',
        'email_klien',
        'no_telepon',
        'alamat_proyek',
        'jenis_proyek',
        'tanggal_mulai_rencana',
        'total_biaya',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_mulai_rencana' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    /**
     * Relasi ke User (Klien terdaftar jika ada)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Detail Item Transaksi (Multi-Item Breakdown)
     */
    public function details(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id');
    }

    /**
     * Relasi ke Catatan Pembayaran / Termin
     */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pesanan_id');
    }

    /**
     * Total yang sudah diverifikasi lunas
     */
    public function getTotalTerbayarAttribute(): float
    {
        return (float) $this->pembayarans()
            ->where('status_pembayaran', 'valid')
            ->sum('jumlah_bayar');
    }

    /**
     * Sisa pembayaran
     */
    public function getSisaPembayaranAttribute(): float
    {
        return max(0, (float) $this->total_biaya - $this->total_terbayar);
    }

    /**
     * Status badge format helper
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diverifikasi' => 'Diverifikasi / Disetujui',
            'dalam_pengerjaan' => 'Dalam Pengerjaan Proyek',
            'selesai' => 'Proyek Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
