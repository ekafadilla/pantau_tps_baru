<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan SI Pantau TPS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #777;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #e8f3ec;
        }

        .print-button {
            margin-bottom: 15px;
            padding: 9px 15px;
            cursor: pointer;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>

<button class="print-button" onclick="window.print()">
    Cetak / Simpan PDF
</button>

<h2>REKAPITULASI LAPORAN SI PANTAU TPS</h2>
<p>Dinas Lingkungan Hidup Kabupaten Indramayu</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Wilayah</th>
            <th>Lokasi</th>
            <th>Kategori</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($laporan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->waktu_pelaporan?->format('d-m-Y H:i') }}</td>
                <td>
                    {{ $item->wilayah?->nama_wilayah
                        ?? $item->tps?->wilayah?->nama_wilayah
                        ?? 'Tidak diketahui' }}
                </td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ $item->kategori_kondisi }}</td>
                <td>{{ $item->status_laporan }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center">
                    Belum ada data laporan.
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