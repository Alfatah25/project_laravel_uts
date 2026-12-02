@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Tambah Program Studi</h5></div>
    <div class="card-body">
        <form action="{{ route('prodi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode Prodi</label>
                <input type="text" name="kode_prodi" class="form-control" placeholder="Contoh: TI" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" placeholder="Contoh: Teknik Informatika" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" class="form-control" placeholder="Contoh: Ilmu Komputer" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenjang</label>
                <select name="jenjang" class="form-select" required>
                    <option value="D3">D3</option>
                    <option value="S1" selected>S1</option>
                    <option value="S2">S2</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Akreditasi</label>
                <input type="text" name="akreditasi" class="form-control" placeholder="Contoh: Baik Sekali / Unggul" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection