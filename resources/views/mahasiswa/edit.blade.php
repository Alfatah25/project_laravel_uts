@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Edit Mahasiswa</h5></div>
    <div class="card-body">
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Program Studi</label>
                    <select name="prodi_id" class="form-control" required>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ $mahasiswa->prodi_id == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama_prodi }} ({{ $prodi->jenjang }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>NIM</label>
                    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ $mahasiswa->nama_lengkap }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="Laki-laki" {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ $mahasiswa->tempat_lahir }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ $mahasiswa->tanggal_lahir }}" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" value="{{ $mahasiswa->no_hp }}" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $mahasiswa->email }}" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan" value="{{ $mahasiswa->angkatan }}" class="form-control" required>
                </div>
                <div class="col-12 mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ $mahasiswa->alamat }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection