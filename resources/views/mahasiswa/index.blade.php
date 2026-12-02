@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mahasiswa</h5>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">+ Tambah Mahasiswa</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Prodi (Relasi)</th>
                    <th>JK</th>
                    <th>TTL</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Angkatan</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswas as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama_lengkap }}</td>
                    <td><span class="badge bg-info text-dark">{{ $mhs->prodi->nama_prodi }}</span></td>
                    <td>{{ $mhs->jenis_kelamin }}</td>
                    <td>{{ $mhs->tempat_lahir }}, {{ $mhs->tanggal_lahir }}</td>
                    <td>{{ $mhs->no_hp }}</td>
                    <td>{{ $mhs->email }}</td>
                    <td>{{ $mhs->angkatan }}</td>
                    <td>{{ $mhs->alamat }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection