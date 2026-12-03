@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Tambah Data Bioskop</h5></div>
    <div class="card-body">
        <form action="{{ route('bioskop.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode Bioskop</label>
                <input type="text" name="kode_bioskop" value="{{ old('kode_bioskop') }}" class="form-control" placeholder="Contoh: XXI-SKA" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Bioskop</label>
                <input type="text" name="nama_bioskop" value="{{ old('nama_bioskop') }}" class="form-control" placeholder="Contoh: Cinema XXI SKA" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi Mall</label>
                <input type="text" name="lokasi_mall" value="{{ old('lokasi_mall') }}" class="form-control" placeholder="Contoh: Mal SKA Lt. 3" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kota</label>
                <input type="text" name="kota" value="{{ old('kota') }}" class="form-control" placeholder="Contoh: Pekanbaru" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Studio</label>
                <input type="number" name="jumlah_studio" value="{{ old('jumlah_studio') }}" class="form-control" min="1" placeholder="Contoh: 6" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('bioskop.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection