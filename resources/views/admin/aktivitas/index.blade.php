@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas Admin')
@section('page-title', 'Riwayat Aktivitas Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Riwayat Aktivitas Admin</h4>
        <p class="text-secondary mb-0">
            Catatan log aktivitas pengelolaan data dan ekspor laporan yang dilakukan oleh Admin.
        </p>
    </div>
</div>

<section class="panel mb-4">
    <div class="p-3">
        <form action="{{ route('admin.aktivitas.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-5">
                    <label for="cari" class="form-label fw-semibold">Cari Aktivitas</label>
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        class="form-control"
                        value="{{ $cari ?? '' }}"
                        placeholder="Nama admin, aktivitas, keterangan, atau IP..."
                    >
                </div>

                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="metode" class="form-label fw-semibold">Metode</label>
                    <select id="metode" name="metode" class="form-select">
                        <option value="">Semua Metode</option>
                        @foreach ($daftarMetode ?? ['POST', 'PUT', 'PATCH', 'DELETE', 'GET'] as $itemMetode)
                            <option value="{{ $itemMetode }}" @selected(($metode ?? '') === $itemMetode)>
                                {{ $itemMetode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        class="form-control"
                        value="{{ $tanggal ?? '' }}"
                    >
                </div>

                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.aktivitas.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="panel-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Log Aktivitas</span>
        <span class="text-secondary small">{{ $aktivitas->total() }} catatan ditemukan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Admin</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th style="width: 90px;">Metode</th>
                    <th>Alamat IP</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aktivitas as $item)
                    @php
                        $badgeMetode = match (strtoupper((string) $item->metode)) {
                            'POST' => 'bg-success text-white',
                            'PUT', 'PATCH' => 'bg-primary text-white',
                            'DELETE' => 'bg-danger text-white',
                            'GET' => 'bg-info text-dark',
                            default => 'bg-secondary text-white',
                        };
                    @endphp
                    <tr>
                        <td>{{ $aktivitas->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->admin->name ?? 'Admin tidak tersedia' }}</div>
                            @if ($item->admin?->email)
                                <small class="text-secondary">{{ $item->admin->email }}</small>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->aktivitas }}</td>
                        <td>
                            <div class="small text-secondary">{{ $item->keterangan ?: '-' }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $badgeMetode }}">
                                {{ $item->metode ?: '-' }}
                            </span>
                        </td>
                        <td class="small">{{ $item->ip_address ?? '-' }}</td>
                        <td class="small">{{ $item->created_at?->format('d-m-Y H:i') ?? '-' }} WIB</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-5">
                            <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                            Belum ada riwayat aktivitas Admin yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($aktivitas->hasPages())
        <div class="p-3 border-top">
            {{ $aktivitas->links() }}
        </div>
    @endif
</section>
@endsection
