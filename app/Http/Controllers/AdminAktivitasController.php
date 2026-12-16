<?php

namespace App\Http\Controllers;

use App\Models\AktivitasAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAktivitasController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $cari = trim((string) $request->query('cari', ''));
        $metode = strtoupper(trim((string) $request->query('metode', '')));
        $tanggal = $request->query('tanggal', '');

        $daftarMetode = ['POST', 'PUT', 'PATCH', 'DELETE', 'GET'];

        $query = AktivitasAdmin::with('admin');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('aktivitas', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%")
                    ->orWhere('url', 'like', "%{$cari}%")
                    ->orWhere('ip_address', 'like', "%{$cari}%")
                    ->orWhereHas('admin', function ($admin) use ($cari) {
                        $admin->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    });
            });
        }

        if (in_array($metode, $daftarMetode, true)) {
            $query->where('metode', $metode);
        } else {
            $metode = '';
        }

        if ($tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $tanggal)) {
            $query->whereDate('created_at', $tanggal);
        } else {
            $tanggal = '';
        }

        $aktivitas = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.aktivitas.index', compact(
            'aktivitas',
            'cari',
            'metode',
            'tanggal',
            'daftarMetode'
        ));
    }
}
