@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>

            <div>
                {{-- Tambah Pendampingan --}}
                <a href="{{ route('pendampingan.create') }}" class="btn btn-primary me-2">
                    <i class="fe fe-plus"></i> Tambah Pendampingan
                </a>

                {{-- Print seluruh data --}}
                <a href="{{ route('pendampingan.print') }}" target="_blank" class="btn btn-success">
                    <i class="fe fe-printer"></i> Print
                </a>
            </div>
        </div>

        {{-- FLASH --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABLE --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">Statistik Pendampingan ({{ now()->year }})</h5>
                <div style="height: 260px;">
                    <canvas id="pendampinganMonthlyChart"></canvas>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Tanggal</th>
                            <th>Jenis Pendampingan</th>
                            <th>Petugas</th>
                            <th>Kasus</th>
                            <th>Catatan</th>
                            <th class="text-center" width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tableData as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ optional($row->tanggal)->format('d-m-Y') ?? $row->tanggal }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $row->jenis_pendampingan }}
                                    </span>
                                </td>

                                {{-- Petugas (relasi ke users) --}}
                                <td>
                                    {{ $row->petugas->name ?? '#' . $row->petugas_id }}
                                </td>

                                {{-- Kasus (relasi ke kasus) --}}
                                <td>
                                    {{-- kalau tabel kasus punya kolom "judul" / "nomor_kasus", sesuaikan --}}
                                    {{ $row->kasus->id ?? $row->kasus_id }}
                                </td>

                                <td style="max-width: 350px;">
                                    {{ \Illuminate\Support\Str::limit($row->catatan, 80) }}
                                </td>

                                {{-- ACTION BUTTON --}}
                                <td class="text-center">
                                    {{-- DETAIL --}}
                                    <a href="{{ route('pendampingan.show', $row->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('pendampingan.edit', $row->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('pendampingan.destroy', $row->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data pendampingan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fe fe-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data pendampingan belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $tableData->links() }}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bulan = @json($bulan);
            const monthlyData = @json($data);

            const getSeries = (key) => Array.isArray(monthlyData?.[key]) ? monthlyData[key] : Array(12).fill(0);

            const totalJenis = {
                labels: ['Psikologis', 'Hukum', 'Medis', 'Sosial'],
                values: [
                    {{ (int) ($totalPsikologis ?? 0) }},
                    {{ (int) ($totalHukum ?? 0) }},
                    {{ (int) ($totalMedis ?? 0) }},
                    {{ (int) ($totalSosial ?? 0) }},
                ]
            };

            const colors = {
                psikologis: {
                    border: 'rgba(54, 162, 235, 1)',
                    bg: 'rgba(54, 162, 235, 0.2)'
                },
                hukum: {
                    border: 'rgba(255, 99, 132, 1)',
                    bg: 'rgba(255, 99, 132, 0.2)'
                },
                medis: {
                    border: 'rgba(75, 192, 192, 1)',
                    bg: 'rgba(75, 192, 192, 0.2)'
                },
                sosial: {
                    border: 'rgba(153, 102, 255, 1)',
                    bg: 'rgba(153, 102, 255, 0.2)'
                },
            };

            // MAIN CHART
            const ctxMain = document.getElementById('pendampinganMonthlyChart');
            if (ctxMain && typeof Chart !== 'undefined') {
                new Chart(ctxMain, {
                    type: 'line',
                    data: {
                        labels: bulan,
                        datasets: [{
                                label: 'Psikologis',
                                data: getSeries('Psikologis'),
                                borderColor: colors.psikologis.border,
                                backgroundColor: colors.psikologis.bg,
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3
                            },
                            {
                                label: 'Hukum',
                                data: getSeries('Hukum'),
                                borderColor: colors.hukum.border,
                                backgroundColor: colors.hukum.bg,
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3
                            },
                            {
                                label: 'Medis',
                                data: getSeries('Medis'),
                                borderColor: colors.medis.border,
                                backgroundColor: colors.medis.bg,
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3
                            },
                            {
                                label: 'Sosial',
                                data: getSeries('Sosial'),
                                borderColor: colors.sosial.border,
                                backgroundColor: colors.sosial.bg,
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3
                            },
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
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

            // WIDGET BAR (kalau canvas-nya ada)
            const ctxWidget = document.getElementById('barChartWidgetPendampingan');
            if (ctxWidget && typeof Chart !== 'undefined') {
                new Chart(ctxWidget, {
                    type: 'bar',
                    data: {
                        labels: totalJenis.labels,
                        datasets: [{
                            data: totalJenis.values,
                            backgroundColor: [
                                colors.psikologis.border,
                                colors.hukum.border,
                                colors.medis.border,
                                colors.sosial.border,
                            ],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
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
@endpush
