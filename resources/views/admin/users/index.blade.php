@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>
            <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
        </div>

        {{-- RADIAL BAR --}}
        <div class="col-12 my-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">

                    <h5 class="mb-1">Statistik Dokumen</h5>
                    <small class="text-muted d-block">
                        Persentase user yang sudah upload dokumen
                    </small>

                    <div id="strokeRadial" class="mt-4"></div>

                </div>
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
        <div class="card">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Document</th>
                            <th class="text-center" width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @if ($user->document)
                                        <a href="{{ asset('storage/' . $user->document) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- ACTION BUTTON --}}
                                <td class="text-center">
                                    {{-- PRINT --}}
                                    <a href="{{ route('users.print', $user->id) }}" class="btn btn-sm btn-outline-success"
                                        title="Print">
                                        <i class="fe fe-printer"></i>
                                    </a>

                                    {{-- DETAIL --}}
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-warning"
                                        title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fe fe-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const el = document.querySelector("#strokeRadial");
            if (!el) return;

            var options = {
                chart: {
                    type: 'radialBar',
                    height: 350,
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 1200,
                    }
                },
                series: [{{ $documentPercentage ?? 0 }}],
                labels: ['Dokumen Terupload'],
                plotOptions: {
                    radialBar: {
                        startAngle: -125,
                        endAngle: 135,
                        hollow: {
                            size: '65%',
                        },
                        track: {
                            background: '#f1f3f5',
                            strokeWidth: '100%',
                        },
                        dataLabels: {
                            name: {
                                fontSize: '16px',
                                color: '#6c757d',
                                offsetY: 30
                            },
                            value: {
                                fontSize: '36px',
                                fontWeight: 700,
                                color: '#212529',
                                formatter: function(val) {
                                    return val + '%';
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                color: '#6c757d',
                                fontSize: '14px',
                                formatter: function() {
                                    return '{{ $usersWithDocument ?? 0 }} / {{ $totalUsers ?? 0 }} User';
                                }
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        shadeIntensity: 0.5,
                        gradientToColors: ['#1cc88a'],
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100]
                    }
                },
                colors: ['#4e73df'],
                stroke: {
                    lineCap: 'round'
                }
            };

            new ApexCharts(el, options).render();
        });
    </script>
@endpush
