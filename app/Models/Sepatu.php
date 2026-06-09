<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sepatu extends Model
{
    use HasFactory;

    protected $table = 'sepatus';

    protected $fillable = [
        'gambar',
        'merk',
        'nama',
        'ukuran',
        'warna',
        'deskripsi',
        'harga',
        'stok',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
