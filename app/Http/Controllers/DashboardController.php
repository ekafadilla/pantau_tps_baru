<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['masyarakat', 'uptd', 'supir', 'admin'])) {
            abort(403, 'Role akun tidak dikenali.');
        }

        return redirect()->route('dashboard.role', [
            'role' => $user->role,
        ]);
    }

    public function show(string $role)
    {
        $user = auth()->user();

        $roles = [
            'masyarakat' => 'Masyarakat',
            'uptd' => 'UPTD',
            'supir' => 'Supir',
            'admin' => 'Admin',
        ];

        abort_unless(array_key_exists($role, $roles), 404);
        abort_unless($user->role === $role, 403);

        // Masyarakat wajib memverifikasi email sebelum mengakses dashboard.
        if ($role === 'masyarakat' && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('status', 'Silakan verifikasi email terlebih dahulu untuk mengakses dashboard.');
        }

        // Arahkan Supir ke dashboard khusus Supir.
        if ($role === 'supir') {
            return redirect()->route('supir.dashboard');
        }

        // Arahkan Admin ke dashboard khusus Admin.
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $query = Laporan::query();

        if ($role === 'masyarakat') {
            $query->where('id_pengguna', $user->id);
        } elseif ($role === 'uptd') {
            abort_if(
                empty($user->id_wilayah),
                403,
                'Akun UPTD belum memiliki wilayah kerja.'
            );

            // UPTD dapat melihat laporan dari seluruh Kabupaten Indramayu.
            $daftarWilayah = [1, 2, 3, 4, 5, 6, 7];

            $query->where(function ($q) use ($daftarWilayah) {
                $q->whereIn('id_wilayah', $daftarWilayah)
                    ->orWhere(function ($legacy) use ($daftarWilayah) {
                        $legacy->whereNull('id_wilayah')
                            ->whereHas('tps', function ($tps) use ($daftarWilayah) {
                                $tps->whereIn('id_wilayah', $daftarWilayah);
                            });
                    });
            });
        }

        $totalLaporan = (clone $query)->count();

        $laporanMenunggu = (clone $query)
            ->where('status_laporan', 'menunggu')
            ->count();

        $laporanDiproses = (clone $query)
            ->whereIn('status_laporan', ['diverifikasi', 'diproses', 'ditangani', 'menunggu_pemeriksaan', 'perlu_perbaikan'])
            ->count();

        $laporanSelesai = (clone $query)
            ->where('status_laporan', 'selesai')
            ->count();

        // hitung data tps
        $tpsQuery = \App\Models\Tps::query();
        if ($role === 'uptd') {
            $tpsQuery->where('id_wilayah', $user->id_wilayah);
        }
        $totalTps = (clone $tpsQuery)->count();
        $tpsAktif = (clone $tpsQuery)->count(); // Sesuaikan jika ada kolom status aktif/tidak di tabel tps
         //    hitung data tps end

        $laporanTerbaru = (clone $query)
            ->with('tps')
            ->latest('waktu_pelaporan')
            ->take(5)
            ->get();

        // Data grafik status laporan
        $grafikStatus = [
            (clone $query)->where('status_laporan', 'menunggu')->count(),
            (clone $query)->whereIn('status_laporan', ['diverifikasi', 'diproses', 'ditangani', 'menunggu_pemeriksaan', 'perlu_perbaikan'])->count(),
            (clone $query)->where('status_laporan', 'selesai')->count(),
        ];

        // Data grafik tren laporan 7 hari terakhir
        $grafikTrenLabel = [];
        $grafikTrenData = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i);

            $grafikTrenLabel[] = $tanggal->format('d M');

            $grafikTrenData[] = (clone $query)
                ->whereDate('waktu_pelaporan', $tanggal->toDateString())
                ->count();
        }

        return view(
            $role === 'masyarakat'
                ? 'masyarakat.laporan.dashboard'
                : 'dashboard.index',
            [
                'role' => $role,
                'roleLabel' => $roles[$role],
                'totalLaporan' => $totalLaporan,
                'laporanMenunggu' => $laporanMenunggu,
                'laporanDiproses' => $laporanDiproses,
                'laporanSelesai' => $laporanSelesai,
                'totalTps' => $totalTps,       
                'tpsAktif' => $tpsAktif,       
                'laporanTerbaru' => $laporanTerbaru,
                'grafikStatus' => $grafikStatus,
                'grafikTrenLabel' => $grafikTrenLabel,
                'grafikTrenData' => $grafikTrenData,
            ]
        );
    }
}