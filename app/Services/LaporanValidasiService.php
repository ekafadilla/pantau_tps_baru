<?php

namespace App\Services;

use App\Models\Laporan;
use App\Models\LaporanKeluhan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanValidasiService
{
    public const RADIUS_DUPLIKASI_METER = 30;

    // Batas Koordinat Geografis (Bounding Box) Kabupaten Indramayu
    public const INDRAMAYU_MIN_LAT = -6.6800;
    public const INDRAMAYU_MAX_LAT = -6.2000;
    public const INDRAMAYU_MIN_LNG = 107.8500;
    public const INDRAMAYU_MAX_LNG = 108.6000;

    /**
     * 1. Cek apakah user layak melapor (Anti-Spam & Sanksi Fake Report)
     */
    public function cekKelayakanPelapor(User $user): array
    {
        if ($user->suspended_until && Carbon::now()->lt($user->suspended_until)) {
            return [
                'boleh' => false,
                'pesan' => 'Akun Anda dibekukan hingga ' . $user->suspended_until->format('d M Y H:i') . ' karena pelanggaran laporan palsu.',
            ];
        }

        if ($user->skor_kredibilitas < 40) {
            return [
                'boleh' => false,
                'pesan' => 'Skor kredibilitas akun Anda terlalu rendah (' . $user->skor_kredibilitas . '/100) untuk mengirim laporan.',
            ];
        }

        $jumlahHariIni = LaporanKeluhan::where('id_pengguna', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();

        if ($jumlahHariIni >= 3) {
            return [
                'boleh' => false,
                'pesan' => 'Batas maksimal pengiriman keluhan harian (3 kali/hari) telah tercapai.',
            ];
        }

        return ['boleh' => true, 'pesan' => 'OK'];
    }

    /**
     * 2. Geofencing: Pastikan koordinat berada di dalam wilayah Kabupaten Indramayu
     */
    public function cekDalamWilayahIndramayu(float $lat, float $lng): bool
    {
        return app(WilayahIndramayuService::class)
            ->beradaDiIndramayu($lat, $lng);
    }

    /**
     * 3. Hitung jarak antara 2 titik koordinat dalam meter (Rumus Haversine)
     */
    public function hitungJarakMeter(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    /**
     * 4. Deteksi Fake GPS (Akurasi tidak wajar & Impossible Travel / Lompatan Lokasi)
     */
    public function validasiKeaslianGps(User $user, float $lat, float $lng, ?float $akurasiGps): array
    {
        // A. Cek Geofencing Indramayu (Menangkal pelapor luar kota / luar negeri)
        if (!$this->cekDalamWilayahIndramayu($lat, $lng)) {
            return [
                'valid' => false,
                'mencurigakan' => true,
                'pesan' => 'Lokasi GPS Anda terdeteksi berada di luar wilayah layanan Kabupaten Indramayu.',
            ];
        }

        // B. Cek lompatan lokasi tidak masuk akal (Impossible Travel)
        $keluhanTerakhir = LaporanKeluhan::where('id_pengguna', $user->id)
            ->whereNotNull('gps_latitude')
            ->whereNotNull('gps_longitude')
            ->latest('created_at')
            ->first();

        if ($keluhanTerakhir) {
            $selisihDetik = max(1, Carbon::now()->diffInSeconds($keluhanTerakhir->created_at));

            $jarakMeter = $this->hitungJarakMeter(
                (float) $keluhanTerakhir->gps_latitude,
                (float) $keluhanTerakhir->gps_longitude,
                $lat,
                $lng
            );

            // Kecepatan dalam km/jam
            $kecepatanKmh = ($jarakMeter / 1000) / ($selisihDetik / 3600);

            if ($jarakMeter > 500 && $kecepatanKmh > 120) {
                return [
                    'valid' => false,
                    'mencurigakan' => true,
                    'pesan' => 'Sistem mendeteksi perpindahan lokasi GPS yang tidak wajar (terindikasi Fake GPS).',
                ];
            }
        }

        // C. Cek anomali akurasi GPS (Mock location sering bernilai 0 / tepat bulat 1.0 atau > 150m)
        $mencurigakan = ($akurasiGps === null || $akurasiGps <= 1.0 || $akurasiGps > 150.0);

        return [
            'valid' => true,
            'mencurigakan' => $mencurigakan,
            'pesan' => 'OK',
        ];
    }

    /**
     * 5. Cari laporan aktif terdekat dalam radius 30 meter
     */
    
    
    public function cariLaporanTerdekat(
        float $lat,
        float $lng,
        int $radiusMeter = self::RADIUS_DUPLIKASI_METER,
        ?string $jenisLaporan = null,
        ?int $idTps = null
    ): ?Laporan {
        return Laporan::selectRaw("
                *,
                (6371000 * acos(
                    cos(radians(?)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) * sin(radians(latitude))
                )) AS jarak_meter
            ", [$lat, $lng, $lat])
            ->whereNotIn('status_laporan', ['selesai', 'ditolak'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($jenisLaporan !== null, function ($query) use ($jenisLaporan) {
                $query->where('jenis_laporan', $jenisLaporan);
            })
            ->when($jenisLaporan === 'tps' && $idTps !== null, function ($query) use ($idTps) {
                $query->where('id_tps', $idTps);
            })
            ->having('jarak_meter', '<=', $radiusMeter)
            ->orderBy('jarak_meter', 'asc')
            ->first();
    }



    /**
     * 6. Hitung bobot skor prioritas berdasarkan kategori kondisi
     */
    public function hitungBobotKategori(string $kategori): int
    {
        $kategoriLower = strtolower($kategori);

        if (str_contains($kategoriLower, 'jalan') || str_contains($kategoriLower, 'drainase') || str_contains($kategoriLower, 'genang')) {
            return 25;
        }

        if (str_contains($kategoriLower, 'bau') || str_contains($kategoriLower, 'penuh') || str_contains($kategoriLower, 'meluber')) {
            return 15;
        }

        return 10;
    }

    /**
     * 7. Proses utama simpan laporan baru atau gabung ke laporan radius 30m
     */
    public function prosesSimpanLaporan(array $data, User $user): array
    {
        $cekUser = $this->cekKelayakanPelapor($user);
        if (!$cekUser['boleh']) {
            return ['sukses' => false, 'pesan' => $cekUser['pesan']];
        }

        if (empty($data['latitude']) || empty($data['longitude'])) {
            return ['sukses' => false, 'pesan' => 'Koordinat GPS wajib diaktifkan untuk mengirim laporan.'];
        }

        $lat = (float) $data['latitude'];
        $lng = (float) $data['longitude'];
        $akurasi = isset($data['akurasi_gps']) ? (float) $data['akurasi_gps'] : null;

        $cekGps = $this->validasiKeaslianGps($user, $lat, $lng, $akurasi);
        if (!$cekGps['valid']) {
            return ['sukses' => false, 'pesan' => $cekGps['pesan']];
        }

        return DB::transaction(function () use ($data, $user, $lat, $lng, $akurasi, $cekGps) {
            $bobotBaru = $this->hitungBobotKategori($data['kategori_kondisi']);
            $laporanEksisting = $this->cariLaporanTerdekat($lat, $lng);

            // Gabungkan ke tiket laporan aktif jika dalam radius 30 meter
            if ($laporanEksisting) {
                LaporanKeluhan::create([
                    'id_laporan'       => $laporanEksisting->id,
                    'id_pengguna'      => $user->id,
                    'kategori_kondisi' => $data['kategori_kondisi'],
                    'sisi_jalan'       => $data['sisi_jalan'] ?? null,
                    'patokan_lokasi'   => $data['patokan_lokasi'] ?? null,
                    'keterangan'       => $data['keterangan'],
                    'foto_bukti'       => $data['foto_bukti'] ?? null,
                    'latitude'         => $lat,
                    'longitude'        => $lng,
                    'akurasi_gps'      => $akurasi,
                ]);

                $laporanEksisting->increment('jumlah_keluhan');
                $laporanEksisting->increment('skor_prioritas', $bobotBaru);

                if ($cekGps['mencurigakan']) {
                    $laporanEksisting->update(['is_terindikasi_palsu' => true]);
                }

                return [
                    'sukses'  => true,
                    'mode'    => 'digabung',
                    'laporan' => $laporanEksisting->fresh(),
                    'pesan'   => 'Keluhan Anda disatukan ke laporan aktif di lokasi yang sama (ID #' . $laporanEksisting->id . ') agar tim armada menangani seluruh keluhan sekaligus.',
                ];
            }

            // Buat tiket laporan baru
            $laporanBaru = Laporan::create([
                'id_pengguna'          => $user->id,
                'jenis_laporan'        => $data['jenis_laporan'] ?? 'tps_liar',
                'id_tps'               => $data['id_tps'] ?? null,
                'id_wilayah'           => $data['id_wilayah'] ?? null,
                'kecamatan'            => $data['kecamatan'] ?? null,
                'kategori_kondisi'     => $data['kategori_kondisi'],
                'lokasi'               => $data['lokasi'] ?? null,
                'sisi_jalan'           => $data['sisi_jalan'] ?? null,
                'patokan_lokasi'       => $data['patokan_lokasi'] ?? null,
                'latitude'             => $lat,
                'longitude'            => $lng,
                'keterangan'           => $data['keterangan'],
                'status_laporan'       => 'menunggu',
                'jumlah_keluhan'       => 1,
                'skor_prioritas'       => $bobotBaru,
                'is_terindikasi_palsu' => $cekGps['mencurigakan'],
            ]);

            LaporanKeluhan::create([
                'id_laporan'       => $laporanBaru->id,
                'id_pengguna'      => $user->id,
                'kategori_kondisi' => $data['kategori_kondisi'],
                'sisi_jalan'       => $data['sisi_jalan'] ?? null,
                'patokan_lokasi'   => $data['patokan_lokasi'] ?? null,
'keterangan'       => $data['keterangan'],
'foto_bukti'       => $data['foto_bukti'] ?? null,
'latitude'         => $lat,
'longitude'        => $lng,
'akurasi_gps'      => $akurasi,
]);
return [
'sukses'  => true,
'mode'    => 'baru',
'laporan' => $laporanBaru,
'pesan'   => 'Laporan baru berhasil dikirim dan masuk ke antrean penanganan.',
];
});
}
/**
* 8. Beri penalti otomatis jika laporan ditolak admin karena palsu/iseng
*/
public function beriPenaltiFakeReport(Laporan $laporan): void
{
$pelapor = User::find($laporan->id_pengguna);
if (!$pelapor) {
return;
}
$skorBaru = max(0, $pelapor->skor_kredibilitas - 30);
$updateData = ['skor_kredibilitas' => $skorBaru];
if ($skorBaru < 40) {
$updateData['suspended_until'] = Carbon::now()->addDays(7);
}
$pelapor->update($updateData);
}
}
