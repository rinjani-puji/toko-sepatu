@extends('layouts.adminlte')

@section('title', 'Edit Sepatu')
@section('page-title', 'Edit Sepatu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sepatu.index') }}" style="color:#6366f1;">Data Sepatu</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2" style="color:#f59e0b;"></i>
                    Edit Sepatu: <strong>{{ $sepatu->merk }} {{ $sepatu->nama }}</strong>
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

                <form action="{{ route('sepatu.update', $sepatu) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Gambar -->
                    <div class="mb-3">
                        <label for="gambar" class="form-label fw-semibold">
                            <i class="bi bi-image me-1" style="color:#6366f1;"></i> Gambar Sepatu
                        </label>
                        <!-- Preview Gambar Existing -->
                        @if($sepatu->gambar)
                        <div class="mb-2" id="existingImage">
                            <img src="{{ asset('storage/sepatu/' . $sepatu->gambar) }}"
                                 alt="{{ $sepatu->nama }}"
                                 style="width:120px; height:120px; object-fit:cover; border-radius:12px; border:2px solid #e2e8f0;">
                            <div class="small text-muted mt-1">
                                <i class="bi bi-image me-1"></i> Gambar saat ini
                            </div>
                        </div>
                        @endif
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                               id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">
                            Kosongkan jika tidak ingin mengubah gambar. Format: JPG, JPEG, PNG, WEBP. Maks: 2MB
                        </div>
                        <!-- Preview baru -->
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview Baru"
                                 style="max-width:200px; max-height:200px; border-radius:10px; border:2px solid #6366f1; object-fit:cover;">
                            <div class="small mt-1" style="color:#6366f1;">
                                <i class="bi bi-check-circle me-1"></i> Gambar baru dipilih
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Merk -->
                        <div class="col-md-6 mb-3">
                            <label for="merk" class="form-label fw-semibold">
                                <i class="bi bi-award me-1" style="color:#6366f1;"></i> Merk Sepatu <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('merk') is-invalid @enderror"
                                   id="merk" name="merk" value="{{ old('merk', $sepatu->merk) }}"
                                   placeholder="Merk sepatu...">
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
                                   id="nama" name="nama" value="{{ old('nama', $sepatu->nama) }}"
                                   placeholder="Nama model sepatu...">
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
                                   id="ukuran" name="ukuran" value="{{ old('ukuran', $sepatu->ukuran) }}"
                                   placeholder="Ukuran..." min="1">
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
                                   id="warna" name="warna" value="{{ old('warna', $sepatu->warna) }}"
                                   placeholder="Warna...">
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
                                  placeholder="Deskripsi sepatu...">{{ old('deskripsi', $sepatu->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Harga -->
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">
                                <i class="bi bi-cash me-1" style="color:#6366f1;"></i> Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                   id="harga" name="harga" value="{{ old('harga', $sepatu->harga) }}"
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
                                   id="stok" name="stok" value="{{ old('stok', $sepatu->stok) }}"
                                   placeholder="0" min="0">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-1">
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="bi bi-arrow-repeat me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('sepatu.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('sepatu.show', $sepatu) }}" class="btn btn-info">
                            <i class="bi bi-eye me-1"></i> Lihat Detail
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
