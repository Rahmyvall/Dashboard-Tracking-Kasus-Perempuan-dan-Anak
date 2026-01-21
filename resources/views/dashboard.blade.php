@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- TITLE --}}
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="page-title mb-0">{{ $title }}</h1>
            </div>
        </div>

        {{-- SUMMARY --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="card shadow border-0 h-100 card-gradient-primary">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3 text-center" style="width:52px;">
                            <span class="circle circle-sm bg-primary-light">
                                <i class="fe fe-16 fe-users text-white"></i>
                            </span>
                        </div>
                        <div>
                            <div class="small text-white-50">Total Role</div>
                            <div class="h3 mb-0 text-white">{{ $totalRoles ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card shadow border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3 text-center" style="width:52px;">
                            <span class="circle circle-sm bg-primary">
                                <i class="fe fe-16 fe-users text-white"></i>
                            </span>
                        </div>
                        <div>
                            <div class="small text-muted">Users</div>
                            <div class="h3 mb-0">{{ $usersCount ?? 0 }}</div>
                            <div class="small text-success">Active</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow eq-card mb-4">
                <div class="card-body">
                    <div class="card-title">
                        <strong>Ringkasan Data Pelaku</strong>
                        <a class="float-right small text-muted" href="{{ route('pelaku.index') }}">Lihat Semua</a>
                    </div>

                    <div class="row mt-b">
                        <div class="col-6 text-center mb-3 border-right">
                            <p class="text-muted mb-1">Hari Ini</p>
                            <h6 class="mb-1">{{ $pelakuToday }}</h6>
                            <p class="text-muted mb-2">
                                Data pelaku baru
                            </p>
                        </div>

                        <div class="col-6 text-center mb-3">
                            <p class="text-muted mb-1">Kemarin</p>
                            <h6 class="mb-1">{{ $pelakuYesterday }}</h6>
                            <p class="text-muted">
                                Data pelaku
                            </p>
                        </div>

                        <div class="col-6 text-center border-right">
                            <p class="text-muted mb-1">Minggu Ini</p>
                            <h6 class="mb-1">{{ $pelakuThisWeek }}</h6>
                            <p class="text-muted mb-2">
                                Total pelaku minggu ini
                            </p>
                        </div>

                        <div class="col-6 text-center">
                            <p class="text-muted mb-1">Minggu Lalu</p>
                            <h6 class="mb-1">{{ $pelakuLastWeek }}</h6>
                            <p class="text-muted">
                                Total pelaku minggu lalu
                            </p>
                        </div>
                    </div>
                    <div class="chart-widget mt-3">
                        <div id="pelakuLineChart" style="height: 260px;"></div>
                    </div>

                </div>
            </div>

        </div> <!-- .col -->
        <div class="col-md-4">
            <div class="card shadow eq-card mb-4">
                <div class="card-body">
                    <div class="card-title">
                        <strong>Jenis Kekerasan</strong>
                        <a class="float-right small text-muted" href="{{ route('jenis-kekerasan.index') }}">View all</a>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            @forelse(($jenisKekerasanStats ?? []) as $item)
                                @php
                                    $percent = (int) ($item['percent'] ?? 0);
                                    if ($percent < 0) {
                                        $percent = 0;
                                    }
                                    if ($percent > 100) {
                                        $percent = 100;
                                    }

                                    // warna progress sederhana
                                    $barClass = 'bg-primary';
                                    if ($percent >= 80) {
                                        $barClass = 'bg-success';
                                    } elseif ($percent >= 60) {
                                        $barClass = 'bg-info';
                                    } elseif ($percent >= 40) {
                                        $barClass = 'bg-warning';
                                    } else {
                                        $barClass = 'bg-danger';
                                    }
                                @endphp

                                <div class="row align-items-center my-2">
                                    <div class="col">
                                        <strong>{{ $item['nama'] ?? '-' }}</strong>
                                        <div class="my-0 text-muted small">{{ $item['kategori'] ?? '-' }}</div>
                                    </div>

                                    <div class="col-auto">
                                        <strong>{{ $percent }}%</strong>
                                    </div>

                                    <div class="col-3">
                                        <div class="progress" style="height: 4px;">
                                            <div class="progress-bar {{ $barClass }}" role="progressbar"
                                                style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}"
                                                aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted small">
                                    Belum ada data Jenis Kekerasan.
                                </div>
                            @endforelse
                        </div>

                        {{-- OPTIONAL: area chart/pie (kalau kamu mau pakai lagi) --}}
                        <div class="col-md-12">
                            <div id="chart-box" class="mt-3">
                                <div id="pieChartWidget"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="card-title">
                        <strong>Wilayah</strong>
                        <a class="float-right small text-muted" href="#!">Lihat semua</a>
                    </div>

                    <!-- List Wilayah -->
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row align-items-center my-2">
                                <div class="col">
                                    <strong>Bandung</strong>
                                    <div class="my-0 text-muted small">
                                        Jawa Barat · Coblong · Dago
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <strong>120</strong>
                                </div>
                            </div>

                            <div class="row align-items-center my-2">
                                <div class="col">
                                    <strong>Bogor</strong>
                                    <div class="my-0 text-muted small">
                                        Jawa Barat · Cibinong
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <strong>95</strong>
                                </div>
                            </div>

                            <div class="row align-items-center my-2">
                                <div class="col">
                                    <strong>Jakarta Selatan</strong>
                                    <div class="my-0 text-muted small">
                                        DKI Jakarta
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <strong>60</strong>
                                </div>
                            </div>

                        </div>

                        <!-- Chart Line -->
                        <div class="col-md-12 mt-4">
                            <canvas id="wilayahLineChart" height="180"></canvas>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div> <!-- / .row -->
    <div class="card shadow my-4">
        <div class="card-body">
            <div class="row align-items-center my-4">

                <!-- LEFT: SUMMARY -->
                <div class="col-md-4">
                    <div class="mx-4">
                        <strong class="mb-0 text-uppercase text-muted">Pendampingan</strong><br />
                        <h3>{{ number_format($totalPendampingan) }}</h3>
                        <p class="text-muted">
                            Total data pendampingan yang tercatat pada sistem (berdasarkan tabel <b>pendampingan</b>).
                        </p>
                    </div>

                    <!-- Row 1 -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Hari Ini</p>
                                <span class="h2 mb-0">{{ number_format($pendampinganHariIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('d M Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Bulan Ini</p>
                                <span class="h2 mb-0">{{ number_format($pendampinganBulanIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('M Y') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Tahun Ini</p>
                                <span class="h2 mb-0">{{ number_format($pendampinganTahunIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Kasus Terlibat</p>
                                <span class="h2 mb-0">{{ number_format($kasusTerlibat ?? 0) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">distinct kasus_id</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Breakdown Jenis -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Psikologis</p>
                                <span class="h2 mb-0">{{ number_format($byJenis['Psikologis'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">jenis_pendampingan</span></p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Hukum</p>
                                <span class="h2 mb-0">{{ number_format($byJenis['Hukum'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">jenis_pendampingan</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Medis</p>
                                <span class="h2 mb-0">{{ number_format($byJenis['Medis'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">jenis_pendampingan</span></p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Sosial</p>
                                <span class="h2 mb-0">{{ number_format($byJenis['Sosial'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">jenis_pendampingan</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: CHART -->
                <div class="col-md-8">
                    <div class="mr-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="mb-0 text-uppercase text-muted">Tren Pendampingan (per Bulan)</h6>
                            <small class="text-muted">berdasarkan kolom <b>tanggal</b></small>
                        </div>
                        <div id="areaChart"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="card shadow my-4">
        <div class="card-body">
            <div class="row align-items-center my-4">

                <!-- LEFT: SUMMARY -->
                <div class="col-md-4">
                    <div class="mx-4">
                        <strong class="mb-0 text-uppercase text-muted">Kasus</strong><br />
                        <h3>{{ number_format($totalKasus) }}</h3>
                        <p class="text-muted">
                            Total data kasus yang tercatat pada sistem (berdasarkan tabel <b>kasus</b>).
                        </p>
                    </div>

                    <!-- Row 1 -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Hari Ini</p>
                                <span class="h2 mb-0">{{ number_format($kasusHariIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('d M Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Bulan Ini</p>
                                <span class="h2 mb-0">{{ number_format($kasusBulanIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('M Y') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Tahun Ini</p>
                                <span class="h2 mb-0">{{ number_format($kasusTahunIni) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ now()->format('Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Wilayah Terlibat</p>
                                <span class="h2 mb-0">{{ number_format($wilayahTerlibat ?? 0) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">distinct wilayah_id</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Breakdown STATUS (contoh) -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Status: Baru</p>
                                <span class="h2 mb-0">{{ number_format($byStatus['Baru'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">status_kasus</span></p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Status: Proses</p>
                                <span class="h2 mb-0">{{ number_format($byStatus['Proses'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">status_kasus</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Status: Selesai</p>
                                <span class="h2 mb-0">{{ number_format($byStatus['Selesai'] ?? 0) }}</span>
                                <p class="small mb-0"><span class="text-muted ml-1">status_kasus</span></p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-4">
                                <p class="small text-uppercase text-muted mb-0">Jenis Terbanyak</p>
                                <span class="h2 mb-0">{{ number_format($jenisTerbanyakTotal ?? 0) }}</span>
                                <p class="small mb-0">
                                    <span class="text-muted ml-1">{{ $jenisTerbanyakNama ?? '-' }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: CHART -->
                <div class="col-md-8">
                    <div class="mr-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="mb-0 text-uppercase text-muted">Tren Kasus (per Bulan)</h6>
                            <small class="text-muted">berdasarkan kolom <b>tanggal_lapor</b></small>
                        </div>
                        <div id="areaChartKasus"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* === General spacing/look === */
        .dash-header {
            background: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
        }

        .border-soft {
            border-color: rgba(255, 255, 255, .06) !important;
        }

        .card-gradient-primary {
            background: linear-gradient(135deg, rgba(13, 110, 253, 1) 0%, rgba(13, 110, 253, .75) 100%);
        }

        /* === Charts === */
        .chart-box {
            position: relative;
            width: 100%;
            height: 260px;
        }

        #pieChartWilayah {
            min-height: 240px;
        }

        .apex-h {
            min-height: 320px;
        }

        /* === Mini stat for Kasus per Status === */
        .mini-stat {
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .06);
        }

        .mini-stat-value {
            font-weight: 700;
            font-size: 18px;
            line-height: 1.1;
        }

        .mini-stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, .6);
        }

        /* === Table sizing (biar pas & rapi) === */
        .table-fit {
            table-layout: fixed;
            width: 100%;
        }

        .table-fit th,
        .table-fit td {
            vertical-align: middle;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .w-id {
            width: 70px;
        }

        .w-status {
            width: 220px;
        }

        /* optional: biar tabel tidak kepanjangan, bisa scroll */
        .table-scroll {
            max-height: 360px;
            overflow: auto;
        }

        .thead-sticky th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: inherit;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // ===== PIE WILAYAH (Apex) =====
            const pieEl = document.querySelector("#pieChartWilayah");
            if (pieEl && typeof ApexCharts !== 'undefined') {
                const optionsWilayah = {
                    chart: {
                        type: 'donut',
                        height: 240
                    },
                    series: [
                        {{ $totalProvinsi ?? 0 }},
                        {{ $totalKabupaten ?? 0 }},
                        {{ $totalKecamatan ?? 0 }},
                        {{ $totalDesa ?? 0 }}
                    ],
                    labels: ['Provinsi', 'Kabupaten/Kota', 'Kecamatan', 'Desa/Kelurahan'],
                    legend: {
                        position: 'bottom'
                    },
                    dataLabels: {
                        enabled: true
                    },
                    tooltip: {
                        y: {
                            formatter: (val) => val + " Wilayah"
                        }
                    }
                };
                new ApexCharts(pieEl, optionsWilayah).render();
            }

            // ===== KORBAN (Chart.js) =====
            const korbanEl = document.getElementById('korbanChart');
            if (korbanEl && typeof Chart !== 'undefined') {
                const ctxKorban = korbanEl.getContext('2d');
                new Chart(ctxKorban, {
                    type: 'line',
                    data: {
                        labels: {!! $labelsKorban ?? '[]' !!},
                        datasets: [{
                            label: 'Jumlah Korban',
                            data: {!! $dataKorban ?? '[]' !!},
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40,167,69,0.2)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ctx.parsed.y + ' Korban'
                                }
                            }
                        },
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
            }

            // ===== PELAKU (Apex line) =====
            const pelakuEl = document.querySelector("#pelakuChart");
            if (pelakuEl && typeof ApexCharts !== 'undefined') {
                const options = {
                    chart: {
                        type: 'line',
                        height: 320,
                        zoom: {
                            enabled: false
                        },
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{
                            name: 'Perempuan',
                            data: @json($pelakuPerHari['Perempuan'] ?? [])
                        },
                        {
                            name: 'Laki-laki',
                            data: @json($pelakuPerHari['Laki-laki'] ?? [])
                        }
                    ],
                    xaxis: {
                        categories: @json($days ?? []),
                        title: {
                            text: 'Hari'
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Jumlah Pelaku'
                        },
                        min: 0
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    colors: ['#f46a6a', '#34c38f'],
                    dataLabels: {
                        enabled: false
                    },
                    tooltip: {
                        shared: true,
                        intersect: false
                    },
                    legend: {
                        position: 'top'
                    }
                };
                new ApexCharts(pelakuEl, options).render();
            }

            // ===== PENDAMPINGAN (Chart.js) =====
            const canvas = document.getElementById('pendampinganMonthlyChart');
            if (canvas && typeof Chart !== 'undefined') {
                const bulan = @json($bulanPendampingan ?? []);
                const monthlyData = @json($dataPendampinganJenis ?? []);

                const colors = {
                    Psikologis: {
                        border: 'rgba(54,162,235,1)',
                        bg: 'rgba(54,162,235,.25)'
                    },
                    Hukum: {
                        border: 'rgba(255,99,132,1)',
                        bg: 'rgba(255,99,132,.25)'
                    },
                    Medis: {
                        border: 'rgba(75,192,192,1)',
                        bg: 'rgba(75,192,192,.25)'
                    },
                    Sosial: {
                        border: 'rgba(153,102,255,1)',
                        bg: 'rgba(153,102,255,.25)'
                    }
                };

                if (window.pendampinganMonthlyChartInstance) {
                    window.pendampinganMonthlyChartInstance.destroy();
                }

                window.pendampinganMonthlyChartInstance = new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: bulan,
                        datasets: ['Psikologis', 'Hukum', 'Medis', 'Sosial'].map((k) => ({
                            label: k,
                            data: (monthlyData[k] || []),
                            borderColor: colors[k].border,
                            backgroundColor: colors[k].bg,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3
                        }))
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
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
            }

        });
    </script>
    <script>
        const ctx = document.getElementById('wilayahLineChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Jumlah Data Wilayah',
                    data: [30, 45, 60, 75, 90, 120],
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script>
        const pendampinganLabels = @json($chartPendampingan['labels']);
        const pendampinganData = @json($chartPendampingan['data']);
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // pastikan apexcharts sudah ada
            if (typeof ApexCharts === "undefined") {
                console.error("ApexCharts belum ter-load. Pastikan script CDN ApexCharts sudah ditambahkan.");
                return;
            }

            // pastikan element chart ada
            var el = document.querySelector("#pelakuLineChart");
            if (!el) {
                console.error("Element #pelakuLineChart tidak ditemukan.");
                return;
            }

            // data dari controller (fallback aman)
            var labels = @json($pelakuLineLabels ?? []);
            var data = @json($pelakuLineData ?? []);

            // kalau chart dirender ulang, bersihin dulu
            el.innerHTML = "";

            var options = {
                chart: {
                    type: 'line',
                    height: 260,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Jumlah Pelaku',
                    data: data
                }],
                xaxis: {
                    categories: labels
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 4
                },
                dataLabels: {
                    enabled: false
                }
            };

            new ApexCharts(el, options).render();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.querySelector('#areaChartKasus');
            if (!el) return;

            const chartData = @json($chartKasusPerBulan ?? ['categories' => [], 'series' => []]);

            const options = {
                chart: {
                    type: 'area',
                    height: 320,
                    toolbar: {
                        show: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    categories: chartData.categories || []
                },
                series: chartData.series || [],
                noData: {
                    text: 'Tidak ada data'
                }
            };

            const chart = new ApexCharts(el, options);
            chart.render();
        });
    </script>
@endpush
