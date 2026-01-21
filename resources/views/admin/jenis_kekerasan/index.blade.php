@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 px-3">
            <h2 class="mb-0">{{ $title }}</h2>
            <a href="{{ route('jenis-kekerasan.create') }}" class="btn btn-primary">
                + Tambah Jenis Kekerasan
            </a>
        </div>

        {{-- LINE CHART --}}
        <div class="row px-3">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <p class="mb-1 text-muted text-uppercase">Kategori</p>
                        <h5 class="mb-3">Statistik Jenis Kekerasan</h5>
                        <div id="jenisKekerasanChart" height="40"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="row px-3">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Jenis Kekerasan</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tableData as $item)
                                    <tr class="clickable-row" data-id="{{ $item->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->kategori }}</td>
                                        <td class="text-center">
                                            {{-- EDIT --}}
                                            <a href="{{ route('jenis-kekerasan.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fe fe-edit"></i>
                                            </a>

                                            {{-- DELETE --}}
                                            <form action="{{ route('jenis-kekerasan.destroy', $item->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fe fe-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    {{-- DETAIL HIDDEN --}}
                                    <tr class="detail-row" id="detail-{{ $item->id }}" style="display:none;">
                                        <td colspan="4">
                                            <div>
                                                <strong>Detail Jenis Kekerasan:</strong> <br>
                                                Nama: {{ $item->nama }} <br>
                                                Kategori: {{ $item->kategori }} <br>
                                                Dibuat: {{ optional($item->created_at)->format('d M Y') }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Data belum tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- PAGINATION --}}
                        {{ $tableData->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= LINE CHART SCRIPT ================= --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Line Chart
            if (window.jenisChart) window.jenisChart.destroy();

            const options = {
                chart: {
                    type: 'line',
                    height: 520,
                    zoom: {
                        enabled: true,
                        type: 'x',
                        autoScaleYaxis: true
                    },
                    toolbar: {
                        show: true,
                        tools: {
                            zoom: true,
                            zoomin: true,
                            zoomout: true,
                            pan: true,
                            reset: true
                        }
                    }
                },
                series: [{
                        name: 'Perempuan',
                        data: @json($data['Perempuan'] ?? [])
                    },
                    {
                        name: 'Anak',
                        data: @json($data['Anak'] ?? [])
                    },
                    {
                        name: 'Perempuan & Anak',
                        data: @json($data['Perempuan & Anak'] ?? [])
                    }
                ],
                xaxis: {
                    categories: @json($bulan ?? [])
                },
                stroke: {
                    curve: 'smooth',
                    width: 4
                },
                markers: {
                    size: 4
                },
                colors: ['#f06595', '#4dabf7', '#845ef7'],
                yaxis: {
                    title: {
                        text: 'Jumlah Laporan'
                    }
                },
                legend: {
                    position: 'bottom'
                }
            };

            window.jenisChart = new ApexCharts(
                document.querySelector("#jenisKekerasanChart"),
                options
            );
            window.jenisChart.render();

            // Toggle Detail Table
            document.querySelectorAll('.clickable-row').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const detail = document.getElementById('detail-' + id);
                    detail.style.display = (detail.style.display === 'none' || detail.style
                            .display === '') ?
                        'table-row' : 'none';
                });
            });

        });
    </script>
@endsection
