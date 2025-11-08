@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Daftar Aktivitas</h2>

    <a href="{{ route('aktivitas.create') }}" class="btn btn-primary mb-3">+ Tambah Aktivitas</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Aktivitas</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d.m.y') }}</td>
                    <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>
                    <td>
                        <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
