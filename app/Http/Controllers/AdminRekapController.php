<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminRekapController extends Controller
{
    private const DAFTAR_STATUS = [
        'menunggu',
        'diverifikasi',
        'diproses',
        'ditangani',
        'menunggu_pemeriksaan',
        'perlu_perbaikan',
        'selesai',
        'ditolak',
    ];

    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    private function queryLaporanTerfilter(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'id_wilayah' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'status' => ['nullable', 'string'],
        ]);

        $query = Laporan::with([
            'pengguna',
            'wilayah',
            'tps.wilayah',
            'supir',
        ]);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_pelaporan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('waktu_pelaporan', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('id_wilayah')) {
            $idWilayah = $request->id_wilayah;

            $query->where(function ($q) use ($idWilayah) {
                $q->where('id_wilayah', $idWilayah)
                    ->orWhereHas('tps', function ($tps) use ($idWilayah) {
                        $tps->where('id_wilayah', $idWilayah);
                    });
            });
        }

        if ($request->filled('status') && in_array($request->status, self::DAFTAR_STATUS, true)) {
            $query->where('status_laporan', $request->status);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $laporan = $this->queryLaporanTerfilter($request)
            ->orderByDesc('waktu_pelaporan')
            ->get();

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $idWilayah = $request->id_wilayah;
        $status = in_array($request->status, self::DAFTAR_STATUS, true) ? $request->status : '';
        $daftarStatus = self::DAFTAR_STATUS;

        $totalLaporan = $laporan->count();
        $totalMenunggu = $laporan->where('status_laporan', 'menunggu')->count();
        $totalDiproses = $laporan->whereIn('status_laporan', [
            'diverifikasi',
            'diproses',
            'ditangani',
            'menunggu_pemeriksaan',
            'perlu_perbaikan',
        ])->count();
        $totalSelesai = $laporan->where('status_laporan', 'selesai')->count();
        $totalDitolak = $laporan->where('status_laporan', 'ditolak')->count();

        $wilayah = Wilayah::orderBy('nama_wilayah')->get();

        // Kelompokkan laporan berdasarkan ID wilayah agar semua wilayah resmi selalu tampil.
        $laporanPerWilayahId = $laporan->groupBy(function ($item) {
            return (string) ($item->id_wilayah ?? $item->tps?->id_wilayah ?? 'lainnya');
        });

        $wilayahUntukRekap = $idWilayah
            ? $wilayah->where('id', (int) $idWilayah)
            : $wilayah;

        $rekapWilayah = $wilayahUntukRekap->map(function ($w) use ($laporanPerWilayahId) {
            $items = $laporanPerWilayahId->get((string) $w->id, collect());
            $total = $items->count();
            $selesai = $items->where('status_laporan', 'selesai')->count();

            return [
                'id_wilayah' => $w->id,
                'wilayah' => $w->nama_wilayah,
                'total' => $total,
                'menunggu' => $items->where('status_laporan', 'menunggu')->count(),
                'diproses' => $items->whereIn('status_laporan', [
                    'diverifikasi',
                    'diproses',
                    'ditangani',
                    'menunggu_pemeriksaan',
                    'perlu_perbaikan',
                ])->count(),
                'selesai' => $selesai,
                'ditolak' => $items->where('status_laporan', 'ditolak')->count(),
                'persen_selesai' => $total > 0 ? round(($selesai / $total) * 100, 1) : 0,
            ];
        })->values();

        // Tambahkan kelompok tanpa wilayah jika ada
        if (!$idWilayah && $laporanPerWilayahId->has('lainnya')) {
            $itemsLainnya = $laporanPerWilayahId->get('lainnya');
            $totalLainnya = $itemsLainnya->count();
            $selesaiLainnya = $itemsLainnya->where('status_laporan', 'selesai')->count();

            $rekapWilayah->push([
                'id_wilayah' => null,
                'wilayah' => 'Wilayah tidak diketahui',
                'total' => $totalLainnya,
                'menunggu' => $itemsLainnya->where('status_laporan', 'menunggu')->count(),
                'diproses' => $itemsLainnya->whereIn('status_laporan', [
                    'diverifikasi',
                    'diproses',
                    'ditangani',
                    'menunggu_pemeriksaan',
                    'perlu_perbaikan',
                ])->count(),
                'selesai' => $selesaiLainnya,
                'ditolak' => $itemsLainnya->where('status_laporan', 'ditolak')->count(),
                'persen_selesai' => $totalLainnya > 0 ? round(($selesaiLainnya / $totalLainnya) * 100, 1) : 0,
            ]);
        }

        $rincianLaporan = $laporan->take(15);

        return view('admin.rekap.index', compact(
            'totalLaporan',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'totalDitolak',
            'rekapWilayah',
            'rincianLaporan',
            'wilayah',
            'tanggalMulai',
            'tanggalSelesai',
            'idWilayah',
            'status',
            'daftarStatus'
        ));
    }

    public function exportExcel(Request $request)
    {
        $this->pastikanAdmin();

        $laporan = $this->queryLaporanTerfilter($request)
            ->orderByDesc('waktu_pelaporan')
            ->get();

        $namaFile = 'rekap-laporan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($laporan) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca baik oleh Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Tanggal',
                'Pelapor',
                'Wilayah',
                'Nama TPS',
                'Lokasi',
                'Kategori',
                'Tingkat Urgensi',
                'Status',
                'Keterangan',
            ], ';');

            foreach ($laporan as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->waktu_pelaporan?->format('d-m-Y H:i') ?? '-',
                    $item->pengguna?->name ?? '-',
                    $item->wilayah?->nama_wilayah
                        ?? $item->tps?->wilayah?->nama_wilayah
                        ?? 'Tidak diketahui',
                    $item->tps?->nama_tps ?? 'Non-TPS / Umum',
                    $item->lokasi ?: ($item->tps?->alamat ?? '-'),
                    ucfirst(str_replace('_', ' ', (string) $item->kategori_kondisi)),
                    $item->tingkat_urgensi ? ucfirst(str_replace('_', ' ', $item->tingkat_urgensi)) : '-',
                    ucfirst(str_replace('_', ' ', (string) $item->status_laporan)),
                    $item->keterangan,
                ], ';');
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $this->pastikanAdmin();

        $laporan = $this->queryLaporanTerfilter($request)
            ->orderByDesc('waktu_pelaporan')
            ->get();

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $wilayahTerpilih = $request->filled('id_wilayah')
            ? Wilayah::find($request->id_wilayah)?->nama_wilayah
            : 'Semua Wilayah';
        $statusTerpilih = $request->filled('status')
            ? ucfirst(str_replace('_', ' ', $request->status))
            : 'Semua Status';

        $ringkasan = [
            'total' => $laporan->count(),
            'menunggu' => $laporan->where('status_laporan', 'menunggu')->count(),
            'diproses' => $laporan->whereIn('status_laporan', [
                'diverifikasi',
                'diproses',
                'ditangani',
                'menunggu_pemeriksaan',
                'perlu_perbaikan',
            ])->count(),
            'selesai' => $laporan->where('status_laporan', 'selesai')->count(),
            'ditolak' => $laporan->where('status_laporan', 'ditolak')->count(),
        ];

        return view('admin.rekap.cetak', compact(
            'laporan',
            'tanggalMulai',
            'tanggalSelesai',
            'wilayahTerpilih',
            'statusTerpilih',
            'ringkasan'
        ));
    }
}
