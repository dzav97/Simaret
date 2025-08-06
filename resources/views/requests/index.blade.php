@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Permintaan Material</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('requests.create') }}" class="btn btn-primary mb-3">+ Ajukan Permintaan</a>

    <table class="table table-bordered striped-table">
        <thead>
            <tr>
                <th>ID Proyek</th>
                <th>Nama Proyek</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr>
                    <td>{{ $request->project->id_proyek }}</td>
                    <td>{{ $request->project->nama_proyek }}</td>
                    <td>{{ $request->tanggal_pengajuan }}</td>
                    <td>{{ $request->status }}</td>
                    <td>
                        <a href="{{ route('requests.show', $request->id) }}" class="btn btn-info btn-sm">Detail</a>

                        <form action="{{ route('requests.destroy', $request) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus permintaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada permintaan material.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $requests->links() }}
    </div>
</div>
@endsection
