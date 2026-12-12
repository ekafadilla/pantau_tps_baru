<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LaporanBanding;
use App\Services\LaporanBandingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanBandingController extends Controller
{
    public function store(Request $request, Laporan $laporan, LaporanBandingService $bandingService)
    {
        $validated = $request->validate([
            'jenis_banding'      => ['required', 'in:penolakan,belum_bersih'],
            'alasan_banding'     => ['required', 'string', 'min:10', 'max:1000'],
            'foto_bukti_banding' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('foto_bukti_banding')->store('foto-banding', 'public');

        $hasil = $bandingService->ajukanBanding($laporan, Auth::user(), [
            'jenis_banding'      => $validated['jenis_banding'],
            'alasan_banding'     => $validated['alasan_banding'],
            'foto_bukti_banding' => $path,
        ]);

        if (!$hasil['sukses']) {
            return back()->withErrors(['banding' => $hasil['pesan']]);
        }

        return back()->with('success', $hasil['pesan']);
    }

    public function followUp(Laporan $laporan, LaporanBandingService $bandingService)
    {
        $hasil = $bandingService->kirimFollowUp($laporan, Auth::user());

        if (!$hasil['sukses']) {
            return back()->withErrors(['followup' => $hasil['pesan']]);
        }

        return back()->with('success', $hasil['pesan']);
    }

    public function keputusanUptd(Request $request, LaporanBanding $banding, LaporanBandingService $bandingService)
    {
        $validated = $request->validate([
            'keputusan'       => ['required', 'in:diterima,ditolak'],
            'tanggapan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasil = $bandingService->prosesKeputusanBanding(
            $banding,
            Auth::user(),
            $validated['keputusan'],
            $validated['tanggapan_admin'] ?? null
        );

        return back()->with('success', $hasil['pesan']);
    }
}
