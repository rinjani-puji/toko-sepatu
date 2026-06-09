@extends('layouts.adminlte')

@section('title', 'Data Sepatu')
@section('page-title', 'Data Sepatu')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Sepatu</li>
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="card-title mb-0">
            <i class="bi bi-shoe-prints me-2" style="color:#6366f1;"></i>
            Daftar Sepatu
        </h3>
        <div class="d-flex gap-2 flex-wrap">
            {{-- Import CSV --}}
            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalImport" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="bi bi-cloud-upload me-1"></i> Import CSV
            </button>
            {{-- Export PDF --}}
            <a href="{{ route('export.sepatu') }}" class="btn btn-danger btn-sm" id="btn-export-sepatu">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            {{-- Tambah --}}
            <a href="{{ route('sepatu.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Sepatu
            </a>
        </div>
    </div>

    <div class="card-body">
        <!-- Search & Sort Form -->
        <form action="{{ route('sepatu.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:8px 0 0 8px; border:1.5px solid #e2e8f0; background:#f8fafc;">
                        <i class="bi bi-search" style="color:#6366f1;"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Cari merk, nama, warna, deskripsi..."
                           value="{{ $search }}" style="border-radius:0 8px 8px 0; border-left:none;">
                </div>
            </div>
            <div class="col-md-4">
                <select name="sort" class="form-select">
                    <option value="terbaru"        {{ $sort == 'terbaru'        ? 'selected' : '' }}>🕐 Terbaru</option>
                    <option value="terlama"        {{ $sort == 'terlama'        ? 'selected' : '' }}>🕰 Terlama</option>
                    <option value="nama_az"        {{ $sort == 'nama_az'        ? 'selected' : '' }}>🔤 Nama A–Z</option>
                    <option value="nama_za"        {{ $sort == 'nama_za'        ? 'selected' : '' }}>🔡 Nama Z–A</option>
                    <option value="merk_az"        {{ $sort == 'merk_az'        ? 'selected' : '' }}>👟 Merk A–Z</option>
                    <option value="merk_za"        {{ $sort == 'merk_za'        ? 'selected' : '' }}>🥾 Merk Z–A</option>
                    <option value="harga_termurah" {{ $sort == 'harga_termurah' ? 'selected' : '' }}>💰 Harga Termurah</option>
                    <option value="harga_termahal" {{ $sort == 'harga_termahal' ? 'selected' : '' }}>💎 Harga Termahal</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('sepatu.index') }}" class="btn btn-secondary flex-fill">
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
                        <th width="75" class="text-center">Gambar</th>
                        <th>Merk</th>
                        <th>Model/Nama Sepatu</th>
                        <th class="text-center">Ukuran</th>
                        <th>Warna</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Stok</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sepatus as $i => $sepatu)
                    <tr>
                        <td class="text-center fw-semibold text-muted">
                            {{ $sepatus->firstItem() + $i }}
                        </td>
                        <td class="text-center">
                            @if($sepatu->gambar)
                                <img src="{{ asset('storage/sepatu/' . $sepatu->gambar) }}"
                                     alt="{{ $sepatu->nama }}" class="img-thumbnail-buah">
                            @else
                                <div class="img-thumbnail-buah d-flex align-items-center justify-content-center mx-auto"
                                     style="background:#f1f5f9; font-size:1.8rem;">
                                    👟
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $sepatu->merk }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold" style="color:#1e293b;">{{ $sepatu->nama }}</div>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold">{{ $sepatu->ukuran }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $sepatu->warna }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background:#ede9fe; color:#6366f1; font-size:0.85rem;">
                                Rp {{ number_format($sepatu->harga, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $sepatu->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ number_format($sepatu->stok) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('sepatu.show', $sepatu) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('sepatu.edit', $sepatu) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sepatu.destroy', $sepatu) }}" method="POST" class="d-inline">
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
                        <td colspan="9" class="text-center py-5">
                            <div style="font-size:3rem;">🔍</div>
                            <div class="text-muted mt-2">
                                @if($search)
                                    Tidak ada data sepatu dengan kata kunci "<strong>{{ $search }}</strong>"
                                @else
                                    Belum ada data sepatu. <a href="{{ route('sepatu.create') }}">Tambah sekarang!</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($sepatus->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $sepatus->firstItem() }}</strong>–<strong>{{ $sepatus->lastItem() }}</strong>
                dari <strong>{{ $sepatus->total() }}</strong> data
            </div>
            <div>
                {{ $sepatus->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

{{-- ─── Modal Import CSV ─────────────────────────────────────────────────── --}}
<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:16px; border:none; overflow:hidden;">

            <div class="modal-header" style="background:linear-gradient(135deg,#10b981,#059669); color:#fff; border:none;">
                <h5 class="modal-title fw-bold" id="modalImportLabel">
                    <i class="bi bi-cloud-upload me-2"></i> Import Data Sepatu (CSV / Excel)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity:1; font-size:1.4rem;">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" id="form-import-sepatu">
                    @csrf

                    <div class="mb-3">
                        <label for="file-import" class="form-label fw-semibold">
                            Pilih File <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="file-import" name="file"
                               accept=".csv,.xlsx,.xls" required>
                        <div class="form-text text-muted">Format: CSV, XLSX, XLS. Ukuran maksimal: 5MB</div>
                    </div>

                    {{-- Panduan kolom --}}
                    <div class="p-3 mb-3" style="background:#f8fafc; border-radius:10px; border:1.5px dashed #cbd5e1;">
                        <p class="fw-semibold mb-2 small" style="color:#6366f1;">
                            <i class="bi bi-info-circle me-1"></i> Format Kolom CSV (header wajib ada):
                        </p>
                        <code class="small d-block mb-2" style="color:#374151;">
                            merk, nama, ukuran, warna, deskripsi, harga, stok
                        </code>
                        <a href="data:text/csv;charset=utf-8,merk,nama,ukuran,warna,deskripsi,harga,stok%0ANike,Air Max 90,42,Hitam Merah,Sepatu running,1500000,50%0AAdidas,Stan Smith,40,Putih Hijau,Sepatu kulit klasik,1200000,30"
                           download="template_import_sepatu.csv"
                           class="btn btn-outline-success btn-sm">
                            <i class="bi bi-download me-1"></i> Download Template CSV
                        </a>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill" id="btn-import-submit">
                            <i class="bi bi-upload me-1"></i> Import Sekarang
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    // Export PDF loading state
    const btnExport = document.getElementById('btn-export-sepatu');
    if (btnExport) {
        btnExport.addEventListener('click', function() {
            const orig = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Memproses...';
            this.classList.add('disabled');
            setTimeout(() => {
                this.innerHTML = orig;
                this.classList.remove('disabled');
            }, 4000);
        });
    }

    // Import form loading state
    const formImport = document.getElementById('form-import-sepatu');
    if (formImport) {
        formImport.addEventListener('submit', function() {
            const btn = document.getElementById('btn-import-submit');
            if (btn) {
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Mengimport...';
                btn.disabled = true;
            }
        });
    }
</script>
@endpush
