@extends('layouts.masyarakat')

@section('header', 'Buat Laporan')

@section('content')
<div class="page-heading masyarakat-buat-laporan-page">
    <div>
        <h1 class="page-title">Buat Laporan</h1>
        <p class="page-description">
            Laporkan kondisi TPS atau permasalahan sampah di lingkungan Anda.
        </p>
    </div>

    <a href="{{ route('masyarakat.laporan.index') }}" class="btn-app-outline">
        Kembali
    </a>
</div>

@if ($errors->any())
    <div class="form-alert form-alert-error masyarakat-buat-laporan-page">
        <strong>Laporan belum dapat dikirim.</strong>
        <p>Periksa kembali isian berikut:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="form-alert form-alert-success masyarakat-buat-laporan-page">
        {{ session('success') }}
    </div>
@endif

<div class="report-layout masyarakat-buat-laporan-page">
    <div class="app-panel report-form-panel masyarakat-buat-laporan-page">
        <div class="app-panel-header masyarakat-buat-laporan-page">
            <div>
                <h3 class="app-panel-title">Formulir Pengaduan</h3>
                <p class="panel-description">
                    Lengkapi informasi agar laporan dapat ditindaklanjuti.
                </p>
            </div>
        </div>

        <form action="{{ route('masyarakat.laporan.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="report-form">
            @csrf

            <div class="form-section masyarakat-buat-laporan-page">
                <h4 class="form-section-title">Informasi Laporan</h4>
                <p class="form-section-description">
                    Isi informasi dasar mengenai kondisi yang ditemukan.
                </p>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="jenis_laporan">
                        Jenis Laporan <span class="required-mark">*</span>
                    </label>

                    <select name="jenis_laporan" id="jenis_laporan" required>
                        <option value="tps"
                            @selected(old('jenis_laporan', 'tps') === 'tps')>
                            Laporan TPS
                        </option>

                        <option value="luar_tps"
                            @selected(old('jenis_laporan') === 'luar_tps')>
                            Laporan di Luar TPS
                        </option>
                    </select>

                    <small class="field-hint" id="jenis-laporan-hint">
                        Pilih "Laporan TPS" jika masalah terjadi di TPS yang terdaftar.
                    </small>

                    @error('jenis_laporan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                @php
                    $normalisasiKecamatan = static fn ($nama) => preg_replace('/\s+/u', '', mb_strtolower(trim((string) $nama)));
                    $namaKecamatanResmi = collect($daftarKecamatan)->keyBy($normalisasiKecamatan);
                    $kecamatanPerTps = $tps->mapWithKeys(function ($item) use ($namaKecamatanResmi, $normalisasiKecamatan) {
                        $nama = $namaKecamatanResmi->get($normalisasiKecamatan($item->kecamatan ?? ''));
                        if (!$nama && preg_match('/\bKec(?:amatan)?\.?\s+([^,]+)/iu', (string) $item->alamat, $m)) {
                            $nama = $namaKecamatanResmi->get($normalisasiKecamatan($m[1]));
                        }
                        return [($item->id_tps ?? $item->id) => $nama ?? ''];
                    });
                @endphp
                <div class="form-group masyarakat-buat-laporan-page" id="kecamatan-tps-field">
                    <label for="kecamatan-tps">
                        Pilih Kecamatan <span class="required-mark">*</span>
                    </label>

                    <select id="kecamatan-tps" disabled>
                        <option value="">-- Pilih Kecamatan --</option>

                        @foreach ($daftarKecamatan as $namaKecamatan)
                            <option value="{{ $namaKecamatan }}"
                                @selected(old('id_tps') && $kecamatanPerTps->get(old('id_tps')) === $namaKecamatan)>
                                {{ $namaKecamatan }}
                            </option>
                        @endforeach
                    </select>

                    <small class="field-hint">
                        Pilih kecamatan terlebih dahulu untuk menampilkan daftar TPS.
                    </small>
                </div>

                <div class="form-group masyarakat-buat-laporan-page" id="tps-field">
                    <label for="id_tps">
                        Pilih TPS <span class="required-mark">*</span>
                    </label>

                    <select name="id_tps" id="id_tps">
                        <option value="">-- Pilih TPS --</option>

                        @foreach ($tps as $item)
                            <option
                                value="{{ $item->id_tps ?? $item->id }}"
                                data-kecamatan="{{ $kecamatanPerTps->get($item->id_tps ?? $item->id, '') }}"
                                data-alamat="{{ filled($item->alamat) ? $item->alamat : $item->lokasi }}"
                                data-latitude="{{ $item->latitude }}"
                                data-longitude="{{ $item->longitude }}"
                                @selected(old('id_tps') == ($item->id_tps ?? $item->id))
                            >
                                {{ $item->nama_tps }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_tps')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>


                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="lokasi">
                        Alamat atau Lokasi Kejadian
                        <span class="required-mark">*</span>
                    </label>

                    <small class="field-hint" id="lokasi-hint">
                        Untuk laporan di luar TPS, tentukan titik kejadian pada peta agar lokasi dapat ditindaklanjuti.
                    </small>

                    <textarea
                        name="lokasi"
                        id="lokasi"
                        rows="3"
                        maxlength="255"
                        placeholder="Alamat terisi otomatis dari lokasi yang dipilih..."
                        required>{{ old('lokasi') }}</textarea>

                    @error('lokasi')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    <div class="form-group masyarakat-buat-laporan-page" id="patokan-lokasi-field" style="display: none; margin-top: 12px;">
                        <label for="patokan_lokasi">
                            Patokan Lokasi <span class="text-muted">(Opsional)</span>
                        </label>

                        <input
                            type="text"
                            name="patokan_lokasi"
                            id="patokan_lokasi"
                            value="{{ old('patokan_lokasi') }}"
                            placeholder="Contoh: dekat jembatan atau minimarket..."
                            disabled
                        >

                        @error('patokan_lokasi')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                    <input type="hidden" name="gps_latitude" id="gps_latitude" value="{{ old('gps_latitude') }}">
                    <input type="hidden" name="gps_longitude" id="gps_longitude" value="{{ old('gps_longitude') }}">
                    <input type="hidden" name="akurasi_gps" id="akurasi_gps" value="{{ old('akurasi_gps') }}">

                    <div class="form-group masyarakat-buat-laporan-page" id="kecamatan-field" style="display: none;">
                        <label for="kecamatan">
                            Kecamatan <span class="required-mark">*</span>
                        </label>

                        <select name="kecamatan" id="kecamatan" disabled>
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach (array_keys(config('uptd.kecamatan', [])) as $namaKecamatan)
                                <option value="{{ $namaKecamatan }}"
                                    @selected(old('kecamatan') === $namaKecamatan)>
                                    {{ $namaKecamatan }}
                                </option>
                            @endforeach
                        </select>

                        <small class="field-hint">
                            Jika tidak menggunakan GPS atau peta, pilih kecamatan lokasi kejadian secara manual.
                        </small>

                        @error('kecamatan')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <x-peta
                        mode="picker"
                        :height="320"
                        lat-input="latitude"
                        lng-input="longitude"
                        lokasi-input="lokasi"
                        kecamatan-input="kecamatan"
                        :reverse-geocode-url="route('masyarakat.reverse-geocode')"
                    />

                    @error('latitude')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    @error('longitude')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="keterangan">
                        Deskripsi Laporan <span class="text-muted">(Opsional)</span>
                    </label>

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        rows="5"
                        placeholder="Jelaskan kondisi sampah yang ditemukan..."
                        >{{ old('keterangan') }}</textarea>

                    <small class="field-hint">
                        Jelaskan kondisi yang ditemukan secara jelas dan sesuai fakta.
                    </small>

                    @error('keterangan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-section masyarakat-buat-laporan-page">
                <h4 class="form-section-title">Penilaian</h4>
                <p class="form-section-description">
                    Pilih kondisi yang paling sesuai dengan keadaan sampah di lokasi laporan.
                    Penilaian ini digunakan sistem untuk memberikan rekomendasi tingkat urgensi awal.
                </p>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="kepenuhan_tps">1. Tingkat Kepenuhan TPS <span class="required-mark">*</span></label>
                    <select name="kepenuhan_tps" id="kepenuhan_tps" required>
                        <option value="">-- Pilih kondisi --</option>
                        <option value="1" @selected(old('kepenuhan_tps') == '1')>1 - Masih banyak ruang kosong</option>
                        <option value="2" @selected(old('kepenuhan_tps') == '2')>2 - Mulai terisi</option>
                        <option value="3" @selected(old('kepenuhan_tps') == '3')>3 - Hampir penuh</option>
                        <option value="4" @selected(old('kepenuhan_tps') == '4')>4 - Penuh atau melebihi kapasitas</option>
                    </select>
                    @error('kepenuhan_tps')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="sampah_meluber">2. Kondisi Sampah Meluber <span class="required-mark">*</span></label>
                    <select name="sampah_meluber" id="sampah_meluber" required>
                        <option value="">-- Pilih kondisi --</option>
                        <option value="1" @selected(old('sampah_meluber') == '1')>1 - Tidak ada sampah di luar TPS</option>
                        <option value="2" @selected(old('sampah_meluber') == '2')>2 - Sedikit sampah di sekitar TPS</option>
                        <option value="3" @selected(old('sampah_meluber') == '3')>3 - Cukup banyak sampah di luar TPS</option>
                        <option value="4" @selected(old('sampah_meluber') == '4')>4 - Sampah meluber secara luas</option>
                    </select>
                    @error('sampah_meluber')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="dampak_lingkungan">3. Dampak terhadap Lingkungan <span class="required-mark">*</span></label>
                    <select name="dampak_lingkungan" id="dampak_lingkungan" required>
                        <option value="">-- Pilih kondisi --</option>
                        <option value="1" @selected(old('dampak_lingkungan') == '1')>1 - Belum terlihat dampak lingkungan</option>
                        <option value="2" @selected(old('dampak_lingkungan') == '2')>2 - Mulai mengganggu lingkungan sekitar</option>
                        <option value="3" @selected(old('dampak_lingkungan') == '3')>3 - Mengganggu saluran air atau akses sekitar</option>
                        <option value="4" @selected(old('dampak_lingkungan') == '4')>4 - Menimbulkan dampak lingkungan serius</option>
                    </select>
                    @error('dampak_lingkungan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="bau_hama">4. Bau Tidak Sedap dan Hama <span class="required-mark">*</span></label>
                    <select name="bau_hama" id="bau_hama" required>
                        <option value="">-- Pilih kondisi --</option>
                        <option value="1" @selected(old('bau_hama') == '1')>1 - Tidak ada bau atau hama</option>
                        <option value="2" @selected(old('bau_hama') == '2')>2 - Bau ringan atau sedikit hama</option>
                        <option value="3" @selected(old('bau_hama') == '3')>3 - Bau cukup menyengat atau terdapat hama</option>
                        <option value="4" @selected(old('bau_hama') == '4')>4 - Bau sangat menyengat atau banyak hama</option>
                    </select>
                    @error('bau_hama')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="gangguan_masyarakat">5. Gangguan terhadap Aktivitas Masyarakat <span class="required-mark">*</span></label>
                    <select name="gangguan_masyarakat" id="gangguan_masyarakat" required>
                        <option value="">-- Pilih kondisi --</option>
                        <option value="1" @selected(old('gangguan_masyarakat') == '1')>1 - Tidak mengganggu aktivitas</option>
                        <option value="2" @selected(old('gangguan_masyarakat') == '2')>2 - Sedikit mengganggu aktivitas</option>
                        <option value="3" @selected(old('gangguan_masyarakat') == '3')>3 - Mengganggu aktivitas masyarakat</option>
                        <option value="4" @selected(old('gangguan_masyarakat') == '4')>4 - Sangat mengganggu aktivitas masyarakat</option>
                    </select>
                    @error('gangguan_masyarakat')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <small class="field-hint">
                    Keterangan: semakin tinggi angka yang dipilih, semakin berat kondisi yang dilaporkan.
                    Pilih berdasarkan keadaan yang benar-benar terlihat.
                </small>
            </div>
            <div class="form-section masyarakat-buat-laporan-page">
                <h4 class="form-section-title">Foto Pendukung</h4>
                <p class="form-section-description">
                    Tambahkan foto sebagai bukti kondisi di lokasi.
                </p>

                <div class="form-group masyarakat-buat-laporan-page">
                    <label for="foto">
                        Unggah Foto <span class="required-mark">*</span>
                    </label>

                    <div class="upload-box masyarakat-buat-laporan-page">
                        <div class="upload-icon masyarakat-buat-laporan-page">+</div>

                        <strong>Pilih foto dari perangkat</strong>

                        <p>
                            Format gambar JPG, JPEG, atau PNG.
                        </p>

                        <input
                            type="file"
                            name="foto[]"
                            id="foto"
                            accept="image/jpeg,image/png,image/jpg"
                            multiple
                            required
                        >

                        <small class="field-hint">
                            Anda dapat memilih lebih dari satu foto jika diperlukan.
                        </small>
                    </div>

                    <div id="preview-foto" class="preview-foto"></div>

                    @error('foto')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    @error('foto.*')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-note masyarakat-buat-laporan-page">
                <strong>Perhatian</strong>
                <p>
                    Pastikan informasi yang dimasukkan benar. Setelah dikirim,
                    laporan akan menunggu proses pemeriksaan oleh petugas.
                </p>
            </div>

            <div class="report-location-status masyarakat-buat-laporan-page" id="status-gps" style="margin-bottom: 16px;">
                Mengambil lokasi perangkat...
            </div>

            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px">
                <button type="button" id="btn-ulangi-gps" class="btn-app-outline">Coba ulang GPS</button>
                <button type="button" id="btn-hapus-draf" class="btn-app-outline">Hapus draf</button>
                <small id="status-draf" class="field-hint" role="status">Isian disimpan di tab ini saat Anda mengisi formulir. Foto perlu dipilih ulang setelah refresh.</small>
            </div>

            <div class="form-footer masyarakat-buat-laporan-page">
                <a href="{{ route('masyarakat.laporan.index') }}"
                   class="btn-app-outline">
                    Batal
                </a>

                <button type="submit" class="btn-app-primary" id="btn-kirim-laporan" disabled aria-disabled="true">
                    Kirim Laporan
                </button>
            </div>

            <script>
                    (function () {
                        const jenisLaporan = document.getElementById('jenis_laporan');
                        const tpsField = document.getElementById('tps-field');
                        const idTps = document.getElementById('id_tps');
                        const kecamatanTpsField = document.getElementById('kecamatan-tps-field');
                        const kecamatanTps = document.getElementById('kecamatan-tps');

                        const lokasi = document.getElementById('lokasi');
                        const latitude = document.getElementById('latitude');
                        const longitude = document.getElementById('longitude');

                        const semuaPilihanTps = Array.from(idTps.options).slice(1);

                        function isiLokasiDariTps() {
                            const pilihan = idTps.options[idTps.selectedIndex];

                            if (!idTps.value || !pilihan) {
                                lokasi.value = '';
                                latitude.value = '';
                                longitude.value = '';
                                return;
                            }

                            lokasi.value = pilihan.dataset.alamat || '';
                            latitude.value = pilihan.dataset.latitude || '';
                            longitude.value = pilihan.dataset.longitude || '';

                            // Sinkronkan marker peta dengan koordinat TPS.
                            [latitude, longitude].forEach(input => {
                                input.dispatchEvent(new Event('change', {
                                    bubbles: true
                                }));
                            });
                        }

                        function filterTpsByKecamatan() {
                            const pilihanKecamatan = kecamatanTps.value;
                            const pilihanLama = idTps.value;

                            idTps.innerHTML = '<option value="">-- Pilih TPS --</option>';

                            semuaPilihanTps
                                .filter(option => option.dataset.kecamatan === pilihanKecamatan)
                                .forEach(option => {
                                    idTps.appendChild(option);
                                });

                            const tpsLamaMasihAda = Array.from(idTps.options)
                                .some(option => option.value === pilihanLama);

                            if (tpsLamaMasihAda && pilihanLama) {
                                idTps.value = pilihanLama;
                            }

                            idTps.disabled = !pilihanKecamatan;
                            isiLokasiDariTps();
                        }

                        kecamatanTps.addEventListener('change', filterTpsByKecamatan);
                        idTps.addEventListener('change', isiLokasiDariTps);

                        const jenisHint = document.getElementById('jenis-laporan-hint');
                        const lokasiHint = document.getElementById('lokasi-hint');
                        const patokanLokasiField = document.getElementById('patokan-lokasi-field');
                        const patokanLokasi = document.getElementById('patokan_lokasi');
                        const kecamatanField = document.getElementById('kecamatan-field');
                        const kecamatan = document.getElementById('kecamatan');
                        const urlReverseGeocode = @json(route('masyarakat.reverse-geocode', [], false));

                        async function deteksiAlamatOtomatisLuarTps(latVal, lngVal) {
                            if (jenisLaporan.value !== 'luar_tps') return;
                            if (!latVal || !lngVal) return;

                            latitude.value = latVal;
                            longitude.value = lngVal;
                            [latitude, longitude].forEach(input => {
                                input.dispatchEvent(new Event('change', { bubbles: true }));
                            });

                            if (!lokasi.value.trim()) {
                                lokasi.placeholder = 'Mendeteksi alamat otomatis dari lokasi Anda...';
                            }

                            try {
                                const params = new URLSearchParams({ lat: latVal, lon: lngVal });
                                const res = await fetch(urlReverseGeocode + '?' + params.toString(), {
                                    headers: { 'Accept': 'application/json' },
                                    credentials: 'same-origin'
                                });
                                const hasil = await res.json();
                                if (jenisLaporan.value !== 'luar_tps') return;

                                if (hasil.alamat) {
                                    lokasi.value = hasil.alamat;
                                    lokasi.dispatchEvent(new Event('input', { bubbles: true }));
                                }
                                if (hasil.kecamatan && Array.from(kecamatan.options).some(o => o.value === hasil.kecamatan)) {
                                    kecamatan.value = hasil.kecamatan;
                                    kecamatan.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            } catch (_) {
                                lokasi.placeholder = 'Alamat gagal dideteksi otomatis. Anda dapat mengisi manual atau pilih titik di peta.';
                            }
                        }

                        window.deteksiAlamatOtomatisLuarTps = deteksiAlamatOtomatisLuarTps;

                        function updateJenisLaporan() {
                            const isLuarTps = jenisLaporan.value === 'luar_tps';

                            if (patokanLokasiField) patokanLokasiField.style.display = isLuarTps ? '' : 'none';
                            if (patokanLokasi) patokanLokasi.disabled = !isLuarTps;

                            kecamatanField.style.display = isLuarTps ? '' : 'none';
                            kecamatan.disabled = !isLuarTps;
                            kecamatan.required = isLuarTps;

                            kecamatanTpsField.style.display = isLuarTps ? 'none' : '';
                            kecamatanTps.disabled = isLuarTps;

                            if (isLuarTps) {
                                tpsField.style.display = 'none';
                                idTps.required = false;
                                idTps.disabled = true;
                                idTps.value = '';

                                lokasi.value = '';
                                latitude.value = '';
                                longitude.value = '';
                                if (patokanLokasi) patokanLokasi.value = '';

                                jenisHint.textContent =
                                    'Pilih ini jika masalah sampah terjadi di lokasi yang bukan TPS terdaftar.';

                                lokasiHint.textContent =
                                    'Alamat dan kecamatan akan dideteksi otomatis dari lokasi Anda. Anda tetap dapat menyesuaikan titik pada peta.';

                                const gpsLatVal = document.getElementById('gps_latitude')?.value;
                                const gpsLngVal = document.getElementById('gps_longitude')?.value;
                                if (gpsLatVal && gpsLngVal) {
                                    deteksiAlamatOtomatisLuarTps(gpsLatVal, gpsLngVal);
                                }
                            } else {
                                tpsField.style.display = '';
                                idTps.required = true;
                                kecamatanTps.disabled = false;

                                filterTpsByKecamatan();

                                jenisHint.textContent =
                                    'Pilih "Laporan TPS" jika masalah terjadi di TPS yang terdaftar.';

                                lokasiHint.textContent =
                                    'Pastikan alamat dan titik pada peta sesuai dengan lokasi kejadian.';
                            }
                        }

                        jenisLaporan.addEventListener('change', updateJenisLaporan);

                        // Draf hanya untuk akun dan tab ini. GPS perangkat harus diambil ulang;
                        // token CSRF dan foto tidak pernah disimpan dalam draf.
                        const form = jenisLaporan.closest('form');
                        const kunciDraf = @json('sipantau-tps:laporan-draft:v1:'.auth()->id());
                        const kunciPending = kunciDraf + ':pending';
                        const statusDraf = document.getElementById('status-draf');
                        const hapusDraf = document.getElementById('btn-hapus-draf');
                        const serverPunyaIsian = @json(session()->hasOldInput());
                        const idDraf = [
                            'jenis_laporan', 'kecamatan-tps', 'id_tps', 'lokasi',
                            'latitude', 'longitude', 'patokan_lokasi',
                            'kecamatan', 'keterangan', 'kepenuhan_tps', 'sampah_meluber',
                            'dampak_lingkungan', 'bau_hama', 'gangguan_masyarakat'
                        ];
                        function snapshotDraf() {
                            const data = {};
                            idDraf.forEach(id => {
                                const el = document.getElementById(id);
                                if (el) data[id] = el.value;
                            });
                            return data;
                        }
                        const awal = snapshotDraf();
                        let tersimpan = null;
                        let aktif = false;
                        try {
                            const raw = sessionStorage.getItem(kunciDraf);
                            const data = raw ? JSON.parse(raw) : null;
                            if (data && typeof data === 'object' && data.values &&
                                Date.now() - data.savedAt < 24 * 60 * 60 * 1000) {
                                tersimpan = data.values;
                            } else if (raw) {
                                sessionStorage.removeItem(kunciDraf);
                            }
                            sessionStorage.removeItem(kunciPending);
                        } catch (_) {
                            statusDraf.textContent = 'Penyimpanan draf browser tidak tersedia; isian mungkin hilang setelah refresh.';
                        }

                        function pulihkan(data) {
                            const atur = id => {
                                const el = document.getElementById(id);
                                if (!el || typeof data[id] !== 'string') return;
                                if (el.tagName === 'SELECT' && !Array.from(el.options).some(o => o.value === data[id])) return;
                                el.value = data[id];
                            };
                            atur('jenis_laporan');
                            updateJenisLaporan();
                            if (jenisLaporan.value === 'tps') {
                                atur('kecamatan-tps');
                                filterTpsByKecamatan();
                                atur('id_tps');
                                isiLokasiDariTps();
                            }
                            // Pertahankan lokasi kejadian yang telah dipilih dan nilai penilaian.
                            // Saat TPS tidak valid lagi, jangan pulihkan koordinat TPS yang sudah hilang.
                            idDraf.filter(id => !['jenis_laporan','kecamatan-tps','id_tps'].includes(id))
                                .forEach(id => {
                                    if (jenisLaporan.value === 'tps' && !idTps.value &&
                                        ['lokasi','latitude','longitude'].includes(id)) return;
                                    atur(id);
                                });
                        }

                        if (serverPunyaIsian) {
                            pulihkan(awal);
                            aktif = true;
                        } else if (tersimpan) {
                            pulihkan(tersimpan);
                            aktif = true;
                            statusDraf.textContent = 'Draf sebelumnya dipulihkan. Pilih kembali foto dan tunggu pemeriksaan GPS.';
                        } else {
                            updateJenisLaporan();
                        }
                        if (!aktif) Object.assign(awal, snapshotDraf());

                        function simpanDraf(tampilkan = true) {
                            if (!aktif) return;
                            try {
                                sessionStorage.setItem(kunciDraf, JSON.stringify({
                                    savedAt: Date.now(), values: snapshotDraf()
                                }));
                                if (tampilkan) statusDraf.textContent = 'Draf tersimpan di tab ini. Foto harus dipilih ulang setelah refresh.';
                            } catch (_) {
                                statusDraf.textContent = 'Draf tidak berhasil disimpan di browser.';
                            }
                        }
                        function saatIsi(e) {
                            if (!e.target || !idDraf.includes(e.target.id)) return;
                            aktif = true;
                            simpanDraf();
                        }
                        form.addEventListener('input', saatIsi);
                        form.addEventListener('change', saatIsi);
                        // Beberapa perubahan titik peta dilakukan langsung oleh Leaflet.
                        // Pagehide menyimpan nilai terkini sebelum refresh/navigasi.
                        window.addEventListener('pagehide', () => {
                            if (!aktif && JSON.stringify(snapshotDraf()) !== JSON.stringify(awal)) aktif = true;
                            simpanDraf(false);
                        });
                        hapusDraf.addEventListener('click', () => {
                            if (!window.confirm('Hapus draf laporan dan kosongkan isian?')) return;
                            aktif = false;
                            try {
                                sessionStorage.removeItem(kunciDraf);
                                sessionStorage.removeItem(kunciPending);
                            } catch (_) {}
                            const gpsKini = ['gps_latitude','gps_longitude','akurasi_gps'].map(id => document.getElementById(id).value);
                            form.reset();
                            jenisLaporan.value = 'tps';
                            idDraf.forEach(id => {
                                const el = document.getElementById(id);
                                if (!el || id === 'jenis_laporan') return;
                                el.value = '';
                            });
                            updateJenisLaporan();
                            ['gps_latitude','gps_longitude','akurasi_gps'].forEach((id,i) => {
                                document.getElementById(id).value = gpsKini[i];
                            });
                            document.getElementById('preview-foto').innerHTML = '';
                            // Jangan simpan formulir yang baru saja dikosongkan pada pagehide.
                            Object.assign(awal, snapshotDraf());
                            statusDraf.textContent = 'Draf telah dihapus. Mulai isi laporan baru.';
                        });
                    })();

            </script>
        </form>
    </div>

    <aside class="app-panel instruction-panel">
        <div class="app-panel-header masyarakat-buat-laporan-page">
            <h3 class="app-panel-title">Panduan Pelaporan</h3>
        </div>

        <div class="instruction-list masyarakat-buat-laporan-page">
            <div class="instruction-item masyarakat-buat-laporan-page">
                <div class="instruction-number masyarakat-buat-laporan-page">1</div>
                <div>
                    <strong>Pilih TPS</strong>
                    <p>Pilih TPS yang berkaitan dengan lokasi kejadian.</p>
                </div>
            </div>

            <div class="instruction-item masyarakat-buat-laporan-page">
                <div class="instruction-number masyarakat-buat-laporan-page">2</div>
                <div>
                    <strong>Isi informasi</strong>
                    <p>Jelaskan lokasi dan kondisi sampah dengan jelas.</p>
                </div>
            </div>

            <div class="instruction-item masyarakat-buat-laporan-page">
                <div class="instruction-number masyarakat-buat-laporan-page">3</div>
                <div>
                    <strong>Tambahkan foto</strong>
                    <p>Gunakan foto yang sesuai dengan kondisi sebenarnya.</p>
                </div>
            </div>

            <div class="instruction-item masyarakat-buat-laporan-page">
                <div class="instruction-number masyarakat-buat-laporan-page">4</div>
                <div>
                    <strong>Kirim laporan</strong>
                    <p>Pantau perkembangan laporan melalui menu Laporan Saya.</p>
                </div>
            </div>
        </div>
    </aside>
</div>

<style>
    .report-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        align-items: start;
        gap: 20px;
    }

    .report-form-panel {
        min-width: 0;
    }

    .panel-description {
        margin: 5px 0 0;
        color: #718078;
        font-size: 13px;
    }

    .report-form {
        padding: 24px;
    }

    .form-section {
        padding-bottom: 24px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e8eee9;
    }

    .form-section-title {
        margin: 0 0 6px;
        color: #26382f;
        font-size: 15px;
        font-weight: 700;
    }

    .form-section-description {
        margin: 0 0 22px;
        color: #718078;
        font-size: 13px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #405047;
        font-size: 13px;
        font-weight: 600;
    }

    .required-mark {
        color: #c24141;
    }

    .form-group input[type="text"],
    .form-group select,
    .form-group textarea {
        display: block;
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #dce5de;
        border-radius: 7px;
        background: #fff;
        color: #26382f;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .form-group select {
        height: 43px;
    }

    .form-group textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #176b43;
        box-shadow: 0 0 0 3px rgba(23, 107, 67, .08);
    }

    .field-hint {
        display: block;
        margin-top: 7px;
        color: #718078;
        font-size: 11px;
        line-height: 1.6;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
    }

    .upload-box {
        padding: 24px 16px;
        border: 1px dashed #b9cdbf;
        border-radius: 9px;
        background: #f8fbf8;
        text-align: center;
    }

    .upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #e2f1e7;
        color: #176b43;
        font-size: 25px;
    }

    .upload-box strong {
        display: block;
        color: #26382f;
        font-size: 13px;
    }

    .upload-box p {
        margin: 7px 0 14px;
        color: #718078;
        font-size: 12px;
    }

    .upload-box input[type="file"] {
        display: block;
        width: 100%;
        max-width: 320px;
        margin: 0 auto;
        color: #405047;
        font-size: 12px;
    }

    .preview-foto {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        margin-top: 12px;
    }

    .preview-foto img {
        width: 100%;
        height: 100px;
        border: 1px solid #e1e9e3;
        border-radius: 7px;
        object-fit: cover;
    }

    .form-note {
        padding: 15px;
        margin-bottom: 24px;
        border: 1px solid #dce8df;
        border-radius: 8px;
        background: #f4f9f5;
    }

    .form-note strong {
        color: #176b43;
        font-size: 13px;
    }

    .form-note p {
        margin: 6px 0 0;
        color: #52685a;
        font-size: 12px;
        line-height: 1.7;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .form-footer .btn-app-primary,
    .form-footer .btn-app-outline,
    .page-heading .btn-app-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 16px;
        border-radius: 7px;
        font-family: inherit;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
    }

    .form-footer .btn-app-outline,
    .page-heading .btn-app-outline {
        border: 1px solid #dce5de;
        background: #fff;
        color: #405047;
    }

    .form-footer .btn-app-primary {
        border: 1px solid #176b43;
    }

    .instruction-panel {
        overflow: hidden;
    }

    .instruction-list {
        padding: 20px;
    }

    .instruction-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }

    .instruction-item:last-child {
        margin-bottom: 0;
    }

    .instruction-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e2f1e7;
        color: #176b43;
        font-size: 12px;
        font-weight: 700;
    }

    .instruction-item strong {
        display: block;
        margin: 2px 0 5px;
        color: #26382f;
        font-size: 13px;
    }

    .instruction-item p {
        margin: 0;
        color: #718078;
        font-size: 12px;
        line-height: 1.7;
    }

    .form-alert {
        padding: 15px 18px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.6;
    }

    .form-alert-error {
        border: 1px solid #f2c7c7;
        background: #fff5f5;
        color: #9f2929;
    }

    .form-alert-success {
        border: 1px solid #cde7d4;
        background: #f0faf2;
        color: #176b43;
    }

    .form-alert p {
        margin: 5px 0;
    }

    .form-alert ul {
        margin: 5px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 1000px) {
        .report-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .report-form {
            padding: 18px;
        }

        .form-footer {
            flex-direction: column-reverse;
        }

        .form-footer .btn-app-primary,
        .form-footer .btn-app-outline {
            width: 100%;
        }
    }

    .report-location-picker {
        margin-top: 12px;
    }

    .report-location-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 15px;
        border: 1px solid #176b43;
        border-radius: 7px;
        background: #176b43;
        color: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .report-location-button:hover {
        background: #125735;
    }

    .report-location-button:disabled {
        opacity: .6;
        cursor: wait;
    }

    .report-location-status {
        margin-top: 9px;
        padding: 10px 12px;
        border: 1px solid #dce8df;
        border-radius: 7px;
        background: #f4f9f5;
        color: #52685a;
        font-size: 12px;
        line-height: 1.5;
    }

        .report-location-map {
        width: 100%;
        height: 320px;
        margin-top: 12px;
        border: 1px solid #dce5de;
        border-radius: 8px;
        overflow: hidden;
    }

    /* PERBAIKAN WARNA MODE GELAP */
    html[data-theme="dark"] .upload-box,
    html[data-theme="dark"] .form-note,
    html[data-theme="dark"] .report-location-status,
    html[data-theme="dark"] .instruction-panel .instruction-list {
        background: #dff3e5 !important;
        border-color: #9bc9a8 !important;
        color: #183d29 !important;
    }

    html[data-theme="dark"] .upload-box strong,
    html[data-theme="dark"] .upload-box p,
    html[data-theme="dark"] .upload-box input[type="file"],
    html[data-theme="dark"] .form-note p,
    html[data-theme="dark"] .instruction-panel .instruction-item strong,
    html[data-theme="dark"] .instruction-panel .instruction-item p,
    html[data-theme="dark"] .report-location-status {
        color: #28563a !important;
    }

    html[data-theme="dark"] .form-note strong {
        color: #176b43 !important;
    }

    html[data-theme="dark"] .form-group input[type="text"],
    html[data-theme="dark"] .form-group select,
    html[data-theme="dark"] .form-group textarea {
        background: #dff3e5 !important;
        color: #183d29 !important;
        border-color: #9bc9a8 !important;
    }

    html[data-theme="dark"] .form-group input::placeholder,
    html[data-theme="dark"] .form-group textarea::placeholder {
        color: #587563 !important;
    }

    html[data-theme="dark"] .form-footer .btn-app-outline {
        background: #dff3e5 !important;
        color: #183d29 !important;
        border-color: #9bc9a8 !important;
    }

    html[data-theme="dark"] .field-hint {
        color: #a8cbb2 !important;
    }

    /* FIX FINAL DARK MODE FORM MASYARAKAT */

    html[data-theme="dark"] .masyarakat-buat-laporan-page {
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .report-layout {
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .report-form-panel,
    html[data-theme="dark"] .instruction-panel,
    html[data-theme="dark"] .app-panel {
        background: #192a21 !important;
        border-color: #354c3d !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .app-panel-header,
    html[data-theme="dark"] .form-section {
        background: #1d3227 !important;
        border-color: #354c3d !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .app-panel-title,
    html[data-theme="dark"] .form-section-title,
    html[data-theme="dark"] .page-title,
    html[data-theme="dark"] .form-group label,
    html[data-theme="dark"] .form-group strong {
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .panel-description,
    html[data-theme="dark"] .page-description,
    html[data-theme="dark"] .form-section-description,
    html[data-theme="dark"] .field-hint,
    html[data-theme="dark"] .text-muted {
        color: #a9c0b0 !important;
    }

    /* INPUT, SELECT, TEXTAREA */
    html[data-theme="dark"] .masyarakat-buat-laporan-page input:not([type="checkbox"]):not([type="radio"]),
    html[data-theme="dark"] .masyarakat-buat-laporan-page select,
    html[data-theme="dark"] .masyarakat-buat-laporan-page textarea {
        background-color: #243b2e !important;
        color: #e5eee8 !important;
        border-color: #496653 !important;
        color-scheme: dark;
    }

    html[data-theme="dark"] .masyarakat-buat-laporan-page select option {
        background: #243b2e !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .masyarakat-buat-laporan-page input::placeholder,
    html[data-theme="dark"] .masyarakat-buat-laporan-page textarea::placeholder {
        color: #a8bdad !important;
        opacity: 1;
    }

    html[data-theme="dark"] .masyarakat-buat-laporan-page input:focus,
    html[data-theme="dark"] .masyarakat-buat-laporan-page select:focus,
    html[data-theme="dark"] .masyarakat-buat-laporan-page textarea:focus {
        border-color: #63b982 !important;
        box-shadow: 0 0 0 3px rgba(99,185,130,.16) !important;
    }

    /* UPLOAD FOTO */
    html[data-theme="dark"] .upload-box {
        background: #243b2e !important;
        border-color: #587761 !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .upload-box strong,
    html[data-theme="dark"] .upload-box p,
    html[data-theme="dark"] .upload-box label {
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .upload-icon {
        background: #315440 !important;
        color: #b8edc9 !important;
    }

    /* KOTAK PERHATIAN DAN GPS */
    html[data-theme="dark"] .form-note,
    html[data-theme="dark"] .report-location-status {
        background: #243b2e !important;
        border-color: #496653 !important;
        color: #dce9df !important;
    }

    html[data-theme="dark"] .form-note strong,
    html[data-theme="dark"] .form-note p,
    html[data-theme="dark"] .report-location-status {
        color: #dce9df !important;
    }

    /* PANDUAN PELAPORAN */
    html[data-theme="dark"] .instruction-list {
        background: #192a21 !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .instruction-item {
        background: #1d3227 !important;
        border-color: #354c3d !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .instruction-item strong,
    html[data-theme="dark"] .instruction-item p {
        color: #dce9df !important;
    }

    html[data-theme="dark"] .instruction-number {
        background: #315440 !important;
        color: #c4f0d1 !important;
    }

    /* ALERT */
    html[data-theme="dark"] .form-alert-success {
        background: #1d3829 !important;
        border-color: #426c50 !important;
        color: #bce8c9 !important;
    }

    html[data-theme="dark"] .form-alert-error {
        background: #3a2424 !important;
        border-color: #754747 !important;
        color: #ffcaca !important;
    }

    /* TOMBOL */
    html[data-theme="dark"] .form-footer .btn-app-outline,
    html[data-theme="dark"] .page-heading .btn-app-outline {
        background: #243b2e !important;
        border-color: #496653 !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .form-footer .btn-app-outline:hover,
    html[data-theme="dark"] .page-heading .btn-app-outline:hover {
        background: #315440 !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] .required-mark {
        color: #ff9292 !important;
    }

    html[data-theme="dark"] .masyarakat-buat-laporan-page input[type="file"] {
        background: transparent !important;
        color: #dce9df !important;
    }

    @media (max-width: 768px) {
        html[data-theme="dark"] .report-layout {
            gap: 16px;
        }

        html[data-theme="dark"] .report-form-panel,
        html[data-theme="dark"] .instruction-panel {
            border-radius: 10px;
        }
    }

    /* FIX KONTRAS FINAL PANDUAN MASYARAKAT */

    html[data-theme="dark"] .instruction-panel .instruction-list {
        background: #192a21 !important;
        border-color: #354c3d !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .instruction-panel .instruction-item {
        background: #243b2e !important;
        border: 1px solid #496653 !important;
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .instruction-panel .instruction-item strong {
        color: #e5eee8 !important;
    }

    html[data-theme="dark"] .instruction-panel .instruction-item p {
        color: #c2d5c8 !important;
    }

    html[data-theme="dark"] .instruction-panel .instruction-number {
        background: #315440 !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] .instruction-panel h2,
    html[data-theme="dark"] .instruction-panel h3,
    html[data-theme="dark"] .instruction-panel .app-panel-title {
        color: #e5eee8 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('foto');
        const preview = document.getElementById('preview-foto');

        if (!inputFoto || !preview) {
            return;
        }

        inputFoto.addEventListener('change', function () {
            preview.innerHTML = '';

            Array.from(inputFoto.files).forEach(function (file) {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const image = document.createElement('img');
                const reader = new FileReader();

                reader.onload = function (event) {
                    image.src = event.target.result;
                    image.alt = 'Pratinjau foto laporan';
                };

                reader.readAsDataURL(file);
                preview.appendChild(image);
            });
        });
    });

</script>

<script>
    // Mengambil dan memvalidasi GPS perangkat melalui server.
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('.report-form');
        const lat = document.getElementById('gps_latitude');
        const lng = document.getElementById('gps_longitude');
        const akurasi = document.getElementById('akurasi_gps');
        const status = document.getElementById('status-gps');
        const tombol = document.getElementById('btn-kirim-laporan');
        const urlValidasi = @json(route('masyarakat.validasi-gps', [], false));
        const ulangi = document.getElementById('btn-ulangi-gps');

        if (!form || !lat || !lng || !akurasi || !status || !tombol) {
            return;
        }

        let gpsTerverifikasi = false;
        let sedangMemeriksa = false;
        let sedangMengambil = false;

        function kunciTombol() {
            gpsTerverifikasi = false;
            tombol.disabled = true;
            tombol.setAttribute('aria-disabled', 'true');
        }

        function bukaTombol() {
            gpsTerverifikasi = true;
            tombol.disabled = false;
            tombol.setAttribute('aria-disabled', 'false');
        }

        function gagalGps(pesan) {
            lat.value = '';
            lng.value = '';
            akurasi.value = '';
            kunciTombol();
            status.textContent = pesan;
            if (ulangi) ulangi.disabled = false;
        }

        async function periksaKeServer(latitude, longitude) {
            const params = new URLSearchParams({
                lat: latitude,
                lng: longitude
            });

            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 25000);
            try {
                const response = await fetch(urlValidasi + '?' + params.toString(), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store',
                    signal: controller.signal
                });
                if (!response.ok) {
                    if (response.status === 401 || response.status === 419) {
                        throw new Error('Sesi login berakhir. Masuk kembali, lalu coba ulang.');
                    }
                    if (response.status === 429) {
                        throw new Error('Terlalu banyak pemeriksaan lokasi. Tunggu sebentar lalu coba ulang.');
                    }
                    throw new Error('Server gagal memeriksa lokasi (HTTP ' + response.status + ').');
                }
                const raw = (await response.text()).trim().replace(/^\uFEFF/, '').trim();
                let hasil;
                try { hasil = JSON.parse(raw); } catch (_) {
                    throw new Error('Respons validasi lokasi tidak valid. Coba ulang GPS atau hubungi admin.');
                }
                if (typeof hasil?.valid !== 'boolean') {
                    throw new Error('Respons validasi lokasi tidak lengkap.');
                }
                return hasil;
            } finally {
                clearTimeout(timer);
            }
        }

        function ambilGps() {
            if (sedangMengambil || sedangMemeriksa) return;
            kunciTombol();
            status.textContent = 'Sedang mengambil dan memeriksa lokasi perangkat...';

            if (!window.isSecureContext) {
                gagalGps('Akses GPS membutuhkan HTTPS atau localhost. Tombol kirim dikunci.');
                return;
            }

            if (!navigator.geolocation) {
                gagalGps('Browser tidak mendukung GPS. Tombol kirim dikunci.');
                return;
            }

            sedangMengambil = true;
            if (ulangi) ulangi.disabled = true;
            navigator.geolocation.getCurrentPosition(async function (pos) {
                sedangMengambil = false;
                if (sedangMemeriksa) {
                    return;
                }

                sedangMemeriksa = true;

                const latitude = pos.coords.latitude;
                const longitude = pos.coords.longitude;

                lat.value = latitude;
                lng.value = longitude;
                akurasi.value = pos.coords.accuracy;

                status.textContent = 'GPS diperoleh. Memeriksa batas wilayah Indramayu...';

                try {
                    const hasil = await periksaKeServer(latitude, longitude);

                    if (hasil.valid !== true) {
                        gagalGps(hasil.pesan || 'Perangkat berada di luar Indramayu. Laporan tidak dapat dikirim.');
                        return;
                    }

                    status.textContent =
                        hasil.pesan + ' Akurasi GPS ±' +
                        Math.round(pos.coords.accuracy) + ' meter.';

                    bukaTombol();

                    // Jika pengguna memilih laporan di luar TPS dan alamat belum terisi, deteksi otomatis
                    const jenisEl = document.getElementById('jenis_laporan');
                    const lokasiEl = document.getElementById('lokasi');
                    if (jenisEl && jenisEl.value === 'luar_tps' && lokasiEl && !lokasiEl.value.trim() && typeof window.deteksiAlamatOtomatisLuarTps === 'function') {
                        window.deteksiAlamatOtomatisLuarTps(latitude, longitude);
                    }
                } catch (error) {
                    gagalGps(error.name === 'AbortError'
                        ? 'Pemeriksaan lokasi melewati batas waktu. Tekan Coba ulang GPS.'
                        : (error.message || 'Validasi lokasi gagal. Periksa koneksi internet.') + ' Tekan Coba ulang GPS.');
                } finally {
                    sedangMemeriksa = false;
                    if (ulangi) ulangi.disabled = false;
                }
            }, function (error) {
                sedangMengambil = false;
                let pesan = 'GPS gagal diperoleh.';

                if (error.code === 1) {
                    pesan = 'Izin lokasi ditolak. Aktifkan izin lokasi browser untuk mengirim laporan.';
                } else if (error.code === 2) {
                    pesan = 'Lokasi perangkat tidak tersedia. Periksa pengaturan GPS HP.';
                } else if (error.code === 3) {
                    pesan = 'Pengambilan GPS melewati batas waktu. Silakan muat ulang halaman.';
                }

                gagalGps(pesan + ' Tombol kirim tetap dikunci.');
            }, {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            });
        }

        form.addEventListener('submit', function (event) {
            if (!gpsTerverifikasi || tombol.disabled || !lat.value || !lng.value) {
                event.preventDefault();
                kunciTombol();
                status.textContent = 'Lokasi perangkat belum berhasil diverifikasi. Laporan tidak dapat dikirim.';
                return;
            }
            if (!event.defaultPrevented) {
                try { sessionStorage.setItem(@json('sipantau-tps:laporan-draft:v1:'.auth()->id()) + ':pending', '1'); } catch (_) {}
            }
        });
        if (ulangi) ulangi.addEventListener('click', ambilGps);

        // Selalu mulai dalam kondisi terkunci.
        kunciTombol();
        ambilGps();
    });
</script>
@endsection
