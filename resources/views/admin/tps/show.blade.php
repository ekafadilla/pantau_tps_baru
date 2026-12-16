@extends('layouts.admin')

@section('title', 'Detail TPS - ' . $tps->nama_tps)
@section('page-title', 'Detail TPS')

@section('content')
@php
    $statistikTps = $statistikTps ?? [
        'total' => $tps->laporans->count(),
        'menunggu' => 0,
        'diproses' => 0,
        'selesai' => 0,
        'ditolak' => 0,
    ];
    $punyaKoordinat = $tps->latitude !== null && $tps->longitude !== null;
    $queryPeta = $punyaKoordinat ? ($tps->latitude . ',' . $tps->longitude) : ($tps->alamat ?? '');
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Tempat Penampungan Sampah</h4>
        <p class="text-secondary mb-0">Informasi lengkap data TPS, supir penugasan, peta lokasi, dan riwayat pelaporan.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.tps.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>

        <a href="{{ route('admin.tps.edit', $tps->id) }}" class="btn btn-success">
            <i class="bi bi-pencil-square"></i> Edit TPS
        </a>
    </div>
</div>

<!-- STATISTIK RINGKAS TPS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Total Laporan TPS</div>
            <div class="stat-number">{{ $statistikTps['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-number text-warning">{{ $statistikTps['menunggu'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Dalam Penanganan</div>
            <div class="stat-number text-primary">{{ $statistikTps['diproses'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Selesai Ditangani</div>
            <div class="stat-number text-success">{{ $statistikTps['selesai'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- INFORMASI TPS -->
    <div class="col-12 col-lg-8">
        <div class="panel h-100">
            <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Informasi TPS</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ strtolower($tps->status ?? 'bersih') === 'bersih' ? 'text-bg-success' : 'text-bg-warning' }}">
                        Kondisi: {{ ucfirst(str_replace('_', ' ', $tps->status ?? 'bersih')) }}
                    </span>
                    <span class="badge text-bg-light border">ID TPS: #{{ $tps->id }}</span>
                </div>
            </div>

            <div class="p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="text-secondary small mb-1">Nama TPS</div>
                        <div class="fw-bold fs-5 text-success">{{ $tps->nama_tps }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-secondary small mb-1">Wilayah UPTD</div>
                        <div class="fw-semibold">
                            {{ $tps->wilayah->nama_wilayah ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="text-secondary small mb-1">Alamat Lengkap</div>
                        <div>{{ $tps->alamat ?: '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-secondary small mb-1">Titik Latitude</div>
                        <div>{{ $tps->latitude ?? 'Belum ditentukan' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-secondary small mb-1">Titik Longitude</div>
                        <div>{{ $tps->longitude ?? 'Belum ditentukan' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-secondary small mb-1">Aksi Lokasi Peta</div>
                        @if ($punyaKoordinat)
                            <a href="https://www.google.com/maps?q={{ $tps->latitude }},{{ $tps->longitude }}"
                               target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-geo-alt-fill"></i> Buka di Google Maps
                            </a>
                        @else
                            <span class="text-muted small">Koordinat belum tersedia</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <div class="text-secondary small mb-1">Terakhir Dilaporkan</div>
                        <div>{{ $tps->last_reported_at?->format('d-m-Y H:i') ? $tps->last_reported_at->format('d-m-Y H:i') . ' WIB' : '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-secondary small mb-1">Terakhir Dibersihkan</div>
                        <div>{{ $tps->last_cleaned_at?->format('d-m-Y H:i') ? $tps->last_cleaned_at->format('d-m-Y H:i') . ' WIB' : '-' }}</div>
                    </div>

                    <div class="col-12">
                        <div class="text-secondary small mb-1">Keterangan / Catatan Inventaris</div>
                        <div class="p-3 bg-light rounded" style="white-space: pre-line;">{{ $tps->keterangan ?: 'Tidak ada catatan tambahan.' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOTO TPS -->
    <div class="col-12 col-lg-4">
        <div class="panel h-100">
            <div class="panel-heading">Foto Lokasi TPS</div>
            <div class="p-4 text-center">
                @if ($tps->foto)
                    <a href="{{ asset('storage/' . $tps->foto) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/' . $tps->foto) }}"
                             alt="Foto {{ $tps->nama_tps }}"
                             class="img-fluid rounded border mb-2"
                             style="width: 100%; max-height: 280px; object-fit: cover;">
                    </a>
                    <div class="small text-secondary">Klik gambar untuk membuka ukuran penuh</div>
                @else
                    <div class="py-5 text-secondary">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        Foto TPS belum diunggah.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($queryPeta)
<div class="panel mb-4">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-map me-2 text-success"></i>Peta Lokasi TPS</span>
        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($queryPeta) }}"
           target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
            <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Google Maps
        </a>
    </div>
    <div class="p-3">
        <div class="rounded overflow-hidden border">
            <iframe
                src="https://maps.google.com/maps?q={{ urlencode($queryPeta) }}&z=16&output=embed"
                width="100%"
                height="260"
                style="border: 0; display: block;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
                title="Peta {{ $tps->nama_tps }}">
            </iframe>
        </div>
    </div>
</div>
@endif

<!-- DAFTAR SUPIR YANG BERTUGAS DI TPS INI -->
<div class="panel mb-4">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-truck me-2 text-success"></i>Supir Terdaftar pada TPS Ini</span>
        <span class="badge text-bg-light border">{{ $tps->supirs->count() }} Supir</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Nama Supir</th>
                    <th>Email</th>
                    <th>Rute</th>
                    <th>Status Penugasan</th>
                    <th>Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tps->supirs as $supir)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $supir->name }}</td>
                        <td class="small">{{ $supir->email }}</td>
                        <td>{{ $supir->pivot->rute ?? '-' }}</td>
                        <td>
                            @if ($supir->pivot->status ?? false)
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-light border text-dark">
                                {{ ucfirst(str_replace('_', ' ', $supir->status_kehadiran ?? 'tersedia')) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            Belum ada supir yang ditugaskan khusus pada TPS ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- RIWAYAT LAPORAN DI TPS INI -->
<div class="panel">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Riwayat Laporan Masyarakat di TPS Ini</span>
        <a href="{{ route('admin.laporan.index', ['cari' => $tps->nama_tps]) }}" class="btn btn-sm btn-outline-success">
            Lihat di Menu Laporan &rarr;
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Pelapor</th>
                    <th>Kategori Kondisi</th>
                    <th>Waktu Laporan</th>
                    <th>Status</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tps->laporans as $lap)
                    @php
                        $status = $lap->status_laporan;
                        $classStatus = match ($status) {
                            'selesai' => 'selesai',
                            'ditolak' => 'ditolak',
                            'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan', 'menunggu_pemeriksaan' => 'diproses',
                            'diverifikasi', 'perlu_perbaikan' => 'diverifikasi',
                            default => 'menunggu',
                        };
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold">{{ $lap->pengguna->name ?? '-' }}</div>
                            <small class="text-secondary">{{ $lap->pengguna->email ?? '' }}</small>
                        </td>
                        <td>{{ ucfirst(str_replace('_', ' ', $lap->kategori_kondisi ?? '-')) }}</td>
                        <td>{{ $lap->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }} WIB</td>
                        <td>
                            <span class="status {{ $classStatus }}">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.laporan.show', $lap->id) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada laporan masyarakat yang tercatat untuk TPS ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
