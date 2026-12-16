@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="font-size:23px">
            Selamat Datang, {{ auth()->user()->name }}!
        </h2>
        <p class="text-secondary mb-0">
            Ringkasan data pengaduan dan monitoring TPS Kabupaten Indramayu.
        </p>
    </div>

    <h5 class="fw-bold mb-3">Ringkasan Sistem</h5>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.pengguna.index')  }}" class="stat-card clickable" title="Lihat semua pengguna terdaftar">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Total Pengguna</span>
                    <span class="stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <div class="stat-number">{{ $totalPengguna }}</div>
                <div class="text-secondary small">Semua akun terdaftar &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" id="pengguna">
            <a href="{{ route('admin.pengguna.index', ['role' => 'uptd']) }}" class="stat-card clickable" title="Lihat petugas UPTD">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">UPTD</span>
                    <span class="stat-icon"><i class="bi bi-person-badge"></i></span>
                </div>
                <div class="stat-number">{{ $totalUptd }}</div>
                <div class="text-secondary small">Akun petugas UPTD &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.pengguna.index', ['role' => 'supir']) }}" class="stat-card clickable" title="Lihat petugas supir">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Supir</span>
                    <span class="stat-icon"><i class="bi bi-truck"></i></span>
                </div>
                <div class="stat-number">{{ $totalSupir }}</div>
                <div class="text-secondary small">Petugas pengangkutan &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.pengguna.index', ['role' => 'masyarakat']) }}" class="stat-card clickable" title="Lihat akun masyarakat">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Masyarakat</span>
                    <span class="stat-icon"><i class="bi bi-person"></i></span>
                </div>
                <div class="stat-number">{{ $totalMasyarakat }}</div>
                <div class="text-secondary small">Akun pelapor &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" id="wilayah">
            <a href="{{ route('admin.wilayah.index') }}" class="stat-card clickable" title="Kelola data wilayah">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Wilayah</span>
                    <span class="stat-icon"><i class="bi bi-geo"></i></span>
                </div>
                <div class="stat-number">{{ $totalWilayah }}</div>
                <div class="text-secondary small">Wilayah terdaftar &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" id="tps">
            <a href="{{ route('admin.tps.index') }}" class="stat-card clickable" title="Kelola data TPS">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Data TPS</span>
                    <span class="stat-icon"><i class="bi bi-trash"></i></span>
                </div>
                <div class="stat-number">{{ $totalTps }}</div>
                <div class="text-secondary small">TPS terdaftar &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" id="laporan">
            <a href="{{ route('admin.laporan.index') }}" class="stat-card clickable" title="Lihat semua laporan">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Total Laporan</span>
                    <span class="stat-icon"><i class="bi bi-file-earmark-text"></i></span>
                </div>
                <div class="stat-number">{{ $totalLaporan }}</div>
                <div class="text-secondary small">Semua laporan masuk &rarr;</div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.laporan.index', ['status' => 'selesai']) }}" class="stat-card clickable" title="Lihat laporan selesai">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Laporan Selesai</span>
                    <span class="stat-icon"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="stat-number text-success">{{ $laporanSelesai }}</div>
                <div class="text-secondary small">Telah selesai ditangani &rarr;</div>
            </a>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Status Laporan</h5>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <a href="{{ route('admin.laporan.index', ['status' => 'menunggu']) }}" class="stat-card clickable" title="Filter laporan menunggu">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <span class="status menunggu">Menunggu</span>
                </div>
                <div class="stat-number mt-2">{{ $laporanMenunggu }}</div>
                <div class="text-secondary small mt-2">Perlu diverifikasi UPTD &rarr;</div>
            </a>
        </div>
        <div class="col-6 col-lg-4">
            <a href="{{ route('admin.laporan.index', ['status' => 'diproses']) }}" class="stat-card clickable" title="Filter laporan diproses">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="stat-label">Sedang Diproses</div>
                    <span class="status diproses">Diproses</span>
                </div>
                <div class="stat-number mt-2">{{ $laporanDiproses }}</div>
                <div class="text-secondary small mt-2">Dalam tindak lanjut &rarr;</div>
            </a>
        </div>
        <div class="col-6 col-lg-4">
            <a href="{{ route('admin.laporan.index', ['status' => 'ditolak']) }}" class="stat-card clickable" title="Filter laporan ditolak">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="stat-label">Ditolak</div>
                    <span class="status ditolak">Ditolak</span>
                </div>
                <div class="stat-number mt-2">{{ $laporanDitolak }}</div>
                <div class="text-secondary small mt-2">Tidak dapat diproses &rarr;</div>
            </a>
        </div>
    </div>


    {{-- Grafik Monitoring Admin Interaktif --}}
    <div class="admin-analytics mb-4">
        <div class="analytics-heading mb-3">
            <div>
                <span class="analytics-eyebrow">PUSAT ANALITIK</span>
                <h5 class="fw-bold mb-1">Monitoring Laporan</h5>
                <p class="text-secondary small mb-0">
                    Pantau perkembangan laporan dan distribusi penanganan TPS.
                </p>
            </div>
            <div class="analytics-live">
                <span></span> Data dari sistem
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <div class="analytics-card h-100">
                    <div class="analytics-card-heading">
                        <div>
                            <span class="analytics-kicker">PERKEMBANGAN</span>
                            <h6 class="fw-bold mb-0">Tren Laporan Masuk</h6>
                            <small class="text-secondary">Jumlah laporan berdasarkan waktu pelaporan</small>
                        </div>
                        <select id="periodeGrafik" class="form-select form-select-sm analytics-select">
                            <option value="7">7 Hari</option>
                            <option value="30" selected>30 Hari</option>
                            <option value="6">6 Bulan</option>
                            <option value="12">12 Bulan</option>
                        </select>
                    </div>

                    <div class="analytics-chart-wrap analytics-trend-wrap">
                        <canvas id="grafikBulanan"></canvas>
                    </div>
                    <div class="analytics-footnote">
                        <i class="bi bi-info-circle"></i>
                        Arahkan kursor ke grafik untuk melihat detail jumlah laporan.
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="analytics-card h-100">
                    <div class="analytics-card-heading">
                        <div>
                            <span class="analytics-kicker">DISTRIBUSI</span>
                            <h6 class="fw-bold mb-0">Status Laporan</h6>
                            <small class="text-secondary">Klik kategori untuk melihat laporan</small>
                        </div>
                    </div>

                    <div class="analytics-chart-wrap analytics-status-wrap">
                        <canvas id="grafikStatus"></canvas>
                        <div class="analytics-doughnut-center">
                            <span>Total Laporan</span>
                            <strong>{{ number_format($totalLaporan, 0, ',', '.') }}</strong>
                            <small>tercatat</small>
                        </div>
                    </div>

                    <div id="legendaStatus" class="analytics-status-legend"></div>
                </div>
            </div>

            <div class="col-12">
                <div class="analytics-card">
                    <div class="analytics-card-heading flex-wrap">
                        <div>
                            <span class="analytics-kicker">SEBARAN WILAYAH</span>
                            <h6 class="fw-bold mb-0">Laporan Berdasarkan Wilayah</h6>
                            <small class="text-secondary">Pilih wilayah pada grafik untuk membuka daftar laporannya</small>
                        </div>
                        <div class="analytics-actions">
                            <select id="urutanWilayah" class="form-select form-select-sm analytics-select">
                                <option value="desc">Terbanyak</option>
                                <option value="asc">Tersedikit</option>
                            </select>
                            <button type="button" id="jenisGrafikWilayah" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-arrow-left-right"></i>
                                Tukar orientasi
                            </button>
                        </div>
                    </div>

                    <div class="analytics-chart-wrap analytics-region-wrap">
                        <canvas id="grafikWilayah"></canvas>
                    </div>
                    <div class="analytics-footnote">
                        <i class="bi bi-cursor"></i>
                        Klik batang grafik untuk memfilter laporan berdasarkan wilayah.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .admin-analytics {
            --analytics-green: #16865a;
            --analytics-dark: #145b40;
            --analytics-muted: #82918a;
        }

        .analytics-heading,
        .analytics-card-heading,
        .analytics-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .analytics-heading {
            padding: 5px 2px;
        }

        .analytics-eyebrow,
        .analytics-kicker {
            display: block;
            color: var(--analytics-green);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 5px;
        }

        .analytics-live {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #438365;
            background: #eaf6ef;
            border: 1px solid #d8eee0;
            border-radius: 30px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .analytics-live span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #18a568;
            box-shadow: 0 0 0 4px rgba(24,165,104,.12);
        }

        .analytics-card {
            background: var(--bs-body-bg, #fff);
            border: 1px solid rgba(30, 90, 65, .10);
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 5px 20px rgba(28, 67, 49, .045);
            min-width: 0;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .analytics-card:hover {
            box-shadow: 0 9px 26px rgba(28, 67, 49, .085);
        }

        .analytics-card-heading {
            margin-bottom: 17px;
        }

        .analytics-card-heading h6 {
            font-size: 14px;
            color: var(--bs-emphasis-color, #24372d);
        }

        .analytics-card-heading small {
            font-size: 11px;
        }

        .analytics-select {
            width: auto;
            min-width: 112px;
            border-radius: 9px;
            font-size: 12px;
            border-color: rgba(30, 90, 65, .18);
        }

        .analytics-chart-wrap {
            width: 100%;
            position: relative;
        }

        .analytics-trend-wrap {
            height: 290px;
        }

        .analytics-status-wrap {
            height: 225px;
            max-width: 300px;
            margin: 0 auto;
        }

        .analytics-region-wrap {
            height: 350px;
        }

        .analytics-doughnut-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            pointer-events: none;
            text-align: center;
        }

        .analytics-doughnut-center span,
        .analytics-doughnut-center small {
            color: var(--analytics-muted);
            font-size: 10px;
        }

        .analytics-doughnut-center strong {
            color: var(--bs-emphasis-color, #24372d);
            font-size: 25px;
            line-height: 1.35;
        }

        .analytics-status-legend {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px 12px;
            margin-top: 12px;
        }

        .analytics-legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
            color: var(--bs-body-color);
            font-size: 10px;
            cursor: pointer;
            border: 0;
            background: transparent;
            text-align: left;
            padding: 3px;
            border-radius: 6px;
        }

        .analytics-legend-item:hover {
            background: rgba(22, 134, 90, .08);
        }

        .analytics-legend-dot {
            width: 9px;
            height: 9px;
            flex: 0 0 9px;
            border-radius: 3px;
        }

        .analytics-legend-value {
            margin-left: auto;
            font-weight: 800;
            white-space: nowrap;
        }

        .analytics-actions {
            flex-wrap: wrap;
        }

        .analytics-footnote {
            margin-top: 12px;
            color: var(--analytics-muted);
            font-size: 10px;
        }

        .analytics-footnote i {
            margin-right: 4px;
        }

        [data-bs-theme="dark"] .analytics-card {
            border-color: rgba(255,255,255,.09);
            box-shadow: 0 5px 20px rgba(0,0,0,.12);
        }

        [data-bs-theme="dark"] .analytics-live {
            background: rgba(24,165,104,.12);
            border-color: rgba(24,165,104,.2);
            color: #8edbb3;
        }

        @media(max-width: 767px) {
            .analytics-card {
                padding: 14px;
            }

            .analytics-heading {
                align-items: flex-start;
            }

            .analytics-trend-wrap {
                height: 245px;
            }

            .analytics-status-wrap {
                height: 220px;
            }

            .analytics-region-wrap {
                height: 310px;
            }

            .analytics-card-heading {
                align-items: flex-start;
            }

            .analytics-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .analytics-status-legend {
                gap: 7px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js gagal dimuat.');
            return;
        }

        const green = '#16865a';
        const paletteStatus = [
            '#e9a23b',
            '#6c8ee3',
            '#248b61',
            '#36a6a0',
            '#8b75c9',
            '#dc795d',
            '#249b72',
            '#d95763'
        ];

        const routeLaporan = @json(route('admin.laporan.index'));

        const dataBulanan = {
            labels: @json($labelsBulanan),
            values: @json($jumlahBulanan)
        };

        const dataHarian = {
            labels: @json($labelsHarian),
            values: @json($jumlahHarian)
        };

        const labelsStatus = @json($labelsStatus);
        const kodeStatus = @json($kodeStatus);
        const jumlahStatus = @json($jumlahStatus);

        const labelsWilayahAsli = @json($labelsWilayah);
        const jumlahWilayahAsli = @json($jumlahWilayah);
        const idWilayahAsli = @json($idWilayahGrafik);

        const formatAngka = value =>
            new Intl.NumberFormat('id-ID').format(value || 0);

        const gradientHijau = (context) => {
            const chart = context.chart;
            const area = chart.chartArea;

            if (!area) return 'rgba(22,134,90,.25)';

            const gradient = chart.ctx.createLinearGradient(
                0, area.top, 0, area.bottom
            );

            gradient.addColorStop(0, 'rgba(22,134,90,.32)');
            gradient.addColorStop(1, 'rgba(22,134,90,.015)');

            return gradient;
        };

        const chartTrend = new Chart(
            document.getElementById('grafikBulanan'),
            {
                type: 'line',
                data: {
                    labels: dataHarian.labels,
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: dataHarian.values,
                        borderColor: green,
                        backgroundColor: gradientHijau,
                        borderWidth: 3,
                        fill: true,
                        tension: .38,
                        pointRadius: 2,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: green,
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 850,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#153e2e',
                            padding: 12,
                            cornerRadius: 9,
                            displayColors: false,
                            callbacks: {
                                label: context =>
                                    ' ' + formatAngka(context.parsed.y) + ' laporan'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                maxTicksLimit: 8,
                                color: '#87958e',
                                font: { size: 10 }
                            },
                            border: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#87958e',
                                font: { size: 10 }
                            },
                            grid: {
                                color: 'rgba(120,140,130,.12)',
                                drawBorder: false
                            },
                            border: { display: false }
                        }
                    }
                }
            }
        );

        document.getElementById('periodeGrafik').addEventListener('change', function () {
            const periode = this.value;
            let labels;
            let values;

            if (periode === '7') {
                labels = dataHarian.labels.slice(-7);
                values = dataHarian.values.slice(-7);
            } else if (periode === '30') {
                labels = dataHarian.labels;
                values = dataHarian.values;
            } else if (periode === '6') {
                labels = dataBulanan.labels.slice(-6);
                values = dataBulanan.values.slice(-6);
            } else {
                labels = dataBulanan.labels;
                values = dataBulanan.values;
            }

            chartTrend.data.labels = labels;
            chartTrend.data.datasets[0].data = values;
            chartTrend.update();
        });

        const totalStatus = jumlahStatus.reduce(
            (total, value) => total + Number(value || 0), 0
        );

        const chartStatus = new Chart(
            document.getElementById('grafikStatus'),
            {
                type: 'doughnut',
                data: {
                    labels: labelsStatus,
                    datasets: [{
                        data: jumlahStatus,
                        backgroundColor: paletteStatus,
                        borderWidth: 0,
                        hoverOffset: 10,
                        spacing: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 900
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#153e2e',
                            padding: 12,
                            callbacks: {
                                label: function (context) {
                                    const value = Number(context.raw || 0);
                                    const percentage = totalStatus
                                        ? (value / totalStatus * 100).toFixed(1)
                                        : '0.0';

                                    return ` ${formatAngka(value)} laporan (${percentage}%)`;
                                }
                            }
                        }
                    },
                    onClick: function (event, elements) {
                        if (!elements.length) return;

                        const index = elements[0].index;
                        const status = kodeStatus[index];

                        window.location.href =
                            routeLaporan + '?status=' + encodeURIComponent(status);
                    }
                }
            }
        );

        const legendaStatus = document.getElementById('legendaStatus');

        labelsStatus.forEach(function (label, index) {
            const value = Number(jumlahStatus[index] || 0);
            const percentage = totalStatus
                ? (value / totalStatus * 100).toFixed(1)
                : '0.0';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'analytics-legend-item';
            button.innerHTML = `
                <span class="analytics-legend-dot"
                    style="background:${paletteStatus[index]}"></span>
                <span>${label}</span>
                <span class="analytics-legend-value">
                    ${formatAngka(value)} · ${percentage}%
                </span>
            `;

            button.addEventListener('click', function () {
                window.location.href = routeLaporan
                    + '?status=' + encodeURIComponent(kodeStatus[index]);
            });

            legendaStatus.appendChild(button);
        });

        let orientasiWilayah = 'horizontal';

        function siapkanWilayah() {
            const urutan = document.getElementById('urutanWilayah').value;

            const data = labelsWilayahAsli.map((label, index) => ({
                label: label,
                value: Number(jumlahWilayahAsli[index] || 0),
                id: idWilayahAsli[index]
            }));

            data.sort((a, b) =>
                urutan === 'asc' ? a.value - b.value : b.value - a.value
            );

            return data;
        }

        const chartWilayah = new Chart(
            document.getElementById('grafikWilayah'),
            {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: [],
                        backgroundColor: function (context) {
                            const chart = context.chart;
                            const area = chart.chartArea;

                            if (!area) return '#16865a';

                            const gradient = chart.ctx.createLinearGradient(
                                area.left, 0, area.right, 0
                            );

                            gradient.addColorStop(0, '#75c69d');
                            gradient.addColorStop(1, '#16865a');

                            return gradient;
                        },
                        borderRadius: 7,
                        borderSkipped: false,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 800,
                        easing: 'easeOutQuart'
                    },
                    onClick: function (event, elements) {
                        if (!elements.length) return;

                        const index = elements[0].index;
                        const id = chartWilayah.data.ids[index];

                        if (id) {
                            window.location.href = routeLaporan
                                + '?id_wilayah=' + encodeURIComponent(id);
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#153e2e',
                            padding: 12,
                            callbacks: {
                                label: context =>
                                    ' ' + formatAngka(context.parsed.x ?? context.parsed.y)
                                    + ' laporan'
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#87958e',
                                font: { size: 10 }
                            },
                            grid: {
                                color: 'rgba(120,140,130,.12)'
                            },
                            border: { display: false }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: '#687a70',
                                font: { size: 10 }
                            },
                            border: { display: false }
                        }
                    }
                }
            }
        );

        function perbaruiGrafikWilayah() {
            const data = siapkanWilayah();

            chartWilayah.data.labels = data.map(item => item.label);
            chartWilayah.data.datasets[0].data = data.map(item => item.value);
            chartWilayah.data.ids = data.map(item => item.id);

            chartWilayah.options.indexAxis = orientasiWilayah;
            chartWilayah.options.scales = orientasiWilayah === 'horizontal'
                ? {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#87958e' },
                        grid: { color: 'rgba(120,140,130,.12)' },
                        border: { display: false }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: '#687a70', font: { size: 10 } },
                        border: { display: false }
                    }
                }
                : {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#687a70', font: { size: 10 } },
                        border: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#87958e' },
                        grid: { color: 'rgba(120,140,130,.12)' },
                        border: { display: false }
                    }
                };

            chartWilayah.update();
        }

        document.getElementById('urutanWilayah')
            .addEventListener('change', perbaruiGrafikWilayah);

        document.getElementById('jenisGrafikWilayah')
            .addEventListener('click', function () {
                orientasiWilayah = orientasiWilayah === 'horizontal'
                    ? 'vertical'
                    : 'horizontal';

                this.innerHTML = orientasiWilayah === 'horizontal'
                    ? '<i class="bi bi-arrow-left-right"></i> Tukar orientasi'
                    : '<i class="bi bi-arrow-left-right"></i> Tukar orientasi';

                perbaruiGrafikWilayah();
            });

        perbaruiGrafikWilayah();
    });
    </script>
    <section class="panel">
        <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>Laporan Terbaru</span>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-success">
                Lihat Semua Laporan <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Pelapor</th>
                        <th>Wilayah</th>
                        <th>Lokasi TPS</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporanTerbaru as $laporan)
                        @php
                            $status = $laporan->status_laporan;
                            $classStatus = match ($status) {
                                'selesai' => 'selesai',
                                'ditolak' => 'ditolak',
                                'diproses', 'ditangani', 'ditugaskan', 'sedang_dikerjakan', 'menunggu_pemeriksaan' => 'diproses',
                                'diverifikasi', 'perlu_perbaikan' => 'diverifikasi',
                                default => 'menunggu',
                            };
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $laporan->pengguna->name ?? '-' }}</div>
                                <small class="text-secondary">{{ $laporan->pengguna->email ?? '' }}</small>
                            </td>
                            <td>{{ $laporan->wilayah->nama_wilayah ?? $laporan->tps->wilayah->nama_wilayah ?? '-' }}</td>
                            <td>{{ $laporan->tps->nama_tps ?? $laporan->lokasi ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $laporan->kategori_kondisi ?? '-')) }}</td>
                            <td>{{ $laporan->waktu_pelaporan?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>
                                <span class="status {{ $classStatus }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.laporan.show', $laporan->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada laporan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Grafik laporan bulanan
    new Chart(document.getElementById('grafikBulanan'), {
        type: 'bar',
        data: {
            labels: @json($labelsBulanan),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($jumlahBulanan),
                backgroundColor: '#198754',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Grafik status laporan
    new Chart(document.getElementById('grafikStatus'), {
        type: 'doughnut',
        data: {
            labels: @json($labelsStatus),
            datasets: [{
                data: @json($jumlahStatus),
                backgroundColor: [
                    '#f0ad4e',
                    '#0d6efd',
                    '#198754',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });


});
</script>

@endsection
