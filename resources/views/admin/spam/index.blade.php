@extends('layouts.admin')

@section('title', 'Deteksi Spam')
@section('page-title', 'Deteksi Spam')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Pemantauan Deteksi Spam</h4>
    <p class="text-secondary mb-0">
        Tinjau laporan berulang dan lonjakan laporan pada TPS.
        Hasil deteksi merupakan indikasi awal, bukan keputusan otomatis.
    </p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Peninjauan gagal disimpan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.spam.index') }}" class="stat-card clickable text-decoration-none text-dark">
            <div class="stat-label">Total Deteksi</div>
            <div class="stat-number">{{ $totalDeteksi }}</div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.spam.index', ['status_peninjauan' => 'perlu_ditinjau']) }}" class="stat-card clickable text-decoration-none text-dark">
            <div class="stat-label">Perlu Ditinjau</div>
            <div class="stat-number text-warning">{{ $totalPerluDitinjau }}</div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.spam.index', ['status_peninjauan' => 'terkonfirmasi']) }}" class="stat-card clickable text-decoration-none text-dark">
            <div class="stat-label">Terkonfirmasi</div>
            <div class="stat-number text-success">{{ $totalTerkonfirmasi }}</div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.spam.index', ['status_peninjauan' => 'bukan_spam']) }}" class="stat-card clickable text-decoration-none text-dark">
            <div class="stat-label">Bukan Spam</div>
            <div class="stat-number text-secondary">{{ $totalBukanSpam }}</div>
        </a>
    </div>
</div>

<!-- FILTER DETEKSI SPAM -->
<div class="panel mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('admin.spam.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-5">
                    <label for="cari" class="form-label fw-semibold">Cari Deteksi</label>
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        class="form-control"
                        value="{{ $cari ?? '' }}"
                        placeholder="Nama TPS, pelapor, atau catatan..."
                    >
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="status_peninjauan" class="form-label fw-semibold">Status Peninjauan</label>
                    <select id="status_peninjauan" name="status_peninjauan" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="perlu_ditinjau" @selected(($statusPeninjauan ?? '') === 'perlu_ditinjau')>Perlu Ditinjau</option>
                        <option value="terkonfirmasi" @selected(($statusPeninjauan ?? '') === 'terkonfirmasi')>Terkonfirmasi</option>
                        <option value="bukan_spam" @selected(($statusPeninjauan ?? '') === 'bukan_spam')>Bukan Spam</option>
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="jenis_deteksi" class="form-label fw-semibold">Jenis Deteksi</label>
                    <select id="jenis_deteksi" name="jenis_deteksi" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="laporan_berulang" @selected(($jenisDeteksi ?? '') === 'laporan_berulang')>Laporan Berulang</option>
                        <option value="lonjakan_laporan_tps" @selected(($jenisDeteksi ?? '') === 'lonjakan_laporan_tps')>Lonjakan TPS</option>
                    </select>
                </div>

                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.spam.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Riwayat Deteksi</span>
        <span class="text-secondary small">
            {{ $deteksi->total() }} data ditemukan
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Jenis Deteksi</th>
                    <th>Informasi TPS &amp; Pelapor</th>
                    <th>Aktivitas Laporan</th>
                    <th>Periode</th>
                    <th>Status Peninjauan</th>
                    <th>Peninjauan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deteksi as $index => $item)
                    <tr>
                        <td>{{ $deteksi->firstItem() + $index }}</td>

                        <td>
                            @if ($item->jenis_deteksi === 'laporan_berulang')
                                <span class="badge text-bg-warning">Laporan Berulang</span>
                                <div class="small text-secondary mt-1">
                                    Pengguna yang sama
                                </div>
                            @elseif ($item->jenis_deteksi === 'lonjakan_laporan_tps')
                                <span class="badge text-bg-info">Lonjakan Laporan</span>
                                <div class="small text-secondary mt-1">
                                    Banyak pengguna pada TPS yang sama
                                </div>
                            @else
                                <span class="badge text-bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $item->jenis_deteksi)) }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $item->tps->nama_tps ?? 'TPS tidak tersedia' }}</strong>
                            <div class="small text-secondary">
                                ID TPS: {{ $item->id_tps }}
                            </div>
                            @if ($item->pengguna)
                                <div class="small text-secondary mt-1">
                                    Pelapor: <strong>{{ $item->pengguna->name }}</strong>
                                    @if ($item->pengguna->is_spammer)
                                        <span class="badge text-bg-danger ms-1">Spammer</span>
                                    @elseif (($item->pengguna->spam_score ?? 0) > 0)
                                        <span class="badge text-bg-warning ms-1">Skor: {{ $item->pengguna->spam_score }}</span>
                                    @endif
                                </div>
                                @if ($item->pengguna->is_spammer || ($item->pengguna->spam_score ?? 0) > 0)
                                    <form method="POST"
                                          action="{{ route('admin.spam.reset', $item->pengguna->id) }}"
                                          class="mt-2"
                                          onsubmit="return confirm('Reset status dan skor spam pengguna ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-outline-primary py-0 px-2 small">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Status Spam
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </td>

                        <td>
                            <div>{{ $item->jumlah_laporan }} laporan</div>
                            <div class="small text-secondary">
                                {{ $item->jumlah_pengguna }} pengguna berbeda
                            </div>
                            @if ($item->id_laporan)
                                <div class="small mt-1">
                                    <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="text-success text-decoration-none">
                                        Lihat Laporan #{{ $item->id_laporan }} &rarr;
                                    </a>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="small">
                                {{ $item->periode_mulai?->format('d/m/Y H:i') ?? '-' }}
                            </div>
                            <div class="small text-secondary">
                                s.d. {{ $item->periode_selesai?->format('d/m/Y H:i') ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @if ($item->status_peninjauan === 'terkonfirmasi')
                                <span class="badge text-bg-success">Terkonfirmasi</span>
                            @elseif ($item->status_peninjauan === 'bukan_spam')
                                <span class="badge text-bg-secondary">Bukan Spam</span>
                            @else
                                <span class="badge text-bg-warning">Perlu Ditinjau</span>
                            @endif
                        </td>

                        <td style="min-width: 230px;">
                            @if ($item->catatan_uptd)
                                <div class="alert alert-light border small mb-2">
                                    <strong>
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        Catatan UPTD
                                    </strong>
                                    <div class="mt-1 text-secondary">
                                        {{ $item->catatan_uptd }}
                                    </div>
                                </div>
                            @else
                                <div class="small text-secondary mb-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Belum ada catatan dari UPTD.
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.spam.review', $item->id) }}">
                                @csrf

                                <label class="form-label small fw-semibold">
                                    Hasil peninjauan
                                </label>

                                <select name="status_peninjauan"
                                        class="form-select form-select-sm mb-2"
                                        required>
                                    <option value="perlu_ditinjau"
                                        {{ $item->status_peninjauan === 'perlu_ditinjau' ? 'selected' : '' }}>
                                        Perlu Ditinjau
                                    </option>
                                    <option value="terkonfirmasi"
                                        {{ $item->status_peninjauan === 'terkonfirmasi' ? 'selected' : '' }}>
                                        Terkonfirmasi
                                    </option>
                                    <option value="bukan_spam"
                                        {{ $item->status_peninjauan === 'bukan_spam' ? 'selected' : '' }}>
                                        Bukan Spam
                                    </option>
                                </select>

                                <textarea name="catatan_admin"
                                          class="form-control form-control-sm mb-2"
                                          rows="2"
                                          maxlength="5000"
                                          placeholder="Catatan admin (opsional)">{{ old('catatan_admin', $item->catatan_admin) }}</textarea>

                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-check2-circle"></i>
                                    Simpan Peninjauan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class="bi bi-shield-check fs-2 d-block mb-2"></i>
                            Belum ada data deteksi spam.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($deteksi->hasPages())
        <div class="p-3">
            {{ $deteksi->links() }}
        </div>
    @endif
</div>
@endsection
