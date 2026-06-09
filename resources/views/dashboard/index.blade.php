@extends('layouts.adminlte')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<!-- Stat Cards -->
<div class="row g-3 mb-4">

    <!-- Total Sepatu -->
    <div class="col-xl-3 col-md-6">
        <div class="small-box stat-card" style="--card-from:#6366f1; --card-to:#8b5cf6;">
            <div class="inner">
                <h3>{{ number_format($totalSepatu) }}</h3>
                <p>Total Model Sepatu</p>
            </div>
            <div class="icon"><i class="bi bi-shoe-prints"></i></div>
            <a href="{{ route('sepatu.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-xl-3 col-md-6">
        <div class="small-box stat-card" style="--card-from:#10b981; --card-to:#059669;">
            <div class="inner">
                <h3>{{ number_format($totalTransaksi) }}</h3>
                <p>Total Transaksi Penjualan</p>
            </div>
            <div class="icon"><i class="bi bi-receipt-cutoff"></i></div>
            <a href="{{ route('transaksi.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Total Stok -->
    <div class="col-xl-3 col-md-6">
        <div class="small-box stat-card" style="--card-from:#f59e0b; --card-to:#d97706;">
            <div class="inner">
                <h3>{{ number_format($totalStok) }}</h3>
                <p>Total Stok Sepatu</p>
            </div>
            <div class="icon"><i class="bi bi-boxes"></i></div>
            <a href="{{ route('sepatu.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Total Nilai Transaksi -->
    <div class="col-xl-3 col-md-6">
        <div class="small-box stat-card" style="--card-from:#ef4444; --card-to:#dc2626;">
            <div class="inner">
                <h3>Rp {{ number_format($totalNilai, 0, ',', '.') }}</h3>
                <p>Total Nilai Transaksi</p>
            </div>
            <div class="icon"><i class="bi bi-cash-coin"></i></div>
            <a href="{{ route('transaksi.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

</div>

<!-- Quick Actions & Recent Data -->
<div class="row g-3">

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-lightning-charge-fill me-2" style="color:#6366f1;"></i>
                    Aksi Cepat
                </h3>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('sepatu.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Sepatu Baru
                </a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-2"></i> Input Transaksi Baru
                </a>
                <a href="{{ route('import.index') }}" class="btn btn-info">
                    <i class="bi bi-cloud-upload me-2"></i> Import CSV Sepatu
                </a>
                <a href="{{ route('export.index') }}" class="btn btn-warning text-white">
                    <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Info -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#6366f1;"></i>
                    Ringkasan Sistem Toko Sepatu
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 rounded-3" style="background: linear-gradient(135deg,#ede9fe,#ddd6fe);">
                            <div style="font-size:2rem;">👟</div>
                            <div class="fw-bold fs-4" style="color:#6366f1;">{{ $totalSepatu }}</div>
                            <div class="small text-muted">Model Sepatu</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 rounded-3" style="background: linear-gradient(135deg,#d1fae5,#a7f3d0);">
                            <div style="font-size:2rem;">🧾</div>
                            <div class="fw-bold fs-4" style="color:#10b981;">{{ $totalTransaksi }}</div>
                            <div class="small text-muted">Transaksi</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 rounded-3" style="background: linear-gradient(135deg,#fef9c3,#fde68a);">
                            <div style="font-size:2rem;">📦</div>
                            <div class="fw-bold fs-4" style="color:#d97706;">{{ number_format($totalStok) }}</div>
                            <div class="small text-muted">Total Stok</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 rounded-3" style="background: linear-gradient(135deg,#fee2e2,#fecaca);">
                            <div style="font-size:2rem;">💰</div>
                            <div class="fw-bold" style="color:#ef4444; font-size:1rem;">
                                Rp {{ number_format($totalNilai, 0, ',', '.') }}
                            </div>
                            <div class="small text-muted">Nilai Transaksi</div>
                        </div>
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">
                            <i class="bi bi-clock-history me-1"></i>
                            Terakhir diperbarui: {{ now()->isoFormat('DD MMMM YYYY, HH:mm') }} WIB
                        </span>
                    </div>
                    <div>
                        <span class="badge" style="background:#ede9fe; color:#6366f1;">
                            Laravel 12
                        </span>
                        <span class="badge ms-1" style="background:#d1fae5; color:#059669;">
                            AdminLTE 3
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
