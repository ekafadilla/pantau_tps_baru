@extends('layouts.admin')

@section('title', isset($tps) ? 'Edit Data TPS' : 'Tambah Data TPS')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ isset($tps) ? 'Edit Data TPS' : 'Tambah Data TPS' }}</h2>
            <p class="text-muted mb-0">Lengkapi informasi tempat pembuangan sampah.</p>
        </div>
        <a href="{{ route('admin.tps.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form
                action="{{ isset($tps) ? route('admin.tps.update', $tps->id) : route('admin.tps.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @if (isset($tps))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="id_wilayah" class="form-label">Wilayah UPTD</label>
                    <select name="id_wilayah" id="id_wilayah"
                        class="form-select @error('id_wilayah') is-invalid @enderror" required>
                        <option value="">-- Pilih Wilayah --</option>
                        @foreach ($wilayah as $item)
                            <option value="{{ $item->id }}"
                                @selected(old('id_wilayah', $tps->id_wilayah ?? '') == $item->id)>
                                {{ $item->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_wilayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kecamatan" class="form-label">Kecamatan</label>
                    <select name="kecamatan" id="kecamatan" class="form-select" required>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach (config('uptd.daftar_kecamatan', []) as $nama)
                            <option value="{{ $nama }}"
                                @selected(old('kecamatan', $tps->kecamatan ?? '') === $nama)>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kecamatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <label for="nama_tps" class="form-label">Nama TPS</label>
                    <input type="text" name="nama_tps" id="nama_tps"
                        class="form-control @error('nama_tps') is-invalid @enderror"
                        value="{{ old('nama_tps', $tps->nama_tps ?? '') }}"
                        placeholder="Masukkan nama TPS" required>
                    @error('nama_tps')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat TPS</label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="form-control @error('alamat') is-invalid @enderror"
                        placeholder="Masukkan alamat lengkap TPS" required>{{ old('alamat', $tps->alamat ?? '') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="latitude" class="form-label">Latitude (opsional)</label>
                        <input type="number" step="any" name="latitude" id="latitude"
                            class="form-control @error('latitude') is-invalid @enderror"
                            value="{{ old('latitude', $tps->latitude ?? '') }}"
                            placeholder="Contoh: -6.3265">
                        @error('latitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="longitude" class="form-label">Longitude (opsional)</label>
                        <input type="number" step="any" name="longitude" id="longitude"
                            class="form-control @error('longitude') is-invalid @enderror"
                            value="{{ old('longitude', $tps->longitude ?? '') }}"
                            placeholder="Contoh: 108.3200">
                        @error('longitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Tentukan Lokasi TPS pada Peta</label>
                    <p class="text-muted small mb-2">
                        Klik lokasi TPS pada peta untuk memasang pin. Pin juga bisa digeser
                        agar posisinya lebih akurat. Koordinat akan terisi otomatis.
                    </p>

                    <x-peta
                        mode="picker"
                        height="380"
                        class="mb-2"
                    />

                    <div class="form-text">
                        Pastikan titik yang dipilih benar-benar lokasi TPS, bukan sekadar
                        titik tengah wilayah atau kantor UPTD.
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label">Keterangan (opsional)</label>
                    <textarea name="keterangan" id="keterangan" rows="3"
                        class="form-control @error('keterangan') is-invalid @enderror"
                        placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan', $tps->keterangan ?? '') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label fw-semibold">Foto TPS (opsional)</label>

                    @if (isset($tps) && $tps->foto)
                        <div class="mb-3">
                            <p class="text-muted small mb-2">Foto TPS saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $tps->foto) }}"
                                alt="Foto {{ $tps->nama_tps }}"
                                id="preview-foto-tps"
                                style="width: 220px; height: 150px; object-fit: cover; border-radius: 10px; border: 1px solid #dee2e6;"
                            >
                        </div>
                    @else
                        <img
                            id="preview-foto-tps"
                            alt="Preview foto TPS"
                            style="display: none; width: 220px; height: 150px; object-fit: cover; border-radius: 10px; border: 1px solid #dee2e6;"
                            class="mb-3"
                        >
                    @endif

                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="form-control @error('foto') is-invalid @enderror"
                    >

                    <div class="form-text">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 5 MB.
                        Kosongkan jika tidak ingin mengganti foto lama.
                    </div>

                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        {{ isset($tps) ? 'Simpan Perubahan' : 'Tambah Data TPS' }}
                    </button>
                    <a href="{{ route('admin.tps.index') }}" class="btn btn-light border">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('preview-foto-tps');

    if (!inputFoto || !previewFoto) return;

    inputFoto.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) return;

        previewFoto.src = URL.createObjectURL(file);
        previewFoto.style.display = 'block';
    });
});
</script>
@endsection