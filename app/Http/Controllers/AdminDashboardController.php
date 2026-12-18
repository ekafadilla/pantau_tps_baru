<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Laporan;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\Tps;

class AdminDashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        // Statistik pengguna
        $totalPengguna = User::count();
        $totalMasyarakat = User::where('role', 'masyarakat')->count();
        $totalUptd = User::where('role', 'uptd')->count();
        $totalSupir = User::where('role', 'supir')->count();

        // Statistik wilayah, TPS, dan laporan
        $totalWilayah = Wilayah::count();
        $totalTps = Tps::count();
        $totalLaporan = Laporan::count();

        // Statistik status laporan
        $laporanMenunggu = Laporan::whereIn(
            'status_laporan',
            ['menunggu', 'menunggu_verifikasi']
        )->count();

        $laporanDiproses = Laporan::whereIn(
            'status_laporan',
            [
                'diverifikasi',
                'diproses',
                'ditangani',
                'ditugaskan',
                'sedang_dikerjakan',
                'menunggu_pemeriksaan',
                'perlu_perbaikan',
            ]
        )->count();

        $laporanSelesai = Laporan::where(
            'status_laporan',
            'selesai'
        )->count();

        $laporanDitolak = Laporan::where(
            'status_laporan',
            'ditolak'
        )->count();

        /*
         * Grafik bulanan: 12 bulan terakhir.
         */
        $awalBulan = Carbon::now()->startOfMonth()->subMonths(11);
        $akhirBulan = Carbon::now()->endOfMonth();

        $dataBulanan = Laporan::whereBetween(
            'waktu_pelaporan',
            [$awalBulan, $akhirBulan]
        )->get(['waktu_pelaporan']);

        $labelsBulanan = collect();
        $jumlahBulanan = collect();

        for ($i = 0; $i < 12; $i++) {
            $bulan = $awalBulan->copy()->addMonths($i);

            $labelsBulanan->push($bulan->translatedFormat('M Y'));

            $jumlahBulanan->push(
                $dataBulanan->filter(function ($laporan) use ($bulan) {
                    return $laporan->waktu_pelaporan?->format('Y-m')
                        === $bulan->format('Y-m');
                })->count()
            );
        }

        /*
         * Grafik harian: 30 hari terakhir.
         */
        $awalHari = Carbon::now()->startOfDay()->subDays(29);
        $akhirHari = Carbon::now()->endOfDay();

        $dataHarian = Laporan::whereBetween(
            'waktu_pelaporan',
            [$awalHari, $akhirHari]
        )->get(['waktu_pelaporan']);

        $labelsHarian = collect();
        $jumlahHarian = collect();

        for ($i = 0; $i < 30; $i++) {
            $hari = $awalHari->copy()->addDays($i);

            $labelsHarian->push($hari->translatedFormat('d M'));

            $jumlahHarian->push(
                $dataHarian->filter(function ($laporan) use ($hari) {
                    return $laporan->waktu_pelaporan?->format('Y-m-d')
                        === $hari->format('Y-m-d');
                })->count()
            );
        }

        /*
         * Grafik status laporan.
         */
        $statusGrafik = [
            'menunggu' => 'Menunggu',
            'diverifikasi' => 'Diverifikasi',
            'diproses' => 'Diproses',
            'ditangani' => 'Ditangani',
            'menunggu_pemeriksaan' => 'Menunggu Pemeriksaan',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ];

        $labelsStatus = array_values($statusGrafik);
        $kodeStatus = array_keys($statusGrafik);

        $jumlahStatus = collect($kodeStatus)
            ->map(fn ($status) => Laporan::where(
                'status_laporan',
                $status
            )->count())
            ->values();

        /*
         * Rekap laporan berdasarkan wilayah.
         * Wilayah diambil melalui relasi TPS karena
         * tabel laporans tidak memiliki kolom id_wilayah.
         */
        $rekapWilayah = DB::table('laporans')
            ->leftJoin('tps', 'laporans.id_tps', '=', 'tps.id')
            ->join('wilayahs', 'tps.id_wilayah', '=', 'wilayahs.id')
            ->select(
                'wilayahs.id as id_wilayah',
                'wilayahs.nama_wilayah',
                DB::raw('COUNT(laporans.id) as total')
            )
            ->groupBy('wilayahs.id', 'wilayahs.nama_wilayah')
            ->orderByDesc('total')
            ->get();

        $labelsWilayah = $rekapWilayah
            ->pluck('nama_wilayah')
            ->values();

        $jumlahWilayah = $rekapWilayah
            ->pluck('total')
            ->values();

        $idWilayahGrafik = $rekapWilayah
            ->pluck('id_wilayah')
            ->values();

        /*
         * Lima laporan terbaru.
         */
        $laporanTerbaru = Laporan::with([
            'pengguna',
            'wilayah',
            'tps.wilayah',
        ])
            ->latest('waktu_pelaporan')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'labelsBulanan',
            'jumlahBulanan',
            'labelsHarian',
            'jumlahHarian',
            'labelsStatus',
            'kodeStatus',
            'jumlahStatus',
            'labelsWilayah',
            'jumlahWilayah',
            'idWilayahGrafik',
            'totalPengguna',
            'totalMasyarakat',
            'totalUptd',
            'totalSupir',
            'totalWilayah',
            'totalTps',
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai',
            'laporanDitolak',
            'laporanTerbaru'
        ));
    }
}
