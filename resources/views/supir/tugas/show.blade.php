@extends('layouts.supir')

@section('page-title', 'Detail Tugas')

@section('content')
<div class="supir-page-heading">
    <div>
        <span class="supir-eyebrow"><i class="bi bi-file-earmark-text"></i> Informasi Penugasan</span>
        <h2>Detail Tugas Penanganan</h2>
        <p>Informasi laporan TPS yang ditugaskan kepada Anda.</p>
    </div>
    <a href="{{ route('supir.tugas.index') }}" class="supir-btn supir-btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="supir-alert alert-success">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="supir-alert alert-danger">
        <strong>Periksa kembali data yang diisi:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $latTujuan = $tugas->latitude ?? $tugas->tps->latitude ?? null;
    $lngTujuan = $tugas->longitude ?? $tugas->tps->longitude ?? null;

    $statusMap = [
        'diproses' => ['primary', 'Diproses'],
        'menunggu_pemeriksaan' => ['info', 'Menunggu Pemeriksaan'],
        'perlu_perbaikan' => ['warning', 'Perlu Perbaikan'],
        'selesai' => ['success', 'Selesai'],
        'ditolak' => ['danger', 'Ditolak'],
    ];

    [$statusClass, $statusLabel] = $statusMap[$tugas->status_laporan]
        ?? ['secondary', ucfirst(str_replace('_', ' ', $tugas->status_laporan))];
@endphp

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
        <div class="supir-panel h-100">
            <div class="supir-panel-header">
                <div>
                    <h5><i class="bi bi-info-circle me-2"></i>Informasi Laporan</h5>
                    <p>Rincian laporan yang harus ditangani.</p>
                </div>
                <span class="supir-status {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
            <div class="supir-panel-body">
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Nomor Laporan</div>
                    <div class="supir-detail-value">#{{ $tugas->id }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Nama TPS</div>
                    <div class="supir-detail-value">{{ $tugas->tps->nama_tps ?? '-' }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Lokasi</div>
                    <div class="supir-detail-value">{{ $tugas->lokasi ?? '-' }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Kategori Kondisi</div>
                    <div class="supir-detail-value">{{ ucfirst(str_replace('_', ' ', $tugas->kategori_kondisi ?? '-')) }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Urgensi Akhir</div>
                    <div class="supir-detail-value">
                        {{ $tugas->tingkat_urgensi
                            ? ucfirst(str_replace('_', ' ', $tugas->tingkat_urgensi))
                            : 'Belum ditetapkan' }}
                    </div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Waktu Pelaporan</div>
                    <div class="supir-detail-value">
                        {{ $tugas->waktu_pelaporan
                            ? \Carbon\Carbon::parse($tugas->waktu_pelaporan)->format('d M Y, H:i')
                            : '-' }}
                    </div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Keterangan</div>
                    <div class="supir-detail-value">{{ $tugas->keterangan ?: '-' }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Pelapor</div>
                    <div class="supir-detail-value">{{ $tugas->pengguna->name ?? '-' }}</div>
                </div>
                <div class="supir-detail-row">
                    <div class="supir-detail-label">Armada</div>
                    <div class="supir-detail-value">{{ $tugas->armada->nama_armada ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="supir-panel h-100">
            <div class="supir-panel-header">
                <div>
                    <h5><i class="bi bi-geo-alt me-2"></i>Lokasi dan Peta</h5>
                    <p>Bagikan posisi saat menuju TPS.</p>
                </div>
            </div>
            <div class="supir-panel-body">
                <x-peta
                    mode="live"
                    :height="320"
                    :share-url="route('supir.lokasi.simpan')"
                    :tujuan="($latTujuan !== null && $lngTujuan !== null)
                        ? ['lat' => (float) $latTujuan, 'lng' => (float) $lngTujuan, 'label' => 'lokasi laporan']
                        : null"
                />
            </div>
        </div>
    </div>
</div>

@if ($tugas->status_laporan === 'perlu_perbaikan')
    @php
        $catatanPerbaikan = $tugas->riwayatStatuses
            ->where('status_baru', 'perlu_perbaikan')
            ->sortByDesc('waktu_perubahan')
            ->first();
    @endphp

    <div class="supir-alert alert-warning">
        <h5 class="mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Bukti Perlu Diperbaiki</h5>
        <p class="mb-2">Petugas UPTD meminta Anda memperbaiki bukti penanganan.</p>
        <strong>Catatan dari UPTD:</strong>
        <div class="mt-1">{{ $catatanPerbaikan->catatan ?? 'Tidak ada catatan tambahan.' }}</div>
    </div>
@endif

@if (in_array($tugas->status_laporan, ['diproses', 'perlu_perbaikan']))
    <div class="supir-panel">
        <div class="supir-panel-header">
            <div>
                <h5><i class="bi bi-camera me-2"></i>Kirim Bukti Penanganan</h5>
                <p>Unggah dokumentasi setelah penanganan TPS dilakukan.</p>
            </div>
        </div>
        <div class="supir-panel-body">
            <form action="{{ route('supir.tugas.bukti', $tugas->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="foto" class="supir-form-label">Foto Bukti Penanganan</label>
                    <input type="file" name="foto[]" id="foto"
                           class="form-control" accept=".jpg,.jpeg,.png,.webp"
                           multiple required>
                    <small class="supir-form-help">Pilih 1 sampai 5 foto, maksimal 5 MB per foto.</small>
                </div>

                <div class="mb-3">
                    <label for="keterangan_bukti" class="supir-form-label">Keterangan Penanganan</label>
                    <textarea name="keterangan" id="keterangan_bukti"
                              class="supir-form-control" rows="4"
                              maxlength="1000" required
                              placeholder="Jelaskan penanganan yang sudah dilakukan...">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="supir-btn supir-btn-primary">
                    <i class="bi bi-send"></i> Kirim Bukti ke UPTD
                </button>
            </form>
        </div>
    </div>
@endif
@endsection