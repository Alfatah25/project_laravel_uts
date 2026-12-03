<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Bioskop;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $bioskop_id = $request->get('bioskop_id');
        $bioskops = Bioskop::all();

        $query = Film::with('bioskop');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_film', 'LIKE', "%$keyword%")
                  ->orWhere('kode_film', 'LIKE', "%$keyword%");
            });
        }

        if (!empty($bioskop_id)) {
            $query->where('bioskop_id', $bioskop_id);
        }

        $films = $query->orderBy('id', 'desc')->paginate(5)->withQueryString();
        return view('film.index', compact('films', 'bioskops', 'keyword', 'bioskop_id'));
    }

    public function create()
    {
        $bioskops = Bioskop::all();
        return view('film.create', compact('bioskops'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bioskop_id'   => 'required|exists:bioskops,id',
            'kode_film'    => 'required|unique:films,kode_film|max:15',
            'judul_film'   => 'required|max:100',
            'genre'        => 'required|max:50',
            'sutradara'    => 'required|max:100',
            'durasi_menit' => 'required|integer|min:1',
            'rating_usia'  => 'required|in:SU,13+,17+,21+',
            'harga_tiket'  => 'required|integer|min:0',
            'jam_tayang'   => 'required|max:30',
        ]);

        Film::create($validated);
        return redirect()->route('film.index')->with('success', 'Jadwal Film berhasil ditambahkan.');
    }

    public function edit(Film $film)
    {
        $bioskops = Bioskop::all();
        return view('film.edit', compact('film', 'bioskops'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'bioskop_id'   => 'required|exists:bioskops,id',
            'kode_film'    => 'required|max:15|unique:films,kode_film,' . $film->id,
            'judul_film'   => 'required|max:100',
            'genre'        => 'required|max:50',
            'sutradara'    => 'required|max:100',
            'durasi_menit' => 'required|integer|min:1',
            'rating_usia'  => 'required|in:SU,13+,17+,21+',
            'harga_tiket'  => 'required|integer|min:0',
            'jam_tayang'   => 'required|max:30',
        ]);

        $film->update($validated);
        return redirect()->route('film.index')->with('success', 'Jadwal Film berhasil diperbarui.');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('film.index')->with('success', 'Film dipindahkan ke Trash.');
    }

    public function trash()
    {
        $films = Film::with('bioskop')->onlyTrashed()->paginate(5);
        return view('film.trash', compact('films'));
    }

    public function restore($id)
    {
        $film = Film::withTrashed()->findOrFail($id);
        $film->restore();
        return redirect()->route('film.index')->with('success', 'Jadwal Film berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $film = Film::onlyTrashed()->findOrFail($id);
        $film->forceDelete();
        return redirect()->route('film.trash')->with('success', 'Jadwal Film dihapus permanen.');
    }
}