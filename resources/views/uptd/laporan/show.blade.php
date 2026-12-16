
@extends('layouts.uptd')

@section('title', 'Detail Laporan')

@section('content')
@php
    $status = $laporan->status_laporan;

    $statusLabel = [
        'menunggu' => 'Menunggu Verifikasi',
        'diverifikasi' => 'Terverifikasi',
        'diproses' => 'Sedang Diproses',
        'ditangani' => 'Sedang Ditangani',
        'menunggu_pemeriksaan' => 'Menunggu Pemeriksaan',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'revisi_penanganan' => 'Revisi Penanganan',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClass = [
        'menunggu' => 'warning',
        'diverifikasi' => 'info',
        'diproses' => 'primary',
        'ditangani' => 'primary',
        'menunggu_pemeriksaan' => 'warning',
        'perlu_perbaikan' => 'danger',
        'revisi_penanganan' => 'warning',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ];

    $penilaianTerakhir = $laporan->penilaianUrgensis
        ->sortByDesc('created_at')
        ->first();

    $latitude = $laporan->latitude ?? $laporan->tps?->latitude;
    $longitude = $laporan->longitude ?? $laporan->tps?->longitude;

    $lokasiPeta = $laporan->lokasi
        ?: ($laporan->tps?->alamat ?? 'Lokasi tidak tersedia');

    $punyaKoordinat = is_numeric($latitude) && is_numeric($longitude);

    $queryPeta = $punyaKoordinat
        ? $latitude . ',' . $longitude
        : $lokasiPeta;

    $urlGoogleMaps = 'https://www.google.com/maps/search/?api=1&query='
        . urlencode($queryPeta);

    $urlEmbedMaps = 'https://www.google.com/maps?q='
        . urlencode($queryPeta)
        . '&z=16&output=embed';

    $riwayats = $laporan->riwayatStatuses
        ->sortByDesc('waktu_perubahan');
@endphp

<style>
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 13px;
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,.035);
    }

    .detail-card h5 {
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 17px;
        color: #263238;
    }

    .detail-item {
        margin-bottom: 15px;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 500;
        color: #263238;
        overflow-wrap: anywhere;
    }

    .foto-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 13px;
    }

    .foto-item {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        background: #f9fafb;
    }

    .foto-item img {
        width: 100%;
        height: 155px;
        object-fit: cover;
        display: block;
    }

    .foto-caption {
        padding: 9px;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .timeline {
        border-left: 2px solid #dbe3ea;
        margin-left: 7px;
        padding-left: 20px;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 22px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -27px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #2563eb;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #bfdbfe;
    }

    .timeline-date {
        font-size: 12px;
        color: #6b7280;
    }

    .timeline-title {
        font-size: 14px;
        font-weight: 700;
        margin: 4px 0;
    }

    .timeline-note {
        font-size: 13px;
        color: #4b5563;
        white-space: pre-line;
    }

    .panel-aksi {
        position: sticky;
        top: 15px;
    }

    .form-section {
        border-top: 1px solid #e5e7eb;
        margin-top: 18px;
        padding-top: 18px;
    }

    .form-section:first-of-type {
        border-top: 0;
        margin-top: 0;
        padding-top: 0;
    }

    .map-frame {
        width: 100%;
        height: 280px;
        border: 0;
        border-radius: 10px;
    }

    .info-note {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 12px;
        border-radius: 9px;
        font-size: 13px;
        color: #475569;
    }

    @media(max-width: 768px) {
        .panel-aksi {
            position: static;
        }

        .detail-card {
            padding: 15px;
        }

        .map-frame {
            height: 220px;
        }
    }
</style>

<div class="container-fluid uptd-detail-laporan-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h4 class="fw-bold mb-1">Detail Laporan #{{ $laporan->id }}</h4>
            <div class="text-muted small">
                Informasi lengkap laporan masyarakat dan penanganannya
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-{{ $statusClass[$status] ?? 'secondary' }} px-3 py-2">
                {{ $statusLabel[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
            </span>

            <a href="{{ route('uptd.laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                Kembali
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-7 col-xl-8">

            {{-- INFORMASI LAPORAN --}}
            <div class="detail-card">
                <h5>
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Informasi Laporan
                </h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Jenis Lokasi</span>
                            <div class="detail-value">
                                @if(($laporan->jenis_laporan ?? 'tps') === 'luar_tps')
                                    Lokasi Umum (Di Luar TPS)
                                @else
                                    {{ $laporan->tps?->nama_tps ?? 'TPS tidak ditemukan' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Nama Pelapor</span>
                            <div class="detail-value">
                                {{ $laporan->pengguna?->name ?? 'Tidak diketahui' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Tanggal Pelaporan</span>
                            <div class="detail-value">
                                {{ $laporan->waktu_pelaporan
                                    ? \Carbon\Carbon::parse($laporan->waktu_pelaporan)->format('d M Y, H:i')
                                    : $laporan->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Skor Kredibilitas Pelapor</span>
                            <div class="detail-value">
                                {{ $laporan->pengguna?->skor_kredibilitas ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if(($laporan->jenis_laporan ?? '') === 'luar_tps')
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">Kecamatan</span>
                                <div class="detail-value">
                                    {{ $laporan->kecamatan ?? '-' }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Kategori Laporan</span>
                            <div class="detail-value">
                                {{ ucfirst(str_replace('_', ' ', $laporan->kategori_sampah ?? '-')) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="detail-item">
                            <span class="detail-label">Alamat / Lokasi</span>
                            <div class="detail-value">
                                {{ $lokasiPeta }}
                            </div>
                        </div>
                    </div>

                    @if($laporan->sisi_jalan)
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">Sisi Jalan</span>
                                <div class="detail-value">
                                    {{ ucfirst(str_replace('_', ' ', $laporan->sisi_jalan)) }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($laporan->patokan_lokasi)
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">Patokan Lokasi</span>
                                <div class="detail-value">
                                    {{ $laporan->patokan_lokasi }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-12">
                        <div class="detail-item">
                            <span class="detail-label">Keterangan Laporan</span>
                            <div class="detail-value" style="white-space: pre-line;">
                                {{ $laporan->keterangan ?? 'Tidak ada keterangan.' }}
                            </div>
                        </div>
                    </div>
                </div>

                @if($laporan->tingkat_urgensi)
                    <div class="info-note mt-3">
                        <strong>Tingkat Urgensi:</strong>
                        <span class="badge bg-danger ms-1">
                            {{ ucfirst(str_replace('_', ' ', $laporan->tingkat_urgensi)) }}
                        </span>
                    </div>
                @endif

                @if($laporan->is_terindikasi_palsu)
                    <div class="alert alert-danger mt-3 mb-0">
                        <strong>Perhatian:</strong> Laporan ini ditandai terindikasi palsu atau iseng.
                    </div>
                @endif
            </div>

            {{-- KELUHAN TAMBAHAN --}}
            @if($laporan->keluhans->isNotEmpty())
                <div class="detail-card">
                    <h5>
                        <i class="bi bi-chat-left-text me-2"></i>
                        Keluhan Tambahan Warga
                        <span class="badge bg-secondary">{{ $laporan->keluhans->count() }}</span>
                    </h5>

                    @foreach($laporan->keluhans as $idx => $keluhan)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="fw-bold mb-2">
                                #{{ $idx + 1 }} -
                                {{ ucfirst(str_replace('_', ' ', $keluhan->kategori_kondisi ?? '-')) }}
                            </div>

                            <div class="small text-muted mb-2">
                                Pelapor:
                                {{ $keluhan->pengguna?->name ?? 'Warga' }}
                                &bull;
                                {{ $keluhan->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>

                            @if($keluhan->sisi_jalan)
                                <div class="small mb-1">
                                    <strong>Sisi Jalan:</strong>
                                    {{ ucfirst(str_replace('_', ' ', $keluhan->sisi_jalan)) }}
                                </div>
                            @endif

                            @if($keluhan->patokan_lokasi)
                                <div class="small mb-1">
                                    <strong>Patokan:</strong>
                                    {{ $keluhan->patokan_lokasi }}
                                </div>
                            @endif

                            <div class="small" style="white-space: pre-line;">
                                {{ $keluhan->keterangan ?? '-' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- PETA LOKASI --}}
            <div class="detail-card">
                <h5>
                    <i class="bi bi-geo-alt me-2"></i>
                    Lokasi Laporan
                </h5>

                <div class="mb-3">
                    <div class="detail-label">Alamat / Keterangan Lokasi</div>
                    <div class="detail-value">{{ $lokasiPeta }}</div>
                </div>

                @if($punyaKoordinat)
                    <div class="small text-muted mb-3">
                        Koordinat GPS:
                        {{ $latitude }}, {{ $longitude }}
                    </div>

                    <iframe
                        class="map-frame"
                        src="{{ $urlEmbedMaps }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>

                    <a href="{{ $urlGoogleMaps }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-primary btn-sm mt-3">
                        <i class="bi bi-map me-1"></i>
                        Buka di Google Maps
                    </a>
                @else
                    <div class="alert alert-warning mb-0">
                        Koordinat GPS belum tersedia. Peta tidak dapat ditampilkan.
                    </div>
                @endif
            </div>

            {{-- FOTO LAPORAN --}}
            <div class="detail-card">
                <h5>
                    <i class="bi bi-camera me-2"></i>
                    Foto Laporan
                    <span class="badge bg-secondary">{{ $laporan->fotoLaporans->count() }}</span>
                </h5>

                @if($laporan->fotoLaporans->isEmpty())
                    <div class="text-muted small">
                        Tidak ada foto pada laporan ini.
                    </div>
                @else
                    <div class="foto-grid">
                        @foreach($laporan->fotoLaporans as $foto)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($foto->path_foto) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="foto-item text-decoration-none text-dark">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($foto->path_foto) }}"
                                    alt="Foto laporan"
                                    loading="lazy">

                                <div class="foto-caption">
                                    {{ $foto->nama_file ?? 'Foto laporan' }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- BUKTI PENANGANAN --}}
            <div class="detail-card">
                <h5>
                    <i class="bi bi-images me-2"></i>
                    Bukti Penanganan Supir
                    <span class="badge bg-secondary">{{ $laporan->buktiPenanganans->count() }}</span>
                </h5>

                @if($laporan->buktiPenanganans->isEmpty())
                    <div class="text-muted small">
                        Belum ada bukti penanganan yang dikirim oleh supir.
                    </div>
                @else
                    @foreach($laporan->buktiPenanganans as $bukti)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                                <strong>
                                    {{ $bukti->supir?->name ?? 'Supir' }}
                                </strong>

                                <span class="small text-muted">
                                    {{ $bukti->waktu_pengiriman?->format('d M Y, H:i') ?? '-' }}
                                </span>
                            </div>

                            @if($bukti->keterangan)
                                <div class="small mb-3" style="white-space: pre-line;">
                                    {{ $bukti->keterangan }}
                                </div>
                            @endif

                            @if($bukti->foto_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($bukti->foto_path) }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($bukti->foto_path) }}"
                                        alt="Bukti penanganan supir"
                                        loading="lazy"
                                        style="width:100%;max-width:380px;max-height:260px;object-fit:cover;border-radius:10px;">
                                </a>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- RIWAYAT STATUS --}}
            <div class="detail-card">
                <h5>
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Status
                </h5>

                @if($riwayats->isEmpty())
                    <div class="text-muted small">
                        Belum ada riwayat perubahan status.
                    </div>
                @else
                    <div class="timeline">
                        @foreach($riwayats as $riwayat)
                            <div class="timeline-item">
                                <div class="timeline-date">
                                    {{ $riwayat->waktu_perubahan
                                        ? \Carbon\Carbon::parse($riwayat->waktu_perubahan)->format('d M Y, H:i')
                                        : '-' }}

                                    @if($riwayat->pengguna)
                                        &bull; {{ $riwayat->pengguna->name }}
                                    @endif
                                </div>

                                <div class="timeline-title">
                                    @if($riwayat->status_sebelumnya)
                                        {{ ucfirst(str_replace('_', ' ', $riwayat->status_sebelumnya)) }}
                                        &rarr;
                                    @endif

                                    {{ ucfirst(str_replace('_', ' ', $riwayat->status_baru)) }}
                                </div>

                                @if($riwayat->catatan)
                                    <div class="timeline-note">
                                        {{ $riwayat->catatan }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-5 col-xl-4">
            <div class="panel-aksi">

                {{-- INFORMASI PENUGASAN --}}
                <div class="detail-card">
                    <h5>
                        <i class="bi bi-truck me-2"></i>
                        Informasi Penugasan
                    </h5>

                    <div class="detail-item">
                        <span class="detail-label">Supir</span>
                        <div class="detail-value">
                            {{ $laporan->supir?->name ?? 'Belum ditugaskan' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Armada</span>
                        <div class="detail-value">
                            {{ $laporan->armada
                                ? $laporan->armada->kode_armada . ' - ' . $laporan->armada->nomor_polisi
                                : 'Belum ditentukan' }}
                        </div>
                    </div>

                    @if($laporan->target_waktu)
                        <div class="detail-item">
                            <span class="detail-label">Target Waktu</span>
                            <div class="detail-value">
                                {{ \Carbon\Carbon::parse($laporan->target_waktu)->format('d M Y, H:i') }}
                            </div>
                        </div>
                    @endif

                    @if($laporan->instruksi_penanganan)
                        <div class="detail-item">
                            <span class="detail-label">Instruksi Penanganan</span>
                            <div class="detail-value">
                                {{ $laporan->instruksi_penanganan }}
                            </div>
                        </div>
                    @endif
                </div>

                {{-- PANEL AKSI --}}
                <div class="detail-card">
                    <h5>
                        <i class="bi bi-clipboard-check me-2"></i>
                        Panel Aksi UPTD
                    </h5>

                    {{-- VERIFIKASI --}}
                    @if(in_array($status, ['menunggu', 'revisi_penanganan'], true))
                        <div class="form-section">
                            <div class="alert alert-info small">
                                Laporan ini menunggu verifikasi dari petugas UPTD.
                            </div>

                            <form action="{{ route('uptd.laporan.verifikasi', $laporan->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi laporan ini?')">
                                @csrf

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Verifikasi Laporan
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- PENOLAKAN --}}
                    @if(in_array($status, ['menunggu', 'diverifikasi'], true))
                        <div class="form-section">
                            <form action="{{ route('uptd.laporan.tolak', $laporan->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menolak laporan ini?')">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Alasan Penolakan <span class="text-danger">*</span>
                                    </label>

                                    <textarea
                                        name="catatan_tolak"
                                        class="form-control"
                                        rows="3"
                                        maxlength="500"
                                        required
                                        placeholder="Jelaskan alasan laporan ditolak...">{{ old('catatan_tolak') }}</textarea>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        type="checkbox"
                                        name="terindikasi_palsu"
                                        value="1"
                                        class="form-check-input"
                                        id="terindikasi_palsu"
                                        {{ old('terindikasi_palsu') ? 'checked' : '' }}>

                                    <label class="form-check-label small" for="terindikasi_palsu">
                                        Tandai laporan palsu/iseng
                                        (pengurangan poin kredibilitas)
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Konfirmasi Penolakan
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- PENILAIAN URGENSI --}}
                    @if(in_array($status, ['menunggu', 'diverifikasi', 'revisi_penanganan'], true))
                        <div class="form-section">
                            <h6 class="fw-bold mb-3">Penilaian Tingkat Urgensi</h6>

                            @if($penilaianTerakhir)
                                <div class="info-note mb-3">
                                    <div>
                                        <strong>Skor sebelumnya:</strong>
                                        {{ $penilaianTerakhir->skor_urgensi ?? '-' }}
                                    </div>
                                    <div>
                                        <strong>Rekomendasi sistem:</strong>
                                        {{ ucfirst(str_replace('_', ' ', $penilaianTerakhir->rekomendasi_urgensi ?? '-')) }}
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('uptd.laporan.verifikasi-urgensi', $laporan->id) }}"
                                  method="POST">
                                @csrf

                                @php
                                    $komponenUrgensi = [
                                        'kepenuhan_tps' => 'Kepenuhan TPS',
                                        'sampah_meluber' => 'Sampah Meluber',
                                        'dampak_lingkungan' => 'Dampak Lingkungan',
                                        'bau_hama' => 'Bau dan Hama',
                                        'gangguan_masyarakat' => 'Gangguan Masyarakat',
                                    ];
                                @endphp

                                @foreach($komponenUrgensi as $field => $label)
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">
                                            {{ $label }}
                                        </label>

                                        <select
                                            name="{{ $field }}"
                                            class="form-select"
                                            required>
                                            <option value="">Pilih nilai (1-4)</option>

                                            @for($nilai = 1; $nilai <= 4; $nilai++)
                                                <option
                                                    value="{{ $nilai }}"
                                                    {{ (string) old($field, $penilaianTerakhir?->$field) === (string) $nilai ? 'selected' : '' }}>
                                                    {{ $nilai }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                @endforeach

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">
                                        Tingkat Urgensi Akhir
                                    </label>

                                    <select name="tingkat_urgensi" class="form-select">
                                        <option value="">Ikuti rekomendasi sistem</option>
                                        <option value="rendah" {{ old('tingkat_urgensi') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                                        <option value="sedang" {{ old('tingkat_urgensi') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                        <option value="tinggi" {{ old('tingkat_urgensi') === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                        <option value="sangat_tinggi" {{ old('tingkat_urgensi') === 'sangat_tinggi' ? 'selected' : '' }}>Sangat Tinggi</option>
                                    </select>

                                    <small class="text-muted">
                                        Jika berbeda dari rekomendasi sistem, alasan perubahan wajib diisi.
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">
                                        Alasan Perubahan
                                    </label>

                                    <textarea
                                        name="alasan_perubahan"
                                        class="form-control"
                                        rows="2"
                                        maxlength="1000"
                                        placeholder="Isi jika urgensi akhir berbeda dari rekomendasi...">{{ old('alasan_perubahan') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">
                                        Catatan Pemeriksaan
                                    </label>

                                    <textarea
                                        name="catatan"
                                        class="form-control"
                                        rows="2"
                                        maxlength="1000"
                                        placeholder="Catatan tambahan pemeriksaan...">{{ old('catatan') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Penilaian Urgensi
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- PENUGASAN SUPIR --}}
                    @if($status === 'diverifikasi' && empty($laporan->id_supir))
                        <div class="form-section">
                            <h6 class="fw-bold mb-2">Penugasan Supir</h6>

                            @if(empty($laporan->tingkat_urgensi))
                                <div class="alert alert-warning small">
                                    Tetapkan tingkat urgensi terlebih dahulu sebelum menugaskan supir.
                                </div>
                            @else
                                <form action="{{ route('uptd.laporan.tugaskan', $laporan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menugaskan laporan ini?')">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Supir <span class="text-danger">*</span>
                                        </label>

                                        <select name="id_supir" class="form-select" required>
                                            <option value="">-- Pilih Supir Tersedia --</option>

                                            @foreach($supirList as $supir)
                                                <option
                                                    value="{{ $supir->id }}"
                                                    @disabled(!$supir->boleh_ditugaskan)
                                                    {{ (string) old('id_supir') === (string) $supir->id ? 'selected' : '' }}>
                                                    {{ $supir->name }} ({{ $supir->status_penugasan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Armada (Opsional)</label>

                                        <select name="id_armada" class="form-select">
                                            <option value="">-- Tanpa Armada --</option>

                                            @foreach($armadaList as $arm)
                                                <option
                                                    value="{{ $arm->id }}"
                                                    {{ (string) old('id_armada') === (string) $arm->id ? 'selected' : '' }}>
                                                    {{ $arm->kode_armada }} - {{ $arm->nomor_polisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Target Waktu</label>

                                        <input
                                            type="datetime-local"
                                            name="target_waktu"
                                            class="form-control"
                                            value="{{ old('target_waktu') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Instruksi Penanganan</label>

                                        <textarea
                                            name="instruksi_penanganan"
                                            class="form-control"
                                            rows="3"
                                            maxlength="1000"
                                            placeholder="Berikan instruksi kepada supir...">{{ old('instruksi_penanganan') }}</textarea>
                                    </div>

                                    {{-- PENGGABUNGAN LAPORAN TPS --}}
                                    @if($laporan->id_tps && $laporanTersediaUntukDigabung->isNotEmpty())
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">
                                                Gabungkan Laporan Lain (Opsional)
                                            </label>

                                            <div class="info-note mb-2">
                                                Hanya laporan dari TPS yang sama, sudah diverifikasi, dan belum ditugaskan yang dapat digabung.
                                            </div>

                                            @foreach($laporanTersediaUntukDigabung as $laporanLain)
                                                <div class="form-check mb-2">
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input"
                                                        name="laporan_ids[]"
                                                        value="{{ $laporanLain->id }}"
                                                        id="laporan_{{ $laporanLain->id }}"
                                                        {{ in_array((string) $laporanLain->id, old('laporan_ids', [])) ? 'checked' : '' }}>

                                                    <label
                                                        class="form-check-label small"
                                                        for="laporan_{{ $laporanLain->id }}">
                                                        Laporan #{{ $laporanLain->id }}
                                                        &mdash;
                                                        {{ $laporanLain->pengguna?->name ?? 'Warga' }}
                                                        &mdash;
                                                        {{ $laporanLain->created_at?->format('d M Y') }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-truck me-1"></i>
                                        Tugaskan Supir
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    {{-- PEMERIKSAAN BUKTI --}}
                    @if($status === 'menunggu_pemeriksaan')
                        <div class="form-section">
                            <div class="alert alert-warning small">
                                Supir telah mengirim bukti penanganan. Periksa foto dan keterangan sebelum menyelesaikan laporan.
                            </div>

                            <form action="{{ route('uptd.laporan.setujui-bukti', $laporan->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Setujui bukti penanganan dan selesaikan laporan ini?')">
                                @csrf

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Setujui Bukti & Selesaikan
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- STATUS LAIN --}}
                    @if(!in_array($status, [
                        'menunggu',
                        'diverifikasi',
                        'revisi_penanganan',
                        'menunggu_pemeriksaan'
                    ], true))
                        <div class="info-note">
                            <strong>Status saat ini:</strong>
                            {{ $statusLabel[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}.

                            @if($status === 'diproses' || $status === 'ditangani')
                                Laporan sedang dalam proses penanganan oleh supir.
                            @elseif($status === 'selesai')
                                Penanganan laporan telah selesai.
                            @elseif($status === 'ditolak')
                                Laporan telah ditolak.
                            @endif
                        </div>
                    @endif
                </div>

                {{-- PENGAJUAN BANDING --}}
                @if($laporan->bandings->isNotEmpty())
                    <div class="detail-card">
                        <h5>
                            <i class="bi bi-chat-square-text me-2"></i>
                            Pengajuan Banding Warga
                        </h5>

                        @foreach($laporan->bandings as $banding)
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <strong class="small">
                                        {{ $banding->jenis_banding === 'penolakan'
                                            ? 'Banding Penolakan'
                                            : 'Banding Laporan Belum Bersih' }}
                                    </strong>

                                    <span class="badge bg-{{ $banding->status_banding === 'menunggu' ? 'warning' : ($banding->status_banding === 'diterima' ? 'success' : 'danger') }}">
                                        {{ ucfirst($banding->status_banding) }}
                                    </span>
                                </div>

                                <div class="small text-muted mb-2">
                                    Pengaju:
                                    {{ $banding->pengguna?->name ?? 'Warga' }}
                                </div>

                                <div class="small fw-semibold">Alasan Warga:</div>
                                <div class="small mb-3" style="white-space: pre-line;">
                                    {{ $banding->alasan_banding }}
                                </div>

                                @if($banding->foto_bukti_banding)
                                    <div class="mb-3">
                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($banding->foto_bukti_banding) }}"
                                            target="_blank"
                                            rel="noopener noreferrer">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($banding->foto_bukti_banding) }}"
                                                alt="Foto bukti banding"
                                                loading="lazy"
                                                style="width:100%;max-width:280px;border-radius:9px;">
                                        </a>
                                    </div>
                                @endif

                                @if($banding->status_banding === 'menunggu')
                                    <form
                                        action="{{ route('uptd.banding.keputusan', $banding->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Simpan keputusan banding ini?')">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">
                                                Keputusan
                                            </label>

                                            <select name="keputusan" class="form-select" required>
                                                <option value="">-- Pilih Keputusan --</option>
                                                <option value="diterima">Terima Banding</option>
                                                <option value="ditolak">Tolak Banding</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">
                                                Tanggapan UPTD
                                            </label>

                                            <textarea
                                                name="tanggapan_admin"
                                                class="form-control"
                                                rows="3"
                                                maxlength="1000"
                                                placeholder="Berikan tanggapan terhadap banding warga..."></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            Simpan Keputusan Banding
                                        </button>
                                    </form>
                                @elseif($banding->tanggapan_admin)
                                    <div class="info-note">
                                        <strong>Tanggapan UPTD:</strong>
                                        <div class="mt-1" style="white-space: pre-line;">
                                            {{ $banding->tanggapan_admin }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
