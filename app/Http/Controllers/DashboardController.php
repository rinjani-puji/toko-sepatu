<?php

namespace App\Http\Controllers;

use App\Models\Sepatu;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    /**
     * Display the dashboard index.
     */
    public function index()
    {
        $totalSepatu     = Sepatu::count();
        $totalTransaksi  = Transaksi::count();
        $totalStok       = Sepatu::sum('stok');
        $totalNilai      = Transaksi::sum('subtotal');

        return view('dashboard.index', compact(
            'totalSepatu',
            'totalTransaksi',
            'totalStok',
            'totalNilai'
        ));
    }
}
