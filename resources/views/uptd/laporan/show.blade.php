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

    /* timeline */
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
        min-width: 0;
    }
    .foto-grid .foto-item {
        min-width: 0;
        max-width: 100%;
    }
    .foto-grid .foto-item a {
        display: block;
        width: 100%;
        overflow: hidden;
        border-radius: 10px;
        background: #f1f5f2;
    }
    .foto-grid .foto-item img {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        height: 190px !important;
        max-height: 190px !important;
        object-fit: cover !important;
        border-radius: 10px;
        border: 1px solid #dde8e1;
        transition: transform .2s, opacity .2s;
    }
    .foto-grid .foto-item img:hover {
        opacity: .9;
        transform: scale(1.025);
    }
    .foto-grid-single {
        grid-template-columns: minmax(0, 520px);
    }
    .foto-grid-single .foto-item img {
        height: 300px !important;
        max-height: 300px !important;
    }
    @media (max-width: 576px) {
        .foto-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .foto-grid .foto-item img {
            height: 140px !important;
            max-height: 140px !important;
        }
        .foto-grid-single {
            grid-template-columns: minmax(0, 1fr);
        }
        .foto-grid-single .foto-item img {
            height: 230px !important;
            max-height: 230px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2">

    {{-- Back + header --}}
    <div class="mb-4">
        <a href="{{ route('uptd.laporan.index') }}" class="d-inline-flex align-items-center gap-1 text-muted small mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Laporan
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h4 class="fw-bold mb-0">Laporan #{{ $laporan->id }}</h4>
            @php
                $sbMap = [
                    'menunggu'    => ['sb-menunggu',    'bi-clock-history',    'Menunggu'],
                    'diverifikasi'=> ['sb-diverifikasi','bi-check-circle',     'Diverifikasi'],
                    'diproses'    => ['sb-diproses',    'bi-arrow-repeat',     'Diproses'],
                    'ditangani'   => ['sb-ditangani',   'bi-tools',            'Ditangani'],
                    'selesai'     => ['sb-selesai',     'bi-check2-circle',    'Selesai'],
                    'ditolak'     => ['sb-ditolak',     'bi-x-circle',         'Ditolak'],
                    'menunggu_pemeriksaan' => ['sb-diproses', 'bi-hourglass-split', 'Menunggu Pemeriksaan'],
                    'perlu_perbaikan' => ['sb-diverifikasi', 'bi-exclamation-circle', 'Perlu Perbaikan'],
                ];
                [$sbClass, $sbIcon, $sbLabel] = $sbMap[$laporan->status_laporan] ?? ['sb-menunggu','bi-circle','Tidak Diketahui'];
            @endphp
            <span class="status-badge {{ $sbClass }}">
                <i class="bi {{ $sbIcon }}"></i> {{ $sbLabel }}
            </span>
        </div>
    </div>

    {{-- Flash messages --}}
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
                            <div class="info-label">Nama TPS</div>
                            <div class="info-value">{{ $laporan->tps->nama_tps ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Pelapor</div>
                            <div class="info-value">{{ $laporan->pengguna->name ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Kategori Kondisi</div>
                            <div class="info-value">{{ $laporan->kategori_kondisi }}</div>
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
                        <div class="col-12">
                            <div class="info-label">Keterangan</div>
                            <div class="info-value" style="white-space:pre-line">{{ $laporan->keterangan ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Peta Lokasi Laporan --}}
            @php
                $lokasiPeta = $laporan->lokasi
                    ?: ($laporan->tps->alamat ?? '');

                $latitude = $laporan->tps->latitude ?? null;
                $longitude = $laporan->tps->longitude ?? null;

                $punyaKoordinat = is_numeric($latitude)
                    && is_numeric($longitude);

                $queryPeta = $punyaKoordinat
                    ? $latitude . ',' . $longitude
                    : $lokasiPeta;

                $urlGoogleMaps = 'https://www.google.com/maps/search/?api=1&query='
                    . urlencode($queryPeta);

                $urlEmbedMaps = 'https://maps.google.com/maps?q='
                    . urlencode($queryPeta)
                    . '&z=16&output=embed';
            @endphp

            @if($queryPeta)
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1" style="color:#176b43">
                                <i class="bi bi-geo-alt-fill me-1"></i>
                                Peta Lokasi Laporan
                            </h6>
                            <p class="text-muted small mb-0">
                                Lokasi TPS yang dilaporkan
                            </p>
                        </div>

                        <a href="{{ $urlGoogleMaps }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-map me-1"></i>
                            Buka di Google Maps
                        </a>
                    </div>

                    <div class="rounded overflow-hidden"
                         style="border:1px solid #dde8e1;">
                        <iframe
                            src="{{ $urlEmbedMaps }}"
                            width="100%"
                            height="320"
                            style="border:0; display:block;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                            title="Peta lokasi laporan">
                        </iframe>
                    </div>

                    <div class="small text-muted mt-2">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ $lokasiPeta }}
                        @if($punyaKoordinat)
                            <span class="d-block mt-1">
                                Koordinat: {{ $latitude }}, {{ $longitude }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            {{-- Info Penugasan (jika sudah ditugaskan) --}}
            @if(in_array($laporan->status_laporan, ['diproses','ditangani','menunggu_pemeriksaan','perlu_perbaikan','selesai','ditolak']) && $laporan->supir)
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#176b43"><i class="bi bi-person-check me-1"></i>Informasi Penugasan</h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-label">Supir Ditugaskan</div>
                            <div class="info-value fw-semibold">{{ $laporan->supir->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Armada</div>
                            <div class="info-value">
                                @if($laporan->armada)
                                    {{ $laporan->armada->kode_armada }} - {{ $laporan->armada->nomor_polisi }}
                                    <span class="text-muted small">({{ $laporan->armada->jenis_armada }})</span>
                                @else
                                    <span class="text-muted">Tidak ada armada</span>
                                @endif
                            </div>
                        </div>
                        @if($laporan->tingkat_urgensi)
                        <div class="col-sm-6">
                            <div class="info-label">Tingkat Urgensi</div>
                            <div class="info-value">
                                <span class="urgensi-badge urgensi-{{ $laporan->tingkat_urgensi }}">
                                    {{ ucfirst($laporan->tingkat_urgensi) }}
                                </span>
                            </div>
                        </div>
                        @endif
                        @if($laporan->target_waktu)
                        <div class="col-sm-6">
                            <div class="info-label">Target Waktu</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($laporan->target_waktu)->format('d M Y, H:i') }}
                            </div>
                        </div>
                        @endif
                        @if($laporan->instruksi_penanganan)
                        <div class="col-12">
                            <div class="info-label">Instruksi Penanganan</div>
                            <div class="info-value" style="white-space:pre-line">{{ $laporan->instruksi_penanganan }}</div>
                        </div>
                        @endif
                        @if($laporan->waktu_mulai)
                        <div class="col-sm-6">
                            <div class="info-label">Waktu Mulai</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($laporan->waktu_mulai)->format('d M Y, H:i') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Foto Laporan --}}
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#176b43"><i class="bi bi-images me-1"></i>Foto Laporan</h6>
                    @if($laporan->fotoLaporans->isEmpty())
                        <p class="text-muted mb-0">Tidak ada foto pada laporan ini.</p>
                    @else
                        <div class="foto-grid {{ $laporan->fotoLaporans->count() === 1 ? 'foto-grid-single' : '' }}">
                            @foreach($laporan->fotoLaporans as $foto)
                                <div class="foto-item">
                                    <a href="{{ asset('storage/' . $foto->path_foto) }}" target="_blank" rel="noopener">
                                        <img src="{{ asset('storage/' . $foto->path_foto) }}"
                                             alt="{{ $foto->nama_file }}"
                                             loading="lazy">
                                    </a>
                                    <div class="small text-muted mt-2 text-truncate">{{ $foto->nama_file }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bukti Penanganan dari Supir --}}
            <div class="card border-0 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#176b43">
                        <i class="bi bi-camera me-1"></i>Bukti Penanganan Supir
                    </h6>

                    @if($laporan->buktiPenanganans->isEmpty())
                        <p class="text-muted mb-0">Belum ada bukti penanganan yang dikirim oleh supir.</p>
                    @else
                        @php
                            $pengirimanBukti = $laporan->buktiPenanganans
                                ->groupBy(function ($bukti) {
                                    return $bukti->waktu_pengiriman
                                        ? $bukti->waktu_pengiriman->format('Y-m-d H:i:s')
                                        : 'tanpa-waktu';
                                })
                                ->sortKeysDesc();
                        @endphp

                        @foreach($pengirimanBukti as $waktu => $daftarBukti)
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <h6 class="fw-bold mb-0">
                                        Pengiriman {{ $loop->first ? 'Terbaru' : 'Sebelumnya' }}
                                    </h6>
                                    @if($loop->first)
                                        <span class="badge bg-success">Bukti Terbaru</span>
                                    @else
                                        <span class="badge bg-secondary">Riwayat</span>
                                    @endif
                                </div>

                                <div class="small text-muted mb-3">
                                    {{ $daftarBukti->first()->waktu_pengiriman
                                        ? $daftarBukti->first()->waktu_pengiriman->format('d M Y, H:i')
                                        : '-' }}
                                </div>

                                <div class="foto-grid">
                                    @foreach($daftarBukti as $bukti)
                                        <div class="foto-item">
                                            <a href="{{ asset('storage/' . $bukti->foto_path) }}" target="_blank" rel="noopener">
                                                <img src="{{ asset('storage/' . $bukti->foto_path) }}"
                                                     alt="Bukti penanganan"
                                                     loading="lazy">
                                            </a>
                                            <div class="small fw-semibold mt-2">
                                                {{ $bukti->supir->name ?? 'Supir' }}
                                            </div>
                                            <div class="small mt-2">
                                                {{ $bukti->keterangan }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            {{-- Riwayat Status --}}
            <div class="card border-0">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4" style="color:#176b43"><i class="bi bi-clock-history me-1"></i>Riwayat Status</h6>
                    @php
                        $riwayats = $laporan->riwayatStatuses->sortByDesc('waktu_perubahan');
                    @endphp
                    @if($riwayats->isEmpty())
                        <p class="text-muted mb-0">Belum ada riwayat status.</p>
                    @else
                        <div class="timeline">
                            @foreach($riwayats as $riwayat)
                                <div class="tl-item">
                                    <div class="tl-dot"></div>
                                    <div class="tl-time">
                                        {{ $riwayat->waktu_perubahan ? \Carbon\Carbon::parse($riwayat->waktu_perubahan)->format('d M Y, H:i') : '-' }}
                                        @if($riwayat->pengguna)
                                            &bull; {{ $riwayat->pengguna->name }}
                                        @endif
                                    </div>
                                    <div class="tl-desc">
                                        @if($riwayat->status_sebelumnya)
                                            <span class="text-muted">{{ ucfirst($riwayat->status_sebelumnya) }}</span>
                                            &rarr;
                                        @endif
                                        <strong>{{ ucfirst($riwayat->status_baru) }}</strong>
                                    </div>
                                    @if($riwayat->catatan)
                                        <div class="tl-note">{{ $riwayat->catatan }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>{{-- /.col-left --}}

                {{-- KOLOM KANAN (Panel Aksi) --}}
        <div class="col-lg-5 col-xl-4">
            <div class="panel-aksi">
                <h6><i class="bi bi-shield-check me-1"></i>Panel Aksi UPTD</h6>

                {{-- PENILAIAN URGENSI GABUNGAN --}}
                @php
                    $penilaianMasyarakat = $laporan->penilaianUrgensis
                        ->where('jenis_penilaian', 'masyarakat')
                        ->sortByDesc('created_at')
                        ->first();

                    $penilaianUptd = $laporan->penilaianUrgensis
                        ->where('jenis_penilaian', 'uptd')
                        ->sortByDesc('created_at')
                        ->first();

                    $indikatorUrgensi = [
                        'kepenuhan_tps' => [
                            'label' => 'Kepenuhan TPS',
                            'pilihan' => [
                                1 => 'Masih banyak ruang kosong',
                                2 => 'Mulai terisi',
                                3 => 'Hampir penuh',
                                4 => 'Penuh atau meluap',
                            ],
                        ],
                        'sampah_meluber' => [
                            'label' => 'Sampah Meluber',
                            'pilihan' => [
                                1 => 'Tidak ada sampah di luar TPS',
                                2 => 'Sedikit sampah di sekitar TPS',
                                3 => 'Sampah cukup banyak di luar TPS',
                                4 => 'Sampah meluber secara luas',
                            ],
                        ],
                        'dampak_lingkungan' => [
                            'label' => 'Dampak Lingkungan',
                            'pilihan' => [
                                1 => 'Tidak terlihat dampak',
                                2 => 'Mulai mengganggu lingkungan',
                                3 => 'Mengganggu saluran atau akses',
                                4 => 'Menimbulkan dampak serius',
                            ],
                        ],
                        'bau_hama' => [
                            'label' => 'Bau dan Hama',
                            'pilihan' => [
                                1 => 'Tidak ada bau atau hama',
                                2 => 'Bau ringan',
                                3 => 'Bau cukup kuat atau terdapat hama',
                                4 => 'Bau sangat kuat atau banyak hama',
                            ],
                        ],
                        'gangguan_masyarakat' => [
                            'label' => 'Gangguan Masyarakat',
                            'pilihan' => [
                                1 => 'Tidak mengganggu aktivitas',
                                2 => 'Sedikit mengganggu',
                                3 => 'Mengganggu aktivitas masyarakat',
                                4 => 'Sangat mengganggu aktivitas',
                            ],
                        ],
                    ];
                @endphp

                {{-- HASIL PENILAIAN MASYARAKAT --}}
                <div class="card border-0 mb-3">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3" style="color:#176b43">
                            <i class="bi bi-clipboard-data me-1"></i>
                            Penilaian Awal Masyarakat
                        </h6>

                        @if($penilaianMasyarakat)
                            <div class="row g-2 mb-3">
                                @foreach($indikatorUrgensi as $field => $indikator)
                                    <div class="col-12 d-flex justify-content-between align-items-start small">
                                        <span class="text-muted">{{ $indikator['label'] }}</span>
                                        <strong>{{ data_get($penilaianMasyarakat, $field) }}/4</strong>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-2 rounded" style="background:#e2f1e7">
                                <div class="small text-muted">Skor rekomendasi sistem</div>
                                <strong style="color:#176b43">
                                    {{ number_format((float) $penilaianMasyarakat->skor_urgensi, 2) }}/100
                                </strong>
                                <div class="small mt-1">
                                    Rekomendasi:
                                    <strong>{{ ucfirst(str_replace('_', ' ', $penilaianMasyarakat->rekomendasi_urgensi)) }}</strong>
                                </div>
                            </div>
                        @else
                            <p class="text-muted small mb-0">
                                Belum tersedia penilaian awal dari masyarakat.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- HASIL PENILAIAN TERAKHIR UPTD --}}
                @if($penilaianUptd)
                    <div class="card border-0 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2" style="color:#176b43">
                                <i class="bi bi-shield-check me-1"></i>
                                Penilaian Terakhir UPTD
                            </h6>
                            <div class="small text-muted">Skor rekomendasi sistem</div>
                            <strong style="color:#176b43">
                                {{ number_format((float) $penilaianUptd->skor_urgensi, 2) }}/100
                            </strong>
                            <div class="small mt-1">
                                Rekomendasi:
                                <strong>{{ ucfirst(str_replace('_', ' ', $penilaianUptd->rekomendasi_urgensi)) }}</strong>
                            </div>
                            @if($penilaianUptd->catatan)
                                <div class="small text-muted mt-2">
                                    {{ $penilaianUptd->catatan }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- FORM PENILAIAN ULANG UPTD --}}
                @if(in_array($laporan->status_laporan, ['menunggu', 'diverifikasi']))
                    <div class="card border-0 mb-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2" style="color:#176b43">
                                <i class="bi bi-clipboard-check me-1"></i>
                                Penilaian Ulang UPTD
                            </h6>

                            <p class="text-muted small mb-3">
                                Nilai kembali kondisi TPS berdasarkan pemeriksaan Anda.
                                Pilih skor 1 sampai 4 untuk setiap indikator.
                            </p>

                            <form id="formPenilaianUrgensi" method="POST"
                                  action="{{ route('uptd.laporan.verifikasi-urgensi', $laporan->id) }}">
                                @csrf

                                @foreach($indikatorUrgensi as $field => $indikator)
                                    @php
                                        $nilaiTersimpan = old(
                                            $field,
                                            data_get($penilaianUptd, $field, data_get($penilaianMasyarakat, $field))
                                        );
                                    @endphp

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">
                                            {{ $indikator['label'] }}
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select name="{{ $field }}"
                                                class="form-select form-select-sm @error($field) is-invalid @enderror"
                                                required>
                                            <option value="">Pilih kondisi</option>
                                            @foreach($indikator['pilihan'] as $angka => $deskripsi)
                                                <option value="{{ $angka }}"
                                                    @selected((string) $nilaiTersimpan === (string) $angka)>
                                                    {{ $angka }} - {{ $deskripsi }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error($field)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class="mb-3 p-2 rounded" style="background:#f1f7f3">
                                    <div class="small fw-semibold mb-1">Rekomendasi Sistem</div>
                                    <div class="small text-muted">
                                        Sistem menghitung skor setelah penilaian disimpan.
                                        UPTD tetap menentukan urgensi akhir.
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Urgensi Akhir UPTD <span class="text-muted">(opsional)</span>
                                    </label>
                                    <select name="tingkat_urgensi"
                                            class="form-select form-select-sm @error('tingkat_urgensi') is-invalid @enderror">
                                        <option value="">Gunakan rekomendasi sistem</option>
                                        @foreach([
                                            'rendah' => 'Rendah',
                                            'sedang' => 'Sedang',
                                            'tinggi' => 'Tinggi',
                                            'sangat_tinggi' => 'Sangat Tinggi'
                                        ] as $val => $label)
                                            <option value="{{ $val }}"
                                                @selected(old('tingkat_urgensi') === $val)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tingkat_urgensi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Alasan Perubahan
                                        <span class="text-muted fw-normal">(jika berbeda dari rekomendasi)</span>
                                    </label>
                                    <textarea name="alasan_perubahan" rows="2"
                                              maxlength="1000"
                                              class="form-control form-control-sm @error('alasan_perubahan') is-invalid @enderror"
                                              placeholder="Jelaskan alasan jika urgensi akhir berbeda dari rekomendasi sistem...">{{ old('alasan_perubahan') }}</textarea>
                                    @error('alasan_perubahan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small">
                                        Catatan Pemeriksaan
                                        <span class="text-muted fw-normal">(opsional)</span>
                                    </label>
                                    <textarea name="catatan" rows="2" maxlength="1000"
                                              class="form-control form-control-sm"
                                              placeholder="Tambahkan catatan pemeriksaan...">{{ old('catatan') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-success btn-sm w-100"
                                        onclick="return confirm('Simpan penilaian dan tetapkan urgensi akhir?')">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Simpan Penilaian UPTD
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- STATUS: menunggu - tombol verifikasi dan tolak --}}
                @if($laporan->status_laporan === 'menunggu')

                    <p class="text-muted small mb-3">Laporan ini menunggu verifikasi dari Anda.</p>

                    {{-- Verifikasi --}}
                    <form method="POST" action="{{ route('uptd.laporan.verifikasi', $laporan->id) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100"
                                onclick="return confirm('Verifikasi laporan ini?')">
                            <i class="bi bi-check-circle me-1"></i> Verifikasi Laporan
                        </button>
                    </form>

                    {{-- Tolak --}}
                    <button class="btn btn-outline-danger w-100" data-bs-toggle="collapse"
                            data-bs-target="#formTolak" aria-expanded="false">
                        <i class="bi bi-x-circle me-1"></i> Tolak Laporan
                    </button>

                    <div class="collapse mt-3" id="formTolak">
                        <form method="POST" action="{{ route('uptd.laporan.tolak', $laporan->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea name="catatan_tolak" rows="3" class="form-control @error('catatan_tolak') is-invalid @enderror"
                                          placeholder="Tuliskan alasan penolakan..." maxlength="500">{{ old('catatan_tolak') }}</textarea>
                                @error('catatan_tolak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin menolak laporan ini?')">
                                Konfirmasi Penolakan
                            </button>
                        </form>
                    </div>

                {{-- STATUS: diverifikasi - form tugaskan dan tolak --}}
                @elseif($laporan->status_laporan === 'diverifikasi')

                    <p class="text-muted small mb-3">Laporan telah diverifikasi. Tugaskan supir untuk menanganinya.</p>

                    @if(filled($laporan->tingkat_urgensi))
                    <form method="POST" action="{{ route('uptd.laporan.tugaskan', $laporan->id) }}">
                        @csrf

                        {{-- Pilihan laporan tambahan untuk satu penugasan --}}
                        <div class="mb-4 p-3 border rounded">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-collection me-1"></i>
                                Pilih Laporan Tambahan
                            </label>
                            <p class="text-muted small mb-3">
                                Laporan utama otomatis ditugaskan. Centang laporan lain jika ingin
                                menggabungkannya dalam penugasan yang sama.
                            </p>

                            <div class="mb-3 p-2 rounded bg-light">
                                <div class="fw-semibold">
                                    Laporan #{{ $laporan->id }}
                                    <span class="badge bg-success ms-1">Wajib ditugaskan</span>
                                </div>
                                <small class="text-muted">
                                    Laporan utama pada TPS ini.
                                </small>
                            </div>

                            @forelse($laporanTersediaUntukDigabung as $laporanTambahan)
                                <label class="d-flex align-items-start gap-2 p-2 border rounded mb-2">
                                    <input
                                        type="checkbox"
                                        name="laporan_ids[]"
                                        value="{{ $laporanTambahan->id }}"
                                        class="form-check-input mt-1"
                                        @checked(in_array(
                                            $laporanTambahan->id,
                                            old('laporan_ids', [])
                                        ))
                                    >
                                    <span>
                                        <span class="fw-semibold">
                                            Laporan #{{ $laporanTambahan->id }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $laporanTambahan->pengguna->name ?? 'Pengguna tidak diketahui' }}
                                            · {{ $laporanTambahan->created_at?->format('d/m/Y H:i') }}
                                        </small>
                                        <br>
                                        <small>
                                            Urgensi:
                                            {{ ucwords(str_replace('_', ' ', $laporanTambahan->tingkat_urgensi)) }}
                                        </small>
                                    </span>
                                </label>
                            @empty
                                <div class="text-muted small">
                                    Tidak ada laporan lain yang memenuhi syarat.
                                    Anda tetap dapat menugaskan laporan ini saja.
                                </div>
                            @endforelse

                            @error('laporan_ids')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            @error('laporan_ids.*')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Supir --}}
                        <div class="mb-3">
                            <label class="form-label">Supir <span class="text-danger">*</span></label>
                            <select name="id_supir" class="form-select @error('id_supir') is-invalid @enderror" required>
                                <option value="">-- Pilih Supir yang Tersedia --</option>
                                @foreach($supirList as $supir)
                                    <option value="{{ $supir->id }}"
                                        @selected(old('id_supir') == $supir->id)
                                        @disabled(!$supir->boleh_ditugaskan)>
                                        {{ $supir->name }} |
                                        {{ $supir->status_penugasan }}
                                        @if($supir->boleh_ditugaskan)
                                            - Siap ditugaskan
                                        @else
                                            - Tidak dapat dipilih
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('id_supir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($supirList->isEmpty())
                                <div class="form-text text-warning">Belum ada supir aktif yang ditugaskan pada TPS ini.</div>
                            @endif
                        </div>

                        {{-- Armada --}}
                        <div class="mb-3">
                            <label class="form-label">Armada <span class="text-muted fw-normal">(opsional)</span></label>
                            <select name="id_armada" class="form-select @error('id_armada') is-invalid @enderror">
                                <option value="">-- Pilih Armada --</option>
                                @foreach($armadaList as $arm)
                                    <option value="{{ $arm->id }}" @selected(old('id_armada') == $arm->id)>
                                        {{ $arm->kode_armada }} - {{ $arm->nomor_polisi }} ({{ $arm->jenis_armada }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_armada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>


                        {{-- Target Waktu --}}
                        <div class="mb-3">
                            <label class="form-label">Target Waktu <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="datetime-local" name="target_waktu"
                                   class="form-control @error('target_waktu') is-invalid @enderror"
                                   value="{{ old('target_waktu') }}">
                            @error('target_waktu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Instruksi --}}
                        <div class="mb-4">
                            <label class="form-label">Instruksi Penanganan <span class="text-muted fw-normal">(opsional)</span></label>
                            <textarea name="instruksi_penanganan" rows="3"
                                      class="form-control @error('instruksi_penanganan') is-invalid @enderror"
                                      maxlength="1000"
                                       placeholder="Tambahkan instruksi khusus untuk supir...">{{ old('instruksi_penanganan') }}</textarea>
                            @error('instruksi_penanganan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-2"
                                onclick="return confirm('Tugaskan supir untuk laporan ini?')">
                            <i class="bi bi-person-check me-1"></i> Tugaskan Supir
                        </button>
                    </form>
                    @else
                        <div class="alert alert-warning">
                            Penugasan belum tersedia. Selesaikan penilaian urgensi UPTD terlebih dahulu.
                        </div>
                    @endif

                    <hr class="my-3">

                    <button class="btn btn-outline-danger w-100" data-bs-toggle="collapse"
                            data-bs-target="#formTolak" aria-expanded="false">
                        <i class="bi bi-x-circle me-1"></i> Tolak Laporan
                    </button>

                    <div class="collapse mt-3" id="formTolak">
                        <form method="POST" action="{{ route('uptd.laporan.tolak', $laporan->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea name="catatan_tolak" rows="3" class="form-control @error('catatan_tolak') is-invalid @enderror"
                                          placeholder="Tuliskan alasan penolakan..." maxlength="500">{{ old('catatan_tolak') }}</textarea>
                                @error('catatan_tolak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin menolak laporan ini?')">
                                Konfirmasi Penolakan
                            </button>
                        </form>
                    </div>

                {{-- STATUS: menunggu pemeriksaan bukti --}}
                @elseif($laporan->status_laporan === 'menunggu_pemeriksaan')

                    <div class="mb-3">
                        <div class="alert alert-info small mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Supir telah mengirim bukti penanganan. Periksa foto dan keterangannya sebelum mengambil keputusan.
                        </div>

                        <form method="POST" action="{{ route('uptd.laporan.setujui-bukti', $laporan->id) }}" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-success w-100"
                                    onclick="return confirm('Setujui bukti penanganan ini dan selesaikan laporan?')">
                                <i class="bi bi-check-circle me-1"></i>
                                Setujui Bukti dan Selesaikan
                            </button>
                        </form>

                        <button class="btn btn-outline-danger w-100" type="button"
                                data-bs-toggle="collapse" data-bs-target="#formPerbaikanBukti"
                                aria-expanded="false">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Minta Supir Memperbaiki Bukti
                        </button>

                        <div class="collapse mt-3" id="formPerbaikanBukti">
                            <form method="POST" action="{{ route('uptd.laporan.minta-perbaikan-bukti', $laporan->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">
                                        Catatan Perbaikan <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="catatan_perbaikan" rows="3"
                                              class="form-control @error('catatan_perbaikan') is-invalid @enderror"
                                              maxlength="500" required
                                              placeholder="Jelaskan bagian bukti yang perlu diperbaiki...">{{ old('catatan_perbaikan') }}</textarea>
                                    @error('catatan_perbaikan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-danger w-100"
                                        onclick="return confirm('Kirim permintaan perbaikan kepada supir?')">
                                    Kirim Permintaan Perbaikan
                                </button>
                            </form>
                        </div>
                    </div>
                {{-- STATUS: diproses / ditangani / selesai / ditolak --}}
                @else
                    <div class="text-center py-3">
                        @if($laporan->status_laporan === 'ditolak')
                            <i class="bi bi-x-circle-fill text-danger" style="font-size:2.5rem"></i>
                            <p class="mt-2 mb-0 text-muted small">Laporan ini telah <strong>ditolak</strong>.</p>
                        @elseif($laporan->status_laporan === 'selesai')
                            <i class="bi bi-check2-circle text-success" style="font-size:2.5rem"></i>
                            <p class="mt-2 mb-0 text-muted small">Laporan ini telah <strong>selesai</strong> ditangani.</p>
                        @else
                            <i class="bi bi-arrow-repeat text-primary" style="font-size:2.5rem"></i>
                            <p class="mt-2 mb-0 text-muted small">Laporan sedang dalam proses penanganan oleh supir.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>{{-- /.col-right --}}

    </div>{{-- /.row --}}
</div>
@endsection

