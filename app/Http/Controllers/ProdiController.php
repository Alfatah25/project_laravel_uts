<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::latest()->get();
        return view('prodi.index', compact('prodis'));
    }

    public function create()
    {
        return view('prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|unique:prodis,kode_prodi|max:10',
            'nama_prodi' => 'required|max:100',
            'fakultas'   => 'required|max:100',
            'jenjang'    => 'required|in:D3,S1,S2',
            'akreditasi' => 'required|max:20',
        ]);

        Prodi::create($validated);
        return redirect()->route('prodi.index')->with('success', 'Data Prodi berhasil ditambahkan.');
    }

    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|max:10|unique:prodis,kode_prodi,' . $prodi->id,
            'nama_prodi' => 'required|max:100',
            'fakultas'   => 'required|max:100',
            'jenjang'    => 'required|in:D3,S1,S2',
            'akreditasi' => 'required|max:20',
        ]);

        $prodi->update($validated);
        return redirect()->route('prodi.index')->with('success', 'Data Prodi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();
        return redirect()->route('prodi.index')->with('success', 'Data Prodi berhasil dihapus.');
    }
}