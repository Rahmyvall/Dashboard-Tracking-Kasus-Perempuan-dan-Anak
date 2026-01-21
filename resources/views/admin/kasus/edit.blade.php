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
                                Kasus
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('kasus.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    {{-- CARD --}}
                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('kasus.update', $kasus->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    {{-- NOMOR KASUS --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nomor Kasus</label>
                                        <input type="text" name="nomor_kasus"
                                            class="form-control @error('nomor_kasus') is-invalid @enderror"
                                            value="{{ old('nomor_kasus', $kasus->nomor_kasus) }}" required>
                                        @error('nomor_kasus')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- TANGGAL LAPOR --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Tanggal Lapor</label>
                                        <input type="date" name="tanggal_lapor"
                                            class="form-control @error('tanggal_lapor') is-invalid @enderror"
                                            value="{{ old('tanggal_lapor', \Carbon\Carbon::parse($kasus->tanggal_lapor)->format('Y-m-d')) }}"
                                            required>
                                        @error('tanggal_lapor')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    {{-- WILAYAH --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Wilayah</label>
                                        <select name="wilayah_id"
                                            class="form-control @error('wilayah_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Wilayah --</option>
                                            @foreach ($wilayah as $w)
                                                <option value="{{ $w->id }}"
                                                    {{ old('wilayah_id', $kasus->wilayah_id) == $w->id ? 'selected' : '' }}>
                                                    {{ $w->provinsi }} / {{ $w->kabupaten }} / {{ $w->kecamatan }} /
                                                    {{ $w->desa }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('wilayah_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- JENIS KEKERASAN --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Jenis Kekerasan</label>
                                        <select name="jenis_kekerasan_id"
                                            class="form-control @error('jenis_kekerasan_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Jenis Kekerasan --</option>
                                            @foreach ($jenisKekerasan as $jenis)
                                                <option value="{{ $jenis->id }}"
                                                    {{ old('jenis_kekerasan_id', $kasus->jenis_kekerasan_id) == $jenis->id ? 'selected' : '' }}>
                                                    {{ $jenis->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('jenis_kekerasan_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- STATUS --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <select name="status_id"
                                            class="form-control @error('status_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Status --</option>
                                            @foreach ($statusKasus as $status)
                                                <option value="{{ $status->id }}"
                                                    {{ old('status_id', $kasus->status_id) == $status->id ? 'selected' : '' }}>
                                                    {{ $status->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('status_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- CREATED BY --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Dibuat Oleh</label>
                                        <select name="created_by"
                                            class="form-control @error('created_by') is-invalid @enderror" required>
                                            <option value="">-- Pilih User --</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('created_by', $kasus->created_by) == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('created_by')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- DESKRIPSI --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-semibold">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4"
                                            placeholder="Deskripsi kasus...">{{ old('deskripsi', $kasus->deskripsi) }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- ACTION BUTTON --}}
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fe fe-save"></i> Simpan Perubahan
                                    </button>

                                    <a href="{{ route('kasus.index') }}" class="btn btn-light">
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
