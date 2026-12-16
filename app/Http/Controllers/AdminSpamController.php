<?php

namespace App\Http\Controllers;

use App\Models\DeteksiSpam;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class AdminSpamController extends Controller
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
        $statusPeninjauan = $request->query('status_peninjauan', '');
        $jenisDeteksi = $request->query('jenis_deteksi', '');

        $query = DeteksiSpam::with([
            'tps',
            'pengguna',
            'laporan',
        ]);

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('catatan_admin', 'like', "%{$cari}%")
                    ->orWhere('catatan_uptd', 'like', "%{$cari}%")
                    ->orWhereHas('tps', function ($tps) use ($cari) {
                        $tps->where('nama_tps', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('pengguna', function ($pengguna) use ($cari) {
                        $pengguna->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    });
            });
        }

        if (in_array($statusPeninjauan, ['perlu_ditinjau', 'terkonfirmasi', 'bukan_spam'], true)) {
            $query->where('status_peninjauan', $statusPeninjauan);
        } else {
            $statusPeninjauan = '';
        }

        if (in_array($jenisDeteksi, ['laporan_berulang', 'lonjakan_laporan_tps'], true)) {
            $query->where('jenis_deteksi', $jenisDeteksi);
        } else {
            $jenisDeteksi = '';
        }

        $deteksi = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalDeteksi = DeteksiSpam::count();

        $totalPerluDitinjau = DeteksiSpam::where(
            'status_peninjauan',
            'perlu_ditinjau'
        )->count();

        $totalTerkonfirmasi = DeteksiSpam::where(
            'status_peninjauan',
            'terkonfirmasi'
        )->count();

        $totalBukanSpam = DeteksiSpam::where(
            'status_peninjauan',
            'bukan_spam'
        )->count();

        return view('admin.spam.index', compact(
            'deteksi',
            'totalDeteksi',
            'totalPerluDitinjau',
            'totalTerkonfirmasi',
            'totalBukanSpam',
            'cari',
            'statusPeninjauan',
            'jenisDeteksi'
        ));
    }

    public function review(Request $request, DeteksiSpam $deteksiSpam)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'status_peninjauan' => [
                'required',
                'in:perlu_ditinjau,terkonfirmasi,bukan_spam',
            ],
            'catatan_admin' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        // Notifikasi hasil peninjauan spam kepada UPTD.
        $statusLama = $deteksiSpam->status_peninjauan;
        $deteksiSpam->loadMissing('tps');
        $wilayahSpam = $deteksiSpam->tps?->id_wilayah;

        $deteksiSpam->update($validated);

        if (
            $statusLama !== $deteksiSpam->status_peninjauan
            && $wilayahSpam
        ) {
            try {
                app(\App\Services\PushNotificationService::class)
                    ->sendToUptd(
                        (int) $wilayahSpam,
                        'Hasil Peninjauan Spam',
                        'Admin telah mengubah hasil peninjauan deteksi spam #'
                            . $deteksiSpam->id
                            . ' menjadi '
                            . str_replace('_', ' ', $deteksiSpam->status_peninjauan)
                            . '. Silakan periksa dashboard UPTD.',
                        '/uptd/spam'
                    );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error(
                    'Gagal mengirim notifikasi peninjauan spam kepada UPTD.',
                    [
                        'deteksi_id' => $deteksiSpam->id,
                        'message' => $e->getMessage(),
                    ]
                );
            }
        }

        return Redirect::route('admin.spam.index')->with(
            'success',
            'Hasil peninjauan deteksi berhasil disimpan.'
        );
    }

    public function reset(User $user)
    {
        $this->pastikanAdmin();

        $user->forceFill([
            'is_spammer' => false,
            'spam_score' => 0,
        ])->save();

        Cache::forget('spam_strikes_' . $user->id);
        // Notifikasi reset status spam kepada pengguna.
        try {
            app(\App\Services\PushNotificationService::class)
                ->sendToUser(
                    (int) $user->id,
                    'Status Spam Akun Dipulihkan',
                    'Status spam akun Anda telah direset oleh Admin. Akun Anda telah dipulihkan.',
                    '/dashboard'
                );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Gagal mengirim notifikasi reset status spam.',
                [
                    'user_id' => $user->id,
                    'message' => $e->getMessage(),
                ]
            );
        }


        return Redirect::back()->with(
            'success',
            'Status spam pengguna telah direset.'
        );
    }
}