<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $judul }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #fff;
            padding: 30px;
        }

        /* Header Table */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #10b981;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-text .app-name { font-size: 20px; font-weight: bold; color: #10b981; }
        .logo-text .app-sub  { font-size: 11px; color: #64748b; margin-top: 2px; }
        .header-right { text-align: right; }
        .header-right .report-title { font-size: 16px; font-weight: bold; color: #1e293b; }
        .header-right .report-date { font-size: 11px; color: #64748b; margin-top: 4px; }

        /* Info Table */
        .info-table {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 10px 15px;
            vertical-align: top;
            width: 25%;
        }
        .info-table label { font-weight: bold; color: #64748b; font-size: 10px; text-transform: uppercase; display: block; margin-bottom: 4px; }
        .info-table span  { color: #1e293b; font-weight: 600; font-size: 11px; }

        /* Data Table */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th {
            background: #10b981;
            color: #fff;
            padding: 10px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #10b981;
        }
        .data-table th.text-center { text-align: center; }
        .data-table th.text-right  { text-align: right; }
        .data-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) td { background: #f0fdf4; }
        .data-table td.text-center { text-align: center; }
        .data-table td.text-right  { text-align: right; }
        .no-data { text-align: center; padding: 30px; color: #94a3b8; font-style: italic; }

        /* Badges */
        .badge-kode {
            background: #ede9fe; color: #6366f1;
            padding: 2px 6px; border-radius: 4px;
            font-weight: bold;
        }
        .badge-subtotal  { background: #d1fae5; color: #065f46; padding: 2px 6px; border-radius: 4px; font-weight: bold; }

        /* Summary Table */
        .summary-table {
            width: 100%;
            margin-top: 20px;
            border: 1px solid #a7f3d0;
            background: #f0fdf4;
        }
        .summary-table td {
            padding: 12px;
            text-align: center;
            width: 25%;
            border-right: 1px solid #a7f3d0;
        }
        .summary-table td:last-child { border-right: none; }
        .summary-table .val { font-size: 16px; font-weight: bold; color: #10b981; }
        .summary-table .lbl { font-size: 9px; color: #64748b; text-transform: uppercase; margin-top: 4px; }

        /* Footer */
        .footer-table {
            width: 100%;
            margin-top: 30px;
            font-size: 9px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
        .footer-table td {
            width: 50%;
        }
        .footer-table .right {
            text-align: right;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td>
            <div class="logo-text">
                <div class="app-name">Toko Sepatu</div>
                <div class="app-sub">Sistem Manajemen Transaksi Penjualan</div>
            </div>
        </td>
        <td class="header-right">
            <div class="report-title">{{ $judul }}</div>
            <div class="report-date">Cetak: {{ $tanggal }}</div>
        </td>
    </tr>
</table>

<!-- INFO BAR -->
<table class="info-table">
    <tr>
        <td>
            <label>Dokumen</label>
            <span>{{ $judul }}</span>
        </td>
        <td>
            <label>Tanggal Cetak</label>
            <span>{{ $tanggal }}</span>
        </td>
        <td>
            <label>Total Transaksi</label>
            <span>{{ count($transaksis) }} transaksi</span>
        </td>
        <td>
            <label>Total Pendapatan</label>
            <span>Rp {{ number_format($transaksis->sum('subtotal'), 0, ',', '.') }}</span>
        </td>
    </tr>
</table>

<!-- TABLE -->
<table class="data-table">
    <thead>
        <tr>
            <th width="5%" class="text-center">No</th>
            <th width="20%">Kode Transaksi</th>
            <th width="25%">Model/Nama Sepatu</th>
            <th width="10%" class="text-center">Kuantitas</th>
            <th width="15%" class="text-right">Harga Satuan (Rp)</th>
            <th width="15%" class="text-right">Subtotal (Rp)</th>
            <th width="10%" class="text-center">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transaksis as $i => $trx)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td><span class="badge-kode">{{ $trx->kode_transaksi }}</span></td>
            <td>
                <strong>
                    {{ $trx->sepatu ? '[' . $trx->sepatu->merk . '] ' . $trx->sepatu->nama : 'Produk Dihapus' }}
                </strong>
            </td>
            <td class="text-center">{{ number_format($trx->jumlah) }} pasang</td>
            <td class="text-right">{{ number_format($trx->harga_satuan, 0, ',', '.') }}</td>
            <td class="text-right">
                <span class="badge-subtotal">{{ number_format($trx->subtotal, 0, ',', '.') }}</span>
            </td>
            <td class="text-center" style="color:#64748b;">
                {{ $trx->tanggal->format('d/m/Y') }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="no-data">Tidak ada data transaksi.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- SUMMARY -->
@if(count($transaksis) > 0)
<table class="summary-table">
    <tr>
        <td>
            <div class="val">{{ count($transaksis) }}</div>
            <div class="lbl">Total Transaksi</div>
        </td>
        <td>
            <div class="val">{{ number_format($transaksis->sum('jumlah')) }}</div>
            <div class="lbl">Total Pasang Terjual</div>
        </td>
        <td>
            <div class="val">Rp {{ number_format($transaksis->avg('subtotal'), 0, ',', '.') }}</div>
            <div class="lbl">Rata-Rata Penjualan</div>
        </td>
        <td>
            <div class="val">Rp {{ number_format($transaksis->sum('subtotal'), 0, ',', '.') }}</div>
            <div class="lbl">Total Pendapatan</div>
        </td>
    </tr>
</table>
@endif

<!-- FOOTER -->
<table class="footer-table">
    <tr>
        <td>
            <strong>© {{ date('Y') }} Toko Sepatu</strong> — Laporan Transaksi Otomatis
        </td>
        <td class="right">
            Tanggal Cetak: {{ $tanggal }}
        </td>
    </tr>
</table>

</body>
</html>
