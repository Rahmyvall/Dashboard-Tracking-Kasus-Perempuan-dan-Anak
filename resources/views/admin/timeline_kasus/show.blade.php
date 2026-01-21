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
                                Timeline Kasus
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('timeline-kasus.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- DETAIL CARD --}}
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Kasus ID</th>
                                    <td>{{ $timeline->kasus_id }}</td>
                                </tr>

                                <tr>
                                    <th>Status ID</th>
                                    <td>{{ $timeline->status_id }}</td>
                                </tr>

                                <tr>
                                    <th>Keterangan</th>
                                    <td>{{ $timeline->keterangan ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ optional($timeline->tanggal)->format('d M Y H:i') ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>User ID</th>
                                    <td>{{ $timeline->user_id }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
