<?php

namespace App\Http\Controllers;

use App\Models\DeteksiSpam;
use App\Models\FotoLaporan;
use App\Models\Laporan;
use App\Models\Tps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with('tps')
            ->where('id_pengguna', Auth::id());

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kategori_kondisi', 'like', "%{$cari}%")
                    ->orWhere('lokasi', 'like', "%{$cari}%")
                    ->orWhereHas('tps', function ($tps) use ($cari) {
                        $tps->where('nama_tps', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_laporan', $request->status);
        }

        $laporan = $query
            ->latest('waktu_pelaporan')
            ->paginate(10)
            ->withQueryString();

        $totalLaporan = Laporan::where('id_pengguna', Auth::id())->count();

        $laporanBerjalan = Laporan::where('id_pengguna', Auth::id())
            ->whereIn('status_laporan', [
                'menunggu',
                'diverifikasi',
                'diproses',
                'ditangani',
            ])
            ->count();

        $laporanSelesai = Laporan::where('id_pengguna', Auth::id())
            ->where('status_laporan', 'selesai')
            ->count();

        return view('masyarakat.laporan.index', compact(
            'laporan',
            'totalLaporan',
            'laporanBerjalan',
            'laporanSelesai'
        ));
    }

    public function reverseGeocode(Request $request)
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lat = round((float) $validated['lat'], 5);
        $lon = round((float) $validated['lon'], 5);

        $cacheKey = 'reverse_geocode_' . md5($lat . ',' . $lon);

        try {
            $hasil = Cache::remember($cacheKey, now()->addDays(7), function () use ($lat, $lon) {
                $response = Http::withHeaders([
                    'User-Agent' => 'SI-Pantau-TPS/1.0',
                ])
                    ->acceptJson()
                    ->timeout(12)
                    ->get('https://nominatim.openstreetmap.org/reverse', [
                        'format' => 'jsonv2',
                        'lat' => $lat,
                        'lon' => $lon,
                        'zoom' => 18,
                        'addressdetails' => 1,
                    ]);

                if (!$response->successful()) {
                    throw new \RuntimeException('Layanan geocoding tidak merespons dengan benar.');
                }

                return $response->json();
            });

            $alamat = $hasil['address'] ?? [];
            $daftarKecamatan = config('uptd.kecamatan', []);

            $kecamatan = null;

            $kandidat = [
                $alamat['city_district'] ?? null,
                $alamat['district'] ?? null,
                $alamat['municipality'] ?? null,
                $alamat['subdistrict'] ?? null,
                $alamat['county'] ?? null,
            ];

            foreach ($kandidat as $nama) {
                if (!$nama) {
                    continue;
                }

                foreach (array_keys($daftarKecamatan) as $namaResmi) {
                    $normalisasi = function ($teks) {
                        $teks = mb_strtolower(trim($teks));
                        $teks = preg_replace('/^(kecamatan|kec\\.?|district)\\s+/u', '', $teks);

                        return trim($teks);
                    };

                    if ($normalisasi($nama) === $normalisasi($namaResmi)) {
                        $kecamatan = $namaResmi;
                        break 2;
                    }
                }
            }

            if (!$kecamatan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alamat ditemukan, tetapi kecamatan belum dapat dikenali. Silakan periksa titik lokasi.',
                    'alamat' => $hasil['display_name'] ?? null,
                ], 422);
            }

            return response()->json([
                'success' => true,
                'alamat' => $hasil['display_name'] ?? '',
                'kecamatan' => $kecamatan,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Reverse geocoding gagal: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mendeteksi alamat. Periksa koneksi internet atau pilih ulang titik lokasi.',
            ], 503);
        }
    }

    public function create()
    {
        $tps = Tps::orderBy('nama_tps')->get();

        return view('masyarakat.laporan.create', compact('tps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => ['nullable', 'in:tps,luar_tps'],
            'id_tps' => [
                'nullable',
                'required_if:jenis_laporan,tps',
                'exists:tps,id',
            ],
            'kecamatan' => [
                'nullable',
                'required_if:jenis_laporan,luar_tps',
                Rule::in(array_keys(config('uptd.kecamatan', []))),
            ],
            'kategori_kondisi' => ['required', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'sisi_jalan' => [
                'nullable',
                'required_if:jenis_laporan,luar_tps',
                Rule::in(['kanan', 'kiri', 'tengah', 'tidak_diketahui']),
            ],
            'patokan_lokasi' => ['nullable', 'string', 'max:255'],
            'latitude' => [
                'required',
                'numeric',
                new \App\Rules\DalamWilayahLayanan('lat'),
            ],
            'longitude' => [
                'required',
                'numeric',
                new \App\Rules\DalamWilayahLayanan('lng'),
            ],
            'keterangan' => ['required', 'string', 'max:2000'],
            'foto' => ['required', 'array', 'min:1', 'max:5'],
            'foto.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'kepenuhan_tps' => ['required', 'integer', 'between:1,4'],
            'sampah_meluber' => ['required', 'integer', 'between:1,4'],
            'dampak_lingkungan' => ['required', 'integer', 'between:1,4'],
            'bau_hama' => ['required', 'integer', 'between:1,4'],
            'gangguan_masyarakat' => ['required', 'integer', 'between:1,4'],
        ]);

        $nilai = [
            'kepenuhan_tps' => $validated['kepenuhan_tps'],
            'sampah_meluber' => $validated['sampah_meluber'],
            'dampak_lingkungan' => $validated['dampak_lingkungan'],
            'bau_hama' => $validated['bau_hama'],
            'gangguan_masyarakat' => $validated['gangguan_masyarakat'],
        ];

        $hasilUrgensi = app(\App\Services\UrgensiCalculator::class)
            ->hitung($nilai);

        $jenisLaporan = $validated['jenis_laporan'] ?? 'tps';
        $isLuarTps = $jenisLaporan === 'luar_tps';

        $tps = $isLuarTps
            ? null
            : Tps::findOrFail($validated['id_tps']);

        // Untuk laporan TPS, gunakan alamat dan koordinat resmi dari admin.
        if (!$isLuarTps) {
            if (filled($tps->alamat)) {
                $validated['lokasi'] = $tps->alamat;
            }

            if (
                is_numeric($tps->latitude)
                && is_numeric($tps->longitude)
            ) {
                $validated['latitude'] = (float) $tps->latitude;
                $validated['longitude'] = (float) $tps->longitude;
            }
        }

        $pemetaanKecamatan = config('uptd.kecamatan', []);

        $kecamatan = $isLuarTps
            ? $validated['kecamatan']
            : null;

        $idWilayah = $isLuarTps
            ? ($pemetaanKecamatan[$kecamatan] ?? null)
            : $tps->id_wilayah;

        if (!$idWilayah) {
            abort(422, 'Wilayah laporan tidak dapat ditentukan.');
        }

        $fotoTersimpan = [];
        $adaFotoBerulang = false;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $nilai,
                $hasilUrgensi,
                $jenisLaporan,
                $isLuarTps,
                $tps,
                $idWilayah,
                $kecamatan,
                &$fotoTersimpan,
                &$adaFotoBerulang
            ) {
                $waktuLaporan = now();

                // Cek apakah di TPS yang sama sudah ada laporan yang sedang diproses supir
                $tugasBerjalan = !$isLuarTps
                    ? Laporan::where('id_tps', $tps->id)
                        ->whereIn('status_laporan', ['diproses', 'perlu_perbaikan'])
                        ->whereNotNull('id_supir')
                        ->latest('id')
                        ->first()
                    : null;

                $laporan = Laporan::create([
                    'id_pengguna' => Auth::id(),
                    'jenis_laporan' => $jenisLaporan,
                    'id_tps' => $isLuarTps ? null : $tps->id,
                    'id_wilayah' => $idWilayah,
                    'kecamatan' => $kecamatan,
                    'id_supir' => $tugasBerjalan?->id_supir,
                    'id_armada' => $tugasBerjalan?->id_armada,
                    'tingkat_urgensi' => $tugasBerjalan?->tingkat_urgensi,
                    'target_waktu' => $tugasBerjalan?->target_waktu,
                    'instruksi_penanganan' => $tugasBerjalan?->instruksi_penanganan,
                    'waktu_mulai' => $tugasBerjalan?->waktu_mulai,
                    'kategori_kondisi' => $validated['kategori_kondisi'],
                    'lokasi' => $validated['lokasi'] ?? null,
                    'sisi_jalan' => $isLuarTps ? ($validated['sisi_jalan'] ?? null) : null,
                    'patokan_lokasi' => $isLuarTps ? ($validated['patokan_lokasi'] ?? null) : null,
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'keterangan' => $validated['keterangan'],
                    'waktu_pelaporan' => $waktuLaporan,
                    'status_laporan' => $tugasBerjalan ? $tugasBerjalan->status_laporan : 'menunggu',
                ]);

                // Simpan penilaian urgensi masyarakat.
                $laporan->penilaianUrgensis()->create([
                    'jenis_penilaian' => 'masyarakat',
                    'id_penilai' => Auth::id(),
                    ...$nilai,
                    'skor_urgensi' => $hasilUrgensi['skor_urgensi'],
                    'rekomendasi_urgensi' => $hasilUrgensi['rekomendasi_urgensi'],
                    'catatan' => null,
                ]);

                // Deteksi foto identik berdasarkan hash SHA-256.
                $laporanIdsFotoBerulang = [];
                $penggunaIdsFotoBerulang = [];

                // Simpan seluruh foto laporan.
                foreach ($request->file('foto', []) as $foto) {
                    $hashFoto = hash_file('sha256', $foto->getRealPath());

                    // Cari foto identik pada laporan TPS sebelumnya.
                    if (!$isLuarTps) {
                        $fotoSebelumnya = FotoLaporan::where(
                            'hash_sha256',
                            $hashFoto
                        )
                            ->whereHas('laporan', function ($query) use ($tps, $laporan) {
                                $query->where('id_tps', $tps->id)
                                    ->where('id', '!=', $laporan->id);
                            })
                            ->with('laporan:id,id_pengguna')
                            ->get();

                        foreach ($fotoSebelumnya as $fotoLama) {
                            if ($fotoLama->laporan) {
                                $laporanIdsFotoBerulang[
                                    $fotoLama->laporan->id
                                ] = true;

                                $penggunaIdsFotoBerulang[
                                    $fotoLama->laporan->id_pengguna
                                ] = true;
                            }
                        }
                    }

                    $path = $foto->store('foto-laporan', 'public');

                    $fotoTersimpan[] = $path;

                    $laporan->fotoLaporans()->create([
                        'nama_file' => $foto->getClientOriginalName(),
                        'path_foto' => $path,
                        'hash_sha256' => $hashFoto,
                    ]);
                }

                // Catat satu indikasi jika foto cocok dengan laporan TPS sebelumnya.
                if (!$isLuarTps && count($laporanIdsFotoBerulang) > 0) {
                    $idPenggunaTerkait = array_keys(
                        $penggunaIdsFotoBerulang
                    );

                    $idPenggunaTerkait[] = (int) Auth::id();

                    $periodeMulaiFoto = Laporan::whereIn(
                        'id',
                        array_keys($laporanIdsFotoBerulang)
                    )->min('waktu_pelaporan');

                    DeteksiSpam::create([
                        'id_laporan' => $laporan->id,
                        'id_tps' => $tps->id,
                        'id_pengguna' => Auth::id(),
                        'jenis_deteksi' => 'foto_berulang',
                        'jumlah_laporan' => count($laporanIdsFotoBerulang) + 1,
                        'jumlah_pengguna' => count(
                            array_unique($idPenggunaTerkait)
                        ),
                        'periode_mulai' => $periodeMulaiFoto ?? $waktuLaporan,
                        'periode_selesai' => $waktuLaporan,
                        'status_peninjauan' => 'perlu_ditinjau',
                    ]);

                    $adaFotoBerulang = true;
                }

                // Simpan riwayat awal laporan.
                $laporan->riwayatStatuses()->create([
                    'id_pengguna' => Auth::id(),
                    'status_sebelumnya' => null,
                    'status_baru' => $tugasBerjalan ? $tugasBerjalan->status_laporan : 'menunggu',
                    'catatan' => $tugasBerjalan
                        ? 'Laporan dibuat oleh masyarakat dan otomatis digabungkan ke penanganan TPS yang sedang berlangsung.'
                        : 'Laporan dibuat oleh masyarakat.',
                    'waktu_perubahan' => $waktuLaporan,
                ]);

                // Perbarui informasi TPS tanpa mengubah status menjadi spam.
                if (!$isLuarTps) {
                    $tps->last_reported_at = $waktuLaporan;

                    if (
                        $tps->status === 'bersih'
                        && strtolower($validated['kategori_kondisi']) !== 'bersih'
                    ) {
                        $tps->status = 'terlapor';
                    }

                    $tps->save();
                }

                // Deteksi spam khusus laporan TPS.
                if (!$isLuarTps) {
                    // DETEKSI 1: laporan berulang dalam 7 hari.
                    $batasTujuhHari = $waktuLaporan->copy()->subDays(7);

                    $laporanBerulang = Laporan::where('id_tps', $tps->id)
                        ->where('id_pengguna', Auth::id())
                        ->whereBetween('waktu_pelaporan', [
                            $batasTujuhHari,
                            $waktuLaporan,
                        ]);

                    $jumlahLaporanBerulang = $laporanBerulang->count();

                    if ($jumlahLaporanBerulang > 1) {
                        DeteksiSpam::create([
                            'id_laporan' => $laporan->id,
                            'id_tps' => $tps->id,
                            'id_pengguna' => Auth::id(),
                            'jenis_deteksi' => 'laporan_berulang',
                            'jumlah_laporan' => $jumlahLaporanBerulang,
                            'jumlah_pengguna' => 1,
                            'periode_mulai' => $laporanBerulang
                            ->min('waktu_pelaporan'),
                            'periode_selesai' => $waktuLaporan,
                            'status_peninjauan' => 'perlu_ditinjau',
                        ]);
                    }
                    // DETEKSI 2: minimal 5 pengguna berbeda dalam 24 jam.
                    $batasDuaPuluhEmpatJam = $waktuLaporan
                    ->copy()
                    ->subDay();
                    $laporan24Jam = Laporan::where('id_tps', $tps->id)
                    ->whereBetween('waktu_pelaporan', [
                        $batasDuaPuluhEmpatJam,
                        $waktuLaporan,
                    ]);
                    $jumlahPenggunaBerbeda = (clone $laporan24Jam)
                    ->distinct()
                    ->count('id_pengguna');
                    if ($jumlahPenggunaBerbeda >= 5) {
                        $jumlahLaporan24Jam = (clone $laporan24Jam)->count();
                        $periodeMulai = (clone $laporan24Jam)
                        ->min('waktu_pelaporan');
                        $deteksiAktif = DeteksiSpam::where('id_tps', $tps->id)
                        ->where('jenis_deteksi', 'lonjakan_laporan_tps')
                        ->where('status_peninjauan', 'perlu_ditinjau')
                        ->where(
                            'periode_selesai',
                            '>=',
                            $batasDuaPuluhEmpatJam
                        )
                        ->latest('id')
                        ->first();
                        if ($deteksiAktif) {
                            $deteksiAktif->update([
                                'id_laporan' => $laporan->id,
                                'jumlah_laporan' => $jumlahLaporan24Jam,
                                'jumlah_pengguna' => $jumlahPenggunaBerbeda,
                                'periode_mulai' => $periodeMulai,
                                'periode_selesai' => $waktuLaporan,
                            ]);
                        } else {
                            DeteksiSpam::create([
                                'id_laporan' => $laporan->id,
                                'id_tps' => $tps->id,
                                'id_pengguna' => null,
                                'jenis_deteksi' => 'lonjakan_laporan_tps',
                                'jumlah_laporan' => $jumlahLaporan24Jam,
                                'jumlah_pengguna' => $jumlahPenggunaBerbeda,
                                'periode_mulai' => $periodeMulai,
                                'periode_selesai' => $waktuLaporan,
                                'status_peninjauan' => 'perlu_ditinjau',
                            ]);
                        }
                    }
                }
            });
        } catch (\Throwable $e) {
            foreach ($fotoTersimpan as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }
        // Kirim notifikasi setelah transaksi berhasil.
        try {
            $lokasiLaporan = $isLuarTps
            ? ($validated['lokasi'] ?? 'Lokasi luar TPS')
            : ($tps->nama_tps ?? 'TPS terkait');
            app(\App\Services\PushNotificationService::class)
            ->sendToAdmins(
                'Laporan Baru Pantau TPS',
                'Ada laporan baru: '
                .$validated['kategori_kondisi']
                .' - '
                .$lokasiLaporan
                .'. Silakan periksa dashboard Admin.',
                '/admin/laporan'
            );
        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengirim notifikasi laporan baru ke Admin.',
                [
                    'message' => $e->getMessage(),
                ]
            );
        }
        // Notifikasi kepada UPTD sesuai wilayah laporan (baik TPS maupun luar TPS)
        if ($idWilayah) {
            try {
                $lokasiUptd = $isLuarTps
                ? ($validated['lokasi'] ?? ('Kec. '.ucfirst((string) $kecamatan)))
                : ($tps->nama_tps ?? 'TPS terkait');
                app(\App\Services\PushNotificationService::class)
                ->sendToUptd(
                    (int) $idWilayah,
                    'Laporan Baru Masuk',
                    'Ada laporan baru: '
                    .$validated['kategori_kondisi']
                    .' - '
                    .$lokasiUptd
                    .'. Silakan periksa laporan.',
                    '/uptd/laporan'
                );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notifikasi laporan baru ke UPTD.', [
                    'id_wilayah' => $idWilayah,
                    'message' => $e->getMessage(),
                ]);
            }
        }
        // Konfirmasi laporan berhasil dikirim kepada Masyarakat.
        try {
            $judulKonfirmasi = $adaFotoBerulang
                ? 'Laporan Diterima, Perlu Pemeriksaan'
                : 'Laporan Berhasil Dikirim';

            $pesanKonfirmasi = $adaFotoBerulang
                ? 'Laporan Anda berhasil dikirim. Sistem menemukan foto yang sama dengan laporan lain pada TPS ini, sehingga laporan memerlukan pemeriksaan tambahan. Hal ini belum berarti laporan Anda palsu.'
                : 'Laporan Anda berhasil dikirim dan sedang menunggu pemeriksaan.';

            app(\App\Services\PushNotificationService::class)
            ->sendToUser(
                (int) Auth::id(),
                $judulKonfirmasi,
                $pesanKonfirmasi,
                '/masyarakat/laporan'
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim konfirmasi laporan kepada Masyarakat.', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);
        }

        return redirect()
        ->route('masyarakat.laporan.index')
        ->with(
            'success',
            $adaFotoBerulang
                ? 'Laporan berhasil dikirim dan memerlukan pemeriksaan tambahan karena ditemukan foto identik.'
                : 'Laporan berhasil dikirim.'
        );
    }

    public function show(Laporan $laporan)
    {
        abort_unless(
            (int) $laporan->id_pengguna === (int) auth()->id(),
            403
        );
        $laporan->load([
            'tps',
            'fotoLaporans',
            'riwayatStatuses',
            'buktiPenanganans.supir',
        ]);

        return view('masyarakat.laporan.show', compact('laporan'));
    }
}



