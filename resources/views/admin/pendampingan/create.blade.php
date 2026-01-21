@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('pendampingan.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('pendampingan.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal') }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JENIS PENDAMPINGAN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Pendampingan</label>
                            <select name="jenis_pendampingan"
                                class="form-control @error('jenis_pendampingan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Pendampingan --</option>
                                @foreach ($jenisPendampinganList as $jenis)
                                    <option value="{{ $jenis }}"
                                        {{ old('jenis_pendampingan') == $jenis ? 'selected' : '' }}>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_pendampingan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KASUS --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kasus</label>
                            <select name="kasus_id" class="form-control @error('kasus_id') is-invalid @enderror">
                                <option value="">-- Pilih Kasus (opsional) --</option>
                                @isset($kasusList)
                                    @foreach ($kasusList as $kasus)
                                        <option value="{{ $kasus->id }}"
                                            {{ old('kasus_id') == $kasus->id ? 'selected' : '' }}>
                                            Kasus #{{ $kasus->id }}
                                            {{-- kalau ada kolom judul/nomor, bisa tampilkan juga --}}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('kasus_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Jika tidak dipilih, sistem bisa otomatis mengambil kasus terbaru (sesuai controller).
                            </small>
                        </div>

                        {{-- PETUGAS --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Petugas</label>
                            <select name="petugas_id" class="form-control @error('petugas_id') is-invalid @enderror">
                                <option value="">-- Otomatis (user login) --</option>
                                @isset($petugasList)
                                    @foreach ($petugasList as $petugas)
                                        <option value="{{ $petugas->id }}"
                                            {{ old('petugas_id') == $petugas->id ? 'selected' : '' }}>
                                            {{ $petugas->name }} (ID: {{ $petugas->id }})
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('petugas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Jika tidak dipilih, akan otomatis memakai user yang sedang login.
                            </small>
                        </div>

                        {{-- CATATAN --}}
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror"
                                placeholder="Tulis catatan pendampingan (opsional)">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Save Pendampingan
                        </button>

                        <a href="{{ route('pendampingan.index') }}" class="btn btn-light">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
