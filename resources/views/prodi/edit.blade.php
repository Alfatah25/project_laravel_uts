@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Edit Program Studi</h5></div>
    <div class="card-body">
        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Prodi</label>
                <input type="text" name="kode_prodi" value="{{ $prodi->kode_prodi }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" value="{{ $prodi->nama_prodi }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" value="{{ $prodi->fakultas }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenjang</label>
                <select name="jenjang" class="form-select" required>
                    <option value="D3" {{ $prodi->jenjang == 'D3' ? 'selected' : '' }}>D3</option>
                    <option value="S1" {{ $prodi->jenjang == 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ $prodi->jenjang == 'S2' ? 'selected' : '' }}>S2</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Akreditasi</label>
                <input type="text" name="akreditasi" value="{{ $prodi->akreditasi }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection