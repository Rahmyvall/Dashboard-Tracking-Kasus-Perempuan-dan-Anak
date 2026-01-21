@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('wilayah.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('wilayah.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- PROVINSI --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Provinsi</label>
                            <input type="text" name="provinsi"
                                class="form-control @error('provinsi') is-invalid @enderror" value="{{ old('provinsi') }}"
                                placeholder="Contoh: Jawa Barat" required>
                            @error('provinsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KABUPATEN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kabupaten / Kota</label>
                            <input type="text" name="kabupaten"
                                class="form-control @error('kabupaten') is-invalid @enderror" value="{{ old('kabupaten') }}"
                                placeholder="Contoh: Kabupaten Bandung" required>
                            @error('kabupaten')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KECAMATAN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kecamatan</label>
                            <input type="text" name="kecamatan"
                                class="form-control @error('kecamatan') is-invalid @enderror" value="{{ old('kecamatan') }}"
                                placeholder="Contoh: Cileunyi" required>
                            @error('kecamatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DESA --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Desa / Kelurahan</label>
                            <input type="text" name="desa" class="form-control @error('desa') is-invalid @enderror"
                                value="{{ old('desa') }}" placeholder="Contoh: Desa Cibiru Wetan" required>
                            @error('desa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Simpan Wilayah
                        </button>

                        <a href="{{ route('wilayah.index') }}" class="btn btn-light">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
