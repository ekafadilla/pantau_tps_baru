<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataOperasionalSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $wilayah = [
                2 => ['nama' => 'Indramayu', 'email' => 'uptd.indramayu@example.test', 'kode' => 'IND'],
                3 => ['nama' => 'Jatibarang', 'email' => 'uptd.jatibarang@pantautps.test', 'kode' => 'JTB'],
                4 => ['nama' => 'Karangampel', 'email' => 'uptd.karangampel@pantautps.test', 'kode' => 'KRA'],
                5 => ['nama' => 'Losarang', 'email' => 'uptd.losarang@pantautps.test', 'kode' => 'LOS'],
                6 => ['nama' => 'Kandanghaur', 'email' => 'uptd.kandanghaur@pantautps.test', 'kode' => 'KDH'],
                7 => ['nama' => 'Haurgeulis', 'email' => 'uptd.haurgeulis@pantautps.test', 'kode' => 'HRG'],
            ];

            // Akun UPTD. Password akun lama tidak diubah.
            foreach ($wilayah as $idWilayah => $data) {
                $akun = User::firstOrNew(['email' => $data['email']]);

                if (!$akun->exists) {
                    $akun->password = Hash::make('Uptd123!');
                }

                $akun->name = 'UPTD Kebersihan ' . $data['nama'];
                $akun->role = 'uptd';
                $akun->id_wilayah = $idWilayah;
                $akun->email_verified_at = $akun->email_verified_at ?? now();
                $akun->save();
            }

            // Hubungkan supir lama Indramayu tanpa mengubah status kehadirannya.
            User::where('email', 'supir.tps@example.test')
                ->where('role', 'supir')
                ->update([
                    'id_wilayah' => 2,
                    'updated_at' => now(),
                ]);

            // Tiga akun supir simulasi per UPTD.
            $namaSupir = [
                'Andi Pratama', 'Budi Santoso', 'Candra Wijaya',
                'Dedi Kurniawan', 'Eko Saputra', 'Fajar Hidayat',
                'Gilang Ramadhan', 'Hendra Setiawan', 'Irfan Maulana',
                'Joko Firmansyah', 'Kurniawan Putra', 'Lukman Hakim',
                'Maman Suherman', 'Nanda Permana', 'Rizky Firmansyah',
                'Sandi Nugraha', 'Taufik Hidayat', 'Wahyu Setiawan',
            ];

            $indexNama = 0;

            foreach ($wilayah as $idWilayah => $data) {
                for ($i = 1; $i <= 3; $i++) {
                    $email = 'supir.' . strtolower($data['kode']) . '.'
                        . str_pad($i, 2, '0', STR_PAD_LEFT)
                        . '@pantautps.test';

                    User::firstOrCreate(
                        ['email' => $email],
                        [
                            'name' => $namaSupir[$indexNama],
                            'password' => Hash::make('Supir123!'),
                            'role' => 'supir',
                            'id_wilayah' => $idWilayah,
                            'email_verified_at' => now(),
                            'keterangan_kehadiran' => 'AKUN SIMULASI SUPIR',
                        ]
                    );

                    $indexNama++;
                }
            }

            // Armada simulasi. Armada lama tidak diubah status atau keterangannya.
            foreach ($wilayah as $idWilayah => $data) {
                $daftarArmada = [
                    [
                        'kode_armada' => 'DEMO-' . $data['kode'] . '-001',
                        'jenis_armada' => 'Truk Sampah (Simulasi)',
                    ],
                    [
                        'kode_armada' => 'DEMO-' . $data['kode'] . '-002',
                        'jenis_armada' => 'Pick Up Sampah (Simulasi)',
                    ],
                ];

                foreach ($daftarArmada as $item) {
                    $sudahAda = DB::table('armadas')
                        ->where('kode_armada', $item['kode_armada'])
                        ->exists();

                    if (!$sudahAda) {
                        DB::table('armadas')->insert([
                            'id_wilayah' => $idWilayah,
                            'kode_armada' => $item['kode_armada'],
                            'jenis_armada' => $item['jenis_armada'],
                            'nomor_polisi' => null,
                            'status_armada' => 'tersedia',
                            'keterangan' => 'DATA SIMULASI - Bukan kendaraan resmi DLH.',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        });

        $this->command->info('Data operasional enam UPTD berhasil diproses.');
    }
}