<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArmadaController extends Controller
{
    private function penggunaBerwenang(): void
    {
        abort_unless(
            auth()->check()
            && in_array(auth()->user()->role, ['admin', 'uptd'], true),
            403
        );
    }

    private function queryArmada()
    {
        $user = auth()->user();

        $query = Armada::with('wilayah');

        if ($user->role === 'uptd') {
            abort_unless($user->id_wilayah, 403);

            $query->whereIn('id_wilayah', [1, 2, 3, 4, 5, 6, 7]);
        }

        return $query;
    }

    private function cariArmada(int $id): Armada
    {
        return $this->queryArmada()->whereKey($id)->firstOrFail();
    }

    private function daftarWilayah()
    {
        $user = auth()->user();

        $query = Wilayah::orderBy('nama_wilayah');

        if ($user->role === 'uptd') {
            $query->whereIn('id', [1, 2, 3, 4, 5, 6, 7]);
        }

        return $query->get();
    }

    /**
     * Notifikasi perubahan armada kepada Admin dan UPTD terkait.
     */
    private function notifikasiPerubahanArmada(
        Armada $armada,
        string $aksi,
        array $wilayahTambahan = []
    ): void {
        try {
            $wilayahIds = array_values(array_unique(array_filter(
                array_merge(
                    [(int) $armada->id_wilayah],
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
                    'Perubahan Data Armada',
                    'Armada '
                        . $armada->kode_armada
                        . ' telah '
                        . $aksi
                        . '. Silakan periksa informasi armada.',
                    '/dashboard'
                );

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Gagal mengirim notifikasi perubahan armada.',
                [
                    'armada_id' => $armada->id,
                    'aksi' => $aksi,
                    'message' => $e->getMessage(),
                ]
            );
        }
    }
    public function index(Request $request)
    {
        $this->penggunaBerwenang();

        $query = $this->queryArmada();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_armada', 'like', "%{$cari}%")
                    ->orWhere('jenis_armada', 'like', "%{$cari}%")
                    ->orWhere('nomor_polisi', 'like', "%{$cari}%");
            });
        }

        if (auth()->user()->role === 'admin' && $request->filled('id_wilayah')) {
            $query->where('id_wilayah', $request->id_wilayah);
        }

        if ($request->filled('status_armada')) {
            $query->where('status_armada', $request->status_armada);
        }

        $armadas = $query->orderBy('kode_armada')
            ->paginate(10)
            ->withQueryString();

        $wilayah = $this->daftarWilayah();

        return view('armada.index', compact('armadas', 'wilayah'));
    }

    public function create()
    {
        $this->penggunaBerwenang();

        $armada = new Armada();
        $wilayah = $this->daftarWilayah();

        return view('armada.form', compact('armada', 'wilayah'));
    }

    public function store(Request $request)
    {
        $this->penggunaBerwenang();

        $user = auth()->user();

        $data = $request->validate([
            'id_wilayah' => [
                'required',
                'integer',
                Rule::exists('wilayahs', 'id'),
            ],
            'kode_armada' => ['required', 'string', 'max:255', 'unique:armadas,kode_armada'],
            'jenis_armada' => ['nullable', 'string', 'max:255'],
            'nomor_polisi' => ['nullable', 'string', 'max:255'],
            'status_armada' => [
                'required',
                Rule::in(['tersedia', 'rusak', 'perbaikan', 'nonaktif']),
            ],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($user->role === 'uptd') {
            abort_unless(
                in_array((int) $data['id_wilayah'], [1, 2, 3, 4, 5, 6, 7], true),
                403
            );
        }

        $armada = Armada::create($data);
        $this->notifikasiPerubahanArmada($armada, 'ditambahkan');

        return redirect()
            ->route($user->role . '.armada.index')
            ->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $this->penggunaBerwenang();

        $armada = $this->cariArmada($id);
        $wilayah = $this->daftarWilayah();

        return view('armada.form', compact('armada', 'wilayah'));
    }

    public function update(Request $request, int $id)
    {
        $this->penggunaBerwenang();

        $armada = $this->cariArmada($id);
        $user = auth()->user();

        $data = $request->validate([
            'id_wilayah' => ['required', 'integer', Rule::exists('wilayahs', 'id')],
            'kode_armada' => [
                'required',
                'string',
                'max:255',
                Rule::unique('armadas', 'kode_armada')->ignore($armada->id),
            ],
            'jenis_armada' => ['nullable', 'string', 'max:255'],
            'nomor_polisi' => ['nullable', 'string', 'max:255'],
            'status_armada' => [
                'required',
                Rule::in(['tersedia', 'rusak', 'perbaikan', 'nonaktif']),
            ],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($user->role === 'uptd') {
            abort_unless(
                in_array((int) $data['id_wilayah'], [1, 2, 3, 4, 5, 6, 7], true),
                403
            );
        }

        if ($armada->laporans()->whereIn('status_laporan', [
            'diproses',
            'ditangani',
            'menunggu_pemeriksaan',
            'perlu_perbaikan',
        ])->exists()) {
            $data['status_armada'] = 'digunakan';
        }

        $wilayahLama = (int) $armada->id_wilayah;
        $armada->update($data);
        $this->notifikasiPerubahanArmada($armada, 'diperbarui', [$wilayahLama]);

        return redirect()
            ->route($user->role . '.armada.index')
            ->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->penggunaBerwenang();

        $armada = $this->cariArmada($id);

        if ($armada->laporans()->exists()) {
            return back()->with(
                'error',
                'Armada tidak dapat dihapus karena sudah memiliki riwayat laporan.'
            );
        }

        $armada->delete();
        $this->notifikasiPerubahanArmada($armada, 'dihapus');

        return redirect()
            ->route(auth()->user()->role . '.armada.index')
            ->with('success', 'Data armada berhasil dihapus.');
    }
}