@extends('layouts.dashboard')

@section('content')

    <h2>Laporan Kebakaran</h2>

    <a href="{{ url('laporan/create') }}" class="btn btn-primary mb-3">Tambah Data Laporan Kebakaran</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Lokasi</th>
                <th>Petugas</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->tanggal }}</td>
                    <td>{{ $row->pelapor }}</td>
                    <td>
                        {{ $row->lokasi->nama_lokasi ?? '-' }} <br>
                        <small>
                            {{ $row->lokasi->alamat ?? '-' }} - {{ $row->lokasi->kecamatan ?? '-' }}
                        </small>
                    </td>
                    <td>
                        {{ $row->petugas->nama_petugas ?? '-' }} <br>
                        <small>
                            {{ $row->petugas->jabatan ?? '-' }} - {{ $row->petugas->no_hp ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $row->deskripsi }}</td>
                    <td>{{ $row->status }}</td>
                    <td>
                        <a href="{{ url('laporan/' . $row->id_laporan . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('laporan/' . $row->id_laporan) }}" method="POST" class="d-inline">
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