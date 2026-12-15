
@extends('layouts.uptd')

@section('title', 'Penugasan Supir')

@section('content')
<style>
    .penugasan-page {
        padding: 24px;
    }

    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #718096;
        margin: 0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .summary-card {
        background: var(--card-bg, #fff);
        border: 1px solid var(--border-color, #e5e7eb);
        border-radius: 12px;
        padding: 20px;
    }

    .summary-card .summary-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .summary-card .summary-value {
        font-size: 27px;
        font-weight: 700;
        color: var(--text-color, #1f2937);
    }

    .table-container {
        background: var(--card-bg, #fff);
        border: 1px solid var(--border-color, #e5e7eb);
        border-radius: 12px;
        padding: 20px;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .table-header h5 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-form input,
    .filter-form select {
        min-width: 160px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 9px 12px;
        background: var(--card-bg, #fff);
        color: var(--text-color, #1f2937);
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-diproses,
    .status-ditangani {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-menunggu_pemeriksaan {
        background: #fef3c7;
        color: #92400e;
    }

    .status-perlu_perbaikan,
    .status-revisi_penanganan {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .btn-detail {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 7px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-detail:hover {
        background: #1d4ed8;
        color: white;
    }

    .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #718096;
    }

    @media (max-width: 992px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .penugasan-page {
            padding: 15px;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .filter-form {
            width: 100%;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
        }

        .table-container {
            padding: 12px;
        }
    }
</style>

<div class="penugasan-page">

    <div class="page-heading">
        <h2>Penugasan Supir</h2>
        <p>Daftar laporan yang telah ditugaskan kepada supir di wilayah Anda.</p>
    </div>

    {{-- RINGKASAN --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">Total Penugasan</div>
            <div class="summary-value">{{ $totalPenugasan }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Tugas Aktif</div>
            <div class="summary-value">{{ $tugasAktif }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Tugas Selesai</div>
            <div class="summary-value">{{ $tugasSelesai }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Supir Ditugaskan</div>
            <div class="summary-value">{{ $totalSupir }}</div>
        </div>

    </div>

    {{-- DAFTAR PENUGASAN --}}
    <div class="table-container">

        <div class="table-header">
            <h5>Daftar Penugasan</h5>

            <form action="{{ route('uptd.penugasan.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari supir, armada, lokasi..."
                    value="{{ request('cari') }}"
                >

                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="diproses"
                        {{ request('status') === 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="ditangani"
                        {{ request('status') === 'ditangani' ? 'selected' : '' }}>
                        Ditangani
                    </option>

                    <option value="menunggu_pemeriksaan"
                        {{ request('status') === 'menunggu_pemeriksaan' ? 'selected' : '' }}>
                        Menunggu Pemeriksaan
                    </option>

                    <option value="perlu_perbaikan"
                        {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>
                        Perlu Perbaikan
                    </option>

                    <option value="revisi_penanganan"
                        {{ request('status') === 'revisi_penanganan' ? 'selected' : '' }}>
                        Revisi Penanganan
                    </option>

                    <option value="selesai"
                        {{ request('status') === 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('uptd.penugasan.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>

            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Supir</th>
                        <th>Armada</th>
                        <th>Lokasi Penanganan</th>
                        <th>Waktu Mulai</th>
                        <th>Target</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($penugasan as $index => $item)
                        <tr>
                            <td>
                                {{ $penugasan->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item->supir->name ?? 'Supir tidak ditemukan' }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->armada->kode_armada ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item->tps->nama_tps ?? $item->lokasi ?? '-' }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    {{ $item->kategori_kondisi ?? '' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->waktu_mulai
                                    ? \Carbon\Carbon::parse($item->waktu_mulai)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->target_waktu
                                    ? \Carbon\Carbon::parse($item->target_waktu)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $item->status_laporan }}">
                                    {{ ucwords(str_replace('_', ' ', $item->status_laporan)) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('uptd.laporan.show', $item->id) }}"
                                    class="btn-detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <strong>Belum ada data penugasan.</strong>
                                    <p class="mb-0 mt-1">
                                        Penugasan yang sudah diberikan kepada supir akan muncul di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $penugasan->links() }}
        </div>

    </div>

</div>
@endsection
