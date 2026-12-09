@extends('layouts.supir')

@section('page-title', 'Riwayat Penanganan')

@section('content')
<div class="container">
    <h2>Riwayat Penanganan</h2>
    <p>Daftar tugas penanganan Anda yang sudah selesai atau ditolak.</p>

    <form method="GET" action="{{ route('supir.riwayat') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Dari tanggal</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-success">Terapkan</button>
            <a href="{{ route('supir.riwayat') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if ($riwayat->isEmpty())
        <div class="alert alert-info">
            Belum ada riwayat penanganan.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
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
                            <td>{{ $item->tps->nama_tps ?? $item->lokasi ?? '-' }}</td>
                            <td>{{ $item->kategori_kondisi }}</td>
                            <td>
                                @if ($item->armada)
                                    {{ $item->armada->kode_armada }}
                                    @if ($item->armada->nomor_polisi)
                                        ({{ $item->armada->nomor_polisi }})
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($item->status_laporan === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->waktu_selesai
                                    ? \Carbon\Carbon::parse($item->waktu_selesai)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $item->bukti_penanganans_count }}</td>
                            <td>
                                <a href="{{ route('supir.tugas.show', $item->id) }}"
                                   class="btn btn-sm btn-success">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $riwayat->links() }}
    @endif
</div>
@endsection
