@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-danger text-white">
        <h5 class="mb-0">Trash / Arsip Film Turun Layar</h5>
        <a href="{{ route('film.index') }}" class="btn btn-light btn-sm">Kembali ke Jadwal Aktif</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode Film</th>
                    <th>Judul Film</th>
                    <th>Bioskop</th>
                    <th>Waktu Dihapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($films as $index => $film)
                <tr>
                    <td>{{ $films->firstItem() + $index }}</td>
                    <td><strong>{{ $film->kode_film }}</strong></td>
                    <td>{{ $film->judul_film }}</td>
                    <td>{{ $film->bioskop->nama_bioskop ?? '-' }}</td>
                    <td>{{ $film->deleted_at->format('d M Y, H:i') }}</td>
                    <td>
                        <a href="{{ route('film.restore', $film->id) }}" class="btn btn-success btn-sm">Restore</a>
                        <form action="{{ route('film.forceDelete', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen dari database? Data tidak dapat dikembalikan!')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada data film di dalam Trash.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $films->links() }}
        </div>
    </div>
</div>
@endsection