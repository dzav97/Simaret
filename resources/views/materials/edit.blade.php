@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header text-center">
            <h4 class="mb-0">Edit Material</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('materials.update', $material) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>Kode Material</label>
                    <input type="text" name="kode_material" class="form-control" value="{{ $material->kode_material }}" required>
                </div>
                <div class="mb-3">
                    <label>Nama Material</label>
                    <input type="text" name="nama_material" class="form-control" value="{{ $material->nama_material }}" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" class="form-control" min="0" value="{{ $material->jumlah_stok }}" required>
                </div>
                <div class="mb-3">
                    <label>Satuan</label>
                    <select name="satuan" class="form-select" required>
                        <option value="meter" {{ $material->satuan == 'meter' ? 'selected' : '' }}>Meter</option>
                        <option value="pcs" {{ $material->satuan == 'pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="batang" {{ $material->satuan == 'batang' ? 'selected' : '' }}>Batang</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control">{{ $material->keterangan }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
