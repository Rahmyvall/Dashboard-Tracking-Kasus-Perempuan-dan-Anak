@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('pelaku.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('pelaku.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- NAMA --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                @foreach ($jenisKelaminList as $gender)
                                    <option value="{{ $gender }}"
                                        {{ old('jenis_kelamin') == $gender ? 'selected' : '' }}>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- UMUR --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Umur</label>
                            <input type="number" name="umur" class="form-control @error('umur') is-invalid @enderror"
                                value="{{ old('umur') }}" required>
                            @error('umur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- HUBUNGAN DENGAN KORBAN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Hubungan Dengan Korban</label>
                            <input type="text" name="hubungan_dengan_korban"
                                class="form-control @error('hubungan_dengan_korban') is-invalid @enderror"
                                value="{{ old('hubungan_dengan_korban') }}" required>
                            @error('hubungan_dengan_korban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Save Pelaku
                        </button>

                        <a href="{{ route('pelaku.index') }}" class="btn btn-light">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
