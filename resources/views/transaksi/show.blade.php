@extends('layouts.adminlte')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}" style="color:#6366f1;">Transaksi</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="bi bi-receipt-cutoff me-2" style="color:#6366f1;"></i>
                    Detail Transaksi Penjualan
                </h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-warning btn-sm text-white">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">

                <!-- Receipt / Invoice Header style -->
                <div class="text-center mb-4">
                    <h4 class="fw-bold mb-1" style="color:#1e293b;">INVOICE</h4>
                    <span class="badge" style="background:#ede9fe; color:#6366f1; font-size:0.95rem;">
                        {{ $transaksi->kode_transaksi }}
                    </span>
                    <div class="text-muted small mt-2">
                        <i class="bi bi-calendar-check me-1"></i> Tanggal Transaksi: {{ $transaksi->tanggal->isoFormat('DD MMMM YYYY') }}
                    </div>
                </div>

                <hr class="my-4">

                <!-- Product info row -->
                <h5 class="fw-semibold mb-3" style="color:#1e293b;"><i class="bi bi-box-seam me-1 text-primary"></i> Produk yang Dibeli</h5>
                <div class="p-3 mb-4 rounded-3 d-flex align-items-center justify-content-between" style="background:#f8fafc; border:1px solid #e2e8f0;">
                    <div class="d-flex align-items-center gap-3">
                        @if($transaksi->sepatu && $transaksi->sepatu->gambar)
                            <img src="{{ asset('storage/sepatu/' . $transaksi->sepatu->gambar) }}"
                                 alt="{{ $transaksi->sepatu->nama }}"
                                 style="width:64px; height:64px; object-fit:cover; border-radius:10px; border:2px solid #e2e8f0;">
                        @else
                            <div style="width:64px; height:64px; background:#ede9fe; border-radius:10px;
                                        display:flex; align-items:center; justify-content:center; font-size:2rem;">
                                👟
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold fs-5 text-dark">
                                {{ $transaksi->sepatu ? $transaksi->sepatu->merk . ' ' . $transaksi->sepatu->nama : 'Sepatu Terhapus' }}
                            </div>
                            <small class="text-muted">
                                @if($transaksi->sepatu)
                                    Ukuran: {{ $transaksi->sepatu->ukuran }} | Warna: {{ $transaksi->sepatu->warna }}
                                @else
                                    Spesifikasi tidak tersedia
                                @endif
                            </small>
                        </div>
                    </div>
                    <div>
                        @if($transaksi->sepatu)
                            <a href="{{ route('sepatu.show', $transaksi->sepatu_id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Sepatu
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Financial breakdown table -->
                <table class="table table-bordered">
                    <thead>
                        <tr class="table-light">
                            <th>Deskripsi Keuangan</th>
                            <th class="text-end" width="200">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kuantitas (Jumlah)</td>
                            <td class="text-end fw-semibold text-dark">{{ number_format($transaksi->jumlah) }} pasang</td>
                        </tr>
                        <tr>
                            <td>Harga Satuan</td>
                            <td class="text-end text-muted">Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-info" style="background-color:#ede9fe !important; color:#6366f1 !important;">
                            <td class="fw-bold">Total Pembayaran (Subtotal)</td>
                            <td class="text-end fw-bold fs-5 text-primary">
                                Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Timestamps -->
                <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2 text-muted small">
                    <div>
                        <i class="bi bi-clock-history me-1"></i>
                        Tanggal Input Sistem: {{ $transaksi->created_at->isoFormat('DD MMMM YYYY, HH:mm') }} WIB
                    </div>
                    <div>
                        Terakhir diupdate: {{ $transaksi->updated_at->isoFormat('DD MMMM YYYY, HH:mm') }} WIB
                    </div>
                </div>

                <hr class="my-4">

                <!-- Action buttons -->
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-warning text-white">
                        <i class="bi bi-pencil-square me-1"></i> Edit Transaksi
                    </a>
                    <form action="{{ route('transaksi.destroy', $transaksi) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-delete">
                            <i class="bi bi-trash3 me-1"></i> Batalkan & Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
