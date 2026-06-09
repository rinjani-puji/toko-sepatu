@extends('layouts.adminlte')

@section('title', 'Detail Sepatu')
@section('page-title', 'Detail Sepatu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sepatu.index') }}" style="color:#6366f1;">Data Sepatu</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="bi bi-eye me-2" style="color:#06b6d4;"></i>
                    Detail Sepatu
                </h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('sepatu.edit', $sepatu) }}" class="btn btn-warning btn-sm text-white">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('sepatu.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">

                <div class="row">
                    <!-- Gambar -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        @if($sepatu->gambar)
                            <img src="{{ asset('storage/sepatu/' . $sepatu->gambar) }}"
                                 alt="{{ $sepatu->nama }}"
                                 style="width:200px; height:200px; object-fit:cover; border-radius:16px;
                                        border:3px solid #e2e8f0; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                        @else
                            <div style="width:200px; height:200px; background:linear-gradient(135deg,#ede9fe,#ddd6fe);
                                        border-radius:16px; display:flex; align-items:center; justify-content:center;
                                        font-size:4rem; margin:0 auto; border:3px solid #e2e8f0;">
                                👟
                            </div>
                        @endif
                        <div class="mt-2">
                            <span class="badge" style="background:#ede9fe; color:#6366f1;">
                                ID Sepatu: #{{ $sepatu->id }}
                            </span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-3" style="color:#1e293b;">{{ $sepatu->merk }} {{ $sepatu->nama }}</h4>

                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="text-muted fw-semibold">
                                    <i class="bi bi-award me-1" style="color:#6366f1;"></i> Merk
                                </td>
                                <td>: <span class="badge bg-secondary">{{ $sepatu->merk }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-tag me-1" style="color:#6366f1;"></i> Model / Nama
                                </td>
                                <td>: {{ $sepatu->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-rulers me-1" style="color:#6366f1;"></i> Ukuran (EU)
                                </td>
                                <td>: <span class="fw-bold text-dark">{{ $sepatu->ukuran }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-palette me-1" style="color:#6366f1;"></i> Warna
                                </td>
                                <td>: {{ $sepatu->warna }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-text-paragraph me-1" style="color:#6366f1;"></i> Deskripsi
                                </td>
                                <td>: {{ $sepatu->deskripsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-cash me-1" style="color:#6366f1;"></i> Harga Jual
                                </td>
                                <td>:
                                    <span class="badge" style="background:#ede9fe; color:#6366f1; font-size:0.95rem;">
                                        Rp {{ number_format($sepatu->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-boxes me-1" style="color:#6366f1;"></i> Stok Tersedia
                                </td>
                                <td>:
                                    <span class="badge {{ $sepatu->stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                                        {{ number_format($sepatu->stok) }} pasang
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-calendar-plus me-1" style="color:#6366f1;"></i> Dibuat
                                </td>
                                <td>: {{ $sepatu->created_at->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-calendar-check me-1" style="color:#6366f1;"></i> Diperbarui
                                </td>
                                <td>: {{ $sepatu->updated_at->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</td>
                            </tr>
                        </table>

                        <!-- Aksi -->
                        <div class="mt-3 d-flex gap-2">
                            <a href="{{ route('sepatu.edit', $sepatu) }}" class="btn btn-warning text-white">
                                <i class="bi bi-pencil me-1"></i> Edit Data
                            </a>
                            <form action="{{ route('sepatu.destroy', $sepatu) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-delete">
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Transaksi terkait -->
                @if($sepatu->transaksis->count() > 0)
                <hr class="my-4">
                <h5 class="fw-semibold mb-3" style="color:#1e293b;">
                    <i class="bi bi-receipt-cutoff me-2" style="color:#6366f1;"></i>
                    Riwayat Transaksi Penjualan Sepatu Ini ({{ $sepatu->transaksis->count() }})
                </h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Harga Satuan</th>
                                <th class="text-center">Subtotal</th>
                                <th class="text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sepatu->transaksis->take(5) as $trx)
                            <tr>
                                <td>
                                    <a href="{{ route('transaksi.show', $trx) }}"
                                       style="color:#6366f1;">{{ $trx->kode_transaksi }}</a>
                                </td>
                                <td class="text-center">{{ number_format($trx->jumlah) }}</td>
                                <td class="text-center">Rp {{ number_format($trx->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge" style="background:#d1fae5; color:#065f46;">
                                        Rp {{ number_format($trx->subtotal, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $trx->tanggal->isoFormat('DD MMM YYYY') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection
