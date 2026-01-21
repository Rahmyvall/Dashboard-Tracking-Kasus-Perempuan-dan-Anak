@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('dokumen-kasus.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('dokumen-kasus.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        {{-- KASUS --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kasus</label>
                            <select name="kasus_id" class="form-control @error('kasus_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kasus --</option>
                                @foreach ($kasus as $k)
                                    <option value="{{ $k->id }}" {{ old('kasus_id') == $k->id ? 'selected' : '' }}>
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
                                class="form-control @error('nama_file') is-invalid @enderror" value="{{ old('nama_file') }}"
                                placeholder="Contoh: Laporan Awal" required>
                            @error('nama_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- FILE --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Upload File</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                required>
                            <small class="text-muted">
                                Maksimal 5MB (PDF, JPG, PNG, DOCX, dll)
                            </small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Simpan Dokumen
                        </button>

                        <a href="{{ route('dokumen-kasus.index') }}" class="btn btn-light">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
