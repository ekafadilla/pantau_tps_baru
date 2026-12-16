<?php

namespace App\Http\Controllers;

use App\Models\Tps;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminTpsController extends Controller
{
    private function pastikanAdmin()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);
    }

    /**
     * Notifikasi perubahan TPS kepada Admin dan UPTD wilayah terkait.
     */
    private function notifikasiPerubahanTps(
        Tps $tps,
        string $aksi,
        array $wilayahTambahan = []
    ): void {
        try {
            $wilayahIds = array_values(array_unique(array_filter(
                array_merge(
                    [(int) $tps->id_wilayah],
                    array_map('intval', $wilayahTambahan)
                ),
                fn ($id) => $id > 0
            )));

            $penerima = \App\Models\User::query()
                ->where('id', '!=', auth()->id())
                ->where(function ($query) use ($wilayahIds) {
                    $query->where('role', 'admin')
                        ->orWhere(function ($uptd) use ($wilayahIds) {
                            $uptd->where('role', 'uptd')
                                ->whereIn('id_wilayah', $wilayahIds);
                        });
                })
                ->pluck('id')
                ->all();

            if (empty($penerima)) {
                return;
            }

            app(\App\Services\PushNotificationService::class)
                ->sendToUsers(
                    $penerima,
                    'Perubahan Data TPS',
                    'TPS ' . $tps->nama_tps
                        . ' telah ' . $aksi
                        . '. Silakan periksa informasi TPS.',
                    '/dashboard'
                );

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Gagal mengirim notifikasi perubahan TPS.',
                [
                    'tps_id' => $tps->id,
                    'aksi' => $aksi,
                    'message' => $e->getMessage(),
                ]
            );
        }
    }
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $cari = $request->query('cari');
        $idWilayah = $request->query('id_wilayah');
        $urutkan = $request->query('urutkan', 'nama_az');

        $query = Tps::with('wilayah');

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_tps', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%");
            });
        }

        if ($idWilayah) {
            $query->where('id_wilayah', $idWilayah);
        }

        if ($urutkan === 'nama_za') {
            $query->orderBy('nama_tps', 'desc');
        } else {
            $query->orderBy('nama_tps', 'asc');
        }

        $tps = $query->paginate(10)->withQueryString();
        $wilayah = Wilayah::orderBy('nama_wilayah')->get();

        return view('admin.tps.index', compact(
            'tps',
            'wilayah',
            'cari',
            'idWilayah',
            'urutkan'
        ));
    }

    public function create()
    {
        $this->pastikanAdmin();

        $wilayah = Wilayah::orderBy('nama_wilayah')->get();

        return view('admin.tps.form', compact('wilayah'));
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $data = $request->validate([
            'id_wilayah' => ['required', 'integer', 'exists:wilayahs,id'],
            'nama_tps' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-tps', 'public');
        }

        $tps = Tps::create($data);
        $this->notifikasiPerubahanTps($tps, 'ditambahkan');

        return redirect()
            ->route('admin.tps.index')
            ->with('success', 'Data TPS berhasil ditambahkan.');
    }

    public function edit(Tps $tps)
    {
        $this->pastikanAdmin();

        $wilayah = Wilayah::orderBy('nama_wilayah')->get();

        return view('admin.tps.form', compact('tps', 'wilayah'));
    }

    public function update(Request $request, Tps $tps)
    {
        $this->pastikanAdmin();

        $data = $request->validate([
            'id_wilayah' => ['required', 'integer', 'exists:wilayahs,id'],
            'nama_tps' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('foto')) {
            $fotoLama = $tps->foto;
            $data['foto'] = $request->file('foto')->store('foto-tps', 'public');

            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        }

        $wilayahLama = (int) $tps->id_wilayah;
        $tps->update($data);
        $this->notifikasiPerubahanTps($tps, 'diperbarui', [$wilayahLama]);

        return redirect()
            ->route('admin.tps.index')
            ->with('success', 'Data TPS berhasil diperbarui.');
    }

    public function destroy(Tps $tps)
    {
        $this->pastikanAdmin();

        if ($tps->laporans()->exists()) {
            return redirect()
                ->route('admin.tps.index')
                ->with('error', 'TPS tidak dapat dihapus karena masih digunakan dalam laporan.');
        }

        $fotoLama = $tps->foto;
        $tps->delete();

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        $this->notifikasiPerubahanTps($tps, 'dihapus');

        return redirect()
            ->route('admin.tps.index')
            ->with('success', 'Data TPS berhasil dihapus.');
    }

    public function show(\App\Models\Tps $tps)
    {
        $this->pastikanAdmin();

        $tps->load([
            'wilayah',
            'supirs',
            'laporans' => fn($q) => $q->with('pengguna')->latest('waktu_pelaporan')->take(15),
        ]);

        $statistikTps = [
            'total' => $tps->laporans()->count(),
            'menunggu' => $tps->laporans()->where('status_laporan', 'menunggu')->count(),
            'diproses' => $tps->laporans()->whereIn('status_laporan', [
                'diverifikasi',
                'diproses',
                'ditangani',
                'menunggu_pemeriksaan',
                'perlu_perbaikan',
            ])->count(),
            'selesai' => $tps->laporans()->where('status_laporan', 'selesai')->count(),
            'ditolak' => $tps->laporans()->where('status_laporan', 'ditolak')->count(),
        ];

        return view('admin.tps.show', compact('tps', 'statistikTps'));
    }}
