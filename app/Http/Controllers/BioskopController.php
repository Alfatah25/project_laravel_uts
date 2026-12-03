<?php

namespace App\Http\Controllers;

use App\Models\Bioskop;
use Illuminate\Http\Request;

class BioskopController extends Controller
{
    public function index()
    {
        $bioskops = Bioskop::orderBy('id', 'desc')->get();
        return view('bioskop.index', compact('bioskops'));
    }

    public function create()
    {
        return view('bioskop.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_bioskop'  => 'required|unique:bioskops,kode_bioskop|max:15',
            'nama_bioskop'  => 'required|max:100',
            'lokasi_mall'   => 'required|max:100',
            'kota'          => 'required|max:50',
            'jumlah_studio' => 'required|integer|min:1',
        ]);

        Bioskop::create($validated);
        return redirect()->route('bioskop.index')->with('success', 'Data Bioskop berhasil ditambahkan.');
    }

    public function edit(Bioskop $bioskop)
    {
        return view('bioskop.edit', compact('bioskop'));
    }

    public function update(Request $request, Bioskop $bioskop)
    {
        $validated = $request->validate([
            'kode_bioskop'  => 'required|max:15|unique:bioskops,kode_bioskop,' . $bioskop->id,
            'nama_bioskop'  => 'required|max:100',
            'lokasi_mall'   => 'required|max:100',
            'kota'          => 'required|max:50',
            'jumlah_studio' => 'required|integer|min:1',
        ]);

        $bioskop->update($validated);
        return redirect()->route('bioskop.index')->with('success', 'Data Bioskop berhasil diperbarui.');
    }

    public function destroy(Bioskop $bioskop)
    {
        $bioskop->delete();
        return redirect()->route('bioskop.index')->with('success', 'Data Bioskop berhasil dihapus.');
    }
}