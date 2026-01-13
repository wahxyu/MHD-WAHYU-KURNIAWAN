@extends('layouts.dashboard')

@section('content')

    <h2>Petugas SIPK</h2>

    <a href="{{ url('petugas/create') }}" class="btn btn-primary mb-3">Tambah Data Petugas</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama_petugas</th>
                <th>Jabatan</th>
                <th>NO HP</th>
                 <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->nama_petugas }}</td>
                    <td>{{ $row->jabatan }}</td>
                    <td>{{ $row->no_hp }}</td>
                    <td>
                        <a href="{{ url('petugas/' . $row->id_petugas . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('petugas/' . $row->id_petugas) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
@endsection