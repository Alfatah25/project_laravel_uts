@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Edit Data Bioskop</h5></div>
    <div class="card-body">
        <form action="{{ route('bioskop.update', $bioskop->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Bioskop</label>
                <input type="text" name="kode_bioskop" value="{{ $bioskop->kode_bioskop }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Bioskop</label>
                <input type="text" name="nama_bioskop" value="{{ $bioskop->nama_bioskop }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi Mall</label>
                <input type="text" name="lokasi_mall" value="{{ $bioskop->lokasi_mall }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kota</label>
                <input type="text" name="kota" value="{{ $bioskop->kota }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Studio</label>
                <input type="number" name="jumlah_studio" value="{{ $bioskop->jumlah_studio }}" class="form-control" min="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('bioskop.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection