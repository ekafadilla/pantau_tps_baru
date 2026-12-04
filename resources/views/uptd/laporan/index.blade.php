@extends('layouts.uptd')

@section('title', 'Data Laporan UPTD')
@section('page-title', 'Data Laporan')

@section('content')
<div class="container-fluid py-2 uptd-laporan-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Laporan</h4>
            <p class="text-muted mb-0 small">Kelola dan pantau laporan pada wilayah UPTD Anda.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total Laporan', $totalLaporan, 'bi-clipboard-data', '#e2f1e7', '#176b43'],
            ['Menunggu',      $menunggu,     'bi-clock-history',  '#fff4dc', '#b7791f'],
            ['Dalam Proses',  $diproses,     'bi-arrow-repeat',   '#e8f1ff', '#3569b7'],
            ['Selesai',       $selesai,      'bi-check2-circle',  '#dcfce7', '#15803d'],
        ] as [$judul, $jumlah, $ikon, $latarIkon, $warnaIkon])
            <div class="col-6 col-xl-3">
                <div class="card summary-card border-0 h-100">
                    <div class="card-body">
                        <div>
                            <div class="summary-label">{{ $judul }}</div>
                            <div class="summary-number">{{ $jumlah }}</div>
                        </div>
                        <div class="summary-icon" style="background:{{ $latarIkon }};color:{{ $warnaIkon }}">
                            <i class="bi {{ $ikon }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="card border-0">
        <div class="card-body p-4">

            {{-- Search & Filter --}}
            <form method="GET" action="{{ route('uptd.laporan.index') }}" class="row g-2 mb-4">
                <div class="col-md-5">
                    <input type="text" name="cari" class="form-control"
                           placeholder="Cari kategori, lokasi, TPS, atau pelapor..."
                           value="{{ request('cari') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach([
                            'menunggu'    => 'Menunggu',
                            'diverifikasi'=> 'Diverifikasi',
                            'diproses'    => 'Diproses',
                            'ditangani'   => 'Ditangani',
                            'menunggu_pemeriksaan' => 'Menunggu Pemeriksaan',
                            'perlu_perbaikan' => 'Perlu Perbaikan',
                            'selesai'     => 'Selesai',
                            'ditolak'     => 'Ditolak',
                        ] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(request('status') === $nilai)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-success flex-fill" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('uptd.laporan.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x"></i> Reset
                    </a>
                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40px">No.</th>
                            <th>TPS</th>
<th>Status TPS</th>
<th>Laporan Terakhir</th>
<th>Terbersih</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Supir</th>
                            <th style="width:80px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $item)
                            @php
                                $badgeMap = [
                                    'menunggu'     => ['warning',   'Menunggu'],
                                    'diverifikasi' => ['info',      'Diverifikasi'],
                                    'diproses'     => ['primary',   'Diproses'],
                                    'ditangani'    => ['success',   'Ditangani'],
                                    'menunggu_pemeriksaan' => ['info', 'Menunggu Pemeriksaan'],
                                    'perlu_perbaikan' => ['warning', 'Perlu Perbaikan'],
                                    'selesai'      => ['success',   'Selesai'],
                                    'ditolak'      => ['danger',    'Ditolak'],
                                ];
                                [$bColor, $bLabel] = $badgeMap[$item->status_laporan] ?? ['secondary', ucfirst($item->status_laporan)];
                            @endphp
                            <tr>
                                <td>{{ $laporan->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->jenis_laporan === 'luar_tps' ? 'Lokasi di luar TPS' : ($item->tps?->nama_tps ?? '-') }}</td>
<td>
    @if($item->tps?->status)
        <span class="badge bg-{{ $item->tps?->status == 'potensi_spam' ? 'danger' : 'secondary' }}" style="font-size:12px;">
            {{ $item->tps?->status }}
        </span>
    @else
        -
    @endif
</td>
<td>{{ $item->tps?->last_reported_at ? $item->tps->last_reported_at->format('d M Y H:i') : '-' }}</td>
<td>{{ $item->tps?->last_cleaned_at ? $item->tps->last_cleaned_at->format('d M Y') : '-' }}</td>
                                <td>{{ $item->pengguna->name ?? '-' }}</td>
                                <td>{{ $item->kategori_kondisi }}</td>
                                <td class="text-nowrap" style="font-size:12.5px;color:#6b7f74">
                                    {{ $item->waktu_pelaporan ? $item->waktu_pelaporan->format('d M Y') : '-' }}<br>
                                    <span style="font-size:11.5px">{{ $item->waktu_pelaporan ? $item->waktu_pelaporan->format('H:i') : '' }}</span>
                                </td>
                                <td>
                                    <span class="badge text-bg-{{ $bColor }}" style="font-size:12px">
                                        {{ $bLabel }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->supir)
                                        <span class="d-inline-flex align-items-center gap-1" style="font-size:13px">
                                            <i class="bi bi-person-fill text-muted"></i>
                                            {{ $item->supir->name }}
                                        </span>
                                    @elseif(in_array($item->status_laporan, ['menunggu','diverifikasi']))
                                        <span class="badge" style="background:#fff4dc;color:#b7791f;font-size:11px;font-weight:500">
                                            Belum Ditugaskan
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('uptd.laporan.show', $item->id) }}" class="btn-detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                                    Belum ada laporan pada wilayah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($laporan->hasPages())
                <div class="mt-3">
                    {{ $laporan->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection

