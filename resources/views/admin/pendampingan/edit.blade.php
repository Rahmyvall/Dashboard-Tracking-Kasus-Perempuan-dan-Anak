@extends('layouts.app')

@section('content')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content">
                <div class="col-12">

                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <h2 class="h5 page-title">
                                <small class="text-muted text-uppercase">Edit</small><br>
                                Pendampingan
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('pendampingan.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('pendampingan.update', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                {{-- TANGGAL --}}
                                <div class="form-group mb-3">
                                    <label>Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control"
                                        value="{{ old('tanggal', optional($data->tanggal)->format('Y-m-d')) }}" required>
                                </div>

                                {{-- JENIS PENDAMPINGAN --}}
                                <div class="form-group mb-3">
                                    <label>Jenis Pendampingan</label>
                                    <select name="jenis_pendampingan" class="form-control" required>
                                        @foreach ($jenisPendampinganList as $jenis)
                                            <option value="{{ $jenis }}"
                                                {{ $data->jenis_pendampingan == $jenis ? 'selected' : '' }}>
                                                {{ $jenis }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- KASUS --}}
                                <div class="form-group mb-3">
                                    <label>Kasus</label>
                                    <select name="kasus_id" class="form-control" required>
                                        @foreach ($kasusList as $kasus)
                                            <option value="{{ $kasus->id }}"
                                                {{ $data->kasus_id == $kasus->id ? 'selected' : '' }}>
                                                Kasus #{{ $kasus->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- PETUGAS --}}
                                <div class="form-group mb-3">
                                    <label>Petugas</label>
                                    <select name="petugas_id" class="form-control" required>
                                        @foreach ($petugasList as $petugas)
                                            <option value="{{ $petugas->id }}"
                                                {{ $data->petugas_id == $petugas->id ? 'selected' : '' }}>
                                                {{ $petugas->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- CATATAN --}}
                                <div class="form-group mb-3">
                                    <label>Catatan</label>
                                    <textarea name="catatan" rows="4" class="form-control">{{ old('catatan', $data->catatan) }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Simpan Perubahan
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
