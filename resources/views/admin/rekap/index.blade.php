@extends('layouts.admin')

@section('title', 'Rekapitulasi Kabupaten')
@section('page-title', 'Rekapitulasi Kabupaten')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Rekapitulasi Kabupaten</h4>
        <p class="text-muted mb-0">
            Ringkasan dan monitoring laporan pengaduan TPS.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Total Laporan</h6>
                    <h3 class="fw-bold mb-1">{{ $totalLaporan }}</h3>
                    <span class="text-muted small">Seluruh laporan masuk</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Menunggu</h6>
                    <h3 class="fw-bold text-warning mb-1">{{ $totalMenunggu }}</h3>
                    <span class="text-muted small">Laporan menunggu penanganan</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Diproses</h6>
                    <h3 class="fw-bold text-primary mb-1">{{ $totalDiproses }}</h3>
                    <span class="text-muted small">Laporan dalam penanganan</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Selesai</h6>
                    <h3 class="fw-bold text-success mb-1">{{ $totalSelesai }}</h3>
                    <span class="text-muted small">Laporan telah selesai</span>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex gap-2 mb-3">
    <a href="{{ route('admin.rekap.export.excel', request()->query()) }}"
       class="btn btn-success">
        <i class="bi bi-file-earmark-excel"></i>
        Export Excel
    </a>

    <a href="{{ route('admin.rekap.export.pdf', request()->query()) }}"
       target="_blank"
       class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i>
        Export PDF
    </a>
</div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h6 class="fw-bold mb-3">Filter Rekapitulasi</h6>

            <form action="{{ route('admin.rekap.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label for="tanggal_mulai" class="form-label">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                            name="tanggal_mulai"
                            id="tanggal_mulai"
                            class="form-control"
                            value="{{ $tanggalMulai }}">
                    </div>

                    <div class="col-md-3">
                        <label for="tanggal_selesai" class="form-label">
                            Tanggal Selesai
                        </label>

                        <input type="date"
                            name="tanggal_selesai"
                            id="tanggal_selesai"
                            class="form-control"
                            value="{{ $tanggalSelesai }}">
                    </div>

                    <div class="col-md-3">
                        <label for="id_wilayah" class="form-label">
                            Pilih Wilayah
                        </label>

                        <select name="id_wilayah"
                            id="id_wilayah"
                            class="form-select">

                            <option value="">Semua Wilayah</option>

                            @foreach($wilayah as $item)
                                <option value="{{ $item->id }}"
                                    {{ (string) $idWilayah === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_wilayah }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-funnel"></i> Filter
                        </button>

                        <a href="{{ route('admin.rekap.index') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabel Rekap --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-table me-2"></i>
                    Rekap Laporan per Wilayah
                </h6>

                <span class="badge bg-success">
                    {{ $rekapWilayah->count() }} Wilayah
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Wilayah</th>
                            <th>Total Laporan</th>
                            <th>Menunggu</th>
                            <th>Diproses</th>
                            <th>Selesai</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($rekapWilayah as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item['wilayah'] }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $item['total'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $item['menunggu'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $item['diproses'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $item['selesai'] }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data laporan untuk filter ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>
@endsection
