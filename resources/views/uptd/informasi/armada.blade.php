@extends('layouts.uptd')

@section('title', 'Informasi Armada')
@section('page-title', 'Informasi Armada')

@section('content')
@php
    $daftarStatus = [
        'tersedia' => ['Tersedia', 'success'],
        'digunakan' => ['Sedang Digunakan', 'primary'],
        'rusak' => ['Rusak', 'danger'],
        'perbaikan' => ['Dalam Perbaikan', 'warning'],
        'nonaktif' => ['Nonaktif', 'secondary'],
    ];
@endphp

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Informasi Armada</h4>
            <p class="text-muted mb-0">
                Informasi kendaraan operasional UPTD {{ $namaWilayah }}.
            </p>
        </div>
        <span class="badge text-bg-success px-3 py-2">
            {{ $jumlahArmada }} Armada
        </span>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('uptd.armada.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="cari" class="form-label">Cari Armada</label>
                        <input type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            placeholder="Kode, jenis, atau nomor polisi"
                            value="{{ request('cari') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="status_armada" class="form-label">Status Armada</label>
                        <select name="status_armada" id="status_armada" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach ($daftarStatus as $nilai => $itemStatus)
                                <option value="{{ $nilai }}"
                                    @selected(request('status_armada') === $nilai)>
                                    {{ $itemStatus[0] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success">Cari</button>
                        <a href="{{ route('uptd.armada.index') }}"
                            class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Armada</h6>
                    <span class="text-muted small">UPTD {{ $namaWilayah }}</span>
                </div>
                <span class="text-muted small">
                    Total hasil: {{ $armadas->total() }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Armada</th>
                            <th>Jenis Armada</th>
                            <th>Nomor Polisi</th>
                            <th>Wilayah</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($armadas as $item)
                            @php
                                $status = $daftarStatus[$item->status_armada]
                                    ?? [ucfirst($item->status_armada ?: 'Tidak diketahui'), 'secondary'];
                            @endphp
                            <tr>
                                <td>{{ $armadas->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->kode_armada }}</td>
                                <td>{{ $item->jenis_armada ?: '-' }}</td>
                                <td>{{ $item->nomor_polisi ?: 'Belum tersedia' }}</td>
                                <td>{{ $item->wilayah->nama_wilayah ?? $namaWilayah }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>
                                <td>{{ $item->keterangan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data armada pada wilayah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $armadas->links() }}
            </div>
        </div>
    </div>

    <div class="alert alert-light border mt-3 small mb-0">
        Informasi armada hanya dapat dilihat oleh UPTD wilayah terkait. Pengelolaan data kendaraan dilakukan melalui akun admin.
    </div>
</div>
@endsection
