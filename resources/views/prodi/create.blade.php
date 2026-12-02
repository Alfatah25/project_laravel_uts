@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Tambah Program Studi</h5></div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prodi.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Prodi</label>
                    <input type="text" name="kode_prodi" value="{{ old('kode_prodi') }}" class="form-control" placeholder="Contoh: TI" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Program Studi</label>
                    <input type="text" name="nama_prodi" value="{{ old('nama_prodi') }}" class="form-control" placeholder="Contoh: Teknik Informatika" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Fakultas</label>
                    <input type="text" name="fakultas" value="{{ old('fakultas') }}" class="form-control" placeholder="Contoh: Ilmu Komputer" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Jenjang</label>
                    <select name="jenjang" class="form-control" required>
                        <option value="D3" {{ old('jenjang') == 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="S1" {{ old('jenjang', 'S1') == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Akreditasi</label>
                    <select name="akreditasi" class="form-control" required>
                        <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                        <option value="Baik Sekali" {{ old('akreditasi') == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option>
                        <option value="Baik" {{ old('akreditasi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
