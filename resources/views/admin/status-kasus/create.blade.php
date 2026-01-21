@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">{{ $title }}</h2>

            <a href="{{ route('status-kasus.index') }}" class="btn btn-outline-secondary">
                <i class="fe fe-arrow-left"></i> Back
            </a>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('status-kasus.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- NAMA STATUS --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Nama Status</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}" placeholder="Contoh: Diproses" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- URUTAN OTOMATIS --}}
                        {{-- Tidak perlu input, model akan mengisi otomatis --}}
                        <input type="hidden" name="urutan" value="">

                    </div>

                    {{-- ACTION BUTTON --}}
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Simpan Status Kasus
                        </button>

                        <a href="{{ route('status-kasus.index') }}" class="btn btn-light">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
