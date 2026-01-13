@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Petugas SIPK</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('petugas') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama_petugas" class="form-label fw-bold">Nama Pemadam</label>
                    <input type="text" class="form-control" name="nama_petugas" id="nama_petugas" required>
                </div>
                <div class="mb-3">
                    <label for="jabatan" class="form-label fw-bold">Jabatan</label>
                    <input type="text" class="form-control" name="jabatan" id="jabatan" required>
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-bold">NO HP</label>
                    <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection