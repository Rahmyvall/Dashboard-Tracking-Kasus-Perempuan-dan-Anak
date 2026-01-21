@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">

                    {{-- HEADER --}}
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Detail</small><br>
                                Pendampingan
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('pendampingan.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- DETAIL CARD --}}
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%">Tanggal</th>
                                    <td>{{ optional($data->tanggal)->format('d M Y') ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Pendampingan</th>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $data->jenis_pendampingan }}
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Petugas</th>
                                    <td>
                                        {{ $data->petugas->name ?? 'ID: ' . $data->petugas_id }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Kasus</th>
                                    <td>
                                        {{ $data->kasus->id ?? $data->kasus_id }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Catatan</th>
                                    <td>
                                        {{ $data->catatan ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Input</th>
                                    <td>
                                        {{ optional($data->created_at)->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
