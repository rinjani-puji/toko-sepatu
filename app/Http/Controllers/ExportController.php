<?php

namespace App\Http\Controllers;

use App\Models\Sepatu;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Export Sepatu data to PDF.
     */
    public function sepatu()
    {
        $sepatus    = Sepatu::orderBy('merk')->orderBy('nama')->get();
        $tanggal    = Carbon::now()->isoFormat('DD MMMM YYYY');
        $judul      = 'Laporan Data Stok Sepatu';

        $pdf = Pdf::loadView('pdf.sepatu', compact('sepatus', 'tanggal', 'judul'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-sepatu-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Export Transaksi data to PDF.
     */
    public function transaksi()
    {
        $transaksis = Transaksi::with('sepatu')->orderBy('created_at', 'desc')->get();
        $tanggal    = Carbon::now()->isoFormat('DD MMMM YYYY');
        $judul      = 'Laporan Data Transaksi Penjualan Sepatu';

        $pdf = Pdf::loadView('pdf.transaksi', compact('transaksis', 'tanggal', 'judul'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-transaksi-sepatu-' . now()->format('Ymd') . '.pdf');
    }
}
