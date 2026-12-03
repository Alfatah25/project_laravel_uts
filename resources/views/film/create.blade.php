@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Tambah Jadwal Film</h5></div>
    <div class="card-body">
        <form action="{{ route('film.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bioskop Penayangan</label>
                    <select name="bioskop_id" class="form-select" required>
                        <option value="">-- Pilih Bioskop --</option>
                        @foreach($bioskops as $b)
                            <option value="{{ $b->id }}" {{ old('bioskop_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bioskop }} ({{ $b->lokasi_mall }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Film</label>
                    <input type="text" name="kode_film" value="{{ old('kode_film') }}" class="form-control" placeholder="Contoh: FLM-07" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Film</label>
                    <input type="text" name="judul_film" value="{{ old('judul_film') }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Genre</label>
                    <input type="text" name="genre" value="{{ old('genre') }}" class="form-control" placeholder="Contoh: Action / Komedi / Horor" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sutradara</label>
                    <input type="text" name="sutradara" value="{{ old('sutradara') }}" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Durasi (Menit)</label>
                    <input type="number" name="durasi_menit" value="{{ old('durasi_menit') }}" class="form-control" min="1" placeholder="120" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Rating Usia</label>
                    <select name="rating_usia" class="form-select" required>
                        <option value="SU" {{ old('rating_usia') == 'SU' ? 'selected' : '' }}>SU (Semua Umur)</option>
                        <option value="13+" {{ old('rating_usia', '13+') == '13+' ? 'selected' : '' }}>13+</option>
                        <option value="17+" {{ old('rating_usia') == '17+' ? 'selected' : '' }}>17+</option>
                        <option value="21+" {{ old('rating_usia') == '21+' ? 'selected' : '' }}>21+</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" value="{{ old('harga_tiket') }}" class="form-control" min="0" placeholder="45000" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Tayang</label>
                    <input type="text" name="jam_tayang" value="{{ old('jam_tayang') }}" class="form-control" placeholder="Contoh: 19:30 WIB" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan Jadwal</button>
            <a href="{{ route('film.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection