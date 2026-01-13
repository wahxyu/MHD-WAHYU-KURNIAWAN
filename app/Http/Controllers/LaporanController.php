<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Petugas;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Laporan::with(['lokasi','petugas'])->get();
        return view('laporan.index', compact('rows'));
    }

    public function create()
    {
        $lokasi  = Lokasi::all();
        $petugas = Petugas::all();
        return view('laporan.create', compact('lokasi','petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date',
            'pelapor'    => 'required|string',
            'id_lokasi'  => 'required|exists:lokasi,id_lokasi',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'deskripsi'  => 'required|string',
            'status'     => 'required|in:Dilaporkan,Diproses,Selesai',
        ]);

        Laporan::create($request->all());

        return redirect('/laporan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $row = Laporan::findOrFail($id);
        $lokasi  = Lokasi::all();
        $petugas = Petugas::all();

        return view('laporan.edit', compact('row','lokasi','petugas'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
        'tanggal'    => 'required|date',
        'pelapor'    => 'required|string',
        'id_lokasi'  => 'required|exists:lokasi,id_lokasi',
        'id_petugas' => 'required|exists:petugas,id_petugas',
        'deskripsi'  => 'required|string',
        'status'     => 'required|in:Dilaporkan,Diproses,Selesai',
        ]);

        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'tanggal'    => $request->tanggal,
            'pelapor'    => $request->pelapor,
            'id_lokasi'  => $request->id_lokasi,
            'id_petugas' => $request->id_petugas,
            'deskripsi'  => $request->deskripsi,
            'status'     => $request->status,
    ]);


        return redirect('/laporan');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Laporan::findOrFail($id);
        $row->delete();

        return redirect('/laporan');
    }
}
