@extends('layouts.uptd')

@section('title', 'Informasi Supir')
@section('page-title', 'Informasi Supir')

@section('content')
@php
    $statusKehadiran = [
        'tersedia' => ['Tersedia', 'success'],
        'izin' => ['Izin', 'warning'],
        'sakit' => ['Sakit', 'danger'],
        'cuti' => ['Cuti', 'info'],
        'tidak_masuk' => ['Tidak Masuk', 'secondary'],
    ];
@endphp

<div class="container-fluid px-0">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Informasi Supir</h4>
        <p class="text-muted mb-0">
            Data supir operasional wilayah UPTD {{ $namaWilayah }}.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Total Supir</div>
                    <h3 class="fw-bold mb-0">{{ $jumlahSupir }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Status Tersedia</div>
                    <h3 class="fw-bold text-success mb-0">{{ $jumlahTersedia }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Sedang Bertugas</div>
                    <h3 class="fw-bold text-primary mb-0">{{ $jumlahBertugas }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Supir</h6>
                    <span class="text-muted small">UPTD {{ $namaWilayah }}</span>
                </div>
                <span class="badge text-bg-light">
                    {{ $jumlahSupir }} orang
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Supir</th>
                            <th>Email Akun</th>
                            <th>Wilayah UPTD</th>
                            <th>Kehadiran</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($supirs as $index => $supir)
                            @php
                                $kehadiran = $statusKehadiran[$supir->status_kehadiran]
                                    ?? [ucfirst($supir->status_kehadiran ?: 'Belum Diatur'), 'secondary'];

                                $sedangBertugas = $supir->tugas_aktif_count > 0;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $supir->name }}</td>
                                <td>{{ $supir->email }}</td>
                                <td>{{ $supir->wilayah->nama_wilayah ?? $namaWilayah }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $kehadiran[1] }}">
                                        {{ $kehadiran[0] }}
                                    </span>
                                    @if ($supir->keterangan_kehadiran && $supir->status_kehadiran !== 'tersedia')
                                        <div class="small text-muted mt-1">
                                            {{ $supir->keterangan_kehadiran }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if ($sedangBertugas)
                                        <span class="badge text-bg-primary">Sedang Bertugas</span>
                                        <div class="small text-muted mt-1">
                                            {{ $supir->tugas_aktif_count }} tugas aktif
                                        </div>
                                    @else
                                        <span class="badge text-bg-light">Tidak Sedang Bertugas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data supir pada wilayah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="alert alert-light border mt-3 small mb-0">
        Informasi ini bersifat baca saja. Status kehadiran diperbarui oleh masing-masing akun supir.
    </div>
</div>
@endsection
