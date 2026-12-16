<?php

namespace Tests\Feature;

use App\Models\AktivitasAdmin;
use App\Models\Armada;
use App\Models\DeteksiSpam;
use App\Models\Laporan;
use App\Models\LaporanBanding;
use App\Models\LaporanKeluhan;
use App\Models\Tps;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\WilayahSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminFiturTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->siapkanSkemaTest();
    }

    private function siapkanSkemaTest(): void
    {
        $schema = Schema::connection('sqlite');

        $tables = [
            'aktivitas_admins',
            'deteksi_spams',
            'laporan_bandings',
            'laporan_keluhans',
            'penilaian_urgensi',
            'bukti_penanganans',
            'riwayat_statuses',
            'foto_laporans',
            'laporans',
            'supir_tps',
            'armadas',
            'tps',
            'pengaturan_landing_pages',
            'users',
            'wilayahs',
        ];

        foreach ($tables as $table) {
            $schema->dropIfExists($table);
        }

        $schema->create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wilayah')->unique();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        $schema->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('skor_kredibilitas')->default(100);
            $table->timestamp('suspended_until')->nullable();
            $table->string('role')->default('masyarakat');
            $table->foreignId('id_wilayah')->nullable();
            $table->string('status_kehadiran')->default('tersedia');
            $table->text('keterangan_kehadiran')->nullable();
            $table->boolean('is_spammer')->default(false);
            $table->unsignedInteger('spam_score')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        $schema->create('tps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_wilayah');
            $table->string('nama_tps');
            $table->string('lokasi')->nullable();
            $table->text('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('bersih');
            $table->timestamp('last_cleaned_at')->nullable();
            $table->timestamp('last_reported_at')->nullable();
            $table->timestamps();
        });

        $schema->create('supir_tps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_supir');
            $table->foreignId('id_tps');
            $table->string('rute', 150)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        $schema->create('armadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_wilayah');
            $table->string('kode_armada')->unique();
            $table->string('jenis_armada')->nullable();
            $table->string('nomor_polisi')->nullable();
            $table->string('status_armada')->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        $schema->create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna');
            $table->string('jenis_laporan')->nullable();
            $table->foreignId('id_tps')->nullable();
            $table->foreignId('id_wilayah')->nullable();
            $table->string('kecamatan')->nullable();
            $table->foreignId('id_supir')->nullable();
            $table->foreignId('id_armada')->nullable();
            $table->string('kategori_kondisi');
            $table->text('lokasi')->nullable();
            $table->string('sisi_jalan', 30)->nullable();
            $table->string('patokan_lokasi', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('keterangan');
            $table->timestamp('waktu_pelaporan')->nullable();
            $table->string('status_laporan')->default('menunggu');
            $table->unsignedInteger('jumlah_keluhan')->default(1);
            $table->integer('skor_prioritas')->default(10);
            $table->unsignedInteger('jumlah_followup')->default(0);
            $table->timestamp('terakhir_followup_at')->nullable();
            $table->boolean('is_terindikasi_palsu')->default(false);
            $table->string('tingkat_urgensi')->nullable();
            $table->timestamp('target_waktu')->nullable();
            $table->text('instruksi_penanganan')->nullable();
            $table->uuid('id_batch_penugasan')->nullable();
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_kirim_pemeriksaan')->nullable();
            $table->timestamps();
        });

        $schema->create('foto_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->string('nama_file');
            $table->string('path_foto');
            $table->string('hash_sha256', 64)->nullable();
            $table->timestamps();
        });

        $schema->create('riwayat_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->foreignId('id_pengguna')->nullable();
            $table->string('status_sebelumnya')->nullable();
            $table->string('status_baru');
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_perubahan')->nullable();
            $table->timestamps();
        });

        $schema->create('bukti_penanganans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->foreignId('id_supir');
            $table->string('foto_path');
            $table->text('keterangan');
            $table->timestamp('waktu_pengiriman')->nullable();
            $table->timestamps();
        });

        $schema->create('penilaian_urgensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->string('jenis_penilaian', 20);
            $table->foreignId('id_penilai')->nullable();
            $table->unsignedTinyInteger('kepenuhan_tps');
            $table->unsignedTinyInteger('sampah_meluber');
            $table->unsignedTinyInteger('dampak_lingkungan');
            $table->unsignedTinyInteger('bau_hama');
            $table->unsignedTinyInteger('gangguan_masyarakat');
            $table->decimal('skor_urgensi', 5, 2);
            $table->string('rekomendasi_urgensi', 20);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        $schema->create('laporan_keluhans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->foreignId('id_pengguna');
            $table->string('kategori_kondisi', 255);
            $table->string('sisi_jalan', 30)->nullable();
            $table->string('patokan_lokasi', 255)->nullable();
            $table->text('keterangan');
            $table->string('foto_bukti', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('akurasi_gps', 8, 2)->nullable();
            $table->timestamps();
        });

        $schema->create('laporan_bandings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->foreignId('id_pengguna');
            $table->string('jenis_banding');
            $table->text('alasan_banding');
            $table->string('foto_bukti_banding', 255);
            $table->string('status_banding')->default('menunggu');
            $table->text('tanggapan_admin')->nullable();
            $table->foreignId('ditinjau_oleh')->nullable();
            $table->timestamp('waktu_tinjau')->nullable();
            $table->timestamps();
        });

        $schema->create('deteksi_spams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->nullable();
            $table->foreignId('id_tps');
            $table->foreignId('id_pengguna')->nullable();
            $table->string('jenis_deteksi', 50);
            $table->unsignedInteger('jumlah_laporan')->default(1);
            $table->unsignedInteger('jumlah_pengguna')->default(1);
            $table->timestamp('periode_mulai')->nullable();
            $table->timestamp('periode_selesai')->nullable();
            $table->string('status_peninjauan', 30)->default('perlu_ditinjau');
            $table->text('catatan_admin')->nullable();
            $table->text('catatan_uptd')->nullable();
            $table->timestamps();
        });

        $schema->create('pengaturan_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });

        $schema->create('aktivitas_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->nullable();
            $table->string('aktivitas');
            $table->string('metode')->nullable();
            $table->string('url')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Admin DLH',
            'email' => 'admin.' . uniqid() . '@test.local',
            'password' => 'Kopi12345',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    private function buatMasyarakat(): User
    {
        return User::create([
            'name' => 'Warga ' . uniqid(),
            'email' => 'warga.' . uniqid() . '@test.local',
            'password' => 'Kopi12345',
            'role' => 'masyarakat',
            'email_verified_at' => now(),
        ]);
    }

    public function test_wilayah_seeder_membuat_tujuh_wilayah_uptd(): void
    {
        $this->seed(WilayahSeeder::class);

        $this->assertEquals(7, Wilayah::count());
        $this->assertDatabaseHas('wilayahs', ['nama_wilayah' => 'UPTD Pengelolaan Sampah (Pusat / Kelas A)']);
        $this->assertDatabaseHas('wilayahs', ['nama_wilayah' => 'UPTD Kebersihan Indramayu']);
        $this->assertDatabaseHas('wilayahs', ['nama_wilayah' => 'UPTD Kebersihan Haurgeulis']);
    }

    public function test_admin_bisa_akses_dashboard_rekap_dan_aktivitas(): void
    {
        $admin = $this->buatAdmin();
        $wilayah = Wilayah::create(['nama_wilayah' => 'UPTD Kebersihan Indramayu']);
        $tps = Tps::create([
            'id_wilayah' => $wilayah->id,
            'nama_tps' => 'TPS Pasar Baru',
            'alamat' => 'Jl. Sudirman',
        ]);
        Laporan::create([
            'id_pengguna' => $this->buatMasyarakat()->id,
            'id_tps' => $tps->id,
            'kategori_kondisi' => 'tps_penuh',
            'keterangan' => 'Penuh',
            'waktu_pelaporan' => now(),
            'status_laporan' => 'menunggu_pemeriksaan',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Sedang Diproses');
        $this->actingAs($admin)->get('/admin/rekap')->assertOk()->assertSee('UPTD Kebersihan Indramayu');
        $this->actingAs($admin)->get('/admin/rekap/export-pdf')->assertOk()->assertSee('REKAPITULASI LAPORAN KONDISI TPS');
        $this->actingAs($admin)->get('/admin/rekap/export-excel')->assertOk();
        $this->actingAs($admin)->get('/admin/aktivitas')->assertOk();
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk()->assertSee('Status Akun');
    }

    public function test_non_admin_ditolak_dari_halaman_aktivitas_dan_rekap(): void
    {
        $warga = $this->buatMasyarakat();

        $this->actingAs($warga)->get('/admin/aktivitas')->assertForbidden();
        $this->actingAs($warga)->get('/admin/rekap')->assertForbidden();
        $this->actingAs($warga)->get('/admin/rekap/export-excel')->assertForbidden();
        $this->actingAs($warga)->get('/admin/rekap/export-pdf')->assertForbidden();
    }

    public function test_admin_crud_wilayah_dan_catat_aktivitas_otomatis(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post('/admin/wilayah', [
                'nama_wilayah' => 'UPTD Uji Coba',
                'keterangan' => 'Wilayah pengujian',
            ])
            ->assertRedirect(route('admin.wilayah.index'));

        $this->assertDatabaseHas('wilayahs', ['nama_wilayah' => 'UPTD Uji Coba']);
        $this->assertDatabaseHas('aktivitas_admins', [
            'id_admin' => $admin->id,
            'metode' => 'POST',
            'aktivitas' => 'Menambah data wilayah',
        ]);

        $wilayah = Wilayah::where('nama_wilayah', 'UPTD Uji Coba')->firstOrFail();

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->put('/admin/wilayah/' . $wilayah->id, [
                'nama_wilayah' => 'UPTD Uji Diubah',
                'keterangan' => 'Diubah',
            ])
            ->assertRedirect(route('admin.wilayah.index'));

        $this->assertDatabaseHas('wilayahs', ['nama_wilayah' => 'UPTD Uji Diubah']);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->delete('/admin/wilayah/' . $wilayah->id)
            ->assertRedirect(route('admin.wilayah.index'));

        $this->assertDatabaseMissing('wilayahs', ['id' => $wilayah->id]);
    }

    public function test_admin_detail_laporan_tampilkan_keluhan_dan_banding(): void
    {
        $admin = $this->buatAdmin();
        $warga = $this->buatMasyarakat();
        $wilayah = Wilayah::create(['nama_wilayah' => 'UPTD Jatibarang']);
        $tps = Tps::create([
            'id_wilayah' => $wilayah->id,
            'nama_tps' => 'TPS Jatibarang',
            'alamat' => 'Pasar Jatibarang',
        ]);
        $armada = Armada::create([
            'id_wilayah' => $wilayah->id,
            'kode_armada' => 'ARM-99',
            'jenis_armada' => 'Dump Truck',
            'nomor_polisi' => 'E 9999 XX',
            'status_armada' => 'tersedia',
        ]);
        $laporan = Laporan::create([
            'id_pengguna' => $warga->id,
            'id_tps' => $tps->id,
            'id_armada' => $armada->id,
            'kategori_kondisi' => 'tps_penuh',
            'lokasi' => 'Depan pasar',
            'sisi_jalan' => 'timur',
            'patokan_lokasi' => 'Dekat pos satpam',
            'keterangan' => 'Meluber parah',
            'waktu_pelaporan' => now(),
            'status_laporan' => 'ditolak',
            'jumlah_keluhan' => 2,
            'skor_prioritas' => 85,
            'jumlah_followup' => 1,
            'terakhir_followup_at' => now(),
        ]);

        LaporanKeluhan::create([
            'id_laporan' => $laporan->id,
            'id_pengguna' => $this->buatMasyarakat()->id,
            'kategori_kondisi' => 'sampah_berserakan',
            'keterangan' => 'Ikut melaporkan kondisi serupa.',
        ]);

        LaporanBanding::create([
            'id_laporan' => $laporan->id,
            'id_pengguna' => $warga->id,
            'jenis_banding' => 'penolakan',
            'alasan_banding' => 'Sampah masih menumpuk di sisi timur jalan.',
            'foto_bukti_banding' => 'foto-banding/contoh.jpg',
            'status_banding' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.show', $laporan->id))
            ->assertOk()
            ->assertSee('Ikut melaporkan kondisi serupa.')
            ->assertSee('Sampah masih menumpuk di sisi timur jalan.')
            ->assertSee('Skor Prioritas: 85')
            ->assertSee('Dekat pos satpam');
    }

    public function test_admin_bisa_lihat_detail_tps_dan_kelola_spam(): void
    {
        $admin = $this->buatAdmin();
        $warga = $this->buatMasyarakat();
        $warga->forceFill(['is_spammer' => true, 'spam_score' => 3])->save();

        $wilayah = Wilayah::create(['nama_wilayah' => 'UPTD Karangampel']);
        $tps = Tps::create([
            'id_wilayah' => $wilayah->id,
            'nama_tps' => 'TPS Karangampel',
            'alamat' => 'Jl. Raya Karangampel',
            'latitude' => -6.46,
            'longitude' => 108.45,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tps.show', $tps->id))
            ->assertOk()
            ->assertSee('TPS Karangampel')
            ->assertSee('Supir Terdaftar pada TPS Ini');

        $deteksi = DeteksiSpam::create([
            'id_tps' => $tps->id,
            'id_pengguna' => $warga->id,
            'jenis_deteksi' => 'laporan_berulang',
            'jumlah_laporan' => 4,
            'jumlah_pengguna' => 1,
            'status_peninjauan' => 'perlu_ditinjau',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.spam.index', ['status_peninjauan' => 'perlu_ditinjau']))
            ->assertOk()
            ->assertSee('TPS Karangampel')
            ->assertSee('Reset Status Spam');

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post(route('admin.spam.review', $deteksi->id), [
                'status_peninjauan' => 'bukan_spam',
                'catatan_admin' => 'Laporan valid.',
            ])
            ->assertRedirect(route('admin.spam.index'));

        $this->assertDatabaseHas('deteksi_spams', [
            'id' => $deteksi->id,
            'status_peninjauan' => 'bukan_spam',
        ]);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post(route('admin.spam.reset', $warga->id))
            ->assertRedirect();

        $this->assertFalse((bool) $warga->fresh()->is_spammer);
        $this->assertEquals(0, (int) $warga->fresh()->spam_score);
        $this->assertGreaterThan(0, AktivitasAdmin::count());
    }
}
