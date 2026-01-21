@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>
            <a href="{{ route('kasus.create') }}" class="btn btn-primary">
                Tambah Kasus
            </a>
        </div>

        <!-- FLASH MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TABLE KASUS -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nomor Kasus</th>
                            <th>Tanggal Lapor</th>
                            <th>Wilayah</th>
                            <th>Jenis Kekerasan</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kasus as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nomor_kasus }}</td>
                                <td>{{ $item->tanggal_lapor?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    {{ $item->wilayah?->provinsi ?? '-' }},
                                    {{ $item->wilayah?->kabupaten ?? '-' }},
                                    {{ $item->wilayah?->kecamatan ?? '-' }},
                                    {{ $item->wilayah?->desa ?? '-' }}
                                </td>
                                <td>{{ $item->jenisKekerasan?->nama ?? '-' }}</td>
                                <td>{{ $item->status?->nama ?? '-' }}</td>
                                <td>{{ $item->createdBy?->name ?? '-' }}</td>

                                <!-- ACTION -->
                                <td class="text-center">
                                    <a href="{{ route('kasus.show', $item->id) }}" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    <a href="{{ route('kasus.edit', $item->id) }}" class="btn btn-sm btn-outline-warning"
                                        title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    <form action="{{ route('kasus.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kasus ini?')">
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
                                <td colspan="8" class="text-center text-muted">
                                    Data kasus belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- PAGINATION -->
                {{ $kasus->links() }}

            </div>
        </div>

    </div>
@endsection
