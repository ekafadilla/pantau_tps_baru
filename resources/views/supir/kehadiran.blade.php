@extends('layouts.supir')

@section('title', 'Status Kehadiran Supir')
@section('page-title', 'Status Kehadiran')

@section('content')
<div class="supir-page-heading">
    <div>
        <span class="supir-eyebrow"><i class="bi bi-calendar-check"></i> Kesiapan Bertugas</span>
        <h2>Status Kehadiran</h2>
        <p>Perbarui kondisi kehadiran agar UPTD mengetahui kesiapan Anda menerima tugas.</p>
    </div>
</div>

@if(session('success'))
    <div class="supir-alert alert-success">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if($adaTugasAktif)
    <div class="supir-alert alert-info">
        <strong><i class="bi bi-info-circle me-2"></i>Anda sedang memiliki tugas aktif.</strong>
        <div class="mt-1">
            Status penugasan Anda akan tetap ditampilkan sebagai sedang bertugas oleh UPTD.
            Anda belum dapat mengubah status kehadiran menjadi tersedia sampai tugas selesai.
        </div>
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="supir-panel h-100">
            <div class="supir-panel-header">
                <div>
                    <h5><i class="bi bi-person-check me-2"></i>Status Saat Ini</h5>
                    <p>Informasi kesiapan akun Anda.</p>
                </div>
            </div>
            <div class="supir-panel-body">
                @php
                    $kehadiranMap = [
                        'tersedia' => ['success', 'Tersedia', 'bi-check-circle'],
                        'izin' => ['warning', 'Izin', 'bi-calendar-x'],
                        'sakit' => ['danger', 'Sakit', 'bi-heart-pulse'],
                        'cuti' => ['info', 'Cuti', 'bi-calendar2-week'],
                        'tidak_masuk' => ['secondary', 'Tidak Masuk', 'bi-person-x'],
                    ];

                    [$kehadiranClass, $kehadiranLabel, $kehadiranIcon] =
                        $kehadiranMap[$supir->status_kehadiran ?? '']
                        ?? ['secondary', 'Tidak Diketahui', 'bi-question-circle'];
                @endphp

                <div class="text-center py-3">
                    <div class="supir-stat-icon mx-auto mb-3" style="width:65px;height:65px;font-size:27px;">
                        <i class="bi {{ $kehadiranIcon }}"></i>
                    </div>
                    <span class="supir-status {{ $kehadiranClass }}">{{ $kehadiranLabel }}</span>
                    @if($supir->keterangan_kehadiran)
                        <p class="mt-3 mb-0">{{ $supir->keterangan_kehadiran }}</p>
                    @else
                        <p class="mt-3 mb-0 text-muted">Tidak ada keterangan tambahan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="supir-panel">
            <div class="supir-panel-header">
                <div>
                    <h5><i class="bi bi-pencil-square me-2"></i>Perbarui Kehadiran</h5>
                    <p>Pilih status yang sesuai dengan kondisi Anda.</p>
                </div>
            </div>
            <div class="supir-panel-body">
                <form method="POST" action="{{ route('supir.kehadiran.update') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="status_kehadiran" class="supir-form-label">Pilih Status Kehadiran</label>
                        <select name="status_kehadiran" id="status_kehadiran"
                                class="supir-form-control @error('status_kehadiran') is-invalid @enderror"
                                required>
                            <option value="tersedia" @selected(old('status_kehadiran', $supir->status_kehadiran) === 'tersedia')>Tersedia</option>
                            <option value="izin" @selected(old('status_kehadiran', $supir->status_kehadiran) === 'izin')>Izin</option>
                            <option value="sakit" @selected(old('status_kehadiran', $supir->status_kehadiran) === 'sakit')>Sakit</option>
                            <option value="cuti" @selected(old('status_kehadiran', $supir->status_kehadiran) === 'cuti')>Cuti</option>
                            <option value="tidak_masuk" @selected(old('status_kehadiran', $supir->status_kehadiran) === 'tidak_masuk')>Tidak Masuk</option>
                        </select>
                        @error('status_kehadiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="keterangan_kehadiran" class="supir-form-label">Keterangan</label>
                        <textarea name="keterangan_kehadiran" id="keterangan_kehadiran"
                                  rows="4" maxlength="500"
                                  class="supir-form-control @error('keterangan_kehadiran') is-invalid @enderror"
                                  placeholder="Contoh: izin keperluan keluarga atau sedang sakit.">{{ old('keterangan_kehadiran', $supir->keterangan_kehadiran) }}</textarea>
                        <small class="supir-form-help">
                            Wajib diisi jika memilih izin, sakit, cuti, atau tidak masuk. Maksimal 500 karakter.
                        </small>
                        @error('keterangan_kehadiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="supir-btn supir-btn-primary">
                        <i class="bi bi-check-circle"></i> Simpan Status Kehadiran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection