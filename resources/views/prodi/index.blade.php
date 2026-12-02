@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Program Studi</h5>
        <a href="{{ route('prodi.create') }}" class="btn btn-primary btn-sm">+ Tambah Prodi</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Prodi</th>
                    <th>Fakultas</th>
                    <th>Jenjang</th>
                    <th>Akreditasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prodis as $index => $prodi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $prodi->kode_prodi }}</strong></td>
                    <td>{{ $prodi->nama_prodi }}</td>
                    <td>{{ $prodi->fakultas }}</td>
                    <td><span class="badge bg-info text-dark">{{ $prodi->jenjang }}</span></td>
                    <td>{{ $prodi->akreditasi }}</td>
                    <td>
                        <a href="{{ route('prodi.edit', $prodi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('prodi.destroy', $prodi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus prodi ini? Semua mahasiswa di prodi ini juga akan terhapus!')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data Program Studi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection 