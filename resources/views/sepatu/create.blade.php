@extends('layouts.adminlte')

@section('title', 'Tambah Sepatu')
@section('page-title', 'Tambah Sepatu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sepatu.index') }}" style="color:#6366f1;">Data Sepatu</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-plus-circle me-2" style="color:#6366f1;"></i>
                    Form Tambah Sepatu
                </h3>
            </div>
            <div class="card-body">

                @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('sepatu.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Gambar -->
                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">
                            <i class="bi bi-image me-1" style="color:#6366f1;"></i> Gambar Sepatu
                        </label>
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                               id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Maks: 2MB</div>
                        <!-- Preview -->
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview"
                                 style="max-width:200px; max-height:200px; border-radius:10px; border:2px solid #e2e8f0; object-fit:cover;">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Merk -->
                        <div class="col-md-6 mb-3">
                            <label for="merk" class="form-label fw-semibold">
                                <i class="bi bi-award me-1" style="color:#6366f1;"></i> Merk Sepatu <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('merk') is-invalid @enderror"
                                   id="merk" name="merk" value="{{ old('merk') }}"
                                   placeholder="Contoh: Nike, Adidas, Ventela...">
                            @error('merk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-semibold">
                                <i class="bi bi-tag me-1" style="color:#6366f1;"></i> Model/Nama Sepatu <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama') }}"
                                   placeholder="Contoh: Air Max, Samba, Public...">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Ukuran -->
                        <div class="col-md-6 mb-3">
                            <label for="ukuran" class="form-label fw-semibold">
                                <i class="bi bi-rulers me-1" style="color:#6366f1;"></i> Ukuran (EU) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('ukuran') is-invalid @enderror"
                                   id="ukuran" name="ukuran" value="{{ old('ukuran') }}"
                                   placeholder="Contoh: 38, 40, 42..." min="1">
                            @error('ukuran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Warna -->
                        <div class="col-md-6 mb-3">
                            <label for="warna" class="form-label fw-semibold">
                                <i class="bi bi-palette me-1" style="color:#6366f1;"></i> Warna <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('warna') is-invalid @enderror"
                                   id="warna" name="warna" value="{{ old('warna') }}"
                                   placeholder="Contoh: Hitam Putih, Merah...">
                            @error('warna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph me-1" style="color:#6366f1;"></i> Deskripsi Sepatu
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi" name="deskripsi" rows="4"
                                  placeholder="Deskripsi spesifikasi sepatu...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Harga -->
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">
                                <i class="bi bi-cash me-1" style="color:#6366f1;"></i> Harga Jual (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                   id="harga" name="harga" value="{{ old('harga') }}"
                                   placeholder="0" min="0">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label fw-semibold">
                                <i class="bi bi-boxes me-1" style="color:#6366f1;"></i> Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                   id="stok" name="stok" value="{{ old('stok') }}"
                                   placeholder="0" min="0">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-1">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('sepatu.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
