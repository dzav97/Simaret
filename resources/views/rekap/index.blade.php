@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Rekap Material</h2>

    <!-- Filter Rentang Tanggal -->
    <form method="GET" action="{{ route('rekap.index') }}" class="form-inline mb-3">
        <input type="date" name="start_date" class="form-control mr-2" value="{{ request('start_date') }}">
        <input type="date" name="end_date" class="form-control mr-2" value="{{ request('end_date') }}">
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <!-- Searchbar -->
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari Proyek atau Material...">
    <a href="{{ route('rekap.export.pdf', request()->only(['start_date', 'end_date'])) }}" target="_blank" class="btn btn-danger mb-3">📄 Export PDF</a>

    @foreach ($materials as $projectId => $details)
        @php
            $project = $details->first()->materialRequest->project;
            $grouped = $details->groupBy('material_id');
        @endphp

        <div class="card mb-3 project-group">
            <div class="card-header">
                <strong>ID Proyek:</strong> {{ $project->id_proyek }} |
                <strong>Nama Proyek:</strong> {{ $project->nama_proyek }}
            </div>
            <div class="card-body">
                <table class="table table-bordered striped-table">
                    <thead>
                        <tr>
                            <th>Nama Material</th>
                            <th>Total Jumlah</th>
                            <th>Tanggal Diminta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grouped as $material_id => $items)
                            <tr>
                                <td>{{ $items->first()->material->nama_material ?? 'Material tidak ditemukan' }}</td>
                                <td>{{ $items->sum('jumlah') }}</td>
                                <td>{{ $items->min(fn($d) => $d->materialRequest->tanggal_pengajuan) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>

<script>
    // Live search
    document.getElementById('searchInput').addEventListener('keyup', function () {
        var value = this.value.toLowerCase();
        var cards = document.querySelectorAll('.project-group');
        cards.forEach(function (card) {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(value) ? '' : 'none';
        });
    });
</script>
@endsection
