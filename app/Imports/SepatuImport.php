<?php

namespace App\Imports;

use App\Models\Sepatu;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class SepatuImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    /**
     * Map rows to Sepatu model.
     */
    public function model(array $row)
    {
        return new Sepatu([
            'merk'      => $row['merk'] ?? null,
            'nama'      => $row['nama'] ?? null,
            'ukuran'    => $row['ukuran'] ?? null,
            'warna'     => $row['warna'] ?? null,
            'deskripsi' => $row['deskripsi'] ?? null,
            'harga'     => $row['harga'] ?? 0,
            'stok'      => $row['stok'] ?? 0,
        ]);
    }

    /**
     * Define validation rules for rows.
     */
    public function rules(): array
    {
        return [
            'merk'   => 'required|string|max:255',
            'nama'   => 'required|string|max:255',
            'ukuran' => 'required|integer|min:1',
            'warna'  => 'required|string|max:255',
            'harga'  => 'required|numeric|min:0',
            'stok'   => 'required|integer|min:0',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function customValidationMessages()
    {
        return [
            'merk.required'   => 'Kolom merk wajib diisi.',
            'nama.required'   => 'Kolom nama wajib diisi.',
            'ukuran.required' => 'Kolom ukuran wajib diisi.',
            'warna.required'  => 'Kolom warna wajib diisi.',
            'harga.required'  => 'Kolom harga wajib diisi.',
            'stok.required'   => 'Kolom stok wajib diisi.',
        ];
    }
}
