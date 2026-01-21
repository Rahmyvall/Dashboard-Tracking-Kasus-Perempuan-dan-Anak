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
                                Status Kasus
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('status-kasus.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="30%">Nama Status</th>
                                    <td>{{ $status_kasus->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Urutan</th>
                                    <td>{{ $status_kasus->urutan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>
                                        {{ optional($status_kasus->created_at)->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Terakhir Diupdate</th>
                                    <td>
                                        {{ optional($status_kasus->updated_at)->format('d M Y') ?? '-' }}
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
