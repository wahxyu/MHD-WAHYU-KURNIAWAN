@extends('layouts.dashboard')

@section('content')
    <h2>Edit Lokasi Kebakaran</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('lokasi/' . $row->id_lokasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_lokasi" class="form-label fw-bold">Nama Lokasi</label>
                    <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" value="{{ $row->nama_lokasi}}">
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label fw-bold">alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" value="{{ $row->alamat}}">
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                    <input type="text" class="form-control" name="kecamatan" id="kecamatan" value="{{ $row->kecamatan}}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
            
        </div>
    </div>
@endsection