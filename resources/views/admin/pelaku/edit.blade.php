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
                                Pelaku
                            </h2>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('pelaku.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-body">

                            <form action="{{ route('pelaku.update', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control"
                                        value="{{ old('nama', $data->nama) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        @foreach ($jenisKelaminList as $gender)
                                            <option value="{{ $gender }}"
                                                {{ $data->jenis_kelamin == $gender ? 'selected' : '' }}>
                                                {{ $gender }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Umur</label>
                                    <input type="number" name="umur" class="form-control"
                                        value="{{ old('umur', $data->umur) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Hubungan Dengan Korban</label>
                                    <input type="text" name="hubungan_dengan_korban" class="form-control"
                                        value="{{ old('hubungan_dengan_korban', $data->hubungan_dengan_korban) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Kasus ID</label>
                                    <input type="number" name="kasus_id" class="form-control"
                                        value="{{ old('kasus_id', $data->kasus_id) }}" required>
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
