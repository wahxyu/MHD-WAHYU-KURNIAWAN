<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Petugas;

use Illuminate\Http\Request;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */

   public function index()
    {
        $rows = Petugas::all();
        return view('petugas.index', compact('rows'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('petugas.create');
    }




    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        Petugas::create([
            'nama_petugas' => $request->nama_petugas,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ]);
        
        return redirect('/petugas');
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
        $row = Petugas::findOrFail($id);
        return view('petugas.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, string $id)
    {
        $row = Petugas::findOrFail($id);
        $row->update([
            'nama_petugas' => $request->nama_petugas,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ]);

        return redirect('/petugas');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = petugas::findOrFail($id);
        $row->delete();

        return redirect('/petugas');
    }
}
