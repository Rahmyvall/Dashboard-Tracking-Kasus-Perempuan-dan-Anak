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
                                Pelaku
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('pelaku.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- DETAIL CARD --}}
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $data->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $data->jenis_kelamin }}</td>
                                </tr>
                                <tr>
                                    <th>Umur</th>
                                    <td>{{ $data->umur }}</td>
                                </tr>
                                <tr>
                                    <th>Hubungan Dengan Korban</th>
                                    <td>{{ $data->hubungan_dengan_korban }}</td>
                                </tr>
                                <tr>
                                    <th>Kasus ID</th>
                                    <td>{{ $data->kasus_id }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>{{ optional($data->created_at)->format('d M Y') ?? '-' }}</td>
                                </tr>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
