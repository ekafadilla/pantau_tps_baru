@extends('layouts.masyarakat')

@section('header', 'Detail Laporan')

@section('content')
@php
    $status = strtolower($laporan->status_laporan ?? 'menunggu');

    $statusClass = match ($status) {
        'menunggu' => 'status-menunggu',
        'diverifikasi' => 'status-diverifikasi',
        'diproses' => 'status-diproses',
        'ditangani', 'revisi_penanganan' => 'status-ditangani',
        'selesai' => 'status-selesai',
        'ditolak' => 'status-ditolak',
        default => 'status-menunggu',
    };

    $patokanFollowup = $laporan->terakhir_followup_at ?? $laporan->waktu_pelaporan;
    $bisaFollowup = $status === 'menunggu'
        && (int) $laporan->id_pengguna === (int) auth()->id()
        && $patokanFollowup
        && \Carbon\Carbon::parse($patokanFollowup)->diffInHours(now()) >= 24;

    $bisaBanding = in_array($status, ['ditolak', 'selesai'], true)
        && (int) $laporan->id_pengguna === (int) auth()->id()
        && $laporan->updated_at
        && $laporan->updated_at->diffInHours(now()) <= 24;
@endphp

<div class="page-heading">
    <div>
        <h1 class="page-title">Detail Laporan #{{ $laporan->id }}</h1>
        <p class="page-description">Informasi lengkap, titik koordinat GPS, keluhan terkonsolidasi, dan tindak lanjut laporan.</p>
    </div>
    <a href="{{ route('masyarakat.laporan.index') }}" class="btn-app-outline">Kembali</a>
</div>

@if (session('success'))
    <div style="padding:14px 18px; margin-bottom:18px; border-radius:8px; border:1px solid #cde7d4; background:#f0faf2; color:#176b43; font-size:13px;">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div style="padding:14px 18px; margin-bottom:18px; border-radius:8px; border:1px solid #f2c7c7; background:#fff5f5; color:#9f2929; font-size:13px;">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="detail-layout">
    <div class="detail-main">
        <div class="app-panel">
            <div class="app-panel-header detail-panel-header">
                <div>
                    <h3 class="app-panel-title">Informasi Laporan</h3>
                    <p class="panel-description">Dikirim pada {{ $laporan->waktu_pelaporan ? \Carbon\Carbon::parse($laporan->waktu_pelaporan)->format('d M Y, H:i') : '-' }}</p>
                </div>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    @if (($laporan->jumlah_keluhan ?? 1) > 1)
                        <span class="status-badge" style="background:#e2efff; color:#245f9b;">{{ $laporan->jumlah_keluhan }} Keluhan Digabung (Radius 30m)</span>
                    @endif
                    <span class="status-badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                </div>
            </div>

            <div class="detail-body">
                <div class="detail-field">
                    <span class="detail-label">TPS / Jenis Lokasi</span>
                    <div class="detail-value">{{ $laporan->tps->nama_tps ?? 'Lokasi umum (Di Luar TPS)' }}</div>
                </div>
                <div class="detail-field">
                    <span class="detail-label">Kategori Kondisi Utama</span>
                    <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $laporan->kategori_kondisi ?? '-')) }}</div>
                </div>
                <div class="detail-field">
                    <span class="detail-label">Lokasi Kejadian</span>
                    <div class="detail-value">{{ $laporan->lokasi ?? '-' }}</div>
                </div>
                @if ($laporan->sisi_jalan || $laporan->patokan_lokasi)
                    <div class="detail-field">
                        <span class="detail-label">Detail Sisi Jalan & Patokan</span>
                        <div class="detail-value">
                            @if ($laporan->sisi_jalan) <strong>Sisi Jalan:</strong> {{ ucfirst(str_replace('_', ' ', $laporan->sisi_jalan)) }} @endif
                            @if ($laporan->patokan_lokasi) <br><strong>Patokan:</strong> {{ $laporan->patokan_lokasi }} @endif
                        </div>
                    </div>
                @endif
                <div class="detail-field">
                    <span class="detail-label">Titik Koordinat GPS</span>
                    <div class="detail-value">
                        @if ($laporan->latitude && $laporan->longitude)
                            <code>{{ $laporan->latitude }}, {{ $laporan->longitude }}</code>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($laporan->latitude . ',' . $laporan->longitude) }}" target="_blank" rel="noopener noreferrer" style="display:inline-block; margin-left:10px; padding:4px 10px; background:#176b43; color:#fff; border-radius:6px; font-size:12px; text-decoration:none;">Buka di Google Maps</a>
                        @else
                            <span style="color:#b42318;">Koordinat GPS tidak tersedia</span>
                        @endif
                    </div>
                </div>
                <div class="detail-field">
                    <span class="detail-label">Deskripsi Laporan</span>
                    <div class="detail-value detail-description">{{ $laporan->keterangan ?? '-' }}</div>
                </div>
            </div>
        </div>
        @if ($laporan->keluhans->count() > 0)
            <div class="app-panel detail-section">
                <div class="app-panel-header">
                    <div>
                        <h3 class="app-panel-title">Rincian Keluhan di Titik Ini ({{ $laporan->keluhans->count() }})</h3>
                        <p class="panel-description">Keluhan di sekitar titik koordinat yang sama (radius 30 meter) disatukan agar armada menangani seluruh sisi sekaligus.</p>
                    </div>
                </div>
                <div class="detail-body" style="display:flex; flex-direction:column; gap:12px;">
                    @foreach ($laporan->keluhans as $idx => $keluhan)
                        <div class="keluhan-item" style="padding:14px; border:1px solid #dce8df; border-radius:8px; background:#f8fbf8;">
                            <div style="display:flex; justify-content:space-between; font-size:12px; color:#52685a; margin-bottom:6px;">
                                <strong>#{{ $idx + 1 }} - {{ ucfirst(str_replace('_', ' ', $keluhan->kategori_kondisi)) }}</strong>
                                <span>{{ $keluhan->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <div style="font-size:12px; color:#176b43; margin-bottom:4px;">
                                Sisi Jalan: <strong>{{ ucfirst(str_replace('_', ' ', $keluhan->sisi_jalan ?? '-')) }}</strong>
                                @if ($keluhan->patokan_lokasi) | Patokan: {{ $keluhan->patokan_lokasi }} @endif
                            </div>
                            <p style="margin:0; font-size:13px; color:#26382f;">{{ $keluhan->keterangan }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($bisaBanding)
            <div class="app-panel detail-section" style="border:1px solid #f5c2c7;">
                <div class="app-panel-header">
                    <div>
                        <h3 class="app-panel-title">Ajukan Banding Laporan</h3>
                        <p class="panel-description">{{ $status === 'ditolak' ? 'Kirim foto bukti tambahan untuk ditinjau ulang UPTD.' : 'Petugas menandai selesai namun belum bersih? Ajukan banding.' }}</p>
                    </div>
                </div>
                <form action="{{ route('masyarakat.laporan.banding', $laporan->id) }}" method="POST" enctype="multipart/form-data" class="detail-body">
                    @csrf
                    <input type="hidden" name="jenis_banding" value="{{ $status === 'ditolak' ? 'penolakan' : 'belum_bersih' }}">
                    <div class="detail-field">
                        <label class="detail-label" for="alasan_banding">Alasan & Penjelasan Banding *</label>
                        <textarea name="alasan_banding" id="alasan_banding" rows="3" required style="width:100%; padding:10px; border:1px solid #dce5de; border-radius:7px;" placeholder="Jelaskan kondisi terbaru di lapangan..."></textarea>
                    </div>
                    <div class="detail-field">
                        <label class="detail-label" for="foto_bukti_banding">Foto Bukti Terbaru *</label>
                        <input type="file" name="foto_bukti_banding" id="foto_bukti_banding" accept="image/jpeg,image/png,image/jpg" required>
                    </div>
                    <button type="submit" style="padding:10px 18px; background:#b42318; color:#fff; border:none; border-radius:7px; font-weight:600; cursor:pointer;">Kirim Pengajuan Banding</button>
                </form>
            </div>
        @endif

        @if ($laporan->bandings->count() > 0)
            <div class="app-panel detail-section">
                <div class="app-panel-header"><h3 class="app-panel-title">Status Pengajuan Banding</h3></div>
                <div class="detail-body" style="display:flex; flex-direction:column; gap:12px;">
                    @foreach ($laporan->bandings as $banding)
                        <div style="padding:14px; border:1px solid #dce5de; border-radius:8px;">
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <strong>Jenis: {{ $banding->jenis_banding === 'penolakan' ? 'Banding Penolakan' : 'Banding Belum Bersih' }}</strong>
                                <span class="status-badge {{ $banding->status_banding === 'diterima' ? 'status-selesai' : ($banding->status_banding === 'ditolak' ? 'status-ditolak' : 'status-menunggu') }}">{{ ucfirst($banding->status_banding) }}</span>
                            </div>
                            <p style="margin:0 0 6px; font-size:13px;">{{ $banding->alasan_banding }}</p>
                            @if ($banding->tanggapan_admin) <small style="color:#176b43;">Tanggapan UPTD: {{ $banding->tanggapan_admin }}</small> @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="app-panel detail-section">
            <div class="app-panel-header"><div><h3 class="app-panel-title">Foto Pendukung</h3><p class="panel-description">Foto yang disertakan dalam laporan.</p></div></div>
            <div class="photo-grid">
                @forelse ($laporan->fotoLaporans as $foto)
                    <a href="{{ asset('storage/' . $foto->path_foto) }}" target="_blank" rel="noopener noreferrer" class="photo-item">
                        <img src="{{ asset('storage/' . $foto->path_foto) }}" alt="{{ $foto->nama_file ?? 'Foto laporan' }}" loading="lazy">
                        <span>{{ $foto->nama_file ?? 'Foto pendukung' }}</span>
                    </a>
                @empty
                    <div class="empty-photo">Belum ada foto pendukung yang tersimpan.</div>
                @endforelse
            </div>
        </div>

        <div class="app-panel detail-section">
            <div class="app-panel-header"><div><h3 class="app-panel-title">Foto Setelah Penanganan</h3><p class="panel-description">Bukti foto yang dikirimkan oleh petugas supir.</p></div></div>
            <div class="photo-grid">
                @forelse ($laporan->buktiPenanganans as $bukti)
                    <div class="photo-item">
                        <a href="{{ asset('storage/' . $bukti->foto_path) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('storage/' . $bukti->foto_path) }}" alt="Foto setelah penanganan" loading="lazy"></a>
                        <span>{{ $bukti->keterangan }}</span>
                        <span>Dikirim: {{ $bukti->waktu_pengiriman ? $bukti->waktu_pengiriman->format('d M Y, H:i') : '-' }}</span>
                    </div>
                @empty
                    <div class="empty-photo">Belum ada foto bukti penanganan.</div>
                @endforelse
            </div>
        </div>

        <div class="app-panel detail-section">
            <div class="app-panel-header"><div><h3 class="app-panel-title">Riwayat Status</h3><p class="panel-description">Catatan perubahan status laporan.</p></div></div>
            <div class="history-body">
                @forelse ($laporan->riwayatStatuses as $riwayat)
                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <strong>{{ ucfirst(str_replace('_', ' ', $riwayat->status_baru ?? $riwayat->status_sebelumnya ?? 'Status diperbarui')) }}</strong>
                            @if (!empty($riwayat->catatan)) <p>{{ $riwayat->catatan }}</p> @endif
                            <small>{{ $riwayat->created_at ? \Carbon\Carbon::parse($riwayat->created_at)->format('d M Y, H:i') : 'Waktu tidak tersedia' }}</small>
                        </div>
                    </div>
                @empty
                    <div class="empty-history"><strong>Belum ada riwayat perubahan</strong></div>
                @endforelse
            </div>
        </div>
    </div>

    <aside class="app-panel detail-summary">
        <div class="app-panel-header"><h3 class="app-panel-title">Ringkasan & Tindak Lanjut</h3></div>
        <div class="summary-body">
            <div class="summary-status-icon">&#10003;</div>
            <p class="summary-label">Status Saat Ini</p>
            <span class="status-badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
            <p class="summary-label" style="margin-top:14px;">Skor Prioritas Antrean</p>
            <strong class="summary-date">{{ $laporan->skor_prioritas ?? 10 }} Poin</strong>
            @if (($laporan->jumlah_followup ?? 0) > 0)
                <p style="margin:6px 0 0; font-size:11px; color:#946200;">Sudah di-follow up {{ $laporan->jumlah_followup }}x</p>
            @endif
            @if ($bisaFollowup)
                <div class="summary-divider"></div>
                <form action="{{ route('masyarakat.laporan.follow-up', $laporan->id) }}" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; padding:10px; background:#d97706; color:#fff; border:none; border-radius:7px; font-size:12px; font-weight:600; cursor:pointer;">Kirim Pengingat (Follow-Up)</button>
                </form>
                <p style="margin:6px 0 0; font-size:11px; color:#718078;">Laporan menunggu &gt; 24 jam. Tekan untuk menaikkan prioritas.</p>
            @endif
            <div class="summary-divider"></div>
            <a href="{{ route('masyarakat.laporan.index') }}" class="btn-app-outline summary-button">Daftar Laporan</a>
        </div>
    </aside>
</div>

<style>
    .detail-layout { display: grid; grid-template-columns: minmax(0, 1fr) 260px; gap: 20px; align-items: start; }
    .detail-main { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .detail-section { overflow: hidden; }
.detail-panel-header { align-items: flex-start; gap: 12px; }
.panel-description { margin: 5px 0 0; color: #718078; font-size: 13px; }
.status-badge { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; white-space: nowrap; }
.status-menunggu { color: #946200; background: #fff2cc; }
.status-diverifikasi, .status-diproses { color: #245f9b; background: #e2efff; }
.status-ditangani { color: #6b50a3; background: #eee8fb; }
.status-selesai { color: #176b43; background: #e2f1e7; }
.status-ditolak { color: #a12c2c; background: #fde8e8; }
.detail-body { padding: 22px; }
.detail-field { margin-bottom: 20px; }
.detail-field:last-child { margin-bottom: 0; }
.detail-label { display: block; margin-bottom: 6px; color: #718078; font-size: 12px; }
.detail-value { color: #26382f; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; }
.detail-description { white-space: pre-line; }
.photo-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 14px; padding: 20px; }
.photo-item { display: block; overflow: hidden; border: 1px solid #e1e9e3; border-radius: 8px; color: #405047; font-size: 12px; text-decoration: none; }
.photo-item img { display: block; width: 100%; height: 145px; object-fit: cover; background: #f4f7f5; }
.photo-item span { display: block; padding: 10px; overflow-wrap: anywhere; }
.empty-photo, .empty-history { padding: 20px; color: #718078; font-size: 13px; line-height: 1.7; }
.history-body { padding: 22px; }
.history-item { position: relative; display: flex; gap: 13px; padding-bottom: 24px; }
.history-item:last-child { padding-bottom: 0; }
.history-dot { position: relative; width: 12px; height: 12px; flex-shrink: 0; margin-top: 4px; border: 3px solid #cde7d4; border-radius: 50%; background: #176b43; }
.history-item:not(:last-child) .history-dot::after { position: absolute; top: 10px; left: 2px; width: 2px; height: calc(100% + 18px); min-height: 30px; background: #dce8df; content: ""; }
.history-content strong { display: block; color: #26382f; font-size: 13px; }
.history-content p { margin: 6px 0; color: #52685a; font-size: 12px; line-height: 1.6; }
.history-content small { display: block; margin-top: 6px; color: #718078; font-size: 11px; }
.detail-summary { overflow: hidden; }
.summary-body { padding: 22px; text-align: center; }
.summary-status-icon { display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; margin: 0 auto 15px; border-radius: 50%; background: #e2f1e7; color: #176b43; font-size: 24px; }
.summary-label { margin: 0 0 8px; color: #718078; font-size: 12px; }
.summary-date { color: #26382f; font-size: 14px; }
.summary-divider { height: 1px; margin: 20px 0; background: #e8eee9; }
.summary-button { display: flex; align-items: center; justify-content: center; min-height: 39px; padding: 0 12px; border: 1px solid #dce5de; border-radius: 7px; color: #405047; font-size: 12px; text-decoration: none; }
@media (max-width: 950px) { .detail-layout { grid-template-columns: 1fr; } }

@endsection