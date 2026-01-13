<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Lokasi::all();
        return view('lokasi.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lokasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
            'alamat' => $request->alamat,
            'kecamatan' => $request->kecamatan,
        ]);
        
        return redirect('/lokasi');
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
    public function edit(string $id)
    {
        $row = Lokasi::findOrFail($id);
        return view('lokasi.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $row = Lokasi::findOrFail($id);
        $row->update([
            'nama_lokasi' => $request->nama_lokasi,
            'alamat' => $request->alamat,
            'kecamatan' => $request->kecamatan,
        ]);

        return redirect('/lokasi');
    }

    public function petugas()
    {
        return $this->hasMany(petugas::class, 'lokasi_id');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Lokasi::findOrFail($id);
        $row->delete();

        return redirect('/lokasi');
    }
}