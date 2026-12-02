@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-danger">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Trash - Data Mahasiswa Terhapus Sementara</h5>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-light btn-sm">Kembali ke Daftar Aktif</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Program Studi</th>
                    <th>Waktu Dihapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama_lengkap }}</td>
                    <td>{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                    <td>{{ $mhs->deleted_at }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.restore', $mhs->id) }}" class="btn btn-success btn-sm">Restore</a>
                        <form action="{{ route('mahasiswa.forceDelete', $mhs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen dari database? Data tidak bisa dikembalikan!')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Keranjang sampah (Trash) kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $mahasiswas->links() }}
    </div>
</div>
@endsection