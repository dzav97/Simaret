@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Material</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('materials.create') }}" class="btn btn-primary mb-3">+ Tambah Material</a>
    @endif

    <form method="GET" action="{{ route('materials.index') }}">
        <input type="text" name="search" placeholder="Cari nama material..." class="form-control mb-3" value="{{ request('search') }}">
    </form>

    <table class="table table-bordered striped-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Material</th>
                <th>Nama Material</th>
                <th>Jumlah Stok</th>
                <th>Satuan</th>
                <th>Keterangan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
                <tr>
                    <td>{{ $loop->iteration + ($materials->currentPage() - 1) * $materials->perPage() }}</td>
                    <td>{{ $material->kode_material }}</td>
                    <td>{{ $material->nama_material }}</td>
                    <td>{{ $material->jumlah_stok }}</td>
                    <td>{{ $material->satuan }}</td>
                    <td>{{ $material->keterangan }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('materials.edit', $material) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('materials.destroy', $material) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus material ini?')">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data material.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $materials->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
