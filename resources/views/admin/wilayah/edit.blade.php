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
                                Wilayah
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('wilayah.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('wilayah.update', $wilayah->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    {{-- PROVINSI --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Provinsi</label>
                                        <input type="text" name="provinsi"
                                            class="form-control @error('provinsi') is-invalid @enderror"
                                            value="{{ old('provinsi', $wilayah->provinsi) }}" required>
                                        @error('provinsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- KABUPATEN --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kabupaten / Kota</label>
                                        <input type="text" name="kabupaten"
                                            class="form-control @error('kabupaten') is-invalid @enderror"
                                            value="{{ old('kabupaten', $wilayah->kabupaten) }}" required>
                                        @error('kabupaten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- KECAMATAN --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Kecamatan</label>
                                        <input type="text" name="kecamatan"
                                            class="form-control @error('kecamatan') is-invalid @enderror"
                                            value="{{ old('kecamatan', $wilayah->kecamatan) }}" required>
                                        @error('kecamatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- DESA --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Desa / Kelurahan</label>
                                        <input type="text" name="desa"
                                            class="form-control @error('desa') is-invalid @enderror"
                                            value="{{ old('desa', $wilayah->desa) }}" required>
                                        @error('desa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ACTION BUTTON --}}
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Simpan Perubahan
                                    </button>

                                    <a href="{{ route('wilayah.index') }}" class="btn btn-light">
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
