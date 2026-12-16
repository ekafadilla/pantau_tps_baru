<?php

namespace Database\Seeders;

use App\Models\Tps;
use Illuminate\Database\Seeder;
use RuntimeException;

class TpsDummy31KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKecamatan = config('uptd.daftar_kecamatan', []);
        $pemetaanUptd = config('uptd.kecamatan', []);

        $ditambahkan = 0;
        $dilewati = 0;

        foreach ($daftarKecamatan as $index => $kecamatan) {
            if (!isset($pemetaanUptd[$kecamatan])) {
                throw new RuntimeException(
                    "Pemetaan UPTD untuk {$kecamatan} belum tersedia."
                );
            }

            for ($nomor = 1; $nomor <= 2; $nomor++) {
                $namaTps = "TPS Dummy {$nomor} - {$kecamatan}";

                if (Tps::where('nama_tps', $namaTps)->exists()) {
                    $dilewati++;
                    continue;
                }

                // Koordinat simulasi di sekitar pusat Kabupaten Indramayu.
                // Bukan koordinat lokasi TPS sebenarnya.
                $latitude = -6.326000 + ($index * 0.000150)
                    + ($nomor * 0.000040);

                $longitude = 108.320000 + ($index * 0.000120)
                    + ($nomor * 0.000040);

                Tps::create([
                    'id_wilayah' => $pemetaanUptd[$kecamatan],
                    'nama_tps' => $namaTps,
                    'kecamatan' => $kecamatan,
                    'alamat' => "Alamat Simulasi TPS Dummy {$nomor}, "
                        . "Kecamatan {$kecamatan}, "
                        . "Kabupaten Indramayu, Jawa Barat",
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'keterangan' => '[DATA DUMMY - BUKAN TPS RESMI] '
                        . 'Alamat dan koordinat hanya untuk pengujian autofill.',
                ]);

                $ditambahkan++;
            }
        }

        $this->command->info("TPS dummy ditambahkan: {$ditambahkan}");
        $this->command->info("TPS dilewati: {$dilewati}");
    }
}
