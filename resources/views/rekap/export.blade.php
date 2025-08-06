<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Material PDF</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        .project-title { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h3>Rekap Permintaan Material</h3>

    @foreach ($materials as $projectId => $details)
        @php
            $project = $details->first()->materialRequest->project;
            $grouped = $details->groupBy('material_id');
        @endphp

        <div class="project-title">
            ID Proyek: {{ $project->id_proyek }} |
            Nama Proyek: {{ $project->nama_proyek }}
        </div>

        <table>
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
                        <td>{{ $items->first()->material->nama_material ?? '-' }}</td>
                        <td>{{ $items->sum('jumlah') }}</td>
                        <td>{{ $items->min(fn($d) => $d->materialRequest->tanggal_pengajuan) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
