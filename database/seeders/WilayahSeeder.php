<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $daftarWilayah = [
            [
                'nama_wilayah' => 'UPTD Pengelolaan Sampah (Pusat / Kelas A)',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah pusat.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Indramayu',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Indramayu.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Jatibarang',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Jatibarang.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Karangampel',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Karangampel.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Losarang',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Losarang.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Kandanghaur',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Kandanghaur.',
            ],
            [
                'nama_wilayah' => 'UPTD Kebersihan Haurgeulis',
                'keterangan' => 'Unit kerja DLH Kabupaten Indramayu wilayah Haurgeulis.',
            ],
        ];

        foreach ($daftarWilayah as $data) {
            Wilayah::updateOrCreate(
                ['nama_wilayah' => $data['nama_wilayah']],
                ['keterangan' => $data['keterangan']]
            );
        }

        $this->command?->info('7 data wilayah resmi UPTD Indramayu berhasil diproses.');
    }
}
