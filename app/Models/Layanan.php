<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'fitur_1',
        'fitur_2',
        'fitur_3',
        'icon_color',
        'harga_dasar',
        'satuan',
    ];

    protected $casts = [
        'harga_dasar' => 'decimal:2',
    ];

    public function pesananDetails(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'layanan_id');
    }
}
