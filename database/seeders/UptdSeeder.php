<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UptdSeeder extends Seeder
{
    public function run(): void
    {
        $uptds = [
            ['name' => 'UPTD Kebersihan Indramayu', 'email' => 'uptd.indramayu@pantautps.test'],
            ['name' => 'UPTD Kebersihan Jatibarang', 'email' => 'uptd.jatibarang@pantautps.test'],
            ['name' => 'UPTD Kebersihan Karangampel', 'email' => 'uptd.karangampel@pantautps.test'],
            ['name' => 'UPTD Kebersihan Losarang', 'email' => 'uptd.losarang@pantautps.test'],
            ['name' => 'UPTD Kebersihan Kandanghaur', 'email' => 'uptd.kandanghaur@pantautps.test'],
            ['name' => 'UPTD Kebersihan Haurgeulis', 'email' => 'uptd.haurgeulis@pantautps.test'],
            ['name' => 'UPTD Pengelolaan Sampah', 'email' => 'uptd.pengelolaansampah@pantautps.test'],
        ];

        foreach ($uptds as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('uptd123'),
                    'role' => 'uptd',
                ]
            );
        }

        $this->command->info('7 akun UPTD berhasil diproses!');
    }
}