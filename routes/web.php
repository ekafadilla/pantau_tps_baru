<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAktivitasController;
use App\Http\Controllers\AdminSpamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiSupirController;
use App\Http\Controllers\SupirTugasController;
use App\Http\Controllers\UptdLaporanController;
use App\Http\Controllers\UptdPenugasanController;
use App\Http\Controllers\UptdPengaturanController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/dashboard', [AdminController::class, 'index']);

// Halaman utama
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Data realtime untuk landing page (di-polling oleh JavaScript)
Route::get('/api/landing/tps', [LandingController::class, 'data'])
    ->middleware('throttle:60,1')
    ->name('landing.data');

// SOPIRR
Route::middleware('auth')->group(function () {
    Route::get('/peta-supir', [LokasiSupirController::class, 'daftar'])
        ->name('peta.supir');

    // INI BUAT GPS
    Route::post('/supir/lokasi', [LokasiSupirController::class, 'simpan'])
        ->name('supir.lokasi.simpan');

    Route::get('/supir/riwayat', [SupirTugasController::class, 'riwayat'])
        ->name('supir.riwayat');
});

// Login dan register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:daftar')->name('register.store');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('google.callback');
});
// Data lokasi supir untuk peta Admin dan UPTD
Route::middleware('auth')->group(function () {
    Route::get('/peta-supir', [LokasiSupirController::class, 'daftar'])
        ->name('peta.supir');
});

// Dashboard dan fitur setelah login
Route::middleware('auth')->group(function () {
    Route::get('/uptd/laporan', [UptdLaporanController::class, 'index'])
        ->name('uptd.laporan.index');

    Route::get('/uptd/penugasan', [UptdPenugasanController::class, 'index'])
        ->name('uptd.penugasan.index');
    Route::get('/uptd/laporan/{laporan}', [UptdLaporanController::class, 'show'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.show');

    Route::post('/uptd/laporan/{laporan}/verifikasi', [UptdLaporanController::class, 'verifikasi'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.verifikasi');

    Route::post('/uptd/laporan/{laporan}/tolak', [UptdLaporanController::class, 'tolak'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.tolak');

    Route::post('/uptd/laporan/{laporan}/verifikasi-urgensi', [UptdLaporanController::class, 'verifikasiUrgensi'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.verifikasi-urgensi');

    Route::post('/uptd/laporan/{laporan}/tugaskan', [UptdLaporanController::class, 'tugaskan'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.tugaskan');

    Route::post('/uptd/laporan/{laporan}/setujui-bukti', [UptdLaporanController::class, 'setujuiBukti'])
        ->whereNumber('laporan')
        ->name('uptd.laporan.setujui-bukti');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/{role}', [DashboardController::class, 'show'])
        ->whereIn('role', ['masyarakat', 'uptd', 'supir', 'admin'])
        ->name('dashboard.role');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Deteksi alamat dan kecamatan berdasarkan koordinat GPS
    Route::get('/masyarakat/reverse-geocode', [LaporanController::class, 'reverseGeocode'])
        ->middleware('throttle:30,1')
        ->name('masyarakat.reverse-geocode');

    // Validasi GPS perangkat terhadap batas wilayah Indramayu.
    Route::get('/masyarakat/validasi-gps', [LaporanController::class, 'validasiGpsPerangkat'])
        ->middleware(['verified', 'throttle:30,1'])
        ->name('masyarakat.validasi-gps');

    // Buat laporan masyarakat
    Route::get('/masyarakat/laporan/buat', [LaporanController::class, 'create'])
        ->middleware('verified')->name('masyarakat.laporan.create');

    Route::post('/masyarakat/laporan', [LaporanController::class, 'store'])
        ->middleware(['verified', 'throttle:user-reports'])->name('masyarakat.laporan.store');

    Route::get('/masyarakat/laporan/{laporan}', [LaporanController::class, 'show'])
    ->whereNumber('laporan')
    ->middleware('verified')->name('masyarakat.laporan.show');

    Route::get('/masyarakat/laporan/saya', [LaporanController::class, 'index'])
        ->middleware('verified')->name('masyarakat.laporan.index');
});


// Status kehadiran khusus akun supir
Route::middleware('auth')->group(function () {
    Route::get('/supir/kehadiran', [
        \App\Http\Controllers\SupirKehadiranController::class,
        'edit'
    ])->name('supir.kehadiran.edit');

    Route::post('/supir/kehadiran', [
        \App\Http\Controllers\SupirKehadiranController::class,
        'update'
    ])->name('supir.kehadiran.update');
});
// Pemulihan kata sandi
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [
        App\Http\Controllers\PasswordResetController::class,
        'create',
    ])->name('password.request');

    Route::post('/forgot-password', [
        App\Http\Controllers\PasswordResetController::class,
        'sendLink',
    ])->middleware('throttle:reset')->name('password.email');

    Route::get('/reset-password/{token}', [
        App\Http\Controllers\PasswordResetController::class,
        'showResetForm',
    ])->name('password.reset');

    Route::post('/reset-password', [
        App\Http\Controllers\PasswordResetController::class,
        'reset',
    ])->middleware('throttle:reset')->name('password.update');
});

// UPTD
Route::redirect('/uptd/pengaturan', '/pengaturan')
    ->middleware('auth')
    ->name('uptd.pengaturan.edit');

Route::middleware('auth')->get('/uptd/tps', [App\Http\Controllers\UptdTpsController::class, 'index'])
    ->name('uptd.tps.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/supir/tugas', [SupirTugasController::class, 'index'])
        ->name('supir.tugas.index');

    Route::get('/supir/tugas/{id}', [SupirTugasController::class, 'show'])
        ->name('supir.tugas.show');
    Route::post('/supir/tugas/{id}/bukti', [SupirTugasController::class, 'kirimBukti'])
        ->whereNumber('id')
        ->name('supir.tugas.bukti');
});

use App\Http\Controllers\SupirDashboardController;

Route::middleware('auth')->get(
    '/supir/dashboard',
    [SupirDashboardController::class, 'index']
)->name('supir.dashboard');
Route::middleware('auth')->get(
    '/admin/dashboard',
    [App\Http\Controllers\AdminDashboardController::class, 'index']
)->name('admin.dashboard');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengguna', [App\Http\Controllers\AdminPenggunaController::class, 'index'])
        ->name('pengguna.index');

    Route::get('/pengguna/tambah', [App\Http\Controllers\AdminPenggunaController::class, 'create'])
        ->name('pengguna.create');

    Route::post('/pengguna', [App\Http\Controllers\AdminPenggunaController::class, 'store'])
        ->name('pengguna.store');

    Route::get('/pengguna/{user}/edit', [App\Http\Controllers\AdminPenggunaController::class, 'edit'])
        ->whereNumber('user')
        ->name('pengguna.edit');

    Route::put('/pengguna/{user}', [App\Http\Controllers\AdminPenggunaController::class, 'update'])
        ->whereNumber('user')
        ->name('pengguna.update');

    Route::delete('/pengguna/{user}', [App\Http\Controllers\AdminPenggunaController::class, 'destroy'])
        ->whereNumber('user')
        ->name('pengguna.destroy');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/wilayah', [App\Http\Controllers\AdminWilayahController::class, 'index'])
        ->name('wilayah.index');

    Route::get('/wilayah/tambah', [App\Http\Controllers\AdminWilayahController::class, 'create'])
        ->name('wilayah.create');

    Route::post('/wilayah', [App\Http\Controllers\AdminWilayahController::class, 'store'])
        ->name('wilayah.store');

    Route::get('/wilayah/{wilayah}/edit', [App\Http\Controllers\AdminWilayahController::class, 'edit'])
        ->whereNumber('wilayah')
        ->name('wilayah.edit');

    Route::put('/wilayah/{wilayah}', [App\Http\Controllers\AdminWilayahController::class, 'update'])
        ->whereNumber('wilayah')
        ->name('wilayah.update');

    Route::delete('/wilayah/{wilayah}', [App\Http\Controllers\AdminWilayahController::class, 'destroy'])
        ->whereNumber('wilayah')
        ->name('wilayah.destroy');
});

use App\Http\Controllers\AdminTpsController;

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/tps', [AdminTpsController::class, 'index'])
        ->name('admin.tps.index');

    Route::get('/admin/tps/{tps}', [AdminTpsController::class, 'show'])
        ->whereNumber('tps')
        ->name('admin.tps.show');

    Route::get('/admin/tps/tambah', [AdminTpsController::class, 'create'])
        ->name('admin.tps.create');

    Route::post('/admin/tps', [AdminTpsController::class, 'store'])
        ->name('admin.tps.store');

    Route::get('/admin/tps/{tps}/edit', [AdminTpsController::class, 'edit'])
        ->name('admin.tps.edit');

    Route::put('/admin/tps/{tps}', [AdminTpsController::class, 'update'])
        ->name('admin.tps.update');

    Route::delete('/admin/tps/{tps}', [AdminTpsController::class, 'destroy'])
        ->name('admin.tps.destroy');
});

// Edit Landing Page
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/landing-page', [
        App\Http\Controllers\AdminLandingPageController::class,
        'edit',
    ])->name('landing.edit');

    Route::put('/landing-page', [
        App\Http\Controllers\AdminLandingPageController::class,
        'update',
    ])->name('landing.update');
});

// Data Laporan Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [
        App\Http\Controllers\AdminLaporanController::class,
        'index',
    ])->name('laporan.index');

    Route::get('/laporan/{laporan}', [
        App\Http\Controllers\AdminLaporanController::class,
        'show',
    ])->whereNumber('laporan')->name('laporan.show');
});

 // Rekapitulasi Kabupaten Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/rekap', [
        App\Http\Controllers\AdminRekapController::class,
        'index',
    ])->name('rekap.index');

    Route::get('/rekap/export-excel', [
        App\Http\Controllers\AdminRekapController::class,
        'exportExcel',
    ])->name('rekap.export.excel');

    Route::get('/rekap/export-pdf', [
        App\Http\Controllers\AdminRekapController::class,
        'exportPdf',
    ])->name('rekap.export.pdf');
});

// Riwayat Aktivitas Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/aktivitas', [
        AdminAktivitasController::class,
        'index',
    ])->name('aktivitas.index');
});

// Aksi UPTD (verifikasi, tugaskan, tolak)
Route::middleware('auth')->prefix('uptd')->name('uptd.')->group(function () {
    // Informasi armada khusus wilayah UPTD, hanya baca.
    Route::get('/armada', [\App\Http\Controllers\UptdInformasiController::class, 'armada'])
        ->name('armada.index');

    // Informasi supir khusus wilayah UPTD, hanya baca.
    Route::get('/informasi-supir', [\App\Http\Controllers\UptdInformasiController::class, 'supir'])
        ->name('informasi-supir.index');
});

// Pengaturan akun UPTD
Route::middleware('auth')->prefix('uptd')->name('uptd.')->group(function () {


});




// Peta: lokasi supir (dibagikan supir, dibaca admin & UPTD)
Route::middleware('auth')->group(function () {
    Route::post('/supir/lokasi', [\App\Http\Controllers\LokasiSupirController::class, 'simpan'])
        ->middleware('throttle:30,1')
        ->name('supir.lokasi.simpan');

    Route::delete('/supir/lokasi', [\App\Http\Controllers\LokasiSupirController::class, 'hapus'])
        ->name('supir.lokasi.hapus');

    Route::get('/peta/supir', [\App\Http\Controllers\LokasiSupirController::class, 'daftar'])
        ->name('peta.supir');
});

// Verifikasi email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [\App\Http\Controllers\VerifikasiEmailController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\VerifikasiEmailController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');

    Route::post('/email/verification-notification', [\App\Http\Controllers\VerifikasiEmailController::class, 'kirimUlang'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Pengaturan akun terpadu (semua role)
Route::middleware('auth')
    ->prefix('pengaturan')
    ->name('pengaturan.')
    ->group(function () {
        Route::get('/', [
            App\Http\Controllers\PengaturanController::class,
            'edit',
        ])->name('edit');

        Route::put('/profil', [
            App\Http\Controllers\PengaturanController::class,
            'updateProfil',
        ])->name('profil');

        Route::put('/kata-sandi', [
            App\Http\Controllers\PengaturanController::class,
            'updatePassword',
        ])->name('password');
    });


// Manajemen deteksi spam UPTD
Route::middleware('auth')->group(function () {
    Route::get('/uptd/spam', [
        \App\Http\Controllers\UptdSpamController::class,
        'index'
    ])->name('uptd.spam.index');

    Route::post('/uptd/spam/{id}/review', [
        \App\Http\Controllers\UptdSpamController::class,
        'review'
    ])->whereNumber('id')->name('uptd.spam.review');
});
// Manajemen deteksi spam (khusus admin)
Route::middleware('auth')->group(function () {
    Route::get('/admin/spam', [
        AdminSpamController::class,
        'index',
    ])->name('admin.spam.index');

    Route::post('/admin/spam/{deteksiSpam}/review', [
        AdminSpamController::class,
        'review',
    ])->name('admin.spam.review');

    Route::post('/admin/spam/{user}/reset', [
        AdminSpamController::class,
        'reset',
    ])->name('admin.spam.reset');

});


// ======================================================
// DATA ARMADA ADMIN DAN UPTD
// ======================================================

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/armada', [\App\Http\Controllers\ArmadaController::class, 'index'])
        ->name('armada.index');

    Route::get('/armada/tambah', [\App\Http\Controllers\ArmadaController::class, 'create'])
        ->name('armada.create');

    Route::post('/armada', [\App\Http\Controllers\ArmadaController::class, 'store'])
        ->name('armada.store');

    Route::get('/armada/{id}/edit', [\App\Http\Controllers\ArmadaController::class, 'edit'])
        ->whereNumber('id')
        ->name('armada.edit');

    Route::put('/armada/{id}', [\App\Http\Controllers\ArmadaController::class, 'update'])
        ->whereNumber('id')
        ->name('armada.update');

    Route::delete('/armada/{id}', [\App\Http\Controllers\ArmadaController::class, 'destroy'])
        ->whereNumber('id')
        ->name('armada.destroy');
});

Route::middleware('auth')->prefix('uptd')->name('uptd.')->group(function () {
    // Informasi armada khusus wilayah UPTD, hanya baca.
    Route::get('/armada', [\App\Http\Controllers\UptdInformasiController::class, 'armada'])
        ->name('armada.index');

    // Informasi supir khusus wilayah UPTD, hanya baca.
    Route::get('/informasi-supir', [\App\Http\Controllers\UptdInformasiController::class, 'supir'])
        ->name('informasi-supir.index');
});





// WEB PUSH NOTIFICATION


Route::middleware('auth')->prefix('push')->name('push.')->group(function () {
    Route::get('/public-key', [
        \App\Http\Controllers\PushSubscriptionController::class,
        'publicKey',
    ])->name('public-key');

    Route::post('/subscribe', [
        \App\Http\Controllers\PushSubscriptionController::class,
        'store',
    ])->middleware('throttle:30,1')->name('subscribe');

    Route::post('/unsubscribe', [
        \App\Http\Controllers\PushSubscriptionController::class,
        'destroy',
    ])->middleware('throttle:30,1')->name('unsubscribe');
});


// Fitur Banding & Follow-Up Masyarakat serta Keputusan UPTD
Route::middleware('auth')->group(function () {
    Route::post('/masyarakat/laporan/{laporan}/banding', [\App\Http\Controllers\LaporanBandingController::class, 'store'])
        ->whereNumber('laporan')
        ->name('masyarakat.laporan.banding');

    Route::post('/masyarakat/laporan/{laporan}/follow-up', [\App\Http\Controllers\LaporanBandingController::class, 'followUp'])
        ->whereNumber('laporan')
        ->name('masyarakat.laporan.follow-up');

    Route::post('/uptd/banding/{banding}/keputusan', [\App\Http\Controllers\LaporanBandingController::class, 'keputusanUptd'])
        ->whereNumber('banding')
        ->name('uptd.banding.keputusan');
});

// Fitur Banding & Follow-Up Masyarakat serta Keputusan UPTD
Route::middleware('auth')->group(function () {
    Route::post('/masyarakat/laporan/{laporan}/banding', [\App\Http\Controllers\LaporanBandingController::class, 'store'])
        ->whereNumber('laporan')
        ->name('masyarakat.laporan.banding');

    Route::post('/masyarakat/laporan/{laporan}/follow-up', [\App\Http\Controllers\LaporanBandingController::class, 'followUp'])
        ->whereNumber('laporan')
        ->name('masyarakat.laporan.follow-up');

    Route::post('/uptd/banding/{banding}/keputusan', [\App\Http\Controllers\LaporanBandingController::class, 'keputusanUptd'])
        ->whereNumber('banding')
        ->name('uptd.banding.keputusan');
});






