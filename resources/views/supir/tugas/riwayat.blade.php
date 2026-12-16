@extends('layouts.supir')

@section('page-title', 'Riwayat Penanganan')

@section('content')
<div class="supir-page-heading">
    <div>
        <span class="supir-eyebrow"><i class="bi bi-clock-history"></i> Rekam Aktivitas</span>
        <h2>Riwayat Penanganan</h2>
        <p>Daftar tugas penanganan Anda yang sudah selesai atau ditolak.</p>
    </div>
</div>

@if ($errors->any())
    <div class="supir-alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="supir-panel mb-3">
    <div class="supir-panel-header">
        <div>
            <h5><i class="bi bi-funnel me-2"></i>Filter Riwayat</h5>
            <p>Gunakan filter untuk menemukan catatan penanganan.</p>
        </div>
    </div>
    <div class="supir-panel-body">
        <form method="GET" action="{{ route('supir.riwayat') }}" class="row g-3">
            <div class="col-12 col-md-3">
                <label class="supir-form-label">Status</label>
                <select name="status" class="supir-form-control">
                    <option value="">Semua Status</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="supir-form-label">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="supir-form-control">
            </div>
            <div class="col-12 col-md-3">
                <label class="supir-form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="supir-form-control">
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="supir-btn supir-btn-primary">
                    <i class="bi bi-search"></i> Terapkan
                </button>
                <a href="{{ route('supir.riwayat') }}" class="supir-btn supir-btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="supir-panel">
    <div class="supir-panel-header">
        <div>
            <h5><i class="bi bi-journal-check me-2"></i>Catatan Penanganan</h5>
            <p>Data riwayat berdasarkan penugasan akun Anda.</p>
        </div>
    </div>

    @if ($riwayat->isEmpty())
        <div class="supir-empty">
            <i class="bi bi-clock-history"></i>
            <strong>Belum ada riwayat penanganan</strong>
            <div>Riwayat pekerjaan yang selesai atau ditolak akan tampil di sini.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table supir-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Lokasi TPS</th>
                        <th>Kategori</th>
                        <th>Armada</th>
                        <th>Status</th>
                        <th>Waktu Selesai</th>
                        <th>Foto Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $item)
                        <tr>
                            <td>{{ $riwayat->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="table-location">{{ $item->tps->nama_tps ?? $item->lokasi ?? '-' }}</div>
                                <small class="text-muted">Laporan #{{ $item->id }}</small>
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->kategori_kondisi ?? '-')) }}</td>
                            <td>
                                @if ($item->armada)
                                    {{ $item->armada->kode_armada }}
                                    @if ($item->armada->nomor_polisi)
                                        <small class="d-block text-muted">{{ $item->armada->nomor_polisi }}</small>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($item->status_laporan === 'selesai')
                                    <span class="supir-status success">Selesai</span>
                                @else
                                    <span class="supir-status danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->waktu_selesai
                                    ? \Carbon\Carbon::parse($item->waktu_selesai)->format('d M Y, H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $item->bukti_penanganans_count }}</td>
                            <td>
                                <a href="{{ route('supir.tugas.show', $item->id) }}" class="supir-btn supir-btn-light">
                                    Detail <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $riwayat->links() }}
        </div>
    @endif
</div>
@endsection