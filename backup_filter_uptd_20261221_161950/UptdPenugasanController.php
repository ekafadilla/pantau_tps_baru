<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class UptdPenugasanController extends Controller
{
    private function laporanWilayah()
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'uptd' && $user->id_wilayah,
            403,
            'Akun UPTD belum memiliki wilayah.'
        );

        $daftarWilayah = [1, 2, 3, 4, 5, 6, 7];

        return Laporan::query()
            ->where(function ($query) use ($daftarWilayah) {
                $query->whereIn('id_wilayah', $daftarWilayah)
                    ->orWhere(function ($legacy) use ($daftarWilayah) {
                        $legacy->whereNull('id_wilayah')
                            ->whereHas('tps', function ($tps) use ($daftarWilayah) {
                                $tps->whereIn('id_wilayah', $daftarWilayah);
                            });
                    });
            });
    }

    public function index(Request $request)
    {
        $dasar = $this->laporanWilayah()
            ->whereNotNull('id_supir');

        $query = (clone $dasar)->with([
            'supir',
            'armada',
            'tps',
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('lokasi', 'like', "%{$cari}%")
                    ->orWhere('kategori_kondisi', 'like', "%{$cari}%")
                    ->orWhereHas('supir', function ($supir) use ($cari) {
                        $supir->where('name', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('armada', function ($armada) use ($cari) {
                        $armada->where('kode_armada', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('tps', function ($tps) use ($cari) {
                        $tps->where('nama_tps', 'like', "%{$cari}%");
                    });
            });
        }

        $statusValid = [
            'diproses',
            'ditangani',
            'menunggu_pemeriksaan',
            'perlu_perbaikan',
            'revisi_penanganan',
            'selesai',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $statusValid, true)
        ) {
            $query->where('status_laporan', $request->status);
        }

        $penugasan = $query
            ->orderByDesc('waktu_mulai')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalPenugasan = (clone $dasar)->count();

        $tugasAktif = (clone $dasar)
            ->whereIn('status_laporan', [
                'diproses',
                'ditangani',
                'menunggu_pemeriksaan',
                'perlu_perbaikan',
                'revisi_penanganan',
            ])
            ->count();

        $tugasSelesai = (clone $dasar)
            ->where('status_laporan', 'selesai')
            ->count();

        $totalSupir = (clone $dasar)
            ->distinct()
            ->count('id_supir');

        return view('uptd.penugasan.index', compact(
            'penugasan',
            'totalPenugasan',
            'tugasAktif',
            'tugasSelesai',
            'totalSupir'
        ));
    }
}
