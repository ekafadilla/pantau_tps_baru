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

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Total Laporan</h6>
                    <h4 class="fw-bold mb-1">0</h4>
                    <span class="text-muted small">Seluruh laporan masuk</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Menunggu</h6>
                    <h4 class="fw-bold mb-1">0</h4>
                    <span class="text-muted small">Laporan menunggu penanganan</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Diproses</h6>
                    <h4 class="fw-bold mb-1">0</h4>
                    <span class="text-muted small">Laporan sedang diproses</span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Selesai</h6>
                    <h4 class="fw-bold mb-1">0</h4>
                    <span class="text-muted small">Laporan telah selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Filter Rekapitulasi</h6>

            <form action="{{ route('admin.rekap.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                            class="form-control"
                            value="{{ request('tanggal_selesai') }}">
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success">Filter</button>
                        <a href="{{ route('admin.rekap.index') }}"
                            class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Rekap Laporan per Wilayah</h6>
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
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Data rekap akan ditampilkan setelah database terbaru terhubung.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
