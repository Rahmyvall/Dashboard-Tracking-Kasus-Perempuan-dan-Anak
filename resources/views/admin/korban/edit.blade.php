@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-12">

                    {{-- HEADER --}}
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Edit</small><br>
                                Korban
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('kasus.show', $korban->kasus_id) }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('korban.update', $korban->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    {{-- NOMOR KASUS (READONLY) --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nomor Kasus</label>
                                        <input type="text" class="form-control"
                                            value="{{ $korban->kasus->nomor_kasus ?? '-' }}" readonly>
                                    </div>

                                    {{-- NAMA --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nama Korban</label>
                                        <input type="text" name="nama"
                                            class="form-control @error('nama') is-invalid @enderror"
                                            value="{{ old('nama', $korban->nama) }}" required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- JENIS KELAMIN --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                                        <select name="jenis_kelamin"
                                            class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Perempuan"
                                                {{ old('jenis_kelamin', $korban->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                                Perempuan
                                            </option>
                                            <option value="Laki-laki"
                                                {{ old('jenis_kelamin', $korban->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                                Laki-laki
                                            </option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- UMUR --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Umur</label>
                                        <input type="number" name="umur"
                                            class="form-control @error('umur') is-invalid @enderror"
                                            value="{{ old('umur', $korban->umur) }}" min="0" required>
                                        @error('umur')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- KATEGORI (AUTO, READONLY) --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kategori</label>
                                        <input type="text" class="form-control" value="{{ $korban->kategori }}"
                                            readonly>
                                    </div>

                                    {{-- ALAMAT --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-semibold">Alamat</label>
                                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $korban->alamat) }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ACTION --}}
                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Simpan Perubahan
                                    </button>

                                    <a href="{{ route('kasus.show', $korban->kasus_id) }}" class="btn btn-light">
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
