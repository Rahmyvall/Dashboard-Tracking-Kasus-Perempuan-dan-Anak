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
                                Wilayah
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('wilayah.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="30%">Provinsi</th>
                                    <td>{{ $wilayah->provinsi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kabupaten / Kota</th>
                                    <td>{{ $wilayah->kabupaten ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kecamatan</th>
                                    <td>{{ $wilayah->kecamatan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Desa / Kelurahan</th>
                                    <td>{{ $wilayah->desa ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>
                                        {{ optional($wilayah->created_at)->format('d M Y') ?? '-' }}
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
