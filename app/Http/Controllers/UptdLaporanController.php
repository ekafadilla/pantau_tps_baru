<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UptdLaporanController extends Controller
{
    private function laporanWilayah()
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'uptd' && $user->id_wilayah,
            403,
            'Akun UPTD belum memiliki wilayah.'
        );

        $idWilayah = (int) $user->id_wilayah;

        return Laporan::query()
            ->where(function ($query) use ($idWilayah) {
                $query->where('id_wilayah', $idWilayah)
                    ->orWhere(function ($legacy) use ($idWilayah) {
                        $legacy->whereNull('id_wilayah')
                            ->whereHas('tps', function ($tps) use ($idWilayah) {
                                $tps->where('id_wilayah', $idWilayah);
                            });
                    });
            });
    }

    private function pastikanDiWilayah(Laporan $laporan): void
    {
        $diWilayah = $this->laporanWilayah()
            ->where('id', $laporan->id)
            ->exists();

        abort_unless($diWilayah, 404);
    }

    public function index(Request $request)
    {
        $query = $this->laporanWilayah()
            ->with([
                'tps:id,nama_tps,status,last_reported_at,last_cleaned_at',
                'pengguna',
                'supir',
            ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kategori_kondisi', 'like', "%{$cari}%")
                    ->orWhere('lokasi', 'like', "%{$cari}%")
                    ->orWhereHas('tps', function ($tps) use ($cari) {
                        $tps->where('nama_tps', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('pengguna', function ($pengguna) use ($cari) {
                        $pengguna->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        $statusValid = [
            'menunggu',
            'diverifikasi',
            'diproses',
            'ditangani',
            'menunggu_pemeriksaan',
            'perlu_perbaikan',
            'selesai',
            'ditolak',
        ];

        if ($request->filled('status')
            && in_array($request->status, $statusValid, true)) {
            $query->where('status_laporan', $request->status);
        }

        $laporan = $query
            ->orderByDesc('waktu_pelaporan')
            ->paginate(10)
            ->withQueryString();

        $dasar = $this->laporanWilayah();

        $totalLaporan = (clone $dasar)->count();
        $menunggu = (clone $dasar)->where('status_laporan', 'menunggu')->count();
        $diproses = (clone $dasar)->whereIn('status_laporan', [
            'diverifikasi',
            'diproses',
            'ditangani',
            'menunggu_pemeriksaan',
            'perlu_perbaikan',
        ])->count();
        $selesai = (clone $dasar)->where('status_laporan', 'selesai')->count();

        return view('uptd.laporan.index', compact(
            'laporan',
            'totalLaporan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    public function show(Laporan $laporan)
    {
        $user = auth()->user();

        $this->pastikanDiWilayah($laporan);

        $laporan->load([
            'tps',
            'pengguna',
            'supir',
            'armada',
            'fotoLaporans',
            'buktiPenanganans.supir',
            'riwayatStatuses.pengguna',
            'penilaianUrgensis.penilai',
        ]);

        $supirList = User::where('role', 'supir')
            ->where('id_wilayah', $user->id_wilayah)
            ->withCount([
                'tugasSupir as tugas_aktif_count' => function ($query) {
                    $query->whereIn('status_laporan', [
                        'diproses',
                        'ditangani',
                        'menunggu_pemeriksaan',
                        'perlu_perbaikan',
                    ]);
                },
            ])
            ->orderBy('name')
            ->get()
            ->each(function ($supir) {
                $supir->boleh_ditugaskan = false;
                $supir->alasan_tidak_tersedia = null;

                if ((int) $supir->tugas_aktif_count > 0) {
                    $supir->status_penugasan = 'Sedang bertugas';
                    $supir->alasan_tidak_tersedia = 'Supir sedang menangani laporan lain.';
                } elseif ($supir->status_kehadiran !== 'tersedia') {
                    $supir->status_penugasan = ucwords(str_replace(
                        '_',
                        ' ',
                        $supir->status_kehadiran ?: 'tidak diketahui'
                    ));
                    $supir->alasan_tidak_tersedia = 'Supir tidak sedang tersedia.';
                } else {
                    $supir->status_penugasan = 'Tersedia';
                    $supir->boleh_ditugaskan = true;
                }
            });

        $armadaList = Armada::where('id_wilayah', $user->id_wilayah)
            ->where('status_armada', 'tersedia')
            ->orderBy('kode_armada')
            ->get();

        return view('uptd.laporan.show', compact('laporan', 'supirList', 'armadaList'));
    }

    public function verifikasiUrgensi(Request $request, Laporan $laporan)
    {
        $this->pastikanDiWilayah($laporan);

        $validated = $request->validate([
            'kepenuhan_tps' => ['required', 'integer', 'between:1,4'],
            'sampah_meluber' => ['required', 'integer', 'between:1,4'],
            'dampak_lingkungan' => ['required', 'integer', 'between:1,4'],
            'bau_hama' => ['required', 'integer', 'between:1,4'],
            'gangguan_masyarakat' => ['required', 'integer', 'between:1,4'],
            'tingkat_urgensi' => ['required', 'in:rendah,sedang,tinggi,sangat_tinggi'],
            'alasan_perubahan' => ['nullable', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $nilai = [
            'kepenuhan_tps' => (int) $validated['kepenuhan_tps'],
            'sampah_meluber' => (int) $validated['sampah_meluber'],
            'dampak_lingkungan' => (int) $validated['dampak_lingkungan'],
            'bau_hama' => (int) $validated['bau_hama'],
            'gangguan_masyarakat' => (int) $validated['gangguan_masyarakat'],
        ];

        $hasil = app(\App\Services\UrgensiCalculator::class)->hitung($nilai);

        if ($validated['tingkat_urgensi'] !== $hasil['rekomendasi_urgensi']
            && empty(trim($validated['alasan_perubahan'] ?? ''))) {
            return back()
                ->withErrors([
                    'alasan_perubahan' => 'Alasan wajib diisi jika keputusan berbeda dari rekomendasi sistem.',
                ])
                ->withInput();
        }

        $daftarCatatan = [];

        if (!empty(trim($validated['alasan_perubahan'] ?? ''))) {
            $daftarCatatan[] = 'Alasan perubahan keputusan: ' . $validated['alasan_perubahan'];
        }

        if (!empty(trim($validated['catatan'] ?? ''))) {
            $daftarCatatan[] = 'Catatan pemeriksaan: ' . $validated['catatan'];
        }

        $catatan = count($daftarCatatan) > 0
            ? implode("\n", $daftarCatatan)
            : null;

        DB::transaction(function () use ($laporan, $nilai, $hasil, $validated, $catatan) {
            $terkunci = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();

            abort_unless(
                in_array($terkunci->status_laporan, ['menunggu', 'diverifikasi'], true),
                422,
                'Penilaian urgensi tidak dapat dilakukan pada status laporan ini.'
            );

            $terkunci->penilaianUrgensis()->create(array_merge(
                [
                    'jenis_penilaian' => 'uptd',
                    'id_penilai' => auth()->id(),
                ],
                $nilai,
                [
                    'skor_urgensi' => $hasil['skor_urgensi'],
                    'rekomendasi_urgensi' => $hasil['rekomendasi_urgensi'],
                    'catatan' => $catatan,
                ]
            ));

            Laporan::whereIn('status_laporan', ['menunggu', 'diverifikasi'])
                ->when($terkunci->id_tps, function ($q) use ($terkunci) {
                    $q->where('id_tps', $terkunci->id_tps);
                }, function ($q) use ($terkunci) {
                    $q->whereKey($terkunci->id);
                })
                ->update([
                    'tingkat_urgensi' => $validated['tingkat_urgensi'],
                ]);
        });

        return back()->with('success', 'Penilaian ulang berhasil disimpan dan urgensi akhir telah ditetapkan.');
    }

    public function verifikasi(Laporan $laporan)
    {
        $this->pastikanDiWilayah($laporan);

        $laporanTerverifikasi = DB::transaction(function () use ($laporan) {
            $terkunci = Laporan::whereKey($laporan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $terkunci->status_laporan === 'menunggu',
                422,
                'Laporan tidak dalam status menunggu.'
            );

            $semuaLaporanTps = Laporan::where('status_laporan', 'menunggu')
                ->when($terkunci->id_tps, function ($q) use ($terkunci) {
                    $q->where('id_tps', $terkunci->id_tps);
                }, function ($q) use ($terkunci) {
                    $q->whereKey($terkunci->id);
                })
                ->lockForUpdate()
->get();
$waktuVerifikasi = now();
foreach ($semuaLaporanTps as $item) {
$statusLama = $item->status_laporan;
$item->update([
'status_laporan' => 'diverifikasi',
]);
RiwayatStatus::create([
'id_laporan' => $item->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'diverifikasi',
'catatan' => $semuaLaporanTps->count() > 1
? 'Laporan otomatis diverifikasi bersamaan dengan laporan lain pada TPS yang sama oleh UPTD.'
: 'Laporan telah diverifikasi oleh petugas UPTD.',
'waktu_perubahan' => $waktuVerifikasi,
]);
}
return $semuaLaporanTps;
});
foreach ($laporanTerverifikasi as $item) {
try {
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $item->id_pengguna,
'Laporan Berhasil Diverifikasi',
'Laporan Anda telah diverifikasi oleh petugas UPTD dan akan memasuki tahap penanganan.',
'/masyarakat/laporan/' . $item->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error(
'Gagal mengirim notifikasi verifikasi laporan.',
[
'laporan_id' => $item->id,
'user_id' => $item->id_pengguna,
'message' => $e->getMessage(),
]
);
}
}
$jumlah = $laporanTerverifikasi->count();
$pesan = $jumlah > 1
? "{$jumlah} laporan pada TPS yang sama otomatis berhasil diverifikasi sekaligus."
: 'Laporan berhasil diverifikasi. Penilaian urgensi dapat dilakukan secara opsional.';
return back()->with('success', $pesan);
}
public function tugaskan(Request $request, Laporan $laporan)
{
$user = auth()->user();
$this->pastikanDiWilayah($laporan);
abort_unless(
$user && $user->id_wilayah,
403,
'Akun UPTD belum memiliki wilayah.'
);
$validated = $request->validate([
'id_supir' => ['required', 'exists:users,id'],
'id_armada' => ['nullable', 'exists:armadas,id'],
'target_waktu' => ['nullable', 'date'],
'instruksi_penanganan' => ['nullable', 'string', 'max:1000'],
]);
$hasil = DB::transaction(function () use ($laporan, $validated, $user) {
$terkunci = Laporan::whereKey($laporan->id)
->lockForUpdate()
->firstOrFail();
abort_unless(
in_array($terkunci->status_laporan, ['menunggu', 'diverifikasi'], true) && is_null($terkunci->id_supir),
422,
'Laporan tidak tersedia atau sudah ditugaskan.'
);
$query = Laporan::query()
->whereIn('status_laporan', ['menunggu', 'diverifikasi'])
->whereNull('id_supir');
if ($terkunci->id_tps) {
$query->where('id_tps', $terkunci->id_tps);
} else {
$query->whereKey($terkunci->id);
}
$anggotaGrup = $query
->orderBy('id')
->lockForUpdate()
->get();
$supir = User::whereKey($validated['id_supir'])
->lockForUpdate()
->first();
abort_unless(
$supir
&& $supir->role === 'supir'
&& (int) $supir->id_wilayah === (int) $user->id_wilayah
&& $supir->status_kehadiran === 'tersedia'
&& !$supir->tugasSupir()
->whereIn('status_laporan', [
'diproses',
'ditangani',
'menunggu_pemeriksaan',
'perlu_perbaikan',
])
->exists(),
422,
'Supir tidak tersedia atau sedang menangani tugas lain.'
);
$armada = null;
if (!empty($validated['id_armada'])) {
$armada = Armada::whereKey($validated['id_armada'])
->lockForUpdate()
->first();
abort_unless(
$armada
&& (int) $armada->id_wilayah === (int) $user->id_wilayah
&& $armada->status_armada === 'tersedia',
422,
'Armada tidak tersedia atau bukan dari wilayah Anda.'
);
}
$waktuMulai = now();
$jumlahLaporan = $anggotaGrup->count();
foreach ($anggotaGrup as $anggota) {
$statusLama = $anggota->status_laporan;
$anggota->update([
'id_supir' => $validated['id_supir'],
'id_armada' => $validated['id_armada'] ?? null,
'target_waktu' => $validated['target_waktu'] ?? null,
'instruksi_penanganan' => $validated['instruksi_penanganan'] ?? null,
'status_laporan' => 'diproses',
'waktu_mulai' => $waktuMulai,
]);
RiwayatStatus::create([
'id_laporan' => $anggota->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'diproses',
'catatan' => $jumlahLaporan > 1
? 'Digabung dalam satu penugasan TPS (' . $jumlahLaporan . ' laporan) dan ditugaskan kepada supir ' . $supir->name . '.'
: 'Ditugaskan kepada supir ' . $supir->name . '.',
'waktu_perubahan' => $waktuMulai,
]);
}
if ($armada) {
$armada->update([
'status_armada' => 'digunakan',
]);
}
return [
'jumlah' => $jumlahLaporan,
'supir' => $supir->name,
];
});
try {
$laporan->loadMissing('tps');
$lokasiTugas = $laporan->tps?->nama_tps
?? $laporan->lokasi
?? 'lokasi yang ditentukan';
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $validated['id_supir'],
'Tugas Penanganan Baru',
'Anda mendapat satu tugas penanganan untuk '
. $hasil['jumlah']
. ' laporan pada '
. $lokasiTugas
. '. Silakan buka daftar tugas.',
'/supir/tugas/' . $laporan->id,
'pantau-tps-tugas-' . $laporan->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error(
'Gagal mengirim notifikasi penugasan gabungan.',
[
'laporan_id' => $laporan->id,
'message' => $e->getMessage(),
]
);
}
return back()->with(
'success',
$hasil['jumlah']
. ' laporan pada TPS yang sama berhasil digabung dan ditugaskan kepada '
. $hasil['supir'] . '.'
);
}
public function setujuiBukti(Laporan $laporan)
{
$this->pastikanDiWilayah($laporan);
$semuaSelesai = DB::transaction(function () use ($laporan) {
$terkunci = Laporan::whereKey($laporan->id)
->lockForUpdate()
->firstOrFail();
abort_unless(
$terkunci->status_laporan === 'menunggu_pemeriksaan',
422,
'Bukti penanganan belum siap diperiksa atau sudah diproses.'
);
$semuaLaporanTps = Laporan::where('status_laporan', 'menunggu_pemeriksaan')
->where('id_supir', $terkunci->id_supir)
->when($terkunci->id_tps, function ($q) use ($terkunci) {
$q->where('id_tps', $terkunci->id_tps);
}, function ($q) use ($terkunci) {
$q->whereKey($terkunci->id);
})
->lockForUpdate()
->get();
$waktuSelesai = now();
foreach ($semuaLaporanTps as $item) {
$statusLama = $item->status_laporan;
$item->update([
'status_laporan' => 'selesai',
]);
RiwayatStatus::create([
'id_laporan' => $item->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'selesai',
'catatan' => 'Bukti penanganan telah diperiksa dan disetujui oleh UPTD.',
'waktu_perubahan' => $waktuSelesai,
]);
}
if ($terkunci->id_armada) {
$armada = Armada::whereKey($terkunci->id_armada)
->lockForUpdate()
->first();
if ($armada && $armada->status_armada === 'digunakan') {
$masihDigunakan = Laporan::where('id_armada', $armada->id)
->whereIn('status_laporan', [
'diproses',
'ditangani',
'menunggu_pemeriksaan',
'perlu_perbaikan',
])
->exists();
if (!$masihDigunakan) {
$armada->update([
'status_armada' => 'tersedia',
]);
}
}
}
return $semuaLaporanTps;
});
try {
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $laporan->id_supir,
'Bukti Penanganan Disetujui',
'Bukti penanganan tugas TPS Anda telah disetujui UPTD (' . $semuaSelesai->count() . ' laporan selesai). Terima kasih atas pekerjaan Anda.',
'/supir/tugas/' . $laporan->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi persetujuan kepada Supir.', [
'laporan_id' => $laporan->id,
'message' => $e->getMessage(),
]);
}
foreach ($semuaSelesai as $item) {
try {
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $item->id_pengguna,
'Laporan Selesai',
'Laporan Anda telah selesai ditangani dan bukti pekerjaannya telah disetujui UPTD.',
'/masyarakat/laporan/' . $item->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi penyelesaian kepada Masyarakat.', [
'laporan_id' => $item->id,
'message' => $e->getMessage(),
]);
}
}
$jumlah = $semuaSelesai->count();
return back()->with('success', "Bukti penanganan disetujui. {$jumlah} laporan terkait pada TPS ini telah selesai.");
}
public function mintaPerbaikanBukti(Request $request, Laporan $laporan)
{
$this->pastikanDiWilayah($laporan);
$validated = $request->validate([
'catatan_perbaikan' => ['required', 'string', 'max:500'],
]);
DB::transaction(function () use ($laporan, $validated) {
$terkunci = Laporan::whereKey($laporan->id)
->lockForUpdate()
->firstOrFail();
abort_unless(
$terkunci->status_laporan === 'menunggu_pemeriksaan',
422,
'Bukti penanganan belum siap diperiksa atau sudah diproses.'
);
$semuaLaporanTps = Laporan::where('status_laporan', 'menunggu_pemeriksaan')
->where('id_supir', $terkunci->id_supir)
->when($terkunci->id_tps, function ($q) use ($terkunci) {
$q->where('id_tps', $terkunci->id_tps);
}, function ($q) use ($terkunci) {
$q->whereKey($terkunci->id);
})
->lockForUpdate()
->get();
$waktuPerubahan = now();
foreach ($semuaLaporanTps as $item) {
$statusLama = $item->status_laporan;
$item->update([
'status_laporan' => 'perlu_perbaikan',
]);
RiwayatStatus::create([
'id_laporan' => $item->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'perlu_perbaikan',
'catatan' => $validated['catatan_perbaikan'],
'waktu_perubahan' => $waktuPerubahan,
]);
}
});
try {
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $laporan->id_supir,
'Bukti Perlu Diperbaiki',
'Bukti penanganan tugas TPS perlu diperbaiki. Catatan UPTD: '
. $validated['catatan_perbaikan'],
'/supir/tugas/' . $laporan->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi perbaikan bukti kepada Supir.', [
'laporan_id' => $laporan->id,
'message' => $e->getMessage(),
]);
}
return back()->with('success', 'Permintaan perbaikan bukti berhasil dikirim kepada supir.');
}
}