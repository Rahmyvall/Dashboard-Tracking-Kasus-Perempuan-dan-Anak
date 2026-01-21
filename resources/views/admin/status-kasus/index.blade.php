@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>
            <a href="{{ route('status-kasus.create') }}" class="btn btn-primary">
                Tambah Status Kasus
            </a>
        </div>

        <!-- FLASH MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TABLE STATUS KASUS -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Status</th>
                            <th width="120">Urutan</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($status_kasus as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->urutan }}</td>

                                <!-- ACTION -->
                                <td class="text-center">
                                    <a href="{{ route('status-kasus.show', $item->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    <a href="{{ route('status-kasus.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    <form action="{{ route('status-kasus.destroy', $item->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus status kasus ini?')">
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
                                <td colspan="4" class="text-center text-muted">
                                    Data status kasus belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- PAGINATION -->
                {{ $status_kasus->links() }}

            </div>
        </div>

    </div>
@endsection
