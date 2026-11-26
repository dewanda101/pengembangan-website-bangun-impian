<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'pesanan_id',
        'kode_pembayaran',
        'termin_ke',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_transfer',
        'status_pembayaran',
        'catatan_admin',
        'tanggal_bayar',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    /**
     * Relasi ke Pesanan
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            'transfer_bca' => 'Transfer Bank BCA',
            'transfer_mandiri' => 'Transfer Bank Mandiri',
            'transfer_bri' => 'Transfer Bank BRI',
            'transfer_bni' => 'Transfer Bank BNI',
            'tunai' => 'Pembayaran Tunai di Kantor',
            default => strtoupper(str_replace('_', ' ', $this->metode_pembayaran)),
        };
    }
}
