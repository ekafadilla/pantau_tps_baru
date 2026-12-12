<?php

namespace App\Services;

use App\Models\Laporan;
use App\Models\LaporanBanding;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanBandingService
{
    /**
     * Masyarakat mengajukan banding (Penolakan atau Belum Bersih)
     */
    public function ajukanBanding(Laporan $laporan, User $user, array $data): array
    {
        if ($laporan->id_pengguna !== $user->id) {
            return ['sukses' => false, 'pesan' => 'Hanya pelapor asli yang berhak mengajukan banding.'];
        }

        // Cek apakah sudah pernah mengajukan banding yang masih menunggu
        $sudahBanding = LaporanBanding::where('id_laporan', $laporan->id)
            ->where('status_banding', 'menunggu')
            ->exists();

        if ($sudahBanding) {
            return ['sukses' => false, 'pesan' => 'Pengajuan banding Anda sebelumnya masih dalam proses peninjauan.'];
        }

        // Validasi status laporan yang boleh dibanding
        if ($data['jenis_banding'] === 'penolakan' && $laporan->status_laporan !== 'ditolak') {
            return ['sukses' => false, 'pesan' => 'Banding penolakan hanya berlaku untuk laporan berstatus ditolak.'];
        }

        if ($data['jenis_banding'] === 'belum_bersih' && $laporan->status_laporan !== 'selesai') {
            return ['sukses' => false, 'pesan' => 'Banding belum bersih hanya berlaku setelah laporan dinyatakan selesai.'];
        }

        // Batas waktu maksimal pengajuan banding: 24 jam sejak status terakhir diperbarui
        if ($laporan->updated_at && Carbon::now()->diffInHours($laporan->updated_at) > 24) {
            return ['sukses' => false, 'pesan' => 'Batas waktu pengajuan banding (1x24 jam) telah berakhir.'];
        }

        $banding = LaporanBanding::create([
            'id_laporan'         => $laporan->id,
            'id_pengguna'        => $user->id,
            'jenis_banding'      => $data['jenis_banding'],
            'alasan_banding'     => $data['alasan_banding'],
            'foto_bukti_banding' => $data['foto_bukti_banding'],
            'status_banding'     => 'menunggu',
        ]);

        return [
            'sukses'  => true,
            'banding' => $banding,
            'pesan'   => 'Pengajuan banding berhasil dikirim dan akan segera ditinjau oleh petugas UPTD.',
        ];
    }

    /**
     * Admin / Supervisor UPTD memproses keputusan banding
     */
    public function prosesKeputusanBanding(LaporanBanding $banding, User $admin, string $keputusan, ?string $tanggapan = null): array
    {
        if (!in_array($keputusan, ['diterima', 'ditolak'])) {
            return ['sukses' => false, 'pesan' => 'Keputusan banding tidak valid.'];
        }

        return DB::transaction(function () use ($banding, $admin, $keputusan, $tanggapan) {
            $banding->update([
                'status_banding'  => $keputusan,
                'tanggapan_admin' => $tanggapan,
                'ditinjau_oleh'   => $admin->id,
                'waktu_tinjau'    => Carbon::now(),
            ]);

            $laporan = $banding->laporan;
            $pelapor = $banding->pengguna;

            if ($keputusan === 'diterima') {
                if ($banding->jenis_banding === 'penolakan') {
                    // Buka kembali laporan & pulihkan skor kredibilitas pelapor (+30)
                    $laporan->update([
                        'status_laporan'       => 'menunggu',
                        'is_terindikasi_palsu' => false,
                    ]);

                    if ($pelapor) {
                        $pelapor->update([
                            'skor_kredibilitas' => min(100, $pelapor->skor_kredibilitas + 30),
                            'suspended_until'   => null,
                        ]);
                    }
                } elseif ($banding->jenis_banding === 'belum_bersih') {
                    // Kembalikan laporan ke supir untuk dibersihkan ulang & naikkan prioritas
                    $laporan->update([
                        'status_laporan' => 'revisi_penanganan',
                    ]);
                    $laporan->increment('skor_prioritas', 20);
                }
            }

            return [
                'sukses' => true,
                'pesan'  => 'Keputusan banding (' . strtoupper($keputusan) . ') berhasil disimpan.',
            ];
        });
    }

    /**
     * Fitur Follow-Up (Sundul Laporan) jika laporan terbengkalai > 24 jam
     */
    public function kirimFollowUp(Laporan $laporan, User $user): array
    {
        if ($laporan->id_pengguna !== $user->id) {
            return ['sukses' => false, 'pesan' => 'Anda tidak memiliki akses ke laporan ini.'];
        }

        if ($laporan->status_laporan !== 'menunggu') {
            return ['sukses' => false, 'pesan' => 'Follow-up hanya bisa dilakukan pada laporan yang masih menunggu penanganan.'];
        }

        $patokanWaktu = $laporan->terakhir_followup_at ?? $laporan->waktu_pelaporan;

        if (Carbon::now()->diffInHours($patokanWaktu) < 24) {
            return ['sukses' => false, 'pesan' => 'Follow-up hanya dapat dikirim setiap 24 jam sekali.'];
        }

        $laporan->increment('jumlah_followup');
        $laporan->increment('skor_prioritas', 15); // Naikkan urutan prioritas
        $laporan->update([
            'terakhir_followup_at' => Carbon::now(),
            'tingkat_urgensi'      => 'Tinggi (Di-Follow Up Warga)',
        ]);

        return [
            'sukses' => true,
            'pesan'  => 'Pengingat (Follow-Up) berhasil dikirim. Prioritas laporan Anda telah dinaikkan.',
        ];
    }
}
