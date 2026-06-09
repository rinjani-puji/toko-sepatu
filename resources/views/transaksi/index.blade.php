@extends('layouts.adminlte')

@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item active">Transaksi</li>
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="card-title mb-0">
            <i class="bi bi-receipt-cutoff me-2" style="color:#6366f1;"></i>
            Daftar Transaksi Penjualan Sepatu
        </h3>
        <div class="d-flex gap-2 flex-wrap">
            {{-- Export PDF --}}
            <a href="{{ route('export.transaksi') }}" class="btn btn-danger btn-sm" id="btn-export-transaksi">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            {{-- Tambah --}}
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    <div class="card-body">
        <!-- Search & Sort -->
        <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:8px 0 0 8px; border:1.5px solid #e2e8f0; background:#f8fafc;">
                        <i class="bi bi-search" style="color:#6366f1;"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama sepatu..."
                           value="{{ $search }}" style="border-radius:0 8px 8px 0; border-left:none;">
                </div>
            </div>
            <div class="col-md-4">
                <select name="sort" class="form-select">
                    <option value="terbaru"          {{ $sort == 'terbaru'          ? 'selected' : '' }}>🕐 Terbaru</option>
                    <option value="terlama"          {{ $sort == 'terlama'          ? 'selected' : '' }}>🕰 Terlama</option>
                    <option value="kode_az"          {{ $sort == 'kode_az'          ? 'selected' : '' }}>🔤 Kode A–Z</option>
                    <option value="kode_za"          {{ $sort == 'kode_za'          ? 'selected' : '' }}>🔡 Kode Z–A</option>
                    <option value="subtotal_terendah"{{ $sort == 'subtotal_terendah'? 'selected' : '' }}>💰 Subtotal Terendah</option>
                    <option value="subtotal_tertinggi"{{ $sort == 'subtotal_tertinggi'? 'selected' : '' }}>💎 Subtotal Tertinggi</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary flex-fill">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th width="50" class="text-center">#</th>
                        <th>Kode Transaksi</th>
                        <th>Model/Nama Sepatu</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Harga Satuan</th>
                        <th class="text-center">Subtotal</th>
                        <th class="text-center">Tanggal</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $i => $trx)
                    <tr>
                        <td class="text-center fw-semibold text-muted">
                            {{ $transaksis->firstItem() + $i }}
                        </td>
                        <td>
                            <span class="badge" style="background:#ede9fe; color:#6366f1; font-size:0.8rem;">
                                {{ $trx->kode_transaksi }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($trx->sepatu && $trx->sepatu->gambar)
                                    <img src="{{ asset('storage/sepatu/' . $trx->sepatu->gambar) }}"
                                         style="width:32px; height:32px; object-fit:cover; border-radius:6px; border:1px solid #e2e8f0;">
                                @else
                                    <div style="width:32px; height:32px; background:#ede9fe; border-radius:6px;
                                                display:flex; align-items:center; justify-content:center; font-size:1rem;">
                                        👟
                                    </div>
                                @endif
                                <span class="fw-semibold">
                                    {{ $trx->sepatu ? $trx->sepatu->merk . ' ' . $trx->sepatu->nama : '-' }}
                                </span>
                            </div>
                        </td>
                        <td class="text-center">{{ number_format($trx->jumlah) }}</td>
                        <td class="text-center text-muted">
                            Rp {{ number_format($trx->harga_satuan, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background:#d1fae5; color:#065f46; font-size:0.85rem;">
                                Rp {{ number_format($trx->subtotal, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="text-center text-muted small">
                            {{ $trx->tanggal->isoFormat('DD MMM YYYY') }}
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transaksi.edit', $trx) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('transaksi.destroy', $trx) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-delete" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div style="font-size:3rem;">🧾</div>
                            <div class="text-muted mt-2">
                                @if($search)
                                    Tidak ada transaksi dengan kata kunci "<strong>{{ $search }}</strong>"
                                @else
                                    Belum ada transaksi. <a href="{{ route('transaksi.create') }}">Tambah sekarang!</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transaksis->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $transaksis->firstItem() }}</strong>–<strong>{{ $transaksis->lastItem() }}</strong>
                dari <strong>{{ $transaksis->total() }}</strong> data
            </div>
            <div>{{ $transaksis->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Export PDF loading state
    const btnExportTrx = document.getElementById('btn-export-transaksi');
    if (btnExportTrx) {
        btnExportTrx.addEventListener('click', function() {
            const orig = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Memproses...';
            this.classList.add('disabled');
            setTimeout(() => {
                this.innerHTML = orig;
                this.classList.remove('disabled');
            }, 4000);
        });
    }
</script>
@endpush
