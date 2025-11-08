<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    function index() {
        $data = Aktivitas::latest()->get();
        return view('aktivitas.index', compact('data'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama_aktivitas' => 'required|string|max:225',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
        ]);

            $aktivitas = new \App\Models\Aktivitas();
            $aktivitas->nama_aktivitas = $request->nama_aktivitas;
            $aktivitas->deskripsi = $request->deskripsi;
            $aktivitas->tanggal = $request->tanggal;
            $aktivitas->status = 1;
            $aktivitas->save();

            return redirect()->route('aktivitas.index')
                            ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrfail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }
     public function update(Request $request, $id)
     {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:225',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|boolean',
        ]);

        $aktivitas = Aktivitas::findOrfail($id);
        $aktivitas->update($request->all());

        return redirect()->route('aktivitas.index')->with('succes', 'Aktivitas berhasil diupdate.');
     }
     public function show($id)
{
    $aktivitas = Aktivitas::findOrFail($id);
    return view('aktivitas.edit', compact('aktivitas'));
}

     public function destroy($id)
     {
        $aktivitas = Aktivitas::FindOrfail($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')->with('succes', 'Aktivitas berhasil dihapus.');
     }
}
