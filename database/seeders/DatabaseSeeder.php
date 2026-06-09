<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sepatu;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Pastikan user test ada
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Data dummy sepatu premium
        $shoes = [
            [
                'merk' => 'Nike',
                'nama' => 'Air Jordan 1 Retro High OG',
                'ukuran' => 42,
                'warna' => 'Bred (Hitam/Merah)',
                'deskripsi' => 'Sepatu basket legendaris klasik dari Nike. Edisi warna Bred yang sangat ikonik.',
                'harga' => 2850000,
                'stok' => 15,
            ],
            [
                'merk' => 'Adidas',
                'nama' => 'Ultraboost 1.0',
                'ukuran' => 43,
                'warna' => 'Core Black',
                'deskripsi' => 'Sepatu running dengan teknologi cushioning Boost terbaik, nyaman dipakai seharian.',
                'harga' => 2200000,
                'stok' => 25,
            ],
            [
                'merk' => 'Converse',
                'nama' => 'Chuck Taylor All Star 70s Hi',
                'ukuran' => 41,
                'warna' => 'Black/Egret',
                'deskripsi' => 'Sepatu sneaker vintage bersiluet tinggi dengan bahan kanvas tebal 12oz.',
                'harga' => 999000,
                'stok' => 50,
            ],
            [
                'merk' => 'Vans',
                'nama' => 'Old Skool Classic',
                'ukuran' => 40,
                'warna' => 'Black/White',
                'deskripsi' => 'Sepatu skate legendaris dengan stripe samping khas Vans, cocok untuk gaya kasual.',
                'harga' => 899000,
                'stok' => 30,
            ],
            [
                'merk' => 'New Balance',
                'nama' => '574 Core',
                'ukuran' => 42,
                'warna' => 'Grey/White',
                'deskripsi' => 'Desain retro New Balance paling populer dengan teknologi ENCAP midsole.',
                'harga' => 1499000,
                'stok' => 20,
            ],
            [
                'merk' => 'Puma',
                'nama' => 'Suede Classic',
                'ukuran' => 41,
                'warna' => 'Forest Green',
                'deskripsi' => 'Sepatu kasual legendaris berbahan suede premium dengan branding Puma berwarna emas.',
                'harga' => 1199000,
                'stok' => 18,
            ],
            [
                'merk' => 'Ventela',
                'nama' => 'Public Low',
                'ukuran' => 41,
                'warna' => 'Black/Natural',
                'deskripsi' => 'Sepatu kanvas lokal berkualitas tinggi dengan insole ultralite foam yang empuk.',
                'harga' => 348000,
                'stok' => 60,
            ],
            [
                'merk' => 'Compass',
                'nama' => 'Gazelle Low',
                'ukuran' => 42,
                'warna' => 'Blue/White',
                'deskripsi' => 'Sepatu kanvas lokal dengan vulcanized rubber, siluet Gazelle yang melegenda.',
                'harga' => 428000,
                'stok' => 8,
            ],
        ];

        foreach ($shoes as $shoeData) {
            $existing = Sepatu::where('merk', $shoeData['merk'])
                              ->where('nama', $shoeData['nama'])
                              ->where('ukuran', $shoeData['ukuran'])
                              ->first();
            if (!$existing) {
                $sepatu = Sepatu::create($shoeData);

                // Buat 1 transaksi random untuk sepatu ini
                $qty = rand(1, 3);
                $subtotal = $sepatu->harga * $qty;
                
                Transaksi::create([
                    'kode_transaksi' => 'TRX-' . strtoupper(bin2hex(random_bytes(4))),
                    'sepatu_id' => $sepatu->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $sepatu->harga,
                    'subtotal' => $subtotal,
                    'tanggal' => Carbon::now()->subDays(rand(1, 15))->toDateString(),
                ]);

                // Kurangi stok sepatu
                $sepatu->decrement('stok', $qty);
            }
        }
    }
}
