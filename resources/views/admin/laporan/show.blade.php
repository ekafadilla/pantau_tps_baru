@extends('layouts.admin')

@section('title', 'Detail Laporan #' . $laporan->id)
@section('page-title', 'Detail Laporan')

@section('content')
@php
    $deteksiSpams = $deteksiSpams ?? collect();

    $statusMap = [
        'menunggu' => ['menunggu', 'Menunggu Verifikasi', 'bi-clock-history'],
        'diverifikasi' => ['diverifikasi', 'Diverifikasi UPTD', 'bi-patch-check'],
        'diproses' => ['diproses', 'Diproses / Ditugaskan', 'bi-truck'],
        'ditangani' => ['diproses', 'Sedang Ditangani', 'bi-tools'],
        'ditugaskan' => ['diproses', 'Ditugaskan ke Supir', 'bi-person-check'],
        'sedang_dikerjakan' => ['diproses', 'Sedang Dikerjakan', 'bi-tools'],
        'menunggu_pemeriksaan' => ['menunggu-pemeriksaan', 'Menunggu Pemeriksaan UPTD', 'bi-hourglass-split'],
        'perlu_perbaikan' => ['perlu-perbaikan', 'Perlu Perbaikan Bukti', 'bi-arrow-counterclockwise'],
        'selesai' => ['selesai', 'Selesai', 'bi-check2-circle'],
        'ditolak' => ['ditolak', 'Ditolak', 'bi-x-circle'],
    ];

    [$kelasStatus, $labelStatus, $ikonStatus] = $statusMap[$laporan->status_laporan] ?? [
        'menunggu',
        ucfirst(str_replace('_', ' ', $laporan->status_laporan ?? 'Menunggu')),
        'bi-circle',
    ];

    $indikatorUrgensi = [
        'kepenuhan_tps' => [
            'label' => 'Kepenuhan TPS',
            'pilihan' => [
                1 => 'Masih banyak ruang kosong',
                2 => 'Mulai terisi',
                3 => 'Hampir penuh',
                4 => 'Penuh atau melebihi kapasitas',
            ],
        ],
        'sampah_meluber' => [
            'label' => 'Sampah Meluber',
            'pilihan' => [
                1 => 'Tidak ada sampah di luar TPS',
                2 => 'Sedikit sampah di sekitar TPS',
                3 => 'Cukup banyak sampah di luar TPS',
                4 => 'Sampah meluber secara luas',
            ],
        ],
        'dampak_lingkungan' => [
            'label' => 'Dampak Lingkungan',
            'pilihan' => [
                1 => 'Belum terlihat dampak lingkungan',
                2 => 'Mulai mengganggu lingkungan sekitar',
                3 => 'Mengganggu saluran air atau akses sekitar',
                4 => 'Menimbulkan dampak lingkungan serius',
            ],
        ],
        'bau_hama' => [
            'label' => 'Bau dan Hama',
            'pilihan' => [
                1 => 'Tidak ada bau atau hama',
                2 => 'Bau ringan atau sedikit hama',
                3 => 'Bau cukup menyengat atau terdapat hama',
                4 => 'Bau sangat menyengat atau banyak hama',
            ],
        ],
        'gangguan_masyarakat' => [
            'label' => 'Gangguan Masyarakat',
            'pilihan' => [
                1 => 'Tidak mengganggu aktivitas',
                2 => 'Sedikit mengganggu aktivitas',
                3 => 'Mengganggu aktivitas masyarakat',
                4 => 'Sangat mengganggu aktivitas masyarakat',
            ],
        ],
    ];

    $penilaianMasyarakat = $laporan->penilaianUrgensis
        ->where('jenis_penilaian', 'masyarakat')
        ->sortByDesc('created_at')
        ->first();

    $riwayatPenilaianUptd = $laporan->penilaianUrgensis
        ->where('jenis_penilaian', 'uptd')
        ->sortByDesc('created_at')
        ->values();

    $penilaianUptdTerbaru = $riwayatPenilaianUptd->first();

    $riwayatUrut = $laporan->riwayatStatuses->sortByDesc('waktu_perubahan')->values();
    $riwayatKronologis = $laporan->riwayatStatuses->sortBy('waktu_perubahan')->values();

    $riwayatPersetujuanUptd = $riwayatUrut->filter(function ($item) {
        $role = strtolower($item->pengguna->role ?? '');
        $statusBaru = strtolower($item->status_baru ?? '');

        return $role === 'uptd' || in_array($statusBaru, [
            'diverifikasi',
            'diproses',
            'perlu_perbaikan',
            'selesai',
            'ditolak',
        ], true);
    })->values();

    $verifikasiAwal = $riwayatKronologis->firstWhere('status_baru', 'diverifikasi');
    $persetujuanAkhir = $riwayatUrut->first(fn ($item) => in_array($item->status_baru, ['selesai', 'ditolak'], true));
    $jumlahRevisiBukti = $riwayatUrut->where('status_baru', 'perlu_perbaikan')->count();

    $pengirimanBukti = $laporan->buktiPenanganans
        ->groupBy(function ($bukti) {
            return $bukti->waktu_pengiriman
                ? $bukti->waktu_pengiriman->format('Y-m-d H:i:s')
                : 'tanpa-waktu';
        })
        ->sortKeysDesc();

    $ruteSupirTps = null;
    if ($laporan->tps && $laporan->supir) {
        $supirTerdaftar = $laporan->tps->supirs->firstWhere('id', $laporan->supir->id);
        $ruteSupirTps = $supirTerdaftar?->pivot?->rute;
    }

    $latLaporan = is_numeric($laporan->latitude) ? (float) $laporan->latitude : null;
    $lngLaporan = is_numeric($laporan->longitude) ? (float) $laporan->longitude : null;
    $latTps = is_numeric($laporan->tps->latitude ?? null) ? (float) $laporan->tps->latitude : null;
    $lngTps = is_numeric($laporan->tps->longitude ?? null) ? (float) $laporan->tps->longitude : null;

    $punyaKoordinatLaporan = $latLaporan !== null && $lngLaporan !== null;
    $punyaKoordinatTps = $latTps !== null && $lngTps !== null;

    $queryPeta = $punyaKoordinatLaporan
        ? $latLaporan . ',' . $lngLaporan
        : ($punyaKoordinatTps ? $latTps . ',' . $lngTps : ($laporan->lokasi ?: ($laporan->tps->alamat ?? '')));

    $urlGoogleMaps = $queryPeta ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($queryPeta) : null;
    $urlEmbedMaps = $queryPeta ? 'https://maps.google.com/maps?q=' . urlencode($queryPeta) . '&z=16&output=embed' : null;

    $badgeUrgensi = function (?string $urgensi): array {
        return match (strtolower((string) $urgensi)) {
            'sangat_tinggi', 'sangat tinggi' => ['bg-danger text-white', 'Sangat Tinggi'],
            'tinggi' => ['bg-warning text-dark', 'Tinggi'],
            'sedang' => ['bg-info text-dark', 'Sedang'],
            'rendah' => ['bg-success-subtle text-success-emphasis border border-success-subtle', 'Rendah'],
            default => ['bg-secondary text-white', 'Belum ditetapkan'],
        };
    };

    [$urgensiAkhirClass, $urgensiAkhirLabel] = $badgeUrgensi($laporan->tingkat_urgensi);

    $tahapVerifikasiSelesai = in_array($laporan->status_laporan, [
        'diverifikasi', 'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan',
        'menunggu_pemeriksaan', 'perlu_perbaikan', 'selesai',
    ], true) || $verifikasiAwal !== null || $penilaianUptdTerbaru !== null;

    $tahapPenugasanSelesai = $laporan->id_supir !== null || in_array($laporan->status_laporan, [
        'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan',
        'menunggu_pemeriksaan', 'perlu_perbaikan', 'selesai',
    ], true);

    $tahapBuktiSelesai = $laporan->buktiPenanganans->isNotEmpty() || in_array($laporan->status_laporan, [
        'menunggu_pemeriksaan', 'perlu_perbaikan', 'selesai',
    ], true);

    $tahapAkhirSelesai = in_array($laporan->status_laporan, ['selesai', 'ditolak'], true);

    $langkahPerjalanan = [
        [
            'judul' => '1. Laporan Masuk',
            'status' => 'selesai',
            'waktu' => $laporan->waktu_pelaporan?->format('d-m-Y H:i') . ($laporan->waktu_pelaporan ? ' WIB' : ''),
            'detail' => $laporan->pengguna->name ?? 'Masyarakat',
        ],
        [
            'judul' => '2. Verifikasi & Urgensi UPTD',
            'status' => $laporan->status_laporan === 'ditolak' && !$tahapVerifikasiSelesai
                ? 'ditolak'
                : ($tahapVerifikasiSelesai ? 'selesai' : 'aktif'),
            'waktu' => $verifikasiAwal?->waktu_perubahan?->format('d-m-Y H:i')
                ? $verifikasiAwal->waktu_perubahan->format('d-m-Y H:i') . ' WIB'
                : ($penilaianUptdTerbaru?->created_at?->format('d-m-Y H:i') ? $penilaianUptdTerbaru->created_at->format('d-m-Y H:i') . ' WIB' : '-'),
            'detail' => $laporan->tingkat_urgensi ? 'Urgensi: ' . $urgensiAkhirLabel : ($tahapVerifikasiSelesai ? 'Terverifikasi' : 'Menunggu UPTD'),
        ],
        [
            'judul' => '3. Penugasan Supir & Armada',
            'status' => $laporan->status_laporan === 'ditolak' && !$tahapPenugasanSelesai
                ? 'nonaktif'
                : ($tahapPenugasanSelesai ? 'selesai' : ($tahapVerifikasiSelesai ? 'aktif' : 'menunggu')),
            'waktu' => $laporan->waktu_mulai?->format('d-m-Y H:i') ? $laporan->waktu_mulai->format('d-m-Y H:i') . ' WIB' : '-',
            'detail' => $laporan->supir?->name ?? 'Belum ditugaskan',
        ],
        [
            'judul' => '4. Penanganan & Bukti Supir',
            'status' => $laporan->status_laporan === 'ditolak' && !$tahapBuktiSelesai
                ? 'nonaktif'
                : ($tahapBuktiSelesai ? 'selesai' : ($tahapPenugasanSelesai ? 'aktif' : 'menunggu')),
            'waktu' => $laporan->waktu_kirim_pemeriksaan?->format('d-m-Y H:i') ? $laporan->waktu_kirim_pemeriksaan->format('d-m-Y H:i') . ' WIB' : '-',
            'detail' => $laporan->buktiPenanganans->isNotEmpty()
                ? $pengirimanBukti->count() . 'x pengiriman (' . $laporan->buktiPenanganans->count() . ' foto)'
                : ($tahapPenugasanSelesai ? 'Dalam proses lapangan' : 'Menunggu penugasan'),
        ],
        [
            'judul' => '5. Persetujuan Akhir UPTD',
            'status' => $laporan->status_laporan === 'ditolak'
                ? 'ditolak'
                : ($laporan->status_laporan === 'selesai'
                    ? 'selesai'
                    : (in_array($laporan->status_laporan, ['menunggu_pemeriksaan', 'perlu_perbaikan'], true) ? 'aktif' : 'menunggu')),
            'waktu' => $persetujuanAkhir?->waktu_perubahan?->format('d-m-Y H:i') ? $persetujuanAkhir->waktu_perubahan->format('d-m-Y H:i') . ' WIB' : '-',
            'detail' => $labelStatus,
        ],
    ];

    $catatanMasyarakat = collect();
    if (!empty($laporan->keterangan)) {
        $catatanMasyarakat->push([
            'label' => 'Keluhan / Deskripsi Awal',
            'waktu' => $laporan->waktu_pelaporan,
            'isi' => $laporan->keterangan,
        ]);
    }
    if ($penilaianMasyarakat) {
        $catatanMasyarakat->push([
            'label' => 'Pengajuan Penilaian Kondisi TPS',
            'waktu' => $penilaianMasyarakat->created_at,
            'isi' => 'Skor awal ' . number_format((float) $penilaianMasyarakat->skor_urgensi, 2) . '/100 (Rekomendasi: ' . ucfirst(str_replace('_', ' ', $penilaianMasyarakat->rekomendasi_urgensi)) . ')',
        ]);
    }

    $catatanUptd = collect();
    foreach ($riwayatPenilaianUptd as $penilaian) {
        if (!empty($penilaian->catatan)) {
            $catatanUptd->push([
                'label' => 'Penilaian Urgensi (' . ($penilaian->penilai->name ?? 'Petugas UPTD') . ')',
                'waktu' => $penilaian->created_at,
                'isi' => $penilaian->catatan,
            ]);
        }
    }
    if (!empty($laporan->instruksi_penanganan)) {
        $catatanUptd->push([
            'label' => 'Instruksi Penanganan Lapangan',
            'waktu' => $laporan->waktu_mulai,
            'isi' => $laporan->instruksi_penanganan,
        ]);
    }
    foreach ($riwayatPersetujuanUptd as $itemUptd) {
        if (!empty($itemUptd->catatan)) {
            $catatanUptd->push([
                'label' => 'Status: ' . ucfirst(str_replace('_', ' ', $itemUptd->status_baru)) . ' (' . ($itemUptd->pengguna->name ?? 'UPTD') . ')',
                'waktu' => $itemUptd->waktu_perubahan,
                'isi' => $itemUptd->catatan,
            ]);
        }
    }
    foreach ($deteksiSpams as $spam) {
        if (!empty($spam->catatan_uptd)) {
            $catatanUptd->push([
                'label' => 'Catatan Deteksi Spam oleh UPTD',
                'waktu' => $spam->updated_at,
                'isi' => $spam->catatan_uptd,
            ]);
        }
    }

    $catatanSupir = collect();
    foreach ($pengirimanBukti as $daftarBukti) {
        $buktiPertama = $daftarBukti->first();
        if ($buktiPertama) {
            $catatanSupir->push([
                'label' => 'Laporan Bukti Penanganan (' . ($buktiPertama->supir->name ?? ($laporan->supir->name ?? 'Supir')) . ')',
                'waktu' => $buktiPertama->waktu_pengiriman,
                'isi' => $buktiPertama->keterangan ?: '-',
            ]);
        }
    }

    $catatanAdmin = collect();
    foreach ($deteksiSpams as $spam) {
        if (!empty($spam->catatan_admin)) {
            $catatanAdmin->push([
                'label' => 'Peninjauan Spam (' . ucfirst(str_replace('_', ' ', $spam->status_peninjauan)) . ')',
                'waktu' => $spam->updated_at,
                'isi' => $spam->catatan_admin,
            ]);
        }
    }

    foreach ($laporan->keluhans ?? [] as $keluhan) {
        $catatanMasyarakat->push([
            'label' => 'Keluhan Gabungan (' . ($keluhan->pengguna->name ?? 'Warga') . ')',
            'waktu' => $keluhan->created_at,
            'isi' => $keluhan->keterangan,
        ]);
    }

    foreach ($laporan->bandings ?? [] as $banding) {
        $catatanMasyarakat->push([
            'label' => 'Pengajuan Banding (' . ucfirst(str_replace('_', ' ', $banding->jenis_banding)) . ')',
            'waktu' => $banding->created_at,
            'isi' => $banding->alasan_banding,
        ]);

        if (!empty($banding->tanggapan_admin)) {
            $catatanUptd->push([
                'label' => 'Tanggapan Banding (' . ucfirst($banding->status_banding) . ')',
                'waktu' => $banding->waktu_tinjau ?? $banding->updated_at,
                'isi' => $banding->tanggapan_admin,
            ]);
        }
    }

    $timelineAktivitas = collect();
    if ($laporan->waktu_pelaporan) {
        $timelineAktivitas->push([
            'waktu' => $laporan->waktu_pelaporan,
            'judul' => 'Laporan Dibuat oleh Masyarakat',
            'aktor' => $laporan->pengguna->name ?? 'Masyarakat',
            'peran' => 'Masyarakat',
            'kelas' => 'menunggu',
            'catatan' => $laporan->keterangan ?: 'Laporan dikirim beserta ' . $laporan->fotoLaporans->count() . ' foto kondisi awal.',
        ]);
    }
    foreach ($laporan->penilaianUrgensis as $penilaian) {
        $isUptd = $penilaian->jenis_penilaian === 'uptd';
        $timelineAktivitas->push([
            'waktu' => $penilaian->created_at ?? $laporan->waktu_pelaporan,
            'judul' => $isUptd ? 'Penilaian Ulang Urgensi oleh UPTD' : 'Penilaian Awal Kondisi TPS oleh Masyarakat',
            'aktor' => $penilaian->penilai->name ?? ($isUptd ? 'Petugas UPTD' : ($laporan->pengguna->name ?? 'Masyarakat')),
            'peran' => $isUptd ? 'UPTD' : 'Masyarakat',
            'kelas' => $isUptd ? 'diverifikasi' : 'menunggu',
            'catatan' => 'Skor: ' . number_format((float) $penilaian->skor_urgensi, 2) . '/100 | Rekomendasi: ' . ucfirst(str_replace('_', ' ', $penilaian->rekomendasi_urgensi)) . ($penilaian->catatan ? "\n" . $penilaian->catatan : ''),
        ]);
    }
    foreach ($laporan->riwayatStatuses as $riwayat) {
        $peranAktor = ucfirst($riwayat->pengguna->role ?? 'Sistem');
        $kelasR = match ($riwayat->status_baru) {
            'selesai' => 'selesai',
            'ditolak' => 'ditolak',
            'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan' => 'diproses',
            'menunggu_pemeriksaan' => 'menunggu-pemeriksaan',
            'perlu_perbaikan' => 'perlu-perbaikan',
            'diverifikasi' => 'diverifikasi',
            default => 'menunggu',
        };
        $transisi = $riwayat->status_sebelumnya
            ? ucfirst(str_replace('_', ' ', $riwayat->status_sebelumnya)) . ' -> ' . ucfirst(str_replace('_', ' ', $riwayat->status_baru))
            : ucfirst(str_replace('_', ' ', $riwayat->status_baru));

        $timelineAktivitas->push([
            'waktu' => $riwayat->waktu_perubahan ?? $riwayat->created_at,
            'judul' => 'Perubahan Status: ' . $transisi,
            'aktor' => $riwayat->pengguna->name ?? 'Sistem',
            'peran' => $peranAktor,
            'kelas' => $kelasR,
            'catatan' => $riwayat->catatan ?: 'Status diperbarui.',
        ]);
    }
    foreach ($deteksiSpams as $spam) {
        $timelineAktivitas->push([
            'waktu' => $spam->created_at,
            'judul' => 'Deteksi Spam: ' . ucfirst(str_replace('_', ' ', $spam->jenis_deteksi)),
            'aktor' => 'Sistem Deteksi Spam',
            'peran' => 'Sistem / Admin',
            'kelas' => $spam->status_peninjauan === 'terkonfirmasi' ? 'ditolak' : 'menunggu',
            'catatan' => 'Status peninjauan: ' . ucfirst(str_replace('_', ' ', $spam->status_peninjauan))
                . ($spam->catatan_uptd ? "\nCatatan UPTD: " . $spam->catatan_uptd : '')
                . ($spam->catatan_admin ? "\nCatatan Admin: " . $spam->catatan_admin : ''),
        ]);
    }

    foreach ($laporan->keluhans ?? [] as $keluhan) {
        $timelineAktivitas->push([
            'waktu' => $keluhan->created_at,
            'judul' => 'Keluhan Tambahan Warga Digabungkan (Radius 30m)',
            'aktor' => $keluhan->pengguna->name ?? 'Masyarakat',
            'peran' => 'Masyarakat',
            'kelas' => 'menunggu',
            'catatan' => $keluhan->keterangan,
        ]);
    }

    foreach ($laporan->bandings ?? [] as $banding) {
        $timelineAktivitas->push([
            'waktu' => $banding->created_at,
            'judul' => 'Pengajuan Banding: ' . ucfirst(str_replace('_', ' ', $banding->jenis_banding)),
            'aktor' => $banding->pengguna->name ?? 'Masyarakat',
            'peran' => 'Masyarakat',
            'kelas' => 'menunggu',
            'catatan' => $banding->alasan_banding . ($banding->tanggapan_admin ? "\nTanggapan: " . $banding->tanggapan_admin : ''),
        ]);
    }

    $timelineAktivitas = $timelineAktivitas
        ->sortByDesc(fn ($item) => $item['waktu'] ? \Carbon\Carbon::parse($item['waktu'])->timestamp : 0)
        ->values();
@endphp

<style>
    .status.menunggu-pemeriksaan {
        background: #ede9fe;
        color: #5b21b6;
    }
    .status.perlu-perbaikan {
        background: #ffedd5;
        color: #c2410c;
    }
    .journey-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
    }
    .journey-step {
        border: 1px solid #e1e9e3;
        border-radius: 10px;
        padding: 12px 14px;
        background: #f9fbfa;
    }
    .journey-step.step-selesai {
        border-color: #b7dfc6;
        background: #eff8f2;
    }
    .journey-step.step-aktif {
        border-color: #9ec5fe;
        background: #f0f6ff;
    }
    .journey-step.step-ditolak {
        border-color: #f5c2c7;
        background: #fdf2f2;
    }
    .journey-step.step-nonaktif {
        opacity: 0.6;
    }
    .journey-title {
        font-size: 12px;
        font-weight: 700;
        color: #1d3528;
        margin-bottom: 4px;
    }
    .journey-detail {
        font-size: 12px;
        color: #4b5e54;
    }
    .journey-time {
        font-size: 11px;
        color: #718078;
        margin-top: 4px;
    }
    .info-caption {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #6b7f74;
        margin-bottom: 3px;
    }
    .bukti-kolom {
        border: 1px solid #e1e9e3;
        border-radius: 10px;
        background: #fbfdfb;
        height: 100%;
    }
    .bukti-kolom-header {
        padding: 12px 16px;
        border-bottom: 1px solid #e6eee8;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }
    .timeline-admin {
        position: relative;
        padding-left: 24px;
    }
    .timeline-admin::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 4px;
        bottom: 4px;
        width: 2px;
        background: #d8e5dc;
    }
    .timeline-admin-item {
        position: relative;
        padding-bottom: 18px;
    }
    .timeline-admin-item:last-child {
        padding-bottom: 0;
    }
    .timeline-admin-dot {
        position: absolute;
        left: -21px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #176b43;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #c8e3d4;
    }
    .catatan-pihak-card {
        border: 1px solid #e1e9e3;
        border-radius: 10px;
        padding: 14px 16px;
        background: #fcfdfc;
        height: 100%;
    }
    @media (max-width: 1199px) {
        .journey-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 575px) {
        .journey-grid {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        .sidebar, .topbar, .btn-no-print {
            display: none !important;
        }
        .content {
            padding: 0 !important;
            max-width: 100% !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
            <h4 class="fw-bold mb-0">Detail Laporan #{{ $laporan->id }}</h4>
            <span class="status {{ $kelasStatus }}">
                <i class="bi {{ $ikonStatus }} me-1"></i>{{ $labelStatus }}
            </span>
            @if ($deteksiSpams->isNotEmpty())
                <span class="badge text-bg-warning">
                    <i class="bi bi-shield-exclamation me-1"></i>Tercatat Deteksi Spam ({{ $deteksiSpams->count() }})
                </span>
            @endif
            @if ($laporan->is_terindikasi_palsu)
                <span class="badge text-bg-danger">
                    <i class="bi bi-exclamation-octagon me-1"></i>Terindikasi Palsu
                </span>
            @endif
            @if (($laporan->jumlah_keluhan ?? 1) > 1)
                <span class="badge text-bg-info">
                    <i class="bi bi-people-fill me-1"></i>{{ $laporan->jumlah_keluhan }} Keluhan Warga
                </span>
            @endif
            @if (($laporan->jumlah_followup ?? 0) > 0)
                <span class="badge text-bg-primary">
                    <i class="bi bi-bell-fill me-1"></i>Follow-up: {{ $laporan->jumlah_followup }}x
                </span>
            @endif
            @if ($laporan->skor_prioritas !== null)
                <span class="badge text-bg-light border text-dark">
                    Skor Prioritas: {{ $laporan->skor_prioritas }}
                </span>
            @endif
        </div>
        <p class="text-secondary mb-0">
            Pemantauan menyeluruh perjalanan laporan dari pelapor, verifikasi UPTD, penugasan supir &amp; armada, hingga penyelesaian.
        </p>
    </div>

    <div class="d-flex gap-2 btn-no-print">
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Cetak Laporan
        </button>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-success">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<!-- 0. RINGKASAN PERJALANAN LAPORAN -->
<div class="panel mb-4">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-signpost-split me-2 text-success"></i>Alur Perjalanan Laporan</span>
        <span class="small text-secondary fw-normal">
            Dibuat: {{ $laporan->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }} WIB
        </span>
    </div>
    <div class="p-4">
        <div class="journey-grid">
            @foreach ($langkahPerjalanan as $langkah)
                <div class="journey-step step-{{ $langkah['status'] }}">
                    <div class="journey-title">{{ $langkah['judul'] }}</div>
                    <div class="journey-detail fw-semibold">{{ $langkah['detail'] }}</div>
                    <div class="journey-time">{{ $langkah['waktu'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- 1 & 2. IDENTITAS PELAPOR & DETAIL TPS -->
<div class="row g-4 mb-4">
    <!-- IDENTITAS PELAPOR -->
    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-vcard me-2 text-success"></i>Identitas Pelapor</span>
                @if ($laporan->pengguna)
                    @if ($laporan->pengguna->email_verified_at)
                        <span class="badge text-bg-success-subtle text-success-emphasis border border-success-subtle">
                            <i class="bi bi-patch-check-fill me-1"></i>Akun Terverifikasi
                        </span>
                    @else
                        <span class="badge text-bg-warning">Belum Verifikasi Email</span>
                    @endif
                @endif
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="info-caption">Nama Pelapor</div>
                        <div class="fw-semibold">{{ $laporan->pengguna->name ?? 'Pengguna tidak tersedia' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Email</div>
                        <div class="fw-semibold text-break">{{ $laporan->pengguna->email ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Peran Akun</div>
                        <div>{{ ucfirst($laporan->pengguna->role ?? 'masyarakat') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Total Laporan Dikirim</div>
                        <div class="fw-semibold">{{ $laporan->pengguna->laporans_count ?? 1 }} laporan</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Terdaftar Sejak</div>
                        <div>{{ $laporan->pengguna?->created_at?->format('d-m-Y') ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Status Indikasi Spam Akun</div>
                        <div>
                            @if ($laporan->pengguna?->is_spammer)
                                <span class="badge text-bg-danger">Ditandai Spammer (Skor: {{ $laporan->pengguna->spam_score ?? 0 }})</span>
                            @elseif (($laporan->pengguna->spam_score ?? 0) > 0)
                                <span class="badge text-bg-warning">Skor Spam: {{ $laporan->pengguna->spam_score }}</span>
                            @else
                                <span class="badge text-bg-light border text-dark">Normal (Skor: 0)</span>
                            @endif
                        </div>
                    </div>

                    @if ($laporan->pengguna)
                        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2 btn-no-print">
                            <a href="{{ route('admin.pengguna.index', ['cari' => $laporan->pengguna->email]) }}"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-person-lines-fill me-1"></i>Lihat Akun di Data Pengguna
                            </a>
                            @if ($deteksiSpams->isNotEmpty())
                                <a href="{{ route('admin.spam.index') }}" class="btn btn-sm btn-outline-warning text-dark">
                                    <i class="bi bi-shield-exclamation me-1"></i>Tinjau di Menu Spam
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL TPS -->
    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <span><i class="bi bi-trash-fill me-2 text-success"></i>Detail TPS &amp; Lokasi Kejadian</span>
                @if ($laporan->tps)
                    <span class="badge text-bg-light border">
                        Status TPS: {{ ucfirst(str_replace('_', ' ', $laporan->tps->status ?? 'aktif')) }}
                    </span>
                @endif
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="info-caption">Nama TPS / Jenis Laporan</div>
                        <div class="fw-bold text-success">{{ $laporan->tps->nama_tps ?? 'Non-TPS / Sampah Liar' }}</div>
                        @if ($laporan->jenis_laporan)
                            <span class="badge text-bg-light border text-dark mt-1">
                                Jenis: {{ strtoupper(str_replace('_', ' ', $laporan->jenis_laporan)) }}
                            </span>
                        @endif
                        @if ($laporan->tps)
                            <div>
                                <a href="{{ route('admin.tps.show', $laporan->tps->id) }}"
                                   class="small text-success text-decoration-none btn-no-print">
                                    Lihat Profil TPS &rarr;
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Wilayah UPTD</div>
                        <div class="fw-semibold">{{ $laporan->wilayah->nama_wilayah ?? $laporan->tps->wilayah->nama_wilayah ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-caption">Alamat TPS</div>
                        <div>{{ $laporan->tps->alamat ?? ($laporan->tps->lokasi ?? '-') }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-caption">Detail Lokasi / Sisi Jalan / Patokan dari Pelapor</div>
                        <div>{{ $laporan->lokasi ?: '-' }}</div>
                        @if ($laporan->sisi_jalan || $laporan->patokan_lokasi)
                            <div class="small text-secondary mt-1">
                                @if ($laporan->sisi_jalan)
                                    Sisi Jalan: <strong>{{ ucfirst($laporan->sisi_jalan) }}</strong>
                                @endif
                                @if ($laporan->sisi_jalan && $laporan->patokan_lokasi)
                                    &bull;
                                @endif
                                @if ($laporan->patokan_lokasi)
                                    Patokan: <strong>{{ $laporan->patokan_lokasi }}</strong>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Koordinat Titik Laporan</div>
                        <div class="small">
                            @if ($punyaKoordinatLaporan)
                                {{ $laporan->latitude }}, {{ $laporan->longitude }}
                            @else
                                <span class="text-secondary">Mengikuti titik TPS</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Koordinat TPS</div>
                        <div class="small">
                            @if ($punyaKoordinatTps)
                                {{ $laporan->tps->latitude }}, {{ $laporan->tps->longitude }}
                            @else
                                <span class="text-secondary">Belum diisi</span>
                            @endif
                        </div>
                    </div>
                    @if ($laporan->tps)
                        <div class="col-sm-6">
                            <div class="info-caption">Terakhir Dilaporkan</div>
                            <div class="small">{{ $laporan->tps->last_reported_at?->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-caption">Terakhir Dibersihkan</div>
                            <div class="small">{{ $laporan->tps->last_cleaned_at?->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>
                    @endif
                    @if ($urlGoogleMaps)
                        <div class="col-12 pt-2 border-top btn-no-print">
                            <a href="{{ $urlGoogleMaps }}" target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-geo-alt-fill me-1"></i>Buka Lokasi di Google Maps
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if ($urlEmbedMaps)
<div class="panel mb-4 btn-no-print">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-map me-2 text-success"></i>Peta Titik Lokasi Laporan / TPS</span>
        <a href="{{ $urlGoogleMaps }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
            <i class="bi bi-box-arrow-up-right me-1"></i>Buka Peta Penuh
        </a>
    </div>
    <div class="p-3">
        <div class="rounded overflow-hidden border">
            <iframe
                src="{{ $urlEmbedMaps }}"
                width="100%"
                height="280"
                style="border: 0; display: block;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
                title="Peta lokasi laporan #{{ $laporan->id }}">
            </iframe>
        </div>
    </div>
</div>
@endif

<!-- 3 & 4. PENGAJUAN TINDAK LANJUT MASYARAKAT & RIWAYAT PERSETUJUAN UPTD -->
<div class="row g-4 mb-4">
    <!-- PENGAJUAN TINDAK LANJUT MASYARAKAT -->
    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <span><i class="bi bi-megaphone me-2 text-success"></i>Pengajuan Tindak Lanjut Masyarakat</span>
                <span class="badge text-bg-light border">
                    {{ ucfirst(str_replace('_', ' ', $laporan->kategori_kondisi ?? '-')) }}
                </span>
            </div>
            <div class="p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="info-caption">Waktu Pengajuan</div>
                        <div class="fw-semibold">
                            {{ $laporan->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }} WIB
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-caption">Kategori Kondisi</div>
                        <div class="fw-semibold">
                            {{ ucfirst(str_replace('_', ' ', $laporan->kategori_kondisi ?? '-')) }}
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-caption">Keluhan &amp; Permohonan Tindak Lanjut</div>
                        <div class="p-3 bg-light rounded border" style="white-space: pre-line;">{{ $laporan->keterangan ?: '-' }}</div>
                    </div>
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small text-success text-uppercase">Penilaian Awal Kondisi TPS (Masyarakat)</span>
                        @if ($penilaianMasyarakat)
                            @php
                                [$rekMasyClass, $rekMasyLabel] = $badgeUrgensi($penilaianMasyarakat->rekomendasi_urgensi);
                            @endphp
                            <span class="badge {{ $rekMasyClass }}">
                                Usulan: {{ $rekMasyLabel }} ({{ number_format((float) $penilaianMasyarakat->skor_urgensi, 2) }}/100)
                            </span>
                        @endif
                    </div>

                    @if ($penilaianMasyarakat)
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Indikator Kondisi</th>
                                        <th style="width: 75px;" class="text-center">Skor</th>
                                        <th>Keterangan Pilihan Pelapor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($indikatorUrgensi as $field => $indikator)
                                        @php $nilai = (int) data_get($penilaianMasyarakat, $field, 0); @endphp
                                        <tr>
                                            <td class="small fw-semibold">{{ $indikator['label'] }}</td>
                                            <td class="text-center"><span class="badge text-bg-light border">{{ $nilai }}/4</span></td>
                                            <td class="small text-secondary">{{ $indikator['pilihan'][$nilai] ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-3 bg-light rounded text-secondary small">
                            Belum terdapat rincian penilaian awal indikator urgensi dari masyarakat pada laporan ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- RIWAYAT PERSETUJUAN & PENILAIAN UPTD -->
    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <span><i class="bi bi-shield-check me-2 text-success"></i>Riwayat Persetujuan &amp; Keputusan UPTD</span>
                <span class="badge {{ $urgensiAkhirClass }}">
                    Urgensi Akhir: {{ $urgensiAkhirLabel }}
                </span>
            </div>
            <div class="p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="info-caption">Verifikasi Awal</div>
                            @if ($verifikasiAwal)
                                <div class="fw-semibold text-success">Disetujui / Diverifikasi</div>
                                <small class="text-secondary d-block">
                                    Oleh: {{ $verifikasiAwal->pengguna->name ?? 'Petugas UPTD' }}
                                </small>
                                <small class="text-secondary d-block">
                                    {{ $verifikasiAwal->waktu_perubahan?->format('d-m-Y H:i') ?? '-' }} WIB
                                </small>
                            @elseif ($laporan->status_laporan === 'ditolak')
                                <div class="fw-semibold text-danger">Ditolak sebelum verifikasi</div>
                            @else
                                <div class="fw-semibold text-warning-emphasis">Menunggu Verifikasi UPTD</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="info-caption">Persetujuan Akhir Hasil</div>
                            @if ($persetujuanAkhir)
                                <div class="fw-semibold {{ $persetujuanAkhir->status_baru === 'selesai' ? 'text-success' : 'text-danger' }}">
                                    {{ $persetujuanAkhir->status_baru === 'selesai' ? 'Bukti Disetujui (Selesai)' : 'Laporan Ditolak' }}
                                </div>
                                <small class="text-secondary d-block">
                                    Oleh: {{ $persetujuanAkhir->pengguna->name ?? 'Petugas UPTD' }}
                                </small>
                                <small class="text-secondary d-block">
                                    {{ $persetujuanAkhir->waktu_perubahan?->format('d-m-Y H:i') ?? '-' }} WIB
                                </small>
                            @else
                                <div class="fw-semibold text-secondary">
                                    {{ $jumlahRevisiBukti > 0 ? 'Dalam Perbaikan (' . $jumlahRevisiBukti . 'x diminta revisi)' : 'Belum Selesai' }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($riwayatPenilaianUptd->isNotEmpty())
                    <div class="mb-3">
                        <div class="fw-bold small text-success text-uppercase mb-2">
                            Penilaian Ulang Urgensi oleh UPTD ({{ $riwayatPenilaianUptd->count() }}x)
                        </div>
                        @foreach ($riwayatPenilaianUptd as $penilaian)
                            @php
                                [$rekUptdClass, $rekUptdLabel] = $badgeUrgensi($penilaian->rekomendasi_urgensi);
                            @endphp
                            <div class="border rounded p-3 mb-2 bg-light">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <div>
                                        <span class="fw-semibold">{{ $penilaian->penilai->name ?? 'Petugas UPTD' }}</span>
                                        <span class="text-secondary small d-block">
                                            {{ $penilaian->created_at?->format('d-m-Y H:i') ?? '-' }} WIB
                                        </span>
                                    </div>
                                    <span class="badge {{ $rekUptdClass }}">
                                        Skor: {{ number_format((float) $penilaian->skor_urgensi, 2) }}/100 &bull; {{ $rekUptdLabel }}
                                    </span>
                                </div>
                                <div class="d-flex flex-wrap gap-2 small mb-2">
                                    @foreach ($indikatorUrgensi as $field => $indikator)
                                        <span class="badge text-bg-white border text-dark">
                                            {{ $indikator['label'] }}: {{ data_get($penilaian, $field) }}/4
                                        </span>
                                    @endforeach
                                </div>
                                @if ($penilaian->catatan)
                                    <div class="small text-dark border-top pt-2 mt-2" style="white-space: pre-line;">{{ $penilaian->catatan }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-3 bg-light rounded text-secondary small mb-3">
                        UPTD belum melakukan penilaian ulang urgensi pada laporan ini.
                    </div>
                @endif

                <div class="border-top pt-3">
                    <div class="fw-bold small text-success text-uppercase mb-2">
                        Daftar Keputusan / Persetujuan UPTD
                    </div>
                    @if ($riwayatPersetujuanUptd->isNotEmpty())
                        <div class="list-group list-group-flush border rounded">
                            @foreach ($riwayatPersetujuanUptd as $keputusan)
                                @php
                                    $kelasK = $statusMap[$keputusan->status_baru][0] ?? 'menunggu';
                                    $labelK = $statusMap[$keputusan->status_baru][1] ?? ucfirst(str_replace('_', ' ', $keputusan->status_baru));
                                @endphp
                                <div class="list-group-item py-2 px-3">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <span class="status {{ $kelasK }}">{{ $labelK }}</span>
                                        <small class="text-secondary">
                                            {{ $keputusan->waktu_perubahan?->format('d-m-Y H:i') ?? '-' }} WIB
                                        </small>
                                    </div>
                                    <div class="small fw-semibold mt-1">
                                        Petugas: {{ $keputusan->pengguna->name ?? 'UPTD' }}
                                    </div>
                                    @if ($keputusan->catatan)
                                        <div class="small text-secondary mt-1" style="white-space: pre-line;">{{ $keputusan->catatan }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary small mb-0">Belum ada riwayat persetujuan atau keputusan dari UPTD.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 5. PENUGASAN SUPIR DAN ARMADA -->
<div class="panel mb-4">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-truck me-2 text-success"></i>Penugasan Supir dan Armada</span>
        <span class="badge {{ $urgensiAkhirClass }}">Tingkat Urgensi: {{ $urgensiAkhirLabel }}</span>
    </div>
    <div class="p-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="border rounded p-3 h-100 bg-light">
                    <div class="info-caption">Petugas Supir Pengangkut</div>
                    @if ($laporan->supir)
                        <div class="fw-bold fs-6 text-dark">{{ $laporan->supir->name }}</div>
                        <div class="small text-secondary">{{ $laporan->supir->email }}</div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="badge text-bg-light border text-dark">
                                Kehadiran: {{ ucfirst(str_replace('_', ' ', $laporan->supir->status_kehadiran ?? 'tidak diketahui')) }}
                            </span>
                            @if ($ruteSupirTps)
                                <span class="badge text-bg-success-subtle text-success-emphasis border border-success-subtle">
                                    Rute TPS: {{ $ruteSupirTps }}
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="fw-semibold text-secondary">Belum ditugaskan</div>
                        <div class="small text-secondary mt-1">Menunggu disposisi supir oleh UPTD.</div>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded p-3 h-100 bg-light">
                    <div class="info-caption">Armada Pengangkutan</div>
                    @if ($laporan->armada)
                        <div class="fw-bold fs-6 text-dark">{{ $laporan->armada->kode_armada }}</div>
                        <div class="small text-secondary">
                            {{ $laporan->armada->jenis_armada ?? 'Armada' }} &bull; No. Pol: {{ $laporan->armada->nomor_polisi ?? '-' }}
                        </div>
                        <div class="mt-2">
                            <span class="badge text-bg-light border text-dark">
                                Status Armada: {{ ucfirst(str_replace('_', ' ', $laporan->armada->status_armada ?? '-')) }}
                            </span>
                        </div>
                        @if ($laporan->armada->keterangan)
                            <div class="small text-secondary mt-2">{{ $laporan->armada->keterangan }}</div>
                        @endif
                    @else
                        <div class="fw-semibold text-secondary">Belum ada armada ditetapkan</div>
                        <div class="small text-secondary mt-1">Armada dapat ditetapkan saat penugasan UPTD.</div>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded p-3 h-100 bg-light">
                    <div class="info-caption">Jadwal &amp; Waktu Penanganan</div>
                    <div class="small mb-1">
                        <span class="text-secondary">Target Batas Waktu:</span>
                        <strong class="d-block">
                            {{ $laporan->target_waktu ? $laporan->target_waktu->format('d-m-Y H:i') . ' WIB' : 'Belum ditetapkan' }}
                        </strong>
                    </div>
                    <div class="small mb-1">
                        <span class="text-secondary">Waktu Mulai Penugasan:</span>
                        <strong class="d-block">
                            {{ $laporan->waktu_mulai ? $laporan->waktu_mulai->format('d-m-Y H:i') . ' WIB' : '-' }}
                        </strong>
                    </div>
                    <div class="small">
                        <span class="text-secondary">Waktu Kirim Bukti ke UPTD:</span>
                        <strong class="d-block">
                            {{ $laporan->waktu_kirim_pemeriksaan ? $laporan->waktu_kirim_pemeriksaan->format('d-m-Y H:i') . ' WIB' : '-' }}
                        </strong>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="info-caption">Instruksi Penanganan dari UPTD</div>
                <div class="p-3 bg-light rounded border" style="white-space: pre-line;">{{ $laporan->instruksi_penanganan ?: 'Tidak ada instruksi khusus yang dicatat.' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- 6. BUKTI SEBELUM DAN SESUDAH PENANGANAN -->
<div class="panel mb-4">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-images me-2 text-success"></i>Bukti Sebelum dan Sesudah Penanganan</span>
        <div class="d-flex gap-2">
            <span class="badge text-bg-light border">Sebelum: {{ $laporan->fotoLaporans->count() }} Foto</span>
            <span class="badge text-bg-success">Sesudah: {{ $laporan->buktiPenanganans->count() }} Foto</span>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-4">
            <!-- BUKTI SEBELUM PENANGANAN (MASYARAKAT) -->
            <div class="col-12 col-xl-6">
                <div class="bukti-kolom">
                    <div class="bukti-kolom-header">
                        <div>
                            <span class="badge text-bg-warning me-1">SEBELUM PENANGANAN</span>
                            <strong class="small">Foto Kondisi TPS dari Masyarakat</strong>
                        </div>
                        <small class="text-secondary">
                            {{ $laporan->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }} WIB
                        </small>
                    </div>
                    <div class="p-3">
                        @if ($laporan->fotoLaporans->isNotEmpty())
                            <div class="row g-3">
                                @foreach ($laporan->fotoLaporans as $foto)
                                    <div class="col-12 col-sm-6">
                                        <div class="border rounded p-2 bg-white h-100">
                                            <a href="{{ \Illuminate\Support\Facades\Storage::url($foto->path_foto) }}" target="_blank" rel="noopener">
                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::url($foto->path_foto) }}"
                                                    alt="Foto sebelum penanganan"
                                                    class="img-fluid rounded border mb-2"
                                                    style="width: 100%; height: 190px; object-fit: cover;"
                                                >
                                            </a>
                                            <div class="small text-secondary text-truncate" title="{{ $foto->nama_file }}">
                                                {{ $foto->nama_file }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-secondary py-4 small">
                                <i class="bi bi-image fs-3 d-block mb-2"></i>
                                Tidak ada foto kondisi awal dari pelapor.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- BUKTI SESUDAH PENANGANAN (SUPIR) -->
            <div class="col-12 col-xl-6">
                <div class="bukti-kolom">
                    <div class="bukti-kolom-header">
                        <div>
                            <span class="badge text-bg-success me-1">SESUDAH PENANGANAN</span>
                            <strong class="small">Foto Bukti dari Petugas Supir</strong>
                        </div>
                        <small class="text-secondary">
                            {{ $pengirimanBukti->count() }} kali pengiriman
                        </small>
                    </div>
                    <div class="p-3">
                        @if ($pengirimanBukti->isNotEmpty())
                            @foreach ($pengirimanBukti as $daftarBukti)
                                @php $pertama = $daftarBukti->first(); @endphp
                                <div class="border rounded p-3 bg-white {{ !$loop->last ? 'mb-3' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <div>
                                            <span class="fw-semibold small text-success">
                                                {{ $pertama->supir->name ?? 'Petugas Supir' }}
                                            </span>
                                            <span class="small text-secondary d-block">
                                                Dikirim: {{ $pertama->waktu_pengiriman?->format('d-m-Y H:i') ?? '-' }} WIB
                                            </span>
                                        </div>
                                        @if ($loop->first)
                                            <span class="badge text-bg-success">Pengiriman Terbaru</span>
                                        @else
                                            <span class="badge text-bg-secondary">Pengiriman Sebelumnya</span>
                                        @endif
                                    </div>

                                    <div class="row g-2 mb-2">
                                        @foreach ($daftarBukti as $bukti)
                                            <div class="col-12 col-sm-6">
                                                <a href="{{ \Illuminate\Support\Facades\Storage::url($bukti->foto_path) }}" target="_blank" rel="noopener">
                                                    <img
                                                        src="{{ \Illuminate\Support\Facades\Storage::url($bukti->foto_path) }}"
                                                        alt="Foto sesudah penanganan"
                                                        class="img-fluid rounded border"
                                                        style="width: 100%; height: 170px; object-fit: cover;"
                                                    >
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="small text-dark border-top pt-2" style="white-space: pre-line;">
                                        <strong>Keterangan Supir:</strong> {{ $pertama->keterangan ?: '-' }}
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-secondary py-4 small">
                                <i class="bi bi-camera fs-3 d-block mb-2"></i>
                                Supir belum mengunggah bukti sesudah penanganan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 6B. KELUHAN GABUNGAN WARGA & PENGAJUAN BANDING -->
@if (($laporan->keluhans && $laporan->keluhans->isNotEmpty()) || ($laporan->bandings && $laporan->bandings->isNotEmpty()) || ($laporan->jumlah_followup ?? 0) > 0)
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-people me-2 text-success"></i>Keluhan Tambahan Warga (Auto-Merge)</span>
                <span class="badge text-bg-light border">
                    Total Keluhan: {{ $laporan->jumlah_keluhan ?? 1 }}
                </span>
            </div>
            <div class="p-4">
                @if ($laporan->keluhans && $laporan->keluhans->isNotEmpty())
                    @foreach ($laporan->keluhans as $keluhan)
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                                <strong>{{ $keluhan->pengguna->name ?? 'Warga' }}</strong>
                                <small class="text-secondary">
                                    {{ $keluhan->created_at?->format('d-m-Y H:i') ?? '-' }} WIB
                                </small>
                            </div>
                            <div class="small text-secondary mb-1">
                                Kategori: {{ ucfirst(str_replace('_', ' ', $keluhan->kategori_kondisi ?? '-')) }}
                                @if ($keluhan->sisi_jalan || $keluhan->patokan_lokasi)
                                    &bull; {{ $keluhan->sisi_jalan ? ucfirst($keluhan->sisi_jalan) : '' }}
                                    {{ $keluhan->patokan_lokasi ? '(' . $keluhan->patokan_lokasi . ')' : '' }}
                                @endif
                            </div>
                            <div class="small text-dark" style="white-space: pre-line;">{{ $keluhan->keterangan }}</div>
                            @if ($keluhan->foto_bukti)
                                <div class="mt-2">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($keluhan->foto_bukti) }}"
                                       target="_blank" rel="noopener"
                                       class="btn btn-xs btn-outline-success py-0 px-2 small">
                                        <i class="bi bi-image me-1"></i>Lihat Foto Keluhan
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-secondary small mb-0">Tidak ada keluhan warga tambahan yang digabungkan ke laporan ini.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-arrow-repeat me-2 text-success"></i>Pengajuan Follow-Up &amp; Banding Masyarakat</span>
                <span class="badge text-bg-light border">
                    Follow-up: {{ $laporan->jumlah_followup ?? 0 }}x
                </span>
            </div>
            <div class="p-4">
                @if (($laporan->jumlah_followup ?? 0) > 0)
                    <div class="alert alert-info small py-2 mb-3">
                        <i class="bi bi-bell me-1"></i>
                        Pelapor telah mengirim pengingat follow-up sebanyak <strong>{{ $laporan->jumlah_followup }} kali</strong>
                        @if ($laporan->terakhir_followup_at)
                            (terakhir: {{ $laporan->terakhir_followup_at->format('d-m-Y H:i') }} WIB).
                        @endif
                    </div>
                @endif

                @if ($laporan->bandings && $laporan->bandings->isNotEmpty())
                    @foreach ($laporan->bandings as $banding)
                        @php
                            $badgeBanding = match ($banding->status_banding) {
                                'diterima' => 'text-bg-success',
                                'ditolak' => 'text-bg-danger',
                                default => 'text-bg-warning',
                            };
                        @endphp
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <div>
                                    <strong class="small">Banding {{ ucfirst(str_replace('_', ' ', $banding->jenis_banding)) }}</strong>
                                    <span class="text-secondary small d-block">
                                        Oleh: {{ $banding->pengguna->name ?? 'Pelapor' }} &bull;
                                        {{ $banding->created_at?->format('d-m-Y H:i') ?? '-' }} WIB
                                    </span>
                                </div>
                                <span class="badge {{ $badgeBanding }}">{{ ucfirst($banding->status_banding) }}</span>
                            </div>

                            <div class="small text-dark mb-2" style="white-space: pre-line;">{{ $banding->alasan_banding }}</div>

                            @if ($banding->foto_bukti_banding)
                                <div class="mb-2">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($banding->foto_bukti_banding) }}"
                                       target="_blank" rel="noopener"
                                       class="btn btn-xs btn-outline-success py-0 px-2 small">
                                        <i class="bi bi-image me-1"></i>Lihat Bukti Banding
                                    </a>
                                </div>
                            @endif

                            @if ($banding->tanggapan_admin)
                                <div class="small border-top pt-2 text-secondary" style="white-space: pre-line;">
                                    <strong>Tanggapan UPTD/Admin:</strong> {{ $banding->tanggapan_admin }}
                                    @if ($banding->waktu_tinjau)
                                        <span class="d-block mt-1">Ditinjau: {{ $banding->waktu_tinjau->format('d-m-Y H:i') }} WIB</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-secondary small mb-0">Belum ada pengajuan banding pada laporan ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- 7. CATATAN AKTIVITAS SETIAP PIHAK -->
<div class="panel mb-4">
    <div class="panel-heading">
        <i class="bi bi-chat-square-text me-2 text-success"></i>Ringkasan Catatan Aktivitas Setiap Pihak
    </div>
    <div class="p-4">
        <div class="row g-3">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="catatan-pihak-card">
                    <div class="fw-bold text-success mb-2"><i class="bi bi-person me-1"></i>Masyarakat (Pelapor)</div>
                    @forelse ($catatanMasyarakat as $item)
                        <div class="small pb-2 mb-2 border-bottom">
                            <div class="fw-semibold">{{ $item['label'] }}</div>
                            <div class="text-secondary" style="font-size: 11px;">
                                {{ $item['waktu'] ? \Carbon\Carbon::parse($item['waktu'])->format('d-m-Y H:i') . ' WIB' : '-' }}
                            </div>
                            <div class="mt-1" style="white-space: pre-line;">{{ $item['isi'] }}</div>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Tidak ada catatan dari masyarakat.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="catatan-pihak-card">
                    <div class="fw-bold text-success mb-2"><i class="bi bi-building-check me-1"></i>Petugas UPTD</div>
                    @forelse ($catatanUptd as $item)
                        <div class="small pb-2 mb-2 border-bottom">
                            <div class="fw-semibold">{{ $item['label'] }}</div>
                            <div class="text-secondary" style="font-size: 11px;">
                                {{ $item['waktu'] ? \Carbon\Carbon::parse($item['waktu'])->format('d-m-Y H:i') . ' WIB' : '-' }}
                            </div>
                            <div class="mt-1" style="white-space: pre-line;">{{ $item['isi'] }}</div>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada catatan aktivitas dari UPTD.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="catatan-pihak-card">
                    <div class="fw-bold text-success mb-2"><i class="bi bi-truck me-1"></i>Petugas Supir</div>
                    @forelse ($catatanSupir as $item)
                        <div class="small pb-2 mb-2 border-bottom">
                            <div class="fw-semibold">{{ $item['label'] }}</div>
                            <div class="text-secondary" style="font-size: 11px;">
                                {{ $item['waktu'] ? \Carbon\Carbon::parse($item['waktu'])->format('d-m-Y H:i') . ' WIB' : '-' }}
                            </div>
                            <div class="mt-1" style="white-space: pre-line;">{{ $item['isi'] }}</div>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada catatan penanganan dari supir.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="catatan-pihak-card">
                    <div class="fw-bold text-success mb-2"><i class="bi bi-shield-lock me-1"></i>Admin / Moderasi</div>
                    @forelse ($catatanAdmin as $item)
                        <div class="small pb-2 mb-2 border-bottom">
                            <div class="fw-semibold">{{ $item['label'] }}</div>
                            <div class="text-secondary" style="font-size: 11px;">
                                {{ $item['waktu'] ? \Carbon\Carbon::parse($item['waktu'])->format('d-m-Y H:i') . ' WIB' : '-' }}
                            </div>
                            <div class="mt-1" style="white-space: pre-line;">{{ $item['isi'] }}</div>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Tidak ada catatan moderasi spam admin untuk laporan ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 8. TIMELINE LENGKAP PERJALANAN & LOG STATUS -->
<div class="panel">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-clock-history me-2 text-success"></i>Log Kronologis Seluruh Aktivitas Laporan</span>
        <span class="badge text-bg-light border">{{ $timelineAktivitas->count() }} Aktivitas</span>
    </div>
    <div class="p-4">
        @if ($timelineAktivitas->isNotEmpty())
            <div class="timeline-admin mb-4">
                @foreach ($timelineAktivitas as $aktivitas)
                    <div class="timeline-admin-item">
                        <div class="timeline-admin-dot"></div>
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <div class="fw-bold">{{ $aktivitas['judul'] }}</div>
                                <div class="small text-secondary">
                                    Oleh: <strong>{{ $aktivitas['aktor'] }}</strong>
                                    <span class="badge text-bg-light border text-dark ms-1">{{ $aktivitas['peran'] }}</span>
                                </div>
                            </div>
                            <div class="small text-secondary">
                                {{ $aktivitas['waktu'] ? \Carbon\Carbon::parse($aktivitas['waktu'])->format('d-m-Y H:i') . ' WIB' : '-' }}
                            </div>
                        </div>
                        @if (!empty($aktivitas['catatan']))
                            <div class="small mt-2 p-2 bg-light rounded border" style="white-space: pre-line;">{{ $aktivitas['catatan'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if ($riwayatUrut->isNotEmpty())
            <div class="border-top pt-4">
                <h6 class="fw-bold mb-3">Tabel Riwayat Perubahan Status</h6>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Waktu Perubahan</th>
                                <th>Status Sebelumnya</th>
                                <th>Status Baru</th>
                                <th>Petugas / Aktor</th>
                                <th>Catatan Tindak Lanjut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatUrut as $riwayat)
                                @php
                                    $classR = $statusMap[$riwayat->status_baru][0] ?? 'menunggu';
                                    $labelR = $statusMap[$riwayat->status_baru][1] ?? ucfirst(str_replace('_', ' ', $riwayat->status_baru));
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $riwayat->waktu_perubahan?->format('d-m-Y H:i') ?? '-' }} WIB</td>
                                    <td>
                                        {{ $riwayat->status_sebelumnya ? ucfirst(str_replace('_', ' ', $riwayat->status_sebelumnya)) : 'Awal' }}
                                    </td>
                                    <td>
                                        <span class="status {{ $classR }}">{{ $labelR }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $riwayat->pengguna->name ?? '-' }}</div>
                                        <small class="text-secondary">{{ ucfirst($riwayat->pengguna->role ?? 'Sistem') }}</small>
                                    </td>
                                    <td style="white-space: pre-line;">{{ $riwayat->catatan ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif ($timelineAktivitas->isEmpty())
            <p class="text-secondary mb-0">Belum ada riwayat aktivitas yang tercatat.</p>
        @endif
    </div>
</div>
@endsection
