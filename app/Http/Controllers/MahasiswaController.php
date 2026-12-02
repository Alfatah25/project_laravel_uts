<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $prodi_id = $request->get('prodi_id');
        $prodis = Prodi::all();

        $query = Mahasiswa::with('prodi');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'LIKE', "%$keyword%")
                  ->orWhere('nim', 'LIKE', "%$keyword%");
            });
        }

        if (!empty($prodi_id)) {
            $query->where('prodi_id', $prodi_id);
        }

        $mahasiswas = $query->orderBy('id', 'desc')->paginate(5)->withQueryString();
        return view('mahasiswa.index', compact('mahasiswas', 'prodis', 'keyword', 'prodi_id'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        return view('mahasiswa.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id'      => 'required|exists:prodis,id',
            'nim'           => 'required|unique:mahasiswas,nim|max:20',
            'nama_lengkap'  => 'required|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'  => 'required|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'no_hp'         => 'required|max:15',
            'email'         => 'required|email|unique:mahasiswas,email',
            'angkatan'      => 'required|digits:4',
        ]);

        Mahasiswa::create($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'prodi_id'      => 'required|exists:prodis,id',
            'nim'           => 'required|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama_lengkap'  => 'required|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'  => 'required|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'no_hp'         => 'required|max:15',
            'email'         => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'angkatan'      => 'required|digits:4',
        ]);

        $mahasiswa->update($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data dipindahkan ke Trash.');
    }

    public function trash()
    {
        $mahasiswas = Mahasiswa::with('prodi')->onlyTrashed()->paginate(5);
        return view('mahasiswa.trash', compact('mahasiswas'));
    }

    public function restore($id)
    {
        $mahasiswa = Mahasiswa::withTrashed()->findOrFail($id);
        $mahasiswa->restore();
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $mahasiswa = Mahasiswa::onlyTrashed()->findOrFail($id);
        $mahasiswa->forceDelete();
        return redirect()->route('mahasiswa.trash')->with('success', 'Data Mahasiswa dihapus permanen.');
    }
}