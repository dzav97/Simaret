@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header text-center">
            <h4 class="mb-0">Tambah Material Baru</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('materials.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Kode Material</label>
                    <input type="text" name="kode_material" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nama Material</label>
                    <input type="text" name="nama_material" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" class="form-control" min="0" required>
                </div>
                <div class="mb-3">
                    <label>Satuan</label>
                    <select name="satuan" class="form-select" required>
                        <option value="meter">Meter</option>
                        <option value="pcs">Pcs</option>
                        <option value="batang">Batang</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
