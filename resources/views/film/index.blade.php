@extends('layouts.app')

@section('content')
<!-- Kartu Ringkasan Data -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-start border-primary border-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Jadwal Aktif</div>
                    <div class="fs-3 fw-bold text-dark">{{ $films->total() }} Film</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                    <i class="bi bi-camera-reels fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-start border-warning border-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Mitra Bioskop</div>
                    <div class="fs-3 fw-bold text-dark">{{ $bioskops->count() }} Lokasi</div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                    <i class="bi bi-building fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-start border-danger border-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Arsip / Turun Layar</div>
                    <a href="{{ route('film.trash') }}" class="text-decoration-none fw-bold text-danger">
                        Lihat Trash <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                    <i class="bi bi-trash3 fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Utama Jadwal Film -->
<div class="card shadow-sm">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-calendar2-week me-2 text-primary"></i>Daftar Jadwal Tayang Film
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('film.trash') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Trash (Arsip)
            </a>
            <a href="{{ route('film.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Film
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter Bioskop -->
        <form method="GET" action="{{ route('film.index') }}" class="row g-2 mb-4">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="keyword" value="{{ $keyword ?? '' }}" class="form-control border-start-0" placeholder="Cari Judul atau Kode Film...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="bioskop_id" class="form-select">
                    <option value="">-- Semua Bioskop --</option>
                    @foreach($bioskops as $bioskop)
                        <option value="{{ $bioskop->id }}" {{ ($bioskop_id ?? '') == $bioskop->id ? 'selected' : '' }}>
                            {{ $bioskop->nama_bioskop }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('film.index') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode</th>
                        <th>Judul Film</th>
                        <th>Bioskop</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th class="text-center">Rating</th>
                        <th>Harga Tiket</th>
                        <th>Jam Tayang</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($films as $index => $film)
                    <tr>
                        <td class="text-center text-muted">{{ $films->firstItem() + $index }}</td>
                        <td><span class="badge bg-light text-dark border fw-semibold">{{ $film->kode_film }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $film->judul_film }}</div>
                            <small class="text-muted"><i class="bi bi-person-video3 me-1"></i>{{ $film->sutradara }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1">
                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $film->bioskop->nama_bioskop ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $film->genre }}</td>
                        <td><i class="bi bi-hourglass-split text-muted me-1"></i>{{ $film->durasi_menit }} Menit</td>
                        <td class="text-center">
                            @php
                                $ratingColor = match($film->rating_usia) {
                                    'SU' => 'bg-success',
                                    '13+' => 'bg-info text-dark',
                                    '17+' => 'bg-warning text-dark',
                                    '21+' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $ratingColor }}">{{ $film->rating_usia }}</span>
                        </td>
                        <td class="fw-semibold text-success">Rp {{ number_format($film->harga_tiket, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-clock me-1 text-primary"></i>{{ $film->jam_tayang }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('film.edit', $film->id) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('film.destroy', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Pindahkan jadwal film ke Trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="bi bi-film fs-2 d-block mb-2"></i>
                            Data jadwal film tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Navigasi Pagination -->
        <div class="mt-3">
            {{ $films->links() }}
        </div>
    </div>
</div>
@endsection