@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>
            <a href="{{ route('wilayah.create') }}" class="btn btn-primary">
                Tambah Wilayah
            </a>
        </div>

        <!-- FLASH MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TABLE WILAYAH -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Provinsi</th>
                            <th>Kabupaten / Kota</th>
                            <th>Kecamatan</th>
                            <th>Desa / Kelurahan</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($wilayah as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->provinsi }}</td>
                                <td>{{ $item->kabupaten }}</td>
                                <td>{{ $item->kecamatan }}</td>
                                <td>{{ $item->desa }}</td>

                                <!-- ACTION -->
                                <td class="text-center">
                                    <a href="{{ route('wilayah.show', $item->id) }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    <a href="{{ route('wilayah.edit', $item->id) }}" class="btn btn-sm btn-outline-warning"
                                        title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    <form action="{{ route('wilayah.destroy', $item->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data wilayah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fe fe-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data wilayah belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- PAGINATION -->
                {{ $wilayah->links() }}

            </div>
        </div>

    </div>
@endsection
