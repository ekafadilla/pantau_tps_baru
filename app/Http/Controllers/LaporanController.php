<?php

namespace App\Http\Controllers;

use App\Models\DeteksiSpam;
use App\Models\FotoLaporan;
use App\Models\Laporan;
use App\Models\LaporanKeluhan;
use App\Models\Tps;
use App\Services\LaporanValidasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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
            ->orderByDesc('skor_prioritas')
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
                'revisi_penanganan',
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

        $cacheKey = 'reverse_geocode_'.md5($lat.','.$lon);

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
            Log::warning('Reverse geocoding gagal: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mendeteksi alamat. Periksa koneksi internet atau pilih ulang titik lokasi.',
            ], 503);
        }
    }


    /**
     * Memeriksa apakah GPS perangkat berada di wilayah Kabupaten Indramayu.
     */
    public function validasiGpsPerangkat(Request $request)
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $beradaDiIndramayu = app(\App\Services\WilayahIndramayuService::class)
            ->beradaDiIndramayu(
                (float) $validated['lat'],
                (float) $validated['lng']
            );

        return response()->json([
            'valid' => $beradaDiIndramayu,
            'pesan' => $beradaDiIndramayu
                ? 'Lokasi perangkat terverifikasi berada di Kabupaten Indramayu.'
                : 'Lokasi perangkat berada di luar wilayah layanan Kabupaten Indramayu. Anda tidak dapat mengirim laporan.',
        ]);
    }
    public function create()
    {
        $tps = Tps::orderBy('nama_tps')->get();
        $daftarKecamatan = config('uptd.daftar_kecamatan', []);

        return view('masyarakat.laporan.create', compact('tps', 'daftarKecamatan'));
    }

    public function store(Request $request, LaporanValidasiService $validasiService)
    {
        $user = Auth::user();

        // 1. Cek kelayakan pelapor (Anti-spam & penalti akun)
        $cekKelayakan = $validasiService->cekKelayakanPelapor($user);
        if (!$cekKelayakan['boleh']) {
            return back()->withInput()->withErrors(['lokasi' => $cekKelayakan['pesan']]);
        }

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
            'lokasi' => ['required', 'string', 'max:255'],
            'sisi_jalan' => [
                'nullable',
                'required_if:jenis_laporan,luar_tps',
                Rule::in(['kanan', 'kiri', 'tengah', 'tidak_diketahui']),
            ],
            'patokan_lokasi' => ['nullable', 'string', 'max:255'],
            'latitude' => [
                'nullable',
                'required_if:jenis_laporan,luar_tps',
                'numeric',
                new \App\Rules\DalamWilayahLayanan('lat'),
            ],
            'longitude' => [
                'nullable',
                'required_if:jenis_laporan,luar_tps',
                'numeric',
                new \App\Rules\DalamWilayahLayanan('lng'),
            ],
            'gps_latitude' => ['required', 'numeric', 'between:-90,90'],
            'gps_longitude' => ['required', 'numeric', 'between:-180,180'],
            'akurasi_gps' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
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
        ], [
            'latitude.required_if' => 'Titik koordinat GPS pada peta wajib ditentukan agar petugas armada dapat menemukan lokasi dengan akurat.',
            'longitude.required_if' => 'Titik koordinat GPS pada peta wajib ditentukan agar petugas armada dapat menemukan lokasi dengan akurat.',
        ]);
        $nilai = [
            'kepenuhan_tps' => $validated['kepenuhan_tps'],
            'sampah_meluber' => $validated['sampah_meluber'],
            'dampak_lingkungan' => $validated['dampak_lingkungan'],
            'bau_hama' => $validated['bau_hama'],
            'gangguan_masyarakat' => $validated['gangguan_masyarakat'],
        ];
        $hasilUrgensi = app(\App\Services\UrgensiCalculator::class)->hitung($nilai);

        // Kategori internal ditentukan otomatis dari penilaian urgensi.
        // Nilai ini tetap disimpan agar kompatibel dengan laporan lama.
        $kepenuhan = (int) $nilai['kepenuhan_tps'];
        $meluber = (int) $nilai['sampah_meluber'];
        $dampak = (int) $nilai['dampak_lingkungan'];
        $bau = (int) $nilai['bau_hama'];
        $gangguan = (int) $nilai['gangguan_masyarakat'];

        if ($kepenuhan >= 3) {
            $kategoriOtomatis = 'tps_penuh';
        } elseif ($meluber >= 3) {
            $kategoriOtomatis = 'sampah_berserakan';
        } elseif (
            $dampak >= 3 ||
            $bau >= 3 ||
            $gangguan >= 3
        ) {
            $kategoriOtomatis = 'sampah_menumpuk';
        } else {
            $kategoriOtomatis = 'lainnya';
        }

        $validated['kategori_kondisi'] = $kategoriOtomatis;
        $jenisLaporan = $validated['jenis_laporan'] ?? 'tps';
        $isLuarTps = $jenisLaporan === 'luar_tps';
        $tps = $isLuarTps ? null : Tps::findOrFail($validated['id_tps']);
        if (!$isLuarTps) {
            if (filled($tps->alamat)) {
                $validated['lokasi'] = $tps->alamat;
            }
            if (is_numeric($tps->latitude) && is_numeric($tps->longitude)) {
                $validated['latitude'] = (float) $tps->latitude;
                $validated['longitude'] = (float) $tps->longitude;
            }
        }
        // 2. Validasi Anti-Fake GPS
            $isTerindikasiPalsu = false;

            $cekGps = $validasiService->validasiKeaslianGps(
                $user,
                (float) $validated['gps_latitude'],
                (float) $validated['gps_longitude'],
                isset($validated['akurasi_gps'])
                    ? (float) $validated['akurasi_gps']
                    : null
            );

            if (!$cekGps['valid']) {
                return back()->withInput()->withErrors([
                    'latitude' => $cekGps['pesan']
                ]);
            }

            $isTerindikasiPalsu = $cekGps['mencurigakan'];
    
        $pemetaanKecamatan = config('uptd.kecamatan', []);
        $kecamatan = $isLuarTps ? $validated['kecamatan'] : null;
        $idWilayah = $isLuarTps ? ($pemetaanKecamatan[$kecamatan] ?? null) : $tps->id_wilayah;
        if (!$idWilayah) {
            abort(422, 'Wilayah laporan tidak dapat ditentukan.');
        }
        $fotoTersimpan = [];
        $adaFotoBerulang = false;
        $modeSimpan = 'baru';
        $laporanTujuanId = null;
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
                $validasiService,
                $isTerindikasiPalsu,
                &$fotoTersimpan,
                &$adaFotoBerulang,
                &$modeSimpan,
                &$laporanTujuanId
            ) {
                $waktuLaporan = now();
                $bobotPrioritas = $validasiService->hitungBobotKategori($validated['kategori_kondisi']) + ($hasilUrgensi['skor_urgensi'] ?? 0);
                // 3. Cek duplikasi / laporan aktif di radius 30 meter
                $laporanTerdekat = null;
                if (filled($validated['latitude'] ?? null) && filled($validated['longitude'] ?? null)) {
                    $laporanTerdekat = $validasiService->cariLaporanTerdekat(
                        (float) $validated['latitude'],
                        (float) $validated['longitude'],
                        \App\Services\LaporanValidasiService::RADIUS_DUPLIKASI_METER,
                        $jenisLaporan,
                        $isLuarTps ? null : $tps->id
                    );
                }
                $fotoPertamaPath = null;
                if ($laporanTerdekat) {
                    // GABUNGKAN ke tiket laporan eksisting (misal beda sisi jalan kiri/kanan di titik sama)
                    $modeSimpan = 'digabung';
                    $laporan = $laporanTerdekat;
                    $laporanTujuanId = $laporan->id;
                    $laporan->increment('jumlah_keluhan');
                    $laporan->increment('skor_prioritas', $bobotPrioritas);
                    $laporan->riwayatStatuses()->create([
                        'id_pengguna' => Auth::id(),
                        'status_sebelumnya' => $laporan->status_laporan,
                        'status_baru' => $laporan->status_laporan,
                        'catatan' => 'Keluhan tambahan digabungkan dalam radius 30m ('.($validated['sisi_jalan'] ?? 'lokasi sekitar').'): '.$validated['kategori_kondisi'],
                        'waktu_perubahan' => $waktuLaporan,
                    ]);
                } else {
                    // BUAT tiket laporan baru
                    $laporan = Laporan::create([
                        'id_pengguna' => Auth::id(),
                        'jenis_laporan' => $jenisLaporan,
                        'id_tps' => $isLuarTps ? null : $tps->id,
                        'id_wilayah' => $idWilayah,
                        'kecamatan' => $kecamatan,
                        'id_supir' => null,
                        'id_armada' => null,
                        'tingkat_urgensi' => null,
                        'target_waktu' => null,
                        'instruksi_penanganan' => null,
                        'waktu_mulai' => null,
                        'kategori_kondisi' => $validated['kategori_kondisi'],
                        'lokasi' => $validated['lokasi'] ?? null,
                        'sisi_jalan' => $isLuarTps ? ($validated['sisi_jalan'] ?? null) : null,
                        'patokan_lokasi' => $isLuarTps ? ($validated['patokan_lokasi'] ?? null) : null,
                        'latitude' => $validated['latitude'] ?? null,
                        'longitude' => $validated['longitude'] ?? null,
                        'keterangan' => $validated['keterangan'] ?? '',
                        'waktu_pelaporan' => $waktuLaporan,
                        'status_laporan' => 'menunggu',
                        'jumlah_keluhan' => 1,
                        'skor_prioritas' => $bobotPrioritas,
                        'is_terindikasi_palsu' => $isTerindikasiPalsu,
                    ]);
                    $laporanTujuanId = $laporan->id;
                    $laporan->penilaianUrgensis()->create([
                        'jenis_penilaian' => 'masyarakat',
                        'id_penilai' => Auth::id(),
                        ...$nilai,
                        'skor_urgensi' => $hasilUrgensi['skor_urgensi'],
                        'rekomendasi_urgensi' => $hasilUrgensi['rekomendasi_urgensi'],
                        'catatan' => null,
                    ]);
                    $laporan->riwayatStatuses()->create([
                        'id_pengguna' => Auth::id(),
                        'status_sebelumnya' => null,
                        'status_baru' => 'menunggu',
                        'catatan' => 'Laporan baru dibuat oleh masyarakat dengan koordinat GPS dan menunggu pemeriksaan UPTD.',
                        'waktu_perubahan' => $waktuLaporan,
                    ]);
                }
                // Simpan foto & cek hash SHA-256
                $laporanIdsFotoBerulang = [];
                $penggunaIdsFotoBerulang = [];
                foreach ($request->file('foto', []) as $index => $foto) {
                    $hashFoto = hash_file('sha256', $foto->getRealPath());
                    if (!$isLuarTps) {
                        $fotoSebelumnya = FotoLaporan::where('hash_sha256', $hashFoto)
                        ->whereHas('laporan', function ($query) use ($tps, $laporan) {
                            $query->where('id_tps', $tps->id)
                            ->where('id', '!=', $laporan->id);
                        })
                        ->with('laporan:id,id_pengguna')
                        ->get();
                        foreach ($fotoSebelumnya as $fotoLama) {
                            if ($fotoLama->laporan) {
                                $laporanIdsFotoBerulang[$fotoLama->laporan->id] = true;
                                $penggunaIdsFotoBerulang[$fotoLama->laporan->id_pengguna] = true;
                            }
                        }
                    }
                    $path = $foto->store('foto-laporan', 'public');
                    $fotoTersimpan[] = $path;
                    if ($index === 0) {
                        $fotoPertamaPath = $path;
                    }
                    $laporan->fotoLaporans()->create([
                        'nama_file' => $foto->getClientOriginalName(),
                        'path_foto' => $path,
                        'hash_sha256' => $hashFoto,
                    ]);
                }

                LaporanKeluhan::create([
                    'id_laporan' => $laporan->id,
                    'id_pengguna' => Auth::id(),
                    'kategori_kondisi' => $validated['kategori_kondisi'],
                    'sisi_jalan' => $isLuarTps ? ($validated['sisi_jalan'] ?? null) : null,
                    'patokan_lokasi' => $isLuarTps ? ($validated['patokan_lokasi'] ?? null) : null,
                    'keterangan' => $validated['keterangan'] ?? '',
                    'foto_bukti' => $fotoPertamaPath,
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'akurasi_gps' => $validated['akurasi_gps'] ?? null,
                    'gps_latitude' => $validated['gps_latitude'] ?? null,
                    'gps_longitude' => $validated['gps_longitude'] ?? null,
                ]);
                if (!$isLuarTps && count($laporanIdsFotoBerulang) > 0) {
                    $idPenggunaTerkait = array_keys($penggunaIdsFotoBerulang);
                    $idPenggunaTerkait[] = (int) Auth::id();
                    $periodeMulaiFoto = Laporan::whereIn('id', array_keys($laporanIdsFotoBerulang))->min('waktu_pelaporan');
                    DeteksiSpam::create([
                        'id_laporan' => $laporan->id,
                        'id_tps' => $tps->id,
                        'id_pengguna' => Auth::id(),
                        'jenis_deteksi' => 'foto_berulang',
                        'jumlah_laporan' => count($laporanIdsFotoBerulang) + 1,
                        'jumlah_pengguna' => count(array_unique($idPenggunaTerkait)),
                        'periode_mulai' => $periodeMulaiFoto ?? $waktuLaporan,
                        'periode_selesai' => $waktuLaporan,
                        'status_peninjauan' => 'perlu_ditinjau',
                    ]);
                    $adaFotoBerulang = true;
                }
                if (!$isLuarTps) {
                    $tps->last_reported_at = $waktuLaporan;
                    if ($tps->status === 'bersih' && strtolower($validated['kategori_kondisi']) !== 'bersih') {
                        $tps->status = 'terlapor';
                    }
                    $tps->save();
                }
            });
        } catch (\Throwable $e) {
            foreach ($fotoTersimpan as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }
        $pesanSukses = $modeSimpan === 'digabung'
        ? 'Sudah ada laporan aktif di radius 30 meter dari titik ini. Keluhan Anda berhasil disatukan ke laporan #'.$laporanTujuanId.' agar ditangani sekaligus.'
        : ($adaFotoBerulang
        ? 'Laporan berhasil dikirim dan memerlukan pemeriksaan tambahan karena ditemukan foto identik.'
        : 'Laporan berhasil dikirim dengan koordinat GPS.');

        return redirect()
        ->route('masyarakat.laporan.show', $laporanTujuanId)
        ->with('success', $pesanSukses);
    }

    public function show(Laporan $laporan)
    {
        $tergabung = $laporan->keluhans()->where('id_pengguna', auth()->id())->exists();
        abort_unless(
            (int) $laporan->id_pengguna === (int) auth()->id() || $tergabung,
            403
        );
        $laporan->load([
            'tps',
            'fotoLaporans',
            'riwayatStatuses',
            'buktiPenanganans.supir',
            'keluhans.pengguna',
            'bandings',
        ]);

        return view('masyarakat.laporan.show', compact('laporan'));
    }
}
