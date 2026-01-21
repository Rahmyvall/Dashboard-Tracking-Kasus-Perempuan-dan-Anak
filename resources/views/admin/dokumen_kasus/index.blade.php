@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>
            <a href="{{ route('dokumen-kasus.create') }}" class="btn btn-primary">
                Tambah Dokumen
            </a>
        </div>

        <!-- FLASH MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TABLE DOKUMEN -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Kasus ID</th>
                            <th>Nama File</th>
                            <th>Path</th>
                            <th>Uploaded At</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dokumen as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kasus_id }}</td>
                                <td>{{ $item->nama_file }}</td>
                                <td class="text-break">{{ $item->path }}</td>
                                <td>
                                    {{ $item->uploaded_at ? \Carbon\Carbon::parse($item->uploaded_at)->format('d-m-Y H:i') : '-' }}
                                </td>

                                <!-- ACTION -->
                                <td class="text-center">
                                    <a href="{{ route('dokumen-kasus.show', $item->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    <a href="{{ route('dokumen-kasus.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    {{-- Optional: link download/view jika file ada di storage public --}}
                                    @if (!empty($item->path))
                                        <a href="{{ asset('storage/' . $item->path) }}" target="_blank"
                                            class="btn btn-sm btn-outline-secondary" title="Lihat File">
                                            <i class="fe fe-file"></i>
                                        </a>
                                    @endif

                                    <form action="{{ route('dokumen-kasus.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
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
                                    Data dokumen kasus belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- PAGINATION -->
                {{ $dokumen->links() }}

            </div>
        </div>

    </div>
@endsection
