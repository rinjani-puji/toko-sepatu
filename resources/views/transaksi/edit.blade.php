@extends('layouts.adminlte')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}" style="color:#6366f1;">Transaksi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2" style="color:#f59e0b;"></i>
                    Edit Transaksi: <strong>{{ $transaksi->kode_transaksi }}</strong>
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

                <form action="{{ route('transaksi.update', $transaksi) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Pilih Sepatu -->
                    <div class="mb-3">
                        <label for="sepatu_id" class="form-label fw-semibold">
                            <i class="bi bi-shoe-prints me-1" style="color:#6366f1;"></i> Pilih Sepatu <span class="text-danger">*</span>
                        </label>
                        <select name="sepatu_id" id="sepatu_id" class="form-select @error('sepatu_id') is-invalid @enderror" onchange="updateShoeInfo()">
                            <option value="">-- Pilih Sepatu --</option>
                            @foreach($sepatus as $sepatu)
                                @php
                                    // available stock = current stock in db + (if this shoe is currently chosen in this transaction, add transaction quantity)
                                    $availableStock = $sepatu->stok + ($transaksi->sepatu_id == $sepatu->id ? $transaksi->jumlah : 0);
                                @endphp
                                <option value="{{ $sepatu->id }}" 
                                        data-harga="{{ $sepatu->harga }}"
                                        data-stok="{{ $availableStock }}"
                                        data-ukuran="{{ $sepatu->ukuran }}"
                                        data-warna="{{ $sepatu->warna }}"
                                        {{ old('sepatu_id', $transaksi->sepatu_id) == $sepatu->id ? 'selected' : '' }}>
                                    [{{ $sepatu->merk }}] {{ $sepatu->nama }} - Size {{ $sepatu->ukuran }} (Stok Tersedia: {{ $availableStock }})
                                </option>
                            @endforeach
                        </select>
                        @error('sepatu_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Detail Sepatu Dipilih (Dynamic Info Panel) -->
                    <div id="shoeInfoPanel" class="p-3 mb-3 rounded-3" style="background:#f8fafc; border:1px solid #e2e8f0; display:none;">
                        <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-info-circle me-1"></i> Informasi Produk</h6>
                        <div class="row">
                            <div class="col-6 col-sm-3 mb-2">
                                <small class="text-muted d-block">Ukuran</small>
                                <span id="infoUkuran" class="fw-semibold"></span>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <small class="text-muted d-block">Warna</small>
                                <span id="infoWarna" class="fw-semibold"></span>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <small class="text-muted d-block">Harga Satuan</small>
                                <span id="infoHarga" class="fw-semibold text-primary"></span>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <small class="text-muted d-block">Stok Tersedia</small>
                                <span id="infoStok" class="badge"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Jumlah -->
                        <div class="col-md-6 mb-3">
                            <label for="jumlah" class="form-label fw-semibold">
                                <i class="bi bi-cart-plus me-1" style="color:#6366f1;"></i> Jumlah Pembelian <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                   id="jumlah" name="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}"
                                   placeholder="Masukkan kuantitas..." min="1" oninput="calculateSubtotal()">
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="stockWarning" class="form-text text-danger mt-1" style="display:none;">
                                <i class="bi bi-exclamation-triangle"></i> Jumlah melebihi stok tersedia!
                            </div>
                        </div>

                        <!-- Tanggal -->
                        <div class="col-md-6 mb-3">
                            <label for="tanggal" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event me-1" style="color:#6366f1;"></i> Tanggal Transaksi <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                   id="tanggal" name="tanggal" value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}">
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Dynamic Subtotal Display -->
                    <div class="alert mt-2 d-flex justify-content-between align-items-center" style="background:#ede9fe; color:#6366f1; border:none; border-radius:10px;">
                        <div>
                            <i class="bi bi-cash-coin me-1"></i> Estimasi Subtotal:
                        </div>
                        <div class="fs-4 fw-bold" id="subtotalDisplay">
                            Rp 0
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning text-white" id="btnSubmit">
                            <i class="bi bi-arrow-repeat me-1"></i> Perbarui Transaksi
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-info">
                            <i class="bi bi-eye me-1"></i> Detail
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
    function updateShoeInfo() {
        const select = document.getElementById('sepatu_id');
        const selectedOption = select.options[select.selectedIndex];
        const panel = document.getElementById('shoeInfoPanel');

        if (!selectedOption.value) {
            panel.style.display = 'none';
            document.getElementById('subtotalDisplay').innerText = 'Rp 0';
            return;
        }

        const harga = parseFloat(selectedOption.getAttribute('data-harga'));
        const stok = parseInt(selectedOption.getAttribute('data-stok'));
        const ukuran = selectedOption.getAttribute('data-ukuran');
        const warna = selectedOption.getAttribute('data-warna');

        document.getElementById('infoUkuran').innerText = ukuran;
        document.getElementById('infoWarna').innerText = warna;
        document.getElementById('infoHarga').innerText = 'Rp ' + harga.toLocaleString('id-ID');
        
        const stokBadge = document.getElementById('infoStok');
        stokBadge.innerText = stok + ' pasang';
        if (stok > 5) {
            stokBadge.className = 'badge bg-success';
        } else if (stok > 0) {
            stokBadge.className = 'badge bg-warning';
        } else {
            stokBadge.className = 'badge bg-danger';
        }

        panel.style.display = 'block';
        calculateSubtotal();
    }

    function calculateSubtotal() {
        const select = document.getElementById('sepatu_id');
        const selectedOption = select.options[select.selectedIndex];
        
        if (!selectedOption || !selectedOption.value) {
            return;
        }

        const harga = parseFloat(selectedOption.getAttribute('data-harga'));
        const stok = parseInt(selectedOption.getAttribute('data-stok'));
        const jumlahInput = document.getElementById('jumlah');
        const jumlah = parseInt(jumlahInput.value) || 0;

        const subtotal = harga * jumlah;
        document.getElementById('subtotalDisplay').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');

        // Stock validation warning
        const warning = document.getElementById('stockWarning');
        const btnSubmit = document.getElementById('btnSubmit');
        if (jumlah > stok) {
            warning.style.display = 'block';
            jumlahInput.classList.add('is-invalid');
            btnSubmit.disabled = true;
        } else {
            warning.style.display = 'none';
            jumlahInput.classList.remove('is-invalid');
            btnSubmit.disabled = false;
        }
    }

    // Trigger on load
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('sepatu_id').value) {
            updateShoeInfo();
        }
    });
</script>
@endpush
