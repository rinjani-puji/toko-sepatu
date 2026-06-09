@extends('layouts.adminlte')

@section('title', 'Export PDF')
@section('page-title', 'Export PDF')

@section('breadcrumb')
    <li class="breadcrumb-item active">Export PDF</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-file-earmark-pdf me-2" style="color:#ef4444;"></i>
                    Export Laporan PDF Toko Sepatu
                </h3>
            </div>
            <div class="card-body">
                <div class="row g-4">

                    <!-- Export Sepatu -->
                    <div class="col-md-6">
                        <div class="p-4 text-center" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);
                             border-radius:16px; border:2px dashed #a5b4fc;">
                            <div style="font-size:3.5rem; margin-bottom:12px;">👟</div>
                            <h5 class="fw-bold mb-2" style="color:#4c1d95;">Laporan Data Sepatu</h5>
                            <p class="text-muted small mb-3">
                                Export seluruh data persediaan/stok sepatu ke dalam format PDF.
                                Berisi merk, model, ukuran, warna, harga, dan stok.
                            </p>
                            <a href="{{ route('export.sepatu') }}" class="btn btn-primary w-100" id="btn-export-sepatu">
                                <i class="bi bi-download me-2"></i> Download PDF Sepatu
                            </a>
                        </div>
                    </div>

                    <!-- Export Transaksi -->
                    <div class="col-md-6">
                        <div class="p-4 text-center" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);
                             border-radius:16px; border:2px dashed #6ee7b7;">
                            <div style="font-size:3.5rem; margin-bottom:12px;">🧾</div>
                            <h5 class="fw-bold mb-2" style="color:#064e3b;">Laporan Transaksi</h5>
                            <p class="text-muted small mb-3">
                                Export seluruh data transaksi penjualan sepatu ke dalam format PDF.
                                Berisi kode, item sepatu, jumlah, subtotal, dan tanggal.
                            </p>
                            <a href="{{ route('export.transaksi') }}" class="btn btn-success w-100" id="btn-export-transaksi">
                                <i class="bi bi-download me-2"></i> Download PDF Transaksi
                            </a>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="alert mb-0" style="background:#fef9c3; color:#854d0e; border:none; border-radius:10px;">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Info:</strong> Laporan PDF akan otomatis ter-download.
                    Format halaman dokumen cetak: <strong>A4 Landscape (Mendatar)</strong>.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[id^="btn-export"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const orig = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Memproses...';
            this.classList.add('disabled');
            setTimeout(() => {
                this.innerHTML = orig;
                this.classList.remove('disabled');
            }, 3000);
        });
    });
</script>
@endpush
