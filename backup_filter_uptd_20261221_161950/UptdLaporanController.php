<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\User;
use App\Services\LaporanValidasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        // UPTD dapat mengakses seluruh wilayah Kabupaten Indramayu.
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
            'revisi_penanganan',
            'selesai',
            'ditolak',
        ];

        if ($request->filled('status')
            && in_array($request->status, $statusValid, true)) {
            $query->where('status_laporan', $request->status);
        }

        // Sorting berdasarkan skor_prioritas tertinggi lalu waktu pelaporan terbaru
        $laporan = $query
            ->orderByDesc('skor_prioritas')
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
            'revisi_penanganan',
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
            'keluhans.pengguna',
            'bandings.pengguna',
        ]);

        $daftarWilayah = [1, 2, 3, 4, 5, 6, 7];

        $supirList = User::where('role', 'supir')
            ->where(function ($query) use ($daftarWilayah) {
                $query->whereNull('id_wilayah')
                    ->orWhereIn('id_wilayah', $daftarWilayah);
            })
            ->withCount([
                'tugasSupir as tugas_aktif_count' => function ($query) {
                    $query->whereIn('status_laporan', [
                        'diproses',
                        'ditangani',
                        'menunggu_pemeriksaan',
                        'perlu_perbaikan',
                        'revisi_penanganan',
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

        $armadaList = Armada::whereIn('id_wilayah', [1, 2, 3, 4, 5, 6, 7])
            ->where('status_armada', 'tersedia')
            ->orderBy('kode_armada')
            ->get();
            
        $laporanTersediaUntukDigabung = $this->laporanWilayah()
            ->with('pengguna')
            ->where('id_tps', $laporan->id_tps)
            ->whereNotNull('id_tps')
            ->where('status_laporan', 'diverifikasi')
            ->whereNull('id_supir')
            ->where('id', '!=', $laporan->id)
            ->whereNotNull('tingkat_urgensi')
            ->whereHas('penilaianUrgensis', function ($query) {
                $query->where('jenis_penilaian', 'uptd');
            })
            ->orderByDesc('created_at')
            ->get();

        return view('uptd.laporan.show', compact(
            'laporan',
            'supirList',
            'armadaList',
            'laporanTersediaUntukDigabung'
        ));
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
            'tingkat_urgensi' => ['nullable', 'in:rendah,sedang,tinggi,sangat_tinggi'],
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

        $tingkatUrgensiAkhir = $validated['tingkat_urgensi']
            ?: $hasil['rekomendasi_urgensi'];

        if ($tingkatUrgensiAkhir !== $hasil['rekomendasi_urgensi']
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

        DB::transaction(function () use ($laporan, $nilai, $hasil, $catatan, $tingkatUrgensiAkhir) {
            $terkunci = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();

            abort_unless(
                in_array($terkunci->status_laporan, ['menunggu', 'diverifikasi', 'revisi_penanganan'], true),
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

            $terkunci->update([
                'tingkat_urgensi' => $tingkatUrgensiAkhir,
            ]);
        });

        return back()->with('success', 'Penilaian ulang berhasil disimpan dan urgensi akhir telah ditetapkan.');
    }

    public function verifikasi(Laporan $laporan)
    {
        $this->pastikanDiWilayah($laporan);
$laporanTerverifikasi = DB::transaction(function () use ($laporan) {
$terkunci = $this->laporanWilayah()
->whereKey($laporan->id)
->lockForUpdate()
->firstOrFail();
abort_unless(
in_array($terkunci->status_laporan, ['menunggu', 'revisi_penanganan'], true),
422,
'Laporan tidak dalam status menunggu.'
);
$statusLama = $terkunci->status_laporan;
$waktuVerifikasi = now();
$terkunci->update([
'status_laporan' => 'diverifikasi',
]);
RiwayatStatus::create([
'id_laporan' => $terkunci->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'diverifikasi',
'catatan' => 'Laporan telah diverifikasi oleh petugas UPTD.',
'waktu_perubahan' => $waktuVerifikasi,
]);
return $terkunci;
});
try {
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $laporanTerverifikasi->id_pengguna,
'Laporan Berhasil Diverifikasi',
'Laporan Anda telah diverifikasi oleh petugas UPTD dan akan memasuki tahap penanganan.',
'/masyarakat/laporan/' . $laporanTerverifikasi->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi verifikasi laporan.', [
'laporan_id' => $laporanTerverifikasi->id,
'message' => $e->getMessage(),
]);
}
return back()->with('success', 'Laporan berhasil diverifikasi.');
}
public function tolak(Request $request, Laporan $laporan, LaporanValidasiService $validasiService)
{
$this->pastikanDiWilayah($laporan);
$validated = $request->validate([
'catatan_tolak' => ['required', 'string', 'max:500'],
'terindikasi_palsu' => ['nullable', 'boolean'],
]);
DB::transaction(function () use ($laporan, $validated, $validasiService) {
$terkunci = $this->laporanWilayah()
->whereKey($laporan->id)
->lockForUpdate()
->firstOrFail();
abort_unless(
in_array($terkunci->status_laporan, ['menunggu', 'diverifikasi'], true),
422,
'Laporan tidak dapat ditolak pada status ini.'
);
$statusLama = $terkunci->status_laporan;
$isPalsu = (bool) ($validated['terindikasi_palsu'] ?? false);
$terkunci->update([
'status_laporan' => 'ditolak',
'is_terindikasi_palsu' => $isPalsu || $terkunci->is_terindikasi_palsu,
]);
RiwayatStatus::create([
'id_laporan' => $terkunci->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'ditolak',
'catatan' => $validated['catatan_tolak'] . ($isPalsu ? ' (Ditandai sebagai laporan palsu/iseng)' : ''),
'waktu_perubahan' => now(),
]);
if ($isPalsu) {
$validasiService->beriPenaltiFakeReport($terkunci);
}
});
return back()->with('success', 'Laporan berhasil ditolak.');
}
public function tugaskan(Request $request, Laporan $laporan)
{
$user = auth()->user();
$this->pastikanDiWilayah($laporan);
abort_unless($user && $user->id_wilayah, 403, 'Akun UPTD belum memiliki wilayah.');
$validated = $request->validate([
'id_supir' => ['required', 'exists:users,id'],
'id_armada' => ['nullable', 'exists:armadas,id'],
'target_waktu' => ['nullable', 'date'],
'instruksi_penanganan' => ['nullable', 'string', 'max:1000'],
'laporan_ids' => ['nullable', 'array', 'max:20'],
'laporan_ids.*' => ['required', 'integer', 'distinct', 'exists:laporans,id'],
]);
$idsTambahan = array_map('intval', $validated['laporan_ids'] ?? []);
$idsDipilih = array_values(array_unique(array_merge([(int) $laporan->id], $idsTambahan)));
$hasil = DB::transaction(function () use ($laporan, $validated, $user, $idsDipilih) {
$terkunci = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();
abort_unless(
$terkunci->status_laporan === 'diverifikasi'
&& filled($terkunci->tingkat_urgensi)
&& is_null($terkunci->id_supir),
422,
'Laporan utama belum memenuhi syarat penugasan atau sudah ditugaskan.'
);
abort_unless(
$terkunci->id_tps || count($idsDipilih) === 1,
422,
'Laporan tanpa TPS hanya dapat ditugaskan secara terpisah.'
);
$anggotaGrup = $this->laporanWilayah()
->whereIn('id', $idsDipilih)
->orderBy('id')
->lockForUpdate()
->get();
abort_unless(
$anggotaGrup->count() === count($idsDipilih),
422,
'Ada laporan pilihan yang tidak ditemukan atau bukan dalam wilayah Anda.'
);
foreach ($anggotaGrup as $anggota) {
abort_unless(
(int) $anggota->id_tps === (int) $terkunci->id_tps
&& $anggota->status_laporan === 'diverifikasi'
&& filled($anggota->tingkat_urgensi)
&& is_null($anggota->id_supir),
422,
'Semua laporan pilihan harus berasal dari TPS yang sama, sudah diverifikasi, memiliki penilaian urgensi, dan belum ditugaskan.'
);
}
$supir = User::whereKey($validated['id_supir'])->lockForUpdate()->first();
abort_unless(
$supir
&& $supir->role === 'supir'
&& (
    is_null($supir->id_wilayah)
    || in_array((int) $supir->id_wilayah, [1, 2, 3, 4, 5, 6, 7], true)
)
&& $supir->status_kehadiran === 'tersedia'
&& !$supir->tugasSupir()
->whereIn('status_laporan', [
'diproses',
'ditangani',
'menunggu_pemeriksaan',
'perlu_perbaikan',
'revisi_penanganan',
])
->exists(),
422,
'Supir tidak tersedia atau sedang menangani tugas lain.'
);
$armada = null;
if (!empty($validated['id_armada'])) {
$armada = Armada::whereKey($validated['id_armada'])->lockForUpdate()->first();
abort_unless(
$armada
&& in_array((int) $armada->id_wilayah, [1, 2, 3, 4, 5, 6, 7], true)
&& $armada->status_armada === 'tersedia',
422,
'Armada tidak tersedia atau bukan dari wilayah Anda.'
);
}
$waktuMulai = now();
$idBatchPenugasan = (string) Str::uuid();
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
'id_batch_penugasan' => $idBatchPenugasan,
]);
RiwayatStatus::create([
'id_laporan' => $anggota->id,
'id_pengguna' => auth()->id(),
'status_sebelumnya' => $statusLama,
'status_baru' => 'diproses',
'catatan' => $jumlahLaporan > 1
? 'Digabung dalam satu penugasan (' . $jumlahLaporan . ' laporan) dan ditugaskan kepada supir ' . $supir->name . '.'
: 'Ditugaskan kepada supir ' . $supir->name . '.',
'waktu_perubahan' => $waktuMulai,
]);
}
if ($armada) {
$armada->update(['status_armada' => 'digunakan']);
}
return [
'jumlah' => $jumlahLaporan,
'supir' => $supir->name,
];
});
try {
$laporan->loadMissing('tps');
$lokasiTugas = $laporan->tps?->nama_tps ?? $laporan->lokasi ?? 'lokasi yang ditentukan';
app(\App\Services\PushNotificationService::class)
->sendToUser(
(int) $validated['id_supir'],
'Tugas Penanganan Baru',
'Anda mendapat satu tugas penanganan untuk ' . $hasil['jumlah'] . ' laporan pada ' . $lokasiTugas . '.',
'/supir/tugas/' . $laporan->id,
'pantau-tps-tugas-' . $laporan->id
);
} catch (\Throwable $e) {
\Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi penugasan.', [
'laporan_id' => $laporan->id,
'message' => $e->getMessage(),
]);
}
return back()->with('success', $hasil['jumlah'] . ' laporan berhasil ditugaskan kepada ' . $hasil['supir'] . '.');
}
public function setujuiBukti(Laporan $laporan)
{
$this->pastikanDiWilayah($laporan);
$semuaSelesai = DB::transaction(function () use ($laporan) {
$terkunci = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();
abort_unless(
$terkunci->status_laporan === 'menunggu_pemeriksaan',
422,
'Bukti penanganan belum siap diperiksa atau sudah diproses.'
);
$semuaLaporanTps = Laporan::where('status_laporan', 'menunggu_pemeriksaan')
->where('id_supir', $terkunci->id_supir)
->when(
$terkunci->id_batch_penugasan,
fn ($q) => $q->where('id_batch_penugasan', $terkunci->id_batch_penugasan),
fn ($q) => $q->whereKey($terkunci->id)
)
->lockForUpdate()
->get();
$waktuSelesai = now();
foreach ($semuaLaporanTps as $item) {
$statusLama = $item->status_laporan;
$item->update(['status_laporan' => 'selesai']);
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
$armada = Armada::whereKey($terkunci->id_armada)->lockForUpdate()->first();
if ($armada && $armada->status_armada === 'digunakan') {
$masihDigunakan = Laporan::where('id_armada', $armada->id)
->whereIn('status_laporan', [
'diproses',
'ditangani',
'menunggu_pemeriksaan',
'perlu_perbaikan',
'revisi_penanganan',
])
->exists();
if (!$masihDigunakan) {
$armada->update(['status_armada' => 'tersedia']);
}
}
}
return $semuaLaporanTps;
});
$jumlah = $semuaSelesai->count();
return back()->with('success', "Bukti penanganan disetujui. {$jumlah} laporan terkait telah selesai.");
}
public function mintaPerbaikanBukti(Request $request, Laporan $laporan)
{
$this->pastikanDiWilayah($laporan);
$validated = $request->validate([
'catatan_perbaikan' => ['required', 'string', 'max:500'],
]);
DB::transaction(function () use ($laporan, $validated) {
$terkunci = Laporan::whereKey($laporan->id)->lockForUpdate()->firstOrFail();
abort_unless(
$terkunci->status_laporan === 'menunggu_pemeriksaan',
422,
'Bukti penanganan belum siap diperiksa atau sudah diproses.'
);
$semuaLaporanTps = Laporan::where('status_laporan', 'menunggu_pemeriksaan')
->where('id_supir', $terkunci->id_supir)
->when(
$terkunci->id_batch_penugasan,
fn ($q) => $q->where('id_batch_penugasan', $terkunci->id_batch_penugasan),
fn ($q) => $q->whereKey($terkunci->id)
)
->lockForUpdate()
->get();
$waktuPerubahan = now();
foreach ($semuaLaporanTps as $item) {
$statusLama = $item->status_laporan;
$item->update(['status_laporan' => 'perlu_perbaikan']);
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
return back()->with('success', 'Permintaan perbaikan bukti berhasil dikirim kepada supir.');
}
}
