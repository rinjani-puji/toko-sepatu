<?php

namespace App\Http\Controllers;

use App\Models\Sepatu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SepatuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->sort ?? 'terbaru';

        $query = Sepatu::query();

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('merk', 'like', '%' . $search . '%')
                  ->orWhere('warna', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        // Sort
        switch ($sort) {
            case 'nama_az':
                $query->orderBy('nama', 'asc');
                break;
            case 'nama_za':
                $query->orderBy('nama', 'desc');
                break;
            case 'merk_az':
                $query->orderBy('merk', 'asc');
                break;
            case 'merk_za':
                $query->orderBy('merk', 'desc');
                break;
            case 'harga_termurah':
                $query->orderBy('harga', 'asc');
                break;
            case 'harga_termahal':
                $query->orderBy('harga', 'desc');
                break;
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            case 'terbaru':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $sepatus = $query->paginate(10)->appends($request->all());

        return view('sepatu.index', compact('sepatus', 'search', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sepatu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'merk'      => 'required|string|max:255',
            'nama'      => 'required|string|max:255',
            'ukuran'    => 'required|integer|min:1',
            'warna'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'merk.required'   => 'Merk sepatu wajib diisi.',
            'nama.required'   => 'Nama/model sepatu wajib diisi.',
            'ukuran.required' => 'Ukuran sepatu wajib diisi.',
            'warna.required'  => 'Warna sepatu wajib diisi.',
            'harga.required'  => 'Harga sepatu wajib diisi.',
            'stok.required'   => 'Stok sepatu wajib diisi.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.max'      => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['merk', 'nama', 'ukuran', 'warna', 'deskripsi', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            $file           = $request->file('gambar');
            $filename       = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/sepatu', $filename);
            $data['gambar'] = $filename;
        }

        Sepatu::create($data);

        return redirect()->route('sepatu.index')
            ->with('success', 'Data sepatu berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sepatu $sepatu)
    {
        return view('sepatu.show', compact('sepatu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sepatu $sepatu)
    {
        return view('sepatu.edit', compact('sepatu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sepatu $sepatu)
    {
        $request->validate([
            'merk'      => 'required|string|max:255',
            'nama'      => 'required|string|max:255',
            'ukuran'    => 'required|integer|min:1',
            'warna'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'merk.required'   => 'Merk sepatu wajib diisi.',
            'nama.required'   => 'Nama/model sepatu wajib diisi.',
            'ukuran.required' => 'Ukuran sepatu wajib diisi.',
            'warna.required'  => 'Warna sepatu wajib diisi.',
            'harga.required'  => 'Harga sepatu wajib diisi.',
            'stok.required'   => 'Stok sepatu wajib diisi.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.max'      => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['merk', 'nama', 'ukuran', 'warna', 'deskripsi', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            if ($sepatu->gambar) {
                Storage::delete('public/sepatu/' . $sepatu->gambar);
            }
            $file           = $request->file('gambar');
            $filename       = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/sepatu', $filename);
            $data['gambar'] = $filename;
        }

        $sepatu->update($data);

        return redirect()->route('sepatu.index')
            ->with('success', 'Data sepatu berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sepatu $sepatu)
    {
        if ($sepatu->gambar) {
            Storage::delete('public/sepatu/' . $sepatu->gambar);
        }

        $sepatu->delete();

        return redirect()->route('sepatu.index')
            ->with('success', 'Data sepatu berhasil dihapus!');
    }
}
