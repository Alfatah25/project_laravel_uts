@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mahasiswa</h5>
        <div>
            <a href="{{ route('mahasiswa.trash') }}" class="btn btn-outline-danger btn-sm me-1">Trash (Data Terhapus)</a>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">+ Tambah Mahasiswa</a>
        </div>
    </div>
    <div class="card-body">
        <!-- Form Pencarian & Filter Prodi -->
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="keyword" value="{{ $keyword ?? '' }}" class="form-control" placeholder="Cari NIM atau Nama Mahasiswa...">
            </div>
            <div class="col-md-4">
                <select name="prodi_id" class="form-select">
                    <option value="">-- Semua Program Studi --</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id }}" {{ ($prodi_id ?? '') == $prodi->id ? 'selected' : '' }}>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary">Filter / Cari</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Program Studi</th>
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
                    @forelse($mahasiswas as $index => $mhs)
                    <tr>
                        <td>{{ $mahasiswas->firstItem() + $index }}</td>
                        <td><strong>{{ $mhs->nim }}</strong></td>
                        <td>{{ $mhs->nama_lengkap }}</td>
                        <td><span class="badge bg-info text-dark">{{ $mhs->prodi->nama_prodi ?? 'Belum Dipilih' }}</span></td>
                        <td>{{ $mhs->jenis_kelamin }}</td>
                        <td>{{ $mhs->tempat_lahir }}, {{ $mhs->tanggal_lahir }}</td>
                        <td>{{ $mhs->no_hp }}</td>
                        <td>{{ $mhs->email }}</td>
                        <td>{{ $mhs->angkatan }}</td>
                        <td>{{ $mhs->alamat }}</td>
                        <td>
                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Pindahkan data ke Trash?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted">Data mahasiswa tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Navigasi Pagination -->
        <div class="mt-3">
            {{ $mahasiswas->links() }}
        </div>
    </div>
</div>
@endsection