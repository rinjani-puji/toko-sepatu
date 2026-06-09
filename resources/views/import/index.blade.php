@extends('layouts.adminlte')

@section('title', 'Import CSV')
@section('page-title', 'Import CSV')

@section('breadcrumb')
    <li class="breadcrumb-item active">Import CSV</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <!-- Form Import -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-cloud-upload me-2" style="color:#6366f1;"></i>
                    Upload File CSV / Excel (Sepatu)
                </h3>
            </div>
            <div class="card-body">

                <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="file" class="form-label fw-semibold">
                            Pilih File <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror"
                               id="file" name="file" accept=".csv,.xlsx,.xls">
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Format: CSV, XLSX, XLS. Ukuran maksimal: 5MB</div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i> Import Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- Panduan -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-book me-2" style="color:#6366f1;"></i>
                    Panduan Format CSV Sepatu
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted">File CSV harus menggunakan format kolom berikut (dengan header di baris pertama):</p>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>merk</th>
                                <th>nama</th>
                                <th>ukuran</th>
                                <th>warna</th>
                                <th>deskripsi</th>
                                <th>harga</th>
                                <th>stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nike</td>
                                <td>Air Max 90</td>
                                <td>42</td>
                                <td>Hitam Merah</td>
                                <td>Sepatu running nyaman</td>
                                <td>1500000</td>
                                <td>50</td>
                            </tr>
                            <tr>
                                <td>Adidas</td>
                                <td>Stan Smith</td>
                                <td>40</td>
                                <td>Putih Hijau</td>
                                <td>Sepatu kulit klasik</td>
                                <td>1200000</td>
                                <td>30</td>
                            </tr>
                            <tr>
                                <td>Ventela</td>
                                <td>Public Low</td>
                                <td>41</td>
                                <td>Hitam Putih</td>
                                <td>Sepatu kanvas lokal</td>
                                <td>350000</td>
                                <td>100</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert mt-3 mb-0" style="background:#ede9fe; color:#6366f1; border:none; border-radius:10px;">
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Tips:</strong> Kolom <code>deskripsi</code> bersifat opsional (boleh dikosongkan). Kolom lainnya wajib diisi. Kolom <code>ukuran</code>, <code>harga</code>, dan <code>stok</code> harus berupa angka.
                </div>

                <!-- Download Template -->
                <div class="mt-3">
                    <a href="data:text/csv;charset=utf-8,merk,nama,ukuran,warna,deskripsi,harga,stok%0ANike,Air Max 90,42,Hitam Merah,Sepatu running,1500000,50%0AAdidas,Stan Smith,40,Putih Hijau,Sepatu kulit klasik,1200000,30"
                       download="template_import_sepatu.csv"
                       class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i> Download Template CSV Sepatu
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
