<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sipantau-tps.png') }}?v=2">
    <title>Rekapitulasi Laporan SI PANTAU TPS</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 24px;
        }

        .kop {
            text-align: center;
            border-bottom: 2px solid #176b43;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .kop h2 {
            margin: 0 0 4px;
            font-size: 17px;
            color: #176b43;
        }

        .kop p {
            margin: 2px 0;
            color: #555;
        }

        .meta-grid {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: #f6faf7;
            border: 1px solid #d7e5dc;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .summary-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .summary-box {
            flex: 1;
            min-width: 110px;
            border: 1px solid #d7e5dc;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }

        .summary-box small {
            display: block;
            color: #666;
            font-size: 11px;
        }

        .summary-box strong {
            font-size: 16px;
            color: #176b43;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #888;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e8f3ec;
            color: #173d2a;
        }

        .print-actions {
            margin-bottom: 15px;
            display: flex;
            gap: 8px;
        }

        .print-button {
            padding: 8px 14px;
            cursor: pointer;
            background: #176b43;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .close-button {
            padding: 8px 14px;
            cursor: pointer;
            background: #f1f3f2;
            color: #333;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        @media print {
            body {
                margin: 10px;
            }
            .print-actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="print-actions">
    <button class="print-button" onclick="window.print()">
        Cetak / Simpan PDF
    </button>
    <button class="close-button" onclick="window.close()">
        Tutup
    </button>
</div>

<div class="kop">
    <h2>REKAPITULASI LAPORAN KONDISI TPS</h2>
    <p><strong>SI PANTAU TPS</strong> &mdash; Dinas Lingkungan Hidup Kabupaten Indramayu</p>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB</p>
</div>

<div class="meta-grid">
    <div>
        <strong>Periode:</strong>
        {{ ($tanggalMulai ?? null) ? \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') : 'Awal' }}
        s.d.
        {{ ($tanggalSelesai ?? null) ? \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y') : 'Sekarang' }}
    </div>
    <div>
        <strong>Wilayah:</strong> {{ $wilayahTerpilih ?? 'Semua Wilayah' }}
    </div>
    <div>
        <strong>Status:</strong> {{ $statusTerpilih ?? 'Semua Status' }}
    </div>
</div>

@if (!empty($ringkasan))
<div class="summary-row">
    <div class="summary-box">
        <small>Total Laporan</small>
        <strong>{{ $ringkasan['total'] ?? 0 }}</strong>
    </div>
    <div class="summary-box">
        <small>Menunggu</small>
        <strong>{{ $ringkasan['menunggu'] ?? 0 }}</strong>
    </div>
    <div class="summary-box">
        <small>Dalam Proses</small>
        <strong>{{ $ringkasan['diproses'] ?? 0 }}</strong>
    </div>
    <div class="summary-box">
        <small>Selesai</small>
        <strong>{{ $ringkasan['selesai'] ?? 0 }}</strong>
    </div>
    <div class="summary-box">
        <small>Ditolak</small>
        <strong>{{ $ringkasan['ditolak'] ?? 0 }}</strong>
    </div>
</div>
@endif

<table>
    <thead>
        <tr>
            <th style="width: 35px;">No</th>
            <th>Tanggal</th>
            <th>Pelapor</th>
            <th>Wilayah</th>
            <th>TPS</th>
            <th>Lokasi</th>
            <th>Kategori</th>
            <th>Urgensi</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($laporan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }}</td>
                <td>{{ $item->pengguna?->name ?? '-' }}</td>
                <td>
                    {{ $item->wilayah?->nama_wilayah
                        ?? $item->tps?->wilayah?->nama_wilayah
                        ?? 'Tidak diketahui' }}
                </td>
                <td>{{ $item->tps?->nama_tps ?? 'Non-TPS' }}</td>
                <td>{{ $item->lokasi ?: ($item->tps?->alamat ?? '-') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', (string) $item->kategori_kondisi)) }}</td>
                <td>{{ $item->tingkat_urgensi ? ucfirst(str_replace('_', ' ', $item->tingkat_urgensi)) : '-' }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', (string) $item->status_laporan)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align:center; padding: 18px;">
                    Belum ada data laporan pada filter ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
    window.onload = function () {
        window.print();
    };
</script>

</body>
</html>
