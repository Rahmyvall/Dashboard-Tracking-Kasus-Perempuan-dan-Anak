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
                                Data Korban
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('korban.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Nomor Kasus</th>
                                    <td>{{ $korban->kasus?->nomor_kasus ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Korban</th>
                                    <td>{{ $korban->nama }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $korban->jenis_kelamin }}</td>
                                </tr>

                                <tr>
                                    <th>Umur</th>
                                    <td>{{ $korban->umur }} tahun</td>
                                </tr>

                                <tr>
                                    <th>Kategori</th>
                                    <td>
                                        <span class="badge {{ $korban->kategori === 'Anak' ? 'bg-warning' : 'bg-info' }}">
                                            {{ $korban->kategori }}
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $korban->alamat ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>{{ $korban->created_at?->format('d M Y') ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Terakhir Diupdate</th>
                                    <td>{{ $korban->updated_at?->format('d M Y') ?? '-' }}</td>
                                </tr>
                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
