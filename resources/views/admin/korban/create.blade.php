@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('korban.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('korban.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- KASUS --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nomor Kasus</label>
                            <select name="kasus_id" class="form-control @error('kasus_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kasus --</option>
                                @foreach ($kasus as $k)
                                    <option value="{{ $k->id }}" {{ old('kasus_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nomor_kasus }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kasus_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NAMA KORBAN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Korban</label>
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
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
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
                            <input type="number" name="umur" class="form-control @error('umur') is-invalid @enderror"
                                value="{{ old('umur') }}" min="0" required>
                            @error('umur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3"
                                placeholder="Alamat korban...">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Simpan Korban
                        </button>

                        <a href="{{ route('korban.index') }}" class="btn btn-light">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
