@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Edit Jadwal Film</h5></div>
    <div class="card-body">
        <form action="{{ route('film.update', $film->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bioskop Penayangan</label>
                    <select name="bioskop_id" class="form-select" required>
                        @foreach($bioskops as $b)
                            <option value="{{ $b->id }}" {{ $film->bioskop_id == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bioskop }} ({{ $b->lokasi_mall }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Film</label>
                    <input type="text" name="kode_film" value="{{ $film->kode_film }}" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Film</label>
                    <input type="text" name="judul_film" value="{{ $film->judul_film }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Genre</label>
                    <input type="text" name="genre" value="{{ $film->genre }}" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sutradara</label>
                    <input type="text" name="sutradara" value="{{ $film->sutradara }}" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Durasi (Menit)</label>
                    <input type="number" name="durasi_menit" value="{{ $film->durasi_menit }}" class="form-control" min="1" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Rating Usia</label>
                    <select name="rating_usia" class="form-select" required>
                        <option value="SU" {{ $film->rating_usia == 'SU' ? 'selected' : '' }}>SU (Semua Umur)</option>
                        <option value="13+" {{ $film->rating_usia == '13+' ? 'selected' : '' }}>13+</option>
                        <option value="17+" {{ $film->rating_usia == '17+' ? 'selected' : '' }}>17+</option>
                        <option value="21+" {{ $film->rating_usia == '21+' ? 'selected' : '' }}>21+</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" value="{{ $film->harga_tiket }}" class="form-control" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Tayang</label>
                    <input type="text" name="jam_tayang" value="{{ $film->jam_tayang }}" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Jadwal</button>
            <a href="{{ route('film.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection