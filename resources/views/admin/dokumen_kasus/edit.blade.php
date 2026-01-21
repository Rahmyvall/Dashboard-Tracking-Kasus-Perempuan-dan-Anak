@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content">
                <div class="col-12">

                    {{-- HEADER --}}
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Edit</small><br>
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

                            <form action="{{ route('dokumen-kasus.update', $dokumen->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    {{-- KASUS --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kasus</label>
                                        <select name="kasus_id" class="form-select @error('kasus_id') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Kasus --</option>
                                            @foreach ($kasus as $k)
                                                <option value="{{ $k->id }}"
                                                    {{ old('kasus_id', $dokumen->kasus_id) == $k->id ? 'selected' : '' }}>
                                                    Kasus #{{ $k->id }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kasus_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- NAMA FILE --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nama Dokumen</label>
                                        <input type="text" name="nama_file"
                                            class="form-control @error('nama_file') is-invalid @enderror"
                                            value="{{ old('nama_file', $dokumen->nama_file) }}" required>
                                        @error('nama_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- FILE LAMA --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-semibold">File Saat Ini</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" class="form-control" value="{{ $dokumen->path }}"
                                                readonly>

                                            @if (!empty($dokumen->path))
                                                <a href="{{ asset('storage/' . $dokumen->path) }}" target="_blank"
                                                    class="btn btn-outline-secondary">
                                                    <i class="fe fe-file"></i> Lihat
                                                </a>
                                            @endif
                                        </div>
                                        <small class="text-muted">
                                            Upload file baru jika ingin mengganti.
                                        </small>
                                    </div>

                                    {{-- GANTI FILE (OPTIONAL) --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-semibold">Ganti File (Opsional)</label>
                                        <input type="file" name="file"
                                            class="form-control @error('file') is-invalid @enderror">
                                        @error('file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ACTION BUTTON --}}
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Simpan Perubahan
                                    </button>

                                    <a href="{{ route('dokumen-kasus.index') }}" class="btn btn-light">
                                        Batal
                                    </a>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
