<?php

namespace App\Http\Controllers;

use App\Models\BuktiPenanganan;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Services\PushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupirTugasController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'supir', 403);

        $semuaTugas = Laporan::with(['tps', 'armada', 'pengguna'])
            ->where('id_supir', auth()->id())
            ->whereNotIn('status_laporan', ['selesai', 'ditolak'])
            ->latest()
            ->get();

        $tugas = $semuaTugas->unique(function ($item) {
            return $item->id_tps ? 'tps_'.$item->id_tps : 'laporan_'.$item->id;
        })->values();

        return view('supir.tugas.index', compact('tugas'));
    }

    public function riwayat(Request $request)
    {
        abort_unless(auth()->user()->role === 'supir', 403);

        $request->validate([
            'status' => ['nullable', 'in:selesai,ditolak'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $statusAkhir = ['selesai', 'ditolak'];

        $query = Laporan::with(['tps', 'armada'])
            ->withCount('buktiPenanganans')
            ->withMax(
                ['riwayatStatuses as waktu_selesai' => fn ($q) => $q->whereIn('status_baru', $statusAkhir)],
                'waktu_perubahan'
            )
            ->where('id_supir', auth()->id())
            ->whereIn('status_laporan', $statusAkhir);

        if ($request->filled('status')) {
            $query->where('status_laporan', $request->status);
        }

        if ($request->filled('dari')) {
            $query->whereHas('riwayatStatuses', fn ($q) => $q
                ->whereIn('status_baru', $statusAkhir)
                ->whereDate('waktu_perubahan', '>=', $request->dari));
        }

        if ($request->filled('sampai')) {
            $query->whereHas('riwayatStatuses', fn ($q) => $q
                ->whereIn('status_baru', $statusAkhir)
                ->whereDate('waktu_perubahan', '<=', $request->sampai));
        }

        $riwayat = $query
            ->orderByDesc('waktu_selesai')
            ->paginate(10)
            ->withQueryString();

        return view('supir.tugas.riwayat', compact('riwayat'));
    }

    public function show($id)
    {
        abort_unless(auth()->user()->role === 'supir', 403);

        $tugas = Laporan::with([
            'tps',
            'armada',
            'pengguna',
            'buktiPenanganans',
            'riwayatStatuses.pengguna',
        ])
            ->where('id_supir', auth()->id())
            ->findOrFail($id);

        return view('supir.tugas.show', compact('tugas'));
    }

    public function kirimBukti(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'supir', 403);

        $validated = $request->validate([
            'foto' => ['required', 'array', 'min:1', 'max:5'],
            'foto.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ], [
            'foto.required' => 'Pilih minimal satu foto bukti.',
            'foto.min' => 'Pilih minimal satu foto bukti.',
            'foto.max' => 'Maksimal 5 foto dalam satu pengiriman.',
            'foto.*.image' => 'File bukti harus berupa gambar.',
            'foto.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'keterangan.required' => 'Keterangan penanganan wajib diisi.',
        ]);

        $tugas = Laporan::where('id_supir', auth()->id())
            ->findOrFail($id);

        $pelaporIds = [];

        DB::transaction(function () use ($tugas, $request, $validated, &$pelaporIds) {
            $terkunci = Laporan::whereKey($tugas->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($terkunci->status_laporan, ['diproses', 'perlu_perbaikan'], true),
                422,
                'Bukti hanya dapat dikirim saat tugas sedang diproses atau perlu perbaikan.'
            );

            $semuaLaporanTps = Laporan::where('id_supir', auth()->id())
                ->whereIn('status_laporan', ['diproses', 'perlu_perbaikan'])
                ->when(
                    $terkunci->id_batch_penugasan,
                    function ($q) use ($terkunci) {
                        $q->where('id_batch_penugasan', $terkunci->id_batch_penugasan);
                    },
                    function ($q) use ($terkunci) {
                        $q->whereKey($terkunci->id);
                    }
                )
                ->lockForUpdate()
                ->get();

            $waktuKirim = now();
            $storedPaths = [];

            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('bukti-penanganan', 'public');

                if (!$path) {
                    throw new \RuntimeException('Gagal menyimpan foto bukti penanganan.');
                }

                $storedPaths[] = $path;
            }

            foreach ($semuaLaporanTps as $item) {
                foreach ($storedPaths as $path) {
                    BuktiPenanganan::create([
                        'id_laporan' => $item->id,
                        'id_supir' => auth()->id(),
                        'foto_path' => $path,
                        'keterangan' => $validated['keterangan'],
                        'waktu_pengiriman' => $waktuKirim,
                    ]);
                }

                $statusLama = $item->status_laporan;

                $item->update([
                    'status_laporan' => 'menunggu_pemeriksaan',
                    'waktu_kirim_pemeriksaan' => $waktuKirim,
                ]);

                RiwayatStatus::create([
                    'id_laporan' => $item->id,
                    'id_pengguna' => auth()->id(),
                    'status_sebelumnya' => $statusLama,
                    'status_baru' => 'menunggu_pemeriksaan',
                    'catatan' => 'Supir mengirim bukti penanganan: '.$validated['keterangan'],
                    'waktu_perubahan' => $waktuKirim,
                ]);

                if ($item->id_pengguna) {
                    $pelaporIds[] = (int) $item->id_pengguna;
                }
            }
        });

        $tugas->loadMissing('tps');
        $namaTps = $tugas->tps?->nama_tps ?? $tugas->lokasi ?? 'TPS terkait';
        $idWilayah = $tugas->id_wilayah ?? $tugas->tps?->id_wilayah;

        if ($idWilayah) {
            try {
                app(PushNotificationService::class)
                    ->sendToUptd(
                        (int) $idWilayah,
                        'Bukti Penanganan Dikirim Supir',
                        'Supir telah menyelesaikan penanganan pada '.$namaTps.'. Silakan periksa bukti.',
                        '/uptd/laporan/'.$tugas->id
                    );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notif bukti ke UPTD: '.$e->getMessage());
            }
        }

        $pelaporIds = array_values(array_unique($pelaporIds));
        if (!empty($pelaporIds)) {
            try {
                app(PushNotificationService::class)
                    ->sendToUsers(
                        $pelaporIds,
                        'Penanganan TPS Selesai Dikerjakan',
                        'Petugas lapangan telah menyelesaikan penanganan pada '.$namaTps.' dan sedang menunggu pemeriksaan akhir UPTD.',
                        '/masyarakat/laporan'
                    );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notif bukti ke Masyarakat: '.$e->getMessage());
            }
        }

        return redirect()
            ->route('supir.tugas.show', $tugas->id)
            ->with('success', 'Bukti penanganan berhasil dikirim untuk seluruh laporan terkait di TPS ini.');
    }
}
