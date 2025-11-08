@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail & Edit Aktivitas</h3>

    <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Aktivitas</label>
            <input type="text" name="nama_aktivitas" class="form-control" value="{{ $aktivitas->nama_aktivitas }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ $aktivitas->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $aktivitas->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}>Belum Selesai</option>
                <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
