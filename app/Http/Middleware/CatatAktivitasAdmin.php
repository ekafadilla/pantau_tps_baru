<?php

namespace App\Http\Middleware;

use App\Models\AktivitasAdmin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitasAdmin
{
    private const RUTE_EXPORT = [
        'admin.rekap.export.excel',
        'admin.rekap.export.pdf',
    ];

    private const LABEL_AKTIVITAS = [
        'admin.pengguna.store' => 'Menambah akun pengguna baru',
        'admin.pengguna.update' => 'Memperbarui data pengguna',
        'admin.pengguna.destroy' => 'Menghapus akun pengguna',
        'admin.wilayah.store' => 'Menambah data wilayah',
        'admin.wilayah.update' => 'Memperbarui data wilayah',
        'admin.wilayah.destroy' => 'Menghapus data wilayah',
        'admin.tps.store' => 'Menambah data TPS',
        'admin.tps.update' => 'Memperbarui data TPS',
        'admin.tps.destroy' => 'Menghapus data TPS',
        'admin.armada.store' => 'Menambah data armada',
        'admin.armada.update' => 'Memperbarui data armada',
        'admin.armada.destroy' => 'Menghapus data armada',
        'admin.landing.update' => 'Memperbarui konten landing page',
        'admin.spam.review' => 'Meninjau laporan deteksi spam',
        'admin.spam.reset' => 'Mereset status spam pengguna',
        'admin.rekap.export.excel' => 'Mengekspor rekap laporan (Excel/CSV)',
        'admin.rekap.export.pdf' => 'Mencetak / mengekspor rekap laporan (PDF)',
        'pengaturan.profil' => 'Memperbarui profil akun Admin',
        'pengaturan.password' => 'Mengubah kata sandi akun Admin',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->harusDicatat($request, $response)) {
            return $response;
        }

        try {
            $routeName = $request->route()?->getName();
            $aktivitas = $this->tentukanAktivitas($request, $routeName);

            AktivitasAdmin::create([
                'id_admin' => Auth::id(),
                'aktivitas' => Str::limit($aktivitas, 255, ''),
                'metode' => $request->method(),
                'url' => Str::limit($request->fullUrl(), 255, ''),
                'keterangan' => $this->buatKeterangan($request, $routeName),
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat aktivitas admin.', [
                'message' => $e->getMessage(),
                'url' => $request->path(),
            ]);
        }

        return $response;
    }

    private function harusDicatat(Request $request, Response $response): bool
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        $routeName = $request->route()?->getName();

        if (in_array($routeName, self::RUTE_EXPORT, true)) {
            return true;
        }

        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return false;
        }

        return $request->is('admin/*')
            || $request->is('pengaturan/*')
            || ($routeName !== null && (str_starts_with($routeName, 'admin.') || str_starts_with($routeName, 'pengaturan.')));
    }

    private function tentukanAktivitas(Request $request, ?string $routeName): string
    {
        if ($routeName !== null && isset(self::LABEL_AKTIVITAS[$routeName])) {
            return self::LABEL_AKTIVITAS[$routeName];
        }

        $aksi = match ($request->method()) {
            'POST' => 'Menyimpan data',
            'PUT', 'PATCH' => 'Memperbarui data',
            'DELETE' => 'Menghapus data',
            default => 'Mengakses',
        };

        return $aksi . ' (' . ($routeName ?: '/' . ltrim($request->path(), '/')) . ')';
    }

    private function buatKeterangan(Request $request, ?string $routeName): string
    {
        $bagian = [];

        if ($routeName) {
            $bagian[] = 'Rute: ' . $routeName;
        }

        $parameters = $request->route()?->parameters() ?? [];
        foreach ($parameters as $key => $val) {
            $id = is_object($val) && isset($val->id) ? $val->id : (is_scalar($val) ? (string) $val : null);
            if ($id !== null) {
                $bagian[] = ucfirst($key) . ' #' . $id;
            }
        }

        return implode(' | ', $bagian) ?: $request->path();
    }
}
