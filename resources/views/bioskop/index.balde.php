@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Bioskop</h5>
        <a href="{{ route('bioskop.create') }}" class="btn btn-primary btn-sm">+ Tambah Bioskop</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi Mall</th>
                    <th>Kota</th>
                    <th>Jumlah Studio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bioskops as $index => $bioskop)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $bioskop->kode_bioskop }}</strong></td>
                    <td>{{ $bioskop->nama_bioskop }}</td>
                    <td>{{ $bioskop->lokasi_mall }}</td>
                    <td>{{ $bioskop->kota }}</td>
                    <td><span class="badge bg-info text-dark">{{ $bioskop->jumlah_studio }} Studio</span></td>
                    <td>
                        <a href="{{ route('bioskop.edit', $bioskop->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('bioskop.destroy', $bioskop->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus bioskop ini? Semua jadwal film di bioskop ini juga akan terhapus!')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data Bioskop.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection