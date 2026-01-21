@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between mb-4">
            <h2>{{ $title }}</h2>

            <div>
                {{-- Print seluruh data --}}
                <a href="{{ route('timeline-kasus.print') }}" target="_blank" class="btn btn-success">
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

                {{-- SEARCH (opsional) --}}
                <form method="GET" action="{{ route('timeline-kasus.index') }}" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari keterangan / tanggal / id...">
                    </div>
                    <div class="col-md-3">
                        <select name="kasus_id" class="form-control">
                            <option value="">-- Filter Kasus --</option>
                            @foreach ($listKasus as $k)
                                <option value="{{ $k->id }}" {{ request('kasus_id') == $k->id ? 'selected' : '' }}>
                                    Kasus #{{ $k->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-secondary w-100">
                            <i class="fe fe-search"></i> Cari
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('timeline-kasus.index') }}" class="btn btn-light w-100">
                            Reset
                        </a>
                    </div>
                </form>

                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Kasus</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th class="text-center" width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($timeline as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                {{-- Kasus --}}
                                <td>
                                    {{ $row->kasus->nomor_kasus ?? '-' }}
                                </td>

                                <td>
                                    {{ $row->status_id }}
                                </td>

                                {{-- Keterangan --}}
                                <td>{{ $row->keterangan }}</td>

                                {{-- Tanggal --}}
                                <td>{{ $row->tanggal }}</td>

                                {{-- User --}}
                                <td>
                                    {{ $row->user_id }}
                                    {{-- contoh kalau mau nama user:
                                    <br><small class="text-muted">{{ $row->user->name ?? '' }}</small>
                                    --}}
                                </td>

                                {{-- ACTION BUTTON --}}
                                <td class="text-center">
                                    {{-- DETAIL --}}
                                    <a href="{{ route('timeline-kasus.show', $row->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fe fe-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('timeline-kasus.edit', $row->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('timeline-kasus.destroy', $row->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus timeline ini?')">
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
                                <td colspan="7" class="text-center text-muted">Data timeline belum ada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- pagination --}}
                {{ $timeline->links() }}
            </div>
        </div>
    </div>
@endsection
