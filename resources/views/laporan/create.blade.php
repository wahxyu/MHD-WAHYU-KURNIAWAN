@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Laporan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('laporan') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-bold">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                </div>
                <div class="mb-3">
                    <label for="pelapor" class="form-label fw-bold">Pelapor</label>
                    <input type="text" class="form-control" name="pelapor" id="pelapor" required>
                </div>
                <div class="mb-3">
                    <label for="id_lokasi" class="form-label fw-bold">Lokasi</label>
                    <select name="id_lokasi" id="id_lokasi" class="form-control" required>
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach ($lokasi as $l)
                        <option value="{{ $l->id_lokasi }}">
                            {{ $l->nama_lokasi }} - {{ $l->alamat }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="mb-3">
                    <label for="id_petugas" class="form-label fw-bold">Petugas</label>
                    <select name="id_petugas"  id="id_petugas" class="form-control" required>
                    <option value="">-- Pilih Petugas --</option>
                    @foreach ($petugas as $l)
                        <option value="{{ $l->id_petugas }}">
                            {{ $l->nama_petugas }} - {{ $l->no_hp }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                    <input type="text" class="form-control" name="deskripsi" id="deskripsi" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label fw-bold">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Dilaporkan">Dilaporkan</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                        </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection