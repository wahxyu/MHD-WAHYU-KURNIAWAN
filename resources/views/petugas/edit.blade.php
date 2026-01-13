@extends('layouts.dashboard')

@section('content')
    <h2>PETUGAS SIPK</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('petugas/' . $row->id_petugas) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_petugas" class="form-label fw-bold">Nama Petugas</label>
                    <input type="text" class="form-control" name="nama_petugas" id="nama_petugas" value="{{ $row->nama_petugas}}">
                </div>
                <div class="mb-3">
                    <label for="jabatan" class="form-label fw-bold">Jabatan</label>
                    <input type="text" class="form-control" name="jabatan" id="jabatan" value="{{ $row->jabatan}}">
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-bold">NO HP</label>
                    <input type="text" class="form-control" name="no_hp" id="no_hp" value="{{ $row->no_hp}}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
            
        </div>
    </div>
@endsection