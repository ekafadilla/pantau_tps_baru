@extends('layouts.supir')

@section('page-title', 'Daftar Tugas')

@section('content')
<div class="supir-page-heading">
    <div>
        <span class="supir-eyebrow"><i class="bi bi-clipboard-check"></i> Penugasan Lapangan</span>
        <h2>Daftar Tugas Penanganan</h2>
        <p>Daftar laporan TPS yang ditugaskan kepada Anda.</p>
    </div>
    <div class="supir-btn supir-btn-light">
        <i class="bi bi-list-check"></i> {{ $tugas->count() }} Tugas Aktif
    </div>
</div>

@if (session('success'))
    <div class="supir-alert alert-success">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="supir-panel">
    <div class="supir-panel-header">
        <div>
            <h5><i class="bi bi-card-list me-2"></i>Penugasan Anda</h5>
            <p>Pilih detail untuk melihat informasi dan melakukan penanganan.</p>
        </div>
    </div>

    @if ($tugas->isEmpty())
        <div class="supir-empty">
            <i class="bi bi-clipboard2-check"></i>
            <strong>Belum ada tugas penanganan</strong>
            <div>Penugasan baru akan ditampilkan di halaman ini.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table supir-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Lokasi TPS</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Target Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $item)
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
                            <td>{{ ucfirst(str_replace('_', ' ', $item->kategori_kondisi ?? '-')) }}</td>
                            <td><span class="supir-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td>
                                {{ $item->target_waktu
                                    ? \Carbon\Carbon::parse($item->target_waktu)->format('d M Y, H:i')
                                    : '-' }}
                            </td>
                            <td>
                                <a href="{{ route('supir.tugas.show', $item->id) }}" class="supir-btn supir-btn-primary">
                                    Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection