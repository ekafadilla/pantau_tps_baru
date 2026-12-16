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
        $totalPengguna = User::count();
        $totalMasyarakat = User::where('role', 'masyarakat')->count();
        $totalUptd = User::where('role', 'uptd')->count();
        $totalSupir = User::where('role', 'supir')->count();

        $totalWilayah = Wilayah::count();
        $totalTps = Tps::count();
        $totalLaporan = Laporan::count();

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

        $laporanSelesai = Laporan::where('status_laporan', 'selesai')->count();
        $laporanDitolak = Laporan::where('status_laporan', 'ditolak')->count();

        
        // Grafik laporan per bulan: 6 bulan terakhir
        $awalPeriode = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);

        $dataLaporanBulanan = Laporan::where(
            'waktu_pelaporan',
            '>=',
            $awalPeriode
        )->get();

        $labelsBulanan = collect();
        $jumlahBulanan = collect();

        for ($i = 0; $i < 6; $i++) {
            $bulan = $awalPeriode->copy()->addMonths($i);

            $labelsBulanan->push($bulan->translatedFormat('M Y'));

            $jumlahBulanan->push(
                $dataLaporanBulanan->filter(function ($laporan) use ($bulan) {
                    return $laporan->waktu_pelaporan?->format('Y-m')
                        === $bulan->format('Y-m');
                })->count()
            );
        }

        // Grafik perbandingan status laporan
        $labelsStatus = [
            'Menunggu',
            'Diproses',
            'Selesai',
            'Ditolak',
        ];

        $jumlahStatus = [
            $laporanMenunggu,
            $laporanDiproses,
            $laporanSelesai,
            $laporanDitolak,
        ];

        // Grafik laporan berdasarkan wilayah
        $rekapWilayah = DB::table('laporans')
            ->leftJoin('tps', 'laporans.id_tps', '=', 'tps.id')
            ->join('wilayahs', DB::raw('COALESCE(laporans.id_wilayah, tps.id_wilayah)'), '=', 'wilayahs.id')
            ->select(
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

        $laporanTerbaru = Laporan::with(['pengguna', 'wilayah', 'tps.wilayah'])
            ->latest('waktu_pelaporan')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'labelsBulanan',
            'jumlahBulanan',
            'labelsStatus',
            'jumlahStatus',
            'labelsWilayah',
            'jumlahWilayah',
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