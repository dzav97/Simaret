requests/show

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Permintaan</h2>

    {{-- Informasi Umum --}}
    <div class="mb-3">
        <strong>Tanggal:</strong> {{ $requestMaterial->tanggal_pengajuan }}<br>
        <strong>ID Proyek:</strong> {{ $requestMaterial->project->id_proyek }}<br>
        <strong>Nama Proyek:</strong> {{ $requestMaterial->project->nama_proyek }}<br>
        <strong>Requester:</strong> {{ $requestMaterial->user->name }}<br>
        <strong>Keterangan:</strong> {{ $requestMaterial->keterangan ?? '-' }}<br>
    </div>

    {{-- Status Permintaan (List Sederhana) --}}
    @php
        $statuses = ['Pengajuan', 'Ditunda', 'Ditolak', 'Proses', 'Selesai'];
    @endphp

    <div class="card mb-3 p-4">
        <h5>Status Permintaan</h5>
        <ul class="list-group">
            @foreach($statuses as $status)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $status }}

                    {{-- Status Aktif --}}
                    @if ($requestMaterial->status === $status)
                        <span class="badge bg-success">Aktif</span>
                        @if ($requestMaterial->catatan)
                            <div class="small text-muted mt-1">{{ $requestMaterial->catatan }}</div>
                        @endif
                    @endif

                    {{-- Admin Bisa Ubah --}}
                    @if (auth()->user()->role === 'admin' && $requestMaterial->status !== $status)
                        <form action="{{ route('requests.update', $requestMaterial->id) }}" method="POST" class="ms-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input type="hidden" name="catatan" value="{{ $requestMaterial->catatan }}">
                            <button class="btn btn-sm btn-outline-primary">Set</button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>


    {{-- Tabel Daftar Material --}}
    <div class="card p-3 mb-4">
        <h5>Daftar Material Diminta</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Material</th>
                    <th>Nama Material</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requestMaterial->details as $i => $detail)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $detail->material->kode_material }}</td>
                    <td>{{ $detail->material->nama_material }}</td>
                    <td>{{ $detail->jumlah }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
