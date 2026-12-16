<?php

namespace App\Http\Controllers;

use App\Models\Tps;
use Illuminate\Http\Request;

class UptdTpsController extends Controller
{
    private function tpsWilayah()
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'uptd' && $user->id_wilayah,
            403,
            'Akun UPTD belum memiliki wilayah.'
        );

        return Tps::where('id_wilayah', (int) $user->id_wilayah);
    }

    public function index(Request $request)
    {
        $query = $this->tpsWilayah();
        $wilayahAktif = (int) auth()->user()->id_wilayah;

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_tps', 'like', "%{$cari}%")
                  ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        $tps = $query->orderBy('nama_tps')
            ->paginate(10)
            ->withQueryString();

        $totalTps = $this->tpsWilayah()->count();

        $totalDenganKoordinat = $this->tpsWilayah()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        $totalTanpaKoordinat = $totalTps - $totalDenganKoordinat;

        // Data seluruh TPS berkoordinat untuk peta
        $tpsPeta = $this->tpsWilayah()
            ->with('wilayah:id,nama_wilayah')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('nama_tps')
            ->get();

        // Data laporan berkoordinat dari seluruh Kabupaten Indramayu,
        // termasuk laporan di luar TPS.
        $laporanPeta = \App\Models\Laporan::query()
            ->where('id_wilayah', $wilayahAktif)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('tps:id,nama_tps')
            ->orderByDesc('waktu_pelaporan')
            ->get();
        return view('uptd.tps.index', [
            'tps' => $tps,
            'totalTps' => $totalTps,
            'totalDenganKoordinat' => $totalDenganKoordinat,
            'totalTanpaKoordinat' => $totalTanpaKoordinat,
            'tpsPeta' => $tpsPeta,
            'laporanPeta' => $laporanPeta,
        ]);
    }
}