@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header text-center">
            <h4 class="mb-0">Ajukan Permintaan Material</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('requests.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Tanggal Pengajuan</label>
                    <input type="date" name="tanggal_pengajuan" class="form-control" required>
                </div>

                {{-- Pilih Proyek --}}
                <div class="mb-3">
                    <label>ID Proyek</label>
                    <div class="input-group">
                        <input type="hidden" name="project_id" id="project_id">
                        <input type="text" id="id_proyek_display" class="form-control" readonly placeholder="Klik tombol pilih">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#modalProyek">Pilih</button>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Nama Proyek</label>
                    <input type="text" id="nama_proyek_display" class="form-control" readonly>
                </div>

                {{-- Material Dinamis --}}
                <div class="mb-3">
                    <label>Material Diminta</label>
                    <table class="table" id="material_table">
                        <thead>
                            <tr>
                                <th>Material</th>
                                <th>Jumlah</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="material_body">
                            <tr>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="materials[0][id]" class="material_id">
                                        <input type="text" class="form-control material_name" readonly placeholder="Klik tombol pilih">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" onclick="openMaterialModal(this)">🔍</button>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="number" name="materials[0][jumlah]" class="form-control" min="1" required></td>
                                <td><button type="button" class="btn btn-danger" onclick="removeMaterialRow(this)">🗑️</button></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-warning" onclick="addMaterialRow()">+ Add</button>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
            </form>
         </div>
    </div>
</div>

{{-- Modal Proyek --}}
<div class="modal fade" id="modalProyek" tabindex="-1" role="dialog" aria-labelledby="modalProyekLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Proyek</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="GET" action="{{ route('requests.create') }}">
                    <input type="text" name="search" class="form-control mb-3" placeholder="Cari Proyek..." value="{{ request('search') }}">
                </form>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr><th>ID Proyek</th><th>Nama Proyek</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                        <tr>
                            <td>{{ $project->id_proyek }}</td>
                            <td>{{ $project->nama_proyek }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary"
                                    onclick="selectProject('{{ $project->id }}', '{{ addslashes($project->id_proyek) }}', '{{ addslashes($project->nama_proyek) }}')"
                                    data-dismiss="modal">
                                    Pilih
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Material --}}
<div class="modal fade" id="modalMaterial" tabindex="-1" role="dialog" aria-labelledby="modalMaterialLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Material</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="searchMaterialForm">
                    <input type="text" name="search_material" class="form-control mb-3" placeholder="Cari material..." value="{{ request('search_material') }}">
                </form>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr><th>Nama Material</th><th>Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($materials as $material)
                        <tr>
                            <td>{{ $material->kode_material }}</td>
                            <td>{{ $material->jumlah_stok }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" onclick="chooseMaterial('{{ $material->id }}', '{{ $material->kode_material }}')" data-dismiss="modal">Pilih</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Script --}}
<script>
    let materialIndex = 1;
    let currentMaterialInput = null;

    function selectProject(id, id_proyek, nama_proyek) {
        document.getElementById('project_id').value = id;
        document.getElementById('id_proyek_display').value = id_proyek;
        document.getElementById('nama_proyek_display').value = nama_proyek;
    }

    function openMaterialModal(button) {
        currentMaterialInput = button.closest('tr');
        $('#modalMaterial').modal('show');
    }

    function chooseMaterial(id, name) {
        const row = currentMaterialInput;
        row.querySelector('.material_id').value = id;
        row.querySelector('.material_name').value = name;
    }

    function addMaterialRow() {
        const tbody = document.getElementById('material_body');
        const newRow = document.createElement('tr');

        newRow.innerHTML = `
            <td>
                <div class="input-group">
                    <input type="hidden" name="materials[${materialIndex}][id]" class="material_id">
                    <input type="text" class="form-control material_name" readonly placeholder="Klik tombol pilih">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-secondary" onclick="openMaterialModal(this)">🔍</button>
                    </div>
                </div>
            </td>
            <td><input type="number" name="materials[${materialIndex}][jumlah]" class="form-control" min="1" required></td>
            <td><button type="button" class="btn btn-danger" onclick="removeMaterialRow(this)">🗑️</button></td>
        `;

        tbody.appendChild(newRow);
        materialIndex++;
    }

    function removeMaterialRow(button) {
        const row = button.closest('tr');
        row.remove();
    }
</script>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const url = new URL(window.location.href);

        if (url.searchParams.has('search') || url.searchParams.has('page_project')) {
            $('#modalProyek').modal('show');
        }

        if (url.searchParams.has('search_material') || url.searchParams.has('page_material')) {
            $('#modalMaterial').modal('show');
        }
    });
</script>

