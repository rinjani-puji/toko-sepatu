<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Sepatu;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->sort ?? 'terbaru';

        $query = Transaksi::with('sepatu');

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                  ->orWhereHas('sepatu', function ($q2) use ($search) {
                      $q2->where('nama', 'like', '%' . $search . '%')
                         ->orWhere('merk', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sort
        switch ($sort) {
            case 'kode_az':
                $query->orderBy('kode_transaksi', 'asc');
                break;
            case 'kode_za':
                $query->orderBy('kode_transaksi', 'desc');
                break;
            case 'subtotal_terendah':
                $query->orderBy('subtotal', 'asc');
                break;
            case 'subtotal_tertinggi':
                $query->orderBy('subtotal', 'desc');
                break;
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            case 'terbaru':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $transaksis = $query->paginate(10)->appends($request->all());

        return view('transaksi.index', compact('transaksis', 'search', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sepatus = Sepatu::orderBy('nama')->get();
        return view('transaksi.create', compact('sepatus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sepatu_id' => 'required|exists:sepatus,id',
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
        ], [
            'sepatu_id.required' => 'Sepatu wajib dipilih.',
            'sepatu_id.exists'   => 'Sepatu tidak ditemukan.',
            'jumlah.required'    => 'Jumlah wajib diisi.',
            'jumlah.min'         => 'Jumlah minimal 1.',
            'tanggal.required'   => 'Tanggal wajib diisi.',
        ]);

        $sepatu      = Sepatu::findOrFail($request->sepatu_id);
        $hargaSatuan = $sepatu->harga;
        $subtotal    = $hargaSatuan * $request->jumlah;
        $kode        = 'TRX-' . strtoupper(uniqid());

        // Update stok
        if ($sepatu->stok < $request->jumlah) {
            return redirect()->back()->withInput()
                ->withErrors(['jumlah' => 'Stok sepatu tidak mencukupi. Sisa stok: ' . $sepatu->stok])
                ->with('warning', '⚠️ Stok sepatu tidak mencukupi! Sisa stok: ' . $sepatu->stok . ' pasang.');
        }

        $sepatu->decrement('stok', $request->jumlah);

        Transaksi::create([
            'kode_transaksi' => $kode,
            'sepatu_id'      => $request->sepatu_id,
            'jumlah'         => $request->jumlah,
            'harga_satuan'   => $hargaSatuan,
            'subtotal'       => $subtotal,
            'tanggal'        => $request->tanggal,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        $transaksi->load('sepatu');
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        $sepatus = Sepatu::orderBy('nama')->get();
        return view('transaksi.edit', compact('transaksi', 'sepatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'sepatu_id' => 'required|exists:sepatus,id',
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
        ], [
            'sepatu_id.required' => 'Sepatu wajib dipilih.',
            'sepatu_id.exists'   => 'Sepatu tidak ditemukan.',
            'jumlah.required'    => 'Jumlah wajib diisi.',
            'jumlah.min'         => 'Jumlah minimal 1.',
            'tanggal.required'   => 'Tanggal wajib diisi.',
        ]);

        $sepatu      = Sepatu::findOrFail($request->sepatu_id);
        $hargaSatuan = $sepatu->harga;
        $subtotal    = $hargaSatuan * $request->jumlah;

        // Restore old stock
        $oldSepatu = Sepatu::findOrFail($transaksi->sepatu_id);
        $oldSepatu->increment('stok', $transaksi->jumlah);

        // Check new stock
        if ($sepatu->stok < $request->jumlah) {
            // Rollback
            $oldSepatu->decrement('stok', $transaksi->jumlah);
            return redirect()->back()->withInput()
                ->withErrors(['jumlah' => 'Stok sepatu tidak mencukupi. Sisa stok: ' . $sepatu->stok])
                ->with('warning', '⚠️ Stok sepatu tidak mencukupi! Sisa stok: ' . $sepatu->stok . ' pasang.');
        }

        // Deduct new stock
        $sepatu->decrement('stok', $request->jumlah);

        $transaksi->update([
            'sepatu_id'    => $request->sepatu_id,
            'jumlah'       => $request->jumlah,
            'harga_satuan' => $hargaSatuan,
            'subtotal'     => $subtotal,
            'tanggal'      => $request->tanggal,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        // Restore stock
        $sepatu = Sepatu::find($transaksi->sepatu_id);
        if ($sepatu) {
            $sepatu->increment('stok', $transaksi->jumlah);
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
