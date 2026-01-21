@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>

            <div>
                {{-- Tambah Pelaku --}}
                <a href="{{ route('pelaku.create') }}" class="btn btn-primary me-2">
                    <i class="fe fe-plus"></i> Tambah Pelaku
                </a>

                {{-- Print seluruh data --}}
                <a href="{{ route('pelaku.print') }}" target="_blank" class="btn btn-success">
                    <i class="fe fe-printer"></i> Print
                </a>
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
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Umur</th>
                            <th>Hubungan Dengan Korban</th>
                            <th>Kasus ID</th>
                            <th class="text-center" width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tableData as $pelaku)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pelaku->nama }}</td>
                                <td>{{ $pelaku->jenis_kelamin }}</td>
                                <td>{{ $pelaku->umur }}</td>
                                <td>{{ $pelaku->hubungan_dengan_korban }}</td>
                                <td>{{ $pelaku->kasus_id }}</td>

                                {{-- ACTION BUTTON --}}
                                <td class="text-center">
                                    {{-- DETAIL --}}
                                    <a href="{{ route('pelaku.show', $pelaku->id) }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('pelaku.edit', $pelaku->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('pelaku.destroy', $pelaku->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelaku ini?')">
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

                {{ $tableData->links() }}
            </div>
        </div>
    </div>
@endsection
