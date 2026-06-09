<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SepatuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ExportController;

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua route di bawah ini memerlukan login (middleware auth)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Sepatu (Resource Route)
    Route::resource('sepatu', SepatuController::class);

    // CRUD Transaksi (Resource Route)
    Route::resource('transaksi', TransaksiController::class);

    // Import CSV
    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [ImportController::class, 'store'])->name('import.store');

    // Export PDF
    Route::get('/export/sepatu', [ExportController::class, 'sepatu'])->name('export.sepatu');
    Route::get('/export/transaksi', [ExportController::class, 'transaksi'])->name('export.transaksi');
    Route::get('/export', function () {
        return view('export.index');
    })->name('export.index');

    // Profile (Breeze)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
