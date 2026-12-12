@extends('layouts.uptd')

@section('title', 'Detail Laporan #' . $laporan->id . ' - UPTD')
@section('page-title', 'Detail Laporan')

@push('styles')
<style>
    .info-label  { font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #6b7f74; margin-bottom: 3px; }
    .info-value  { font-size: 14.5px; color: #1a2e22; }

    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px; border-radius: 20px;
        font-size: 12.5px; font-weight: 600;
    }
    .sb-menunggu    { background:#fff4dc; color:#b7791f; }
    .sb-diverifikasi{ background:#dbeafe; color:#1d4ed8; }
    .sb-diproses    { background:#ede9fe; color:#5b21b6; }
    .sb-ditangani   { background:#d1fae5; color:#065f46; }
    .sb-selesai     { background:#dcfce7; color:#15803d; }
    .sb-ditolak     { background:#fee2e2; color:#991b1b; }

    .timeline { position: relative; padding-left: 24px; }
    .timeline::before {
        content: ''; position: absolute; left: 7px; top: 0; bottom: 0;
        width: 2px; background: #dde8e1; border-radius: 1px;
    }
    .tl-item { position: relative; padding-bottom: 20px; }
    .tl-item:last-child { padding-bottom: 0; }
    .tl-dot {
        position: absolute; left: -20px; top: 3px;
        width: 14px; height: 14px; border-radius: 50%;
        background: #176b43; border: 2px solid #fff;
        box-shadow: 0 0 0 2px #c8e3d4;
    }
    .tl-time { font-size: 11px; color: #6b7f74; margin-bottom: 2px; }
    .tl-desc { font-size: 13px; font-weight: 500; color: #1a2e22; }
    .tl-note { font-size: 12.5px; color: #4b5e54; margin-top: 2px; }

    .panel-aksi { border: 1.5px solid #dde8e1; border-radius: 12px; padding: 20px; background: #fff; }
    .panel-aksi h6 { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #6b7f74; margin-bottom: 14px; }
    .panel-aksi .form-label { font-size: 12.5px; font-weight: 600; }

    .urgensi-badge {
        display: inline-block;
        padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }
    .urgensi-rendah  { background: #d1fae5; color: #065f46; }
    .urgensi-sedang  { background: #fef9c3; color: #854d0e; }
    .urgensi-tinggi  { background: #fee2e2; color: #991b1b; }
    .urgensi-sangat_tinggi { background: #fce7f3; color: #9d174d; }

    .foto-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 14px;
        width: 100%;
    }
    .foto-grid .foto-item a {
        display: block; width: 100%; overflow: hidden; border-radius: 10px; background: #f1f5f2;
    }
    .foto-grid .foto-item img {
        display: block !important; width: 100% !important; height: 190px !important;
        object-fit: cover !important; border-radius: 10px; border: 1px solid #dde8e1;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('uptd.laporan.index') }}" class="d-inline-flex align-items-center gap-1 text-muted small mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Laporan
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h4 class="fw-bold mb-0">Laporan #{{ $laporan->id }}</h4>
            @php
                $sbMap = [
                    'menunggu'             => ['sb-menunggu',     'bi-clock-history',       'Menunggu'],
                    'diverifikasi'         => ['sb-diverifikasi', 'bi-check-circle',        'Diverifikasi'],
                    'diproses'             => ['sb-diproses',     'bi-arrow-repeat',        'Diproses'],
                    'ditangani'            => ['sb-ditangani',    'bi-tools',               'Ditangani'],
                    'selesai'              => ['sb-selesai',      'bi-check2-circle',       'Selesai'],
                    'ditolak'              => ['sb-ditolak',      'bi-x-circle',            'Ditolak'],
                    'menunggu_pemeriksaan' => ['sb-diproses',     'bi-hourglass-split',     'Menunggu Pemeriksaan'],
                    'perlu_perbaikan'      => ['sb-diverifikasi', 'bi-exclamation-circle',  'Perlu Perbaikan'],
                    'revisi_penanganan'    => ['sb-diverifikasi', 'bi-arrow-counterclockwise','Revisi Penanganan (Banding)'],
                ];
                [$sbClass, $sbIcon, $sbLabel] = $sbMap[$laporan->status_laporan] ?? ['sb-menunggu','bi-circle', ucfirst(str_replace('_', ' ', $laporan->status_laporan))];
            @endphp
            <span class="status-badge {{ $sbClass }}">
                <i class="bi {{ $sbIcon }}"></i> {{ $sbLabel }}
            </span>

            <span class="badge bg-success-subtle text-success border border-success-subtle">
                Prioritas: {{ $laporan->skor_prioritas ?? 10 }} Poin
            </span>

            @if(($laporan->jumlah_keluhan ?? 1) > 1)
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ $laporan->jumlah_keluhan }} Keluhan Digabung (Radius 30m)
                </span>
            @endif

            @if($laporan->is_terindikasi_palsu)
                <span class="badge bg-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Anomali GPS / Terindikasi Palsu
                </span>
            @endif
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-7 col-xl-8">

            {{-- Info Laporan --}}
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#176b43"><i class="bi bi-info-circle me-1"></i>Informasi Laporan</h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-label">Nama TPS / Jenis Lokasi</div>
                            <div class="info-value">{{ $laporan->tps->nama_tps ?? 'Lokasi Umum (Di Luar TPS)' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Pelapor Utama</div>
                            <div class="info-value">
                                {{ $laporan->pengguna->name ?? '-' }}
                                <span class="badge bg-light text-dark border ms-1">
                                    Kredibilitas: {{ $laporan->pengguna->skor_kredibilitas ?? 100 }}/100
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Kategori Kondisi</div>
                            <div class="info-value">{{ ucfirst(str_replace('_', ' ', $laporan->kategori_kondisi)) }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Waktu Pelaporan</div>
                            <div class="info-value">
                                {{ $laporan->waktu_pelaporan ? $laporan->waktu_pelaporan->format('d M Y, H:i') : '-' }}
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-label">Lokasi</div>
                            <div class="info-value">{{ $laporan->lokasi ?: ($laporan->tps->alamat ?? '-') }}</div>
                        </div>
                        @if($laporan->sisi_jalan || $laporan->patokan_lokasi)
                        <div class="col-sm-6">
                            <div class="info-label">Sisi Jalan</div>
                            <div class="info-value">{{ ucfirst(str_replace('_', ' ', $laporan->sisi_jalan ?? '-')) }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Patokan Lokasi</div>
                            <div class="info-value">{{ $laporan->patokan_lokasi ?: '-' }}</div>
                        </div>
                        @endif
                        <div class="col-12">
                            <div class="info-label">Keterangan</div>
                            <div class="info-value" style="white-space:pre-line">{{ $laporan->keterangan ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian Keluhan Terkonsolidasi (Radius 30 Meter) --}}
            @if($laporan->keluhans->count() > 0)
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1" style="color:#176b43">
                        <i class="bi bi-layers me-1"></i>Rincian Keluhan Terkonsolidasi ({{ $laporan->keluhans->count() }} Keluhan dalam Radius 30m)
                    </h6>
@foreach($laporan->keluhans as $idx => $keluhan)



#{{ $idx + 1 }} • {{ ucfirst(str_replace('', ' ', $keluhan->kategori_kondisi)) }}


Pelapor: {{ $keluhan->pengguna->name ?? 'Warga' }} • {{ $keluhan->created_at?->format('d M Y, H:i') }}



Sisi Jalan: {{ ucfirst(str_replace('', ' ', $keluhan->sisi_jalan ?? '-')) }}
@if($keluhan->patokan_lokasi)
| Patokan: {{ $keluhan->patokan_lokasi }}
@endif

{{ $keluhan->keterangan }}

@endforeach



@endif
{{-- Peta Lokasi Laporan (Mendukung TPS & Luar TPS) --}}
@php
$lokasiPeta = $laporan->lokasi ?: ($laporan->tps->alamat ?? '');
$latitude = $laporan->latitude ?? ($laporan->tps->latitude ?? null);
$longitude = $laporan->longitude ?? ($laporan->tps->longitude ?? null);
$punyaKoordinat = is_numeric($latitude) && is_numeric($longitude);
$queryPeta = $punyaKoordinat ? $latitude . ',' . $longitude : $lokasiPeta;
$urlGoogleMaps = 'google.com' . urlencode($queryPeta);
$urlEmbedMaps = 'google.com' . urlencode($queryPeta) . '&z=16&output=embed';
@endphp
@if($queryPeta)




{{ $lokasiPeta }}
@if($punyaKoordinat)
Koordinat GPS: {{ $latitude }}, {{ $longitude }}
@endif



@endif
{{-- Foto Laporan --}}


Foto Laporan
@if($laporan->fotoLaporans->isEmpty())
Tidak ada foto pada laporan ini.
@else

@foreach($laporan->fotoLaporans as $foto)




{{ $foto->nama_file }}

@endforeach

@endif

{{-- Bukti Penanganan dari Supir --}}


Bukti Penanganan Supir
@if($laporan->buktiPenanganans->isEmpty())
Belum ada bukti penanganan yang dikirim oleh supir.
@else

@foreach($laporan->buktiPenanganans as $bukti)




{{ $bukti->supir->name ?? 'Supir' }}
{{ $bukti->keterangan }}

@endforeach

@endif

{{-- Riwayat Status --}}


Riwayat Status
@php $riwayats = $laporan->riwayatStatuses->sortByDesc('waktu_perubahan'); @endphp
@if($riwayats->isEmpty())
Belum ada riwayat status.
@else

@foreach($riwayats as $riwayat)



{{ $riwayat->waktu_perubahan ? \Carbon\Carbon::parse($riwayat->waktu_perubahan)->format('d M Y, H:i') : '-' }}
@if($riwayat->pengguna) • {{ $riwayat->pengguna->name }} @endif


@if($riwayat->status_sebelumnya)
{{ ucfirst($riwayat->status_sebelumnya) }} →
@endif
{{ ucfirst($riwayat->status_baru) }}

@if($riwayat->catatan)
{{ $riwayat->catatan }}
@endif

@endforeach

@endif


{{-- KOLOM KANAN (Panel Aksi UPTD + Keputusan Banding) --}}
{{-- PANEL PENGAJUAN BANDING DARI MASYARAKAT --}}
@if($laporan->bandings->count() > 0)

Pengajuan Banding Warga
@foreach($laporan->bandings as $banding)



{{ $banding->jenis_banding === 'penolakan' ? 'Banding Penolakan' : 'Banding Belum Bersih' }}

{{ ucfirst($banding->status_banding) }}
Alasan Warga:
{{ $banding->alasan_banding }}
@if($banding->foto_bukti_banding)



@endif
@if($banding->status_banding === 'menunggu')

@csrf





 Terima Banding


 Tolak



@elseif($banding->tanggapan_admin)

Tanggapan UPTD: {{ $banding->tanggapan_admin }}

@endif

@endforeach

@endif
{{-- PANEL AKSI STANDAR UPTD --}}

Panel Aksi UPTD
@if(in_array($laporan->status_laporan, ['menunggu', 'revisi_penanganan']))
Laporan ini menunggu verifikasi dari Anda.
@csrf

 Verifikasi Laporan

 Tolak Laporan
@csrf
Alasan Penolakan *
Tandai laporan palsu/iseng (kurangi -30 poin kredibilitas pelapor)
Konfirmasi Penolakan


@elseif($laporan->status_laporan === 'diverifikasi')
@if(empty($laporan->tingkat_urgensi))

Tetapkan tingkat urgensi terlebih dahulu sebelum menugaskan supir.


@csrf





Tingkat Urgensi Akhir
Rendah
Sedang
Tinggi
Sangat Tinggi


Alasan / Catatan Penetapan
Ditetapkan berdasarkan kondisi lapangan.

Simpan Tingkat Urgensi

@else

@csrf
Supir *
-- Pilih Supir Tersedia --
@foreach($supirList as $supir)
<option value="{{ $supir->id }}" @disabled(!$supir->boleh_ditugaskan)>
{{ $supir->name }} ({{ $supir->status_penugasan }})

@endforeach


Armada (Opsional)
-- Pilih Armada --
@foreach($armadaList as $arm)
{{ $arm->kode_armada }} - {{ $arm->nomor_polisi }}
@endforeach


Instruksi Penanganan
 Tugaskan Supir


@endif
@elseif($laporan->status_laporan === 'menunggu_pemeriksaan')

@csrf

 Setujui Bukti & Selesaikan

@else
Status saat ini: {{ ucfirst(str_replace('_', ' ', $laporan->status_laporan)) }}.
@endif




@endsection
