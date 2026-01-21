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
                                Timeline Kasus
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('timeline-kasus.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('timeline-kasus.update', $timeline->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                {{-- KASUS --}}
                                <div class="form-group mb-3">
                                    <label>Kasus</label>
                                    <select name="kasus_id" class="form-control @error('kasus_id') is-invalid @enderror"
                                        required>
                                        <option value="">-- Pilih Kasus --</option>
                                        @foreach ($listKasus as $k)
                                            <option value="{{ $k->id }}"
                                                {{ old('kasus_id', $timeline->kasus_id) == $k->id ? 'selected' : '' }}>
                                                Kasus #{{ $k->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kasus_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- STATUS --}}
                                <div class="form-group mb-3">
                                    <label>Status</label>
                                    <select name="status_id" class="form-control @error('status_id') is-invalid @enderror"
                                        required>
                                        <option value="">-- Pilih Status --</option>
                                        @foreach ($listStatus as $s)
                                            <option value="{{ $s->id }}"
                                                {{ old('status_id', $timeline->status_id) == $s->id ? 'selected' : '' }}>
                                                Status #{{ $s->id }}
                                                {{-- kalau ada nama status:
                                                - {{ $s->nama_status ?? '' }}
                                                --}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- KETERANGAN --}}
                                <div class="form-group mb-3">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" rows="4" class="form-control @error('keterangan') is-invalid @enderror"
                                        placeholder="Tulis keterangan (opsional)">{{ old('keterangan', $timeline->keterangan) }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- TANGGAL (OPSIONAL) --}}
                                <div class="form-group mb-3">
                                    <label>Tanggal (Opsional)</label>
                                    <input type="datetime-local" name="tanggal"
                                        class="form-control @error('tanggal') is-invalid @enderror"
                                        value="{{ old('tanggal', optional($timeline->tanggal)->format('Y-m-d\TH:i')) }}">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah tanggal.</small>
                                    @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
