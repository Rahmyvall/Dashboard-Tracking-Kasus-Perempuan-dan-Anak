@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">

                    {{-- HEADER --}}
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Edit</small><br>
                                Jenis Kekerasan
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('jenis-kekerasan.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('jenis-kekerasan.update', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    {{-- NAMA --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nama Jenis Kekerasan</label>
                                        <input type="text" name="nama"
                                            class="form-control @error('nama') is-invalid @enderror"
                                            value="{{ old('nama', $data->nama) }}" required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- KATEGORI --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kategori</label>
                                        <select name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($kategoriList as $kategori)
                                                <option value="{{ $kategori }}"
                                                    {{ old('kategori', $data->kategori) == $kategori ? 'selected' : '' }}>
                                                    {{ $kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ACTION BUTTON --}}
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Simpan Perubahan
                                    </button>

                                    <a href="{{ route('jenis-kekerasan.index') }}" class="btn btn-light">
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
