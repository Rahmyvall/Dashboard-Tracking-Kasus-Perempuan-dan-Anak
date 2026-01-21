@extends('layouts.app')

@section('content')
    {{-- STYLE KHUSUS PRINT --}}
    <style>
        @media print {

            .no-print,
            button {
                display: none !important;
            }

            body {
                background: #fff !important;
                font-size: 12px;
                color: #000;
            }

            .card,
            .shadow {
                box-shadow: none !important;
                border: none !important;
            }

            @page {
                size: A4;
                margin: 20mm;
            }

            h2 {
                font-size: 18px;
            }

            table {
                width: 100%;
                border-collapse: collapse !important;
            }

            table th,
            table td {
                border: 1px solid #000 !important;
                padding: 6px;
                font-size: 11px;
            }

            table thead {
                background-color: #f2f2f2 !important;
            }

            tr {
                page-break-inside: avoid;
            }

            .print-footer {
                margin-top: 30px;
                font-size: 11px;
                text-align: right;
            }
        }
    </style>

    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    {{-- HEADER WEB --}}
                    <div class="row align-items-center mb-4 no-print">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Laporan</small><br>
                                Data Pelaku
                            </h2>
                        </div>
                        <div class="col-auto">
                            <button onclick="window.print()" class="btn btn-secondary">
                                <i class="fe fe-printer"></i> Print
                            </button>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-body p-4">

                            {{-- HEADER PRINT --}}
                            <div class="text-center mb-4">
                                <h2 class="mb-1 text-uppercase">Laporan Data Pelaku</h2>
                                <p class="text-muted mb-2">
                                    Dicetak pada: {{ now()->format('d M Y') }}
                                </p>
                                <hr>
                            </div>

                            {{-- TABEL PELAKU FULL WIDTH --}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0">
                                    <thead class="text-center table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Umur</th>
                                            <th>Hubungan Dengan Korban</th>
                                            <th>Kasus ID</th>
                                            <th width="15%">Tanggal Dibuat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pelakuList as $pelaku)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $pelaku->nama }}</td>
                                                <td>{{ $pelaku->jenis_kelamin }}</td>
                                                <td>{{ $pelaku->umur }}</td>
                                                <td>{{ $pelaku->hubungan_dengan_korban }}</td>
                                                <td>{{ $pelaku->kasus_id }}</td>
                                                <td class="text-center">
                                                    {{ optional($pelaku->created_at)->format('d-m-Y') ?? '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- FOOTER PRINT --}}
                            <div class="print-footer">
                                Total Pelaku: <strong>{{ $pelakuList->count() }}</strong>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
