<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\User;
use Illuminate\Http\Request;

class UptdInformasiController extends Controller
{
    private function wilayahPengguna(): int
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'uptd',
            403
        );

        $wilayahId = (int) auth()->user()->id_wilayah;

        abort_unless(
            $wilayahId > 0
            && array_key_exists($wilayahId, config('uptd.wilayah', [])),
            403
        );

        return $wilayahId;
    }

    public function supir()
    {
        $wilayahId = $this->wilayahPengguna();

        $supirs = User::query()
            ->where('role', 'supir')
            ->where('id_wilayah', $wilayahId)
            ->with('wilayah')
            ->withCount([
                'tugasSupir as tugas_aktif_count' => function ($query) use ($wilayahId) {
                    $query->where('id_wilayah', $wilayahId)
                        ->whereIn('status_laporan', [
                            'diproses',
                            'ditangani',
                            'menunggu_pemeriksaan',
                            'perlu_perbaikan',
                        ]);
                },
            ])
            ->orderBy('name')
            ->get();

        $jumlahSupir = $supirs->count();

        $jumlahTersedia = $supirs->where('status_kehadiran', 'tersedia')->count();

        $jumlahBertugas = $supirs->where('tugas_aktif_count', '>', 0)->count();

        $namaWilayah = config('uptd.wilayah')[$wilayahId];

        return view('uptd.informasi.supir', compact(
            'supirs',
            'jumlahSupir',
            'jumlahTersedia',
            'jumlahBertugas',
            'namaWilayah'
        ));
    }

    public function armada(Request $request)
    {
        $wilayahId = $this->wilayahPengguna();

        $query = Armada::query()
            ->with('wilayah')
            ->where('id_wilayah', $wilayahId);

        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($builder) use ($cari) {
                $builder->where('kode_armada', 'like', "%{$cari}%")
                    ->orWhere('jenis_armada', 'like', "%{$cari}%")
                    ->orWhere('nomor_polisi', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status_armada')) {
            $query->where('status_armada', $request->status_armada);
        }

        $armadas = $query->orderBy('kode_armada')
            ->paginate(10)
            ->withQueryString();

        $jumlahArmada = Armada::where('id_wilayah', $wilayahId)->count();

        $namaWilayah = config('uptd.wilayah')[$wilayahId];

        return view('uptd.informasi.armada', compact(
            'armadas',
            'jumlahArmada',
            'namaWilayah'
        ));
    }
}
