@extends('layouts.supir')

@section('page-title', 'Dashboard Supir')

@section('content')
<div class="supir-hero">
    <span class="supir-eyebrow"><i class="bi bi-recycle"></i> SI Pantau TPS</span>
    <h2>Selamat Datang, {{ auth()->user()->name ?? 'Supir' }}!</h2>
    <p>Pantau penugasan dan perkembangan penanganan TPS melalui dashboard ini.</p>
</div>

<div class="supir-page-heading">
    <div>
        <h2>Ringkasan Aktivitas</h2>
        <p>Informasi penugasan yang terhubung dengan akun Anda.</p>
    </div>
    <a href="{{ route('supir.tugas.index') }}" class="supir-btn supir-btn-primary">
        <i class="bi bi-clipboard-check"></i> Lihat Daftar Tugas
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="supir-stat">
            <div class="supir-stat-icon"><i class="bi bi-collection"></i></div>
            <div>
                <div class="supir-stat-label">Total Tugas</div>
                <div class="supir-stat-value">{{ $totalTugas }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="supir-stat">
            <div class="supir-stat-icon"><i class="bi bi-truck"></i></div>
            <div>
                <div class="supir-stat-label">Tugas Aktif</div>
                <div class="supir-stat-value">{{ $tugasAktif }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="supir-stat">
            <div class="supir-stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="supir-stat-label">Menunggu Pemeriksaan</div>
                <div class="supir-stat-value">{{ $menungguPemeriksaan }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="supir-stat">
            <div class="supir-stat-icon"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="supir-stat-label">Tugas Selesai</div>
                <div class="supir-stat-value">{{ $tugasSelesai }}</div>
            </div>
        </div>
    </div>
</div>

<div class="supir-panel">
    <div class="supir-panel-header">
        <div>
            <h5><i class="bi bi-list-task me-2"></i>Tugas Terbaru</h5>
            <p>Lima penugasan terbaru untuk akun Anda.</p>
        </div>
        <a href="{{ route('supir.tugas.index') }}" class="supir-btn supir-btn-light">
            Semua Tugas <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table supir-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Lokasi TPS</th>
                    <th>Armada</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tugasTerbaru as $item)
                    @php
                        $statusMap = [
                            'diproses' => ['primary', 'Diproses'],
                            'menunggu_pemeriksaan' => ['info', 'Menunggu Pemeriksaan'],
                            'perlu_perbaikan' => ['warning', 'Perlu Perbaikan'],
                            'selesai' => ['success', 'Selesai'],
                            'ditolak' => ['danger', 'Ditolak'],
                        ];
                        [$statusClass, $statusLabel] = $statusMap[$item->status_laporan]
                            ?? ['secondary', ucfirst(str_replace('_', ' ', $item->status_laporan))];
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="table-location">{{ $item->tps->nama_tps ?? $item->lokasi ?? '-' }}</div>
                            <small class="text-muted">Laporan #{{ $item->id }}</small>
                        </td>
                        <td>{{ $item->armada->kode_armada ?? '-' }}</td>
                        <td><span class="supir-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                        <td>
                            <a href="{{ route('supir.tugas.show', $item->id) }}" class="supir-btn supir-btn-light">
                                Detail <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="supir-empty">
                                <i class="bi bi-clipboard2"></i>
                                <strong>Belum ada penugasan</strong>
                                <div>Penugasan yang diberikan kepada Anda akan muncul di sini.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection