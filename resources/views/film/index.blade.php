@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Jadwal Tayang Film</h5>
        <div>
            <a href="{{ route('film.trash') }}" class="btn btn-outline-danger btn-sm me-1">Trash (Arsip)</a>
            <a href="{{ route('film.create') }}" class="btn btn-primary btn-sm">+ Tambah Film</a>
        </div>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter Bioskop -->
        <form action="{{ route('film.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="keyword" class="form-control" placeholder="Cari Judul atau Kode Film..." value="{{ $keyword }}">
            </div>
            <div class="col-md-4">
                <select name="bioskop_id" class="form-select">
                    <option value="">-- Semua Bioskop --</option>
                    @foreach($bioskops as $b)
                        <option value="{{ $b->id }}" {{ $bioskop_id == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_bioskop }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter / Cari</button>
                <a href="{{ route('film.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- Tabel Data Film -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul Film</th>
                        <th>Bioskop</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Rating</th>
                        <th>Harga Tiket</th>
                        <th>Jam Tayang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($films as $index => $film)
                    <tr>
                        <td>{{ $films->firstItem() + $index }}</td>
                        <td><strong>{{ $film->kode_film }}</strong></td>
                        <td>
                            {{ $film->judul_film }}<br>
                            <small class="text-muted">Sutradara: {{ $film->sutradara }}</small>
                        </td>
                        <td><span class="badge bg-primary">{{ $film->bioskop->nama_bioskop }}</span></td>
                        <td>{{ $film->genre }}</td>
                        <td>{{ $film->durasi_menit }} Menit</td>
                        <td><span class="badge bg-warning text-dark">{{ $film->rating_usia }}</span></td>
                        <td>Rp {{ number_format($film->harga_tiket, 0, ',', '.') }}</td>
                        <td>{{ $film->jam_tayang }}</td>
                        <td>
                            <a href="{{ route('film.edit', $film->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('film.destroy', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Pindahkan film ini ke Trash?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Data film tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Navigasi Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $films->firstItem() ?? 0 }} - {{ $films->lastItem() ?? 0 }} dari {{ $films->total() }} film
            </small>
            <div>
                {{ $films->links() }}
            </div>
        </div>
    </div>
</div>
@endsection