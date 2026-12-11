<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminRekapController extends Controller
{
    public function index(Request $request)
    {
        // Khusus Admin
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );

        // Validasi filter tanggal
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
            'id_wilayah' => ['nullable', 'integer', 'exists:wilayahs,id'],
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $idWilayah = $request->id_wilayah;

        // Ambil data laporan beserta wilayah
        $query = Laporan::with([
            'wilayah',
            'tps.wilayah',
        ]);

        // Filter tanggal awal
        if ($tanggalMulai) {
            $query->whereDate(
                'waktu_pelaporan',
                '>=',
                $tanggalMulai
            );
        }

        // Filter tanggal akhir
        if ($tanggalSelesai) {
            $query->whereDate(
                'waktu_pelaporan',
                '<=',
                $tanggalSelesai
            );
        }

        // Filter berdasarkan wilayah
        if ($idWilayah) {
            $query->where(function ($q) use ($idWilayah) {
                $q->where('id_wilayah', $idWilayah)
                    ->orWhereHas('tps', function ($tps) use ($idWilayah) {
                        $tps->where('id_wilayah', $idWilayah);
                    });
            });
        }

        $laporan = $query
            ->orderByDesc('waktu_pelaporan')
            ->get();

        // Statistik laporan
        $totalLaporan = $laporan->count();

        $totalMenunggu = $laporan
            ->where('status_laporan', 'menunggu')
            ->count();

        $totalDiproses = $laporan
            ->whereIn('status_laporan', [
                'diverifikasi',
                'diproses',
                'ditangani',
                'menunggu_pemeriksaan',
                'perlu_perbaikan',
            ])
            ->count();

        $totalSelesai = $laporan
            ->where('status_laporan', 'selesai')
            ->count();

        // Rekap laporan berdasarkan wilayah
        $rekapWilayah = $laporan
            ->groupBy(function ($item) {
                return $item->wilayah?->nama_wilayah
                    ?? $item->tps?->wilayah?->nama_wilayah
                    ?? 'Wilayah tidak diketahui';
            })
            ->map(function ($items, $namaWilayah) {
                return [
                    'wilayah' => $namaWilayah,
                    'total' => $items->count(),

                    'menunggu' => $items
                        ->where('status_laporan', 'menunggu')
                        ->count(),

                    'diproses' => $items
                        ->whereIn('status_laporan', [
                            'diverifikasi',
                            'diproses',
                            'ditangani',
                            'menunggu_pemeriksaan',
                            'perlu_perbaikan',
                        ])
                        ->count(),

                    'selesai' => $items
                        ->where('status_laporan', 'selesai')
                        ->count(),
                ];
            })
            ->values();

        // Pilihan wilayah untuk filter
        $wilayah = Wilayah::orderBy('nama_wilayah')->get();

        return view('admin.rekap.index', compact(
            'totalLaporan',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'rekapWilayah',
            'wilayah',
            'tanggalMulai',
            'tanggalSelesai',
            'idWilayah'
        ));
    }
}
