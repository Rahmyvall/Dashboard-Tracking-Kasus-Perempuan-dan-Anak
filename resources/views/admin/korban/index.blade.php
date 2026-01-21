@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">{{ $title }}</h2>

            <a href="{{ route('korban.create') }}" class="btn btn-primary">
                <i class="fe fe-plus"></i> Tambah Korban
            </a>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">

            {{-- TABLE KORBAN --}}
            <div class="col-md-12">
                <div class="card shadow mb-4 h-100">
                    <div class="card-body">

                        <p class="mb-0">
                            <strong class="text-uppercase text-muted">
                                Korban Tahun {{ date('Y') }}
                            </strong>
                        </p>

                        <h3 class="mb-0">{{ $totalKorbanTahunIni }}</h3>
                        <p class="text-muted">Total korban terdata</p>

                        {{-- GRAFIK --}}
                        <div class="chart-box mt-3">
                            <canvas id="korbanMiniChart" height="40"></canvas>
                        </div>

                        {{-- STAT --}}
                        <div class="row text-center mt-4">
                            <div class="col-4">
                                <p class="mb-1 text-muted">Hari Ini</p>
                                <h6 class="mb-0">{{ $totalKorbanHariIni }}</h6>
                            </div>
                            <div class="col-4">
                                <p class="mb-1 text-muted">Bulan Ini</p>
                                <h6 class="mb-0">{{ $totalKorbanBulanIni }}</h6>
                            </div>
                            <div class="col-4">
                                <p class="mb-1 text-muted">Tahun Ini</p>
                                <h6 class="mb-0">{{ $totalKorbanTahunIni }}</h6>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="40">#</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Umur</th>
                                    <th>Kategori</th>
                                    <th class="text-center" width="160">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($korban as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->jenis_kelamin }}</td>
                                        <td>{{ $item->umur }} tahun</td>
                                        <td>
                                            <span
                                                class="badge {{ $item->kategori === 'Anak' ? 'bg-warning' : 'bg-info' }}">
                                                {{ $item->kategori }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('korban.show', $item->id) }}"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="fe fe-eye"></i>
                                            </a>
                                            <a href="{{ route('korban.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="fe fe-edit"></i>
                                            </a>
                                            <form action="{{ route('korban.destroy', $item->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus korban ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="fe fe-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            Data korban belum tersedia
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $korban->links() }}

                    </div>
                </div>
            </div>

            {{-- CARD STATISTIK KORBAN --}}

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const ctx = document.getElementById('korbanMiniChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! $labelsKorban !!}, // pastikan ini array JSON ['Jan', 'Feb', ...]
                    datasets: [{
                        label: 'Korban per Bulan',
                        data: {!! $dataKorban !!}, // pastikan ini array JSON [10, 15, ...]
                        borderColor: '#007bff', // warna garis biru
                        backgroundColor: 'rgba(0, 123, 255, 0.2)', // warna area di bawah garis
                        pointBackgroundColor: '#007bff', // warna titik
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#007bff',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true // true agar area di bawah garis terisi
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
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

        });
    </script>
@endpush
