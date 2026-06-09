<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'kode_transaksi',
        'sepatu_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function sepatu()
    {
        return $this->belongsTo(Sepatu::class);
    }
}
