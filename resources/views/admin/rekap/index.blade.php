@extends('layouts.admin')

@section('title', 'Rekapitulasi Kabupaten')
@section('page-title', 'Rekapitulasi Kabupaten')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Rekapitulasi Kabupaten</h4>
            <p class="text-muted mb-0">
                Ringkasan dan monitoring laporan pengaduan TPS seluruh wilayah Kabupaten Indramayu.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.rekap.export.excel', request()->query()) }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export Excel
            </a>

            <a href="{{ route('admin.rekap.export.pdf', request()->query()) }}"
               target="_blank"
               class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Cetak / PDF
            </a>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-label">Total Laporan</div>
                <div class="stat-number">{{ $totalLaporan }}</div>
                <div class="text-secondary small mt-1">Sesuai filter aktif</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-label">Menunggu</div>
                <div class="stat-number text-warning">{{ $totalMenunggu }}</div>
                <div class="text-secondary small mt-1">Menunggu verifikasi</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-label">Dalam Proses</div>
                <div class="stat-number text-primary">{{ $totalDiproses }}</div>
                <div class="text-secondary small mt-1">Diverifikasi s.d. perbaikan</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-label">Selesai</div>
                <div class="stat-number text-success">{{ $totalSelesai }}</div>
                <div class="text-secondary small mt-1">Laporan tuntas</div>
            </div>
        </div>

        <div class="col-12 col-xl">
            <div class="stat-card">
                <div class="stat-label">Ditolak</div>
                <div class="stat-number text-danger">{{ $totalDitolak ?? 0 }}</div>
                <div class="text-secondary small mt-1">Laporan tidak diproses</div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <section class="panel mb-4">
        <div class="panel-heading">Filter Rekapitulasi</div>
        <div class="p-3">
            <form action="{{ route('admin.rekap.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-sm-6 col-lg-2">
                        <label for="tanggal_mulai" class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               class="form-control"
                               value="{{ $tanggalMulai }}">
                    </div>

                    <div class="col-12 col-sm-6 col-lg-2">
                        <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date"
                               name="tanggal_selesai"
                               id="tanggal_selesai"
                               class="form-control"
                               value="{{ $tanggalSelesai }}">
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="id_wilayah" class="form-label fw-semibold">Wilayah UPTD</label>
                        <select name="id_wilayah" id="id_wilayah" class="form-select">
                            <option value="">Semua Wilayah</option>
                            @foreach ($wilayah as $item)
                                <option value="{{ $item->id }}" @selected((string) $idWilayah === (string) $item->id)>
                                    {{ $item->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="status" class="form-label fw-semibold">Status Laporan</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach ($daftarStatus ?? [] as $itemStatus)
                                <option value="{{ $itemStatus }}" @selected(($status ?? '') === $itemStatus)>
                                    {{ ucfirst(str_replace('_', ' ', $itemStatus)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.rekap.index') }}"
                           class="btn btn-outline-secondary"
                           title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Tabel Rekap Per Wilayah --}}
    <section class="panel mb-4">
        <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-table me-2 text-success"></i>Rekap Laporan per Wilayah</span>
            <span class="badge bg-success">{{ $rekapWilayah->count() }} Wilayah</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th>Wilayah</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Menunggu</th>
                        <th class="text-center">Diproses</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-center">Ditolak</th>
                        <th style="min-width: 170px;">Tingkat Penyelesaian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapWilayah as $item)
                        @php
                            $persen = (float) ($item['persen_selesai'] ?? 0);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">
                                @if (!empty($item['id_wilayah']))
                                    <a href="{{ route('admin.laporan.index', ['id_wilayah' => $item['id_wilayah']]) }}"
                                       class="text-dark text-decoration-none">
                                        {{ $item['wilayah'] }}
                                    </a>
                                @else
                                    {{ $item['wilayah'] }}
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $item['total'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark">{{ $item['menunggu'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $item['diproses'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $item['selesai'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $item['ditolak'] ?? 0 }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-success"
                                             role="progressbar"
                                             style="width: {{ $persen }}%"
                                             aria-valuenow="{{ $persen }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100"></div>
                                    </div>
                                    <span class="small fw-semibold" style="min-width: 44px;">{{ $persen }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data rekap untuk filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Pratinjau Daftar Laporan Sesuai Filter --}}
    <section class="panel">
        <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-list-ul me-2 text-success"></i>Rincian Laporan Terbaru (Maks. 15 Data)</span>
            <a href="{{ route('admin.laporan.index', request()->only(['id_wilayah', 'status'])) }}"
               class="btn btn-sm btn-outline-success">
                Buka Semua di Data Laporan &rarr;
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Wilayah</th>
                        <th>TPS / Lokasi</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rincianLaporan ?? [] as $lap)
                        @php
                            $classLap = match ($lap->status_laporan) {
                                'selesai' => 'selesai',
                                'ditolak' => 'ditolak',
                                'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan', 'menunggu_pemeriksaan' => 'diproses',
                                'diverifikasi', 'perlu_perbaikan' => 'diverifikasi',
                                default => 'menunggu',
                            };
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="small">{{ $lap->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ $lap->pengguna?->name ?? '-' }}</td>
                            <td>{{ $lap->wilayah?->nama_wilayah ?? $lap->tps?->wilayah?->nama_wilayah ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $lap->tps?->nama_tps ?? 'Non-TPS / Umum' }}</div>
                                <small class="text-secondary">{{ $lap->lokasi ?: ($lap->tps?->alamat ?? '-') }}</small>
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', (string) $lap->kategori_kondisi)) }}</td>
                            <td>
                                <span class="status {{ $classLap }}">
                                    {{ ucfirst(str_replace('_', ' ', (string) $lap->status_laporan)) }}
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
                            <td colspan="8" class="text-center text-secondary py-4">
                                Tidak ada laporan pada filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
