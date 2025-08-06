@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Proyek</h2>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('projects.create') }}" class="btn btn-primary mb-3">+ Tambah Proyek</a>
    @endif

    <form method="GET" action="{{ route('projects.index') }}">
        <input type="text" name="search" placeholder="Cari ID atau Nama Proyek..." class="form-control mb-3" value="{{ request('search') }}">
    </form>

    <table class="table table-bordered striped-table">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Proyek</th>
                <th>Nama Proyek</th>
                <th>Status</th>
                <th>Keterangan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
                <tr>
                    <td>{{ $loop->iteration + ($projects->currentPage() - 1) * $projects->perPage() }}</td>
                    <td>{{ $project->id_proyek }}</td>
                    <td>{{ $project->nama_proyek }}</td>
                    <td>{{ $project->status }}</td>
                    <td>{{ $project->keterangan }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus proyek ini?')">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data proyek.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
