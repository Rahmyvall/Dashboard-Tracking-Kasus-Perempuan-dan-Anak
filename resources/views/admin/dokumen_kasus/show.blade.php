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
                                Dokumen Kasus
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('dokumen-kasus.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="30%">Kasus ID</th>
                                    <td>{{ $dokumen->kasus_id ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Dokumen</th>
                                    <td>{{ $dokumen->nama_file ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Path</th>
                                    <td class="text-break">{{ $dokumen->path ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Uploaded At</th>
                                    <td>
                                        {{ $dokumen->uploaded_at ? \Carbon\Carbon::parse($dokumen->uploaded_at)->format('d M Y H:i') : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>File</th>
                                    <td>
                                        @if (!empty($dokumen->path))
                                            <a href="{{ asset('storage/' . $dokumen->path) }}" target="_blank"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="fe fe-file"></i> Lihat / Download
                                            </a>
                                        @else
                                            -
                                        @endif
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
