@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Lokasi Kebakaran</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('lokasi') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama_lokasi" class="form-label fw-bold">Nama Lokasi</label>
                    <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label fw-bold">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" required>
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                    <input type="text" class="form-control" name="kecamatan" id="kecamatan" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection