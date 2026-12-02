@extends('layouts.app')

@section('title', 'Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Kegiatan</h4>
    <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">Tambah Kegiatan</a>
</div>

<div class="card shadow-sm">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kegiatans as $kegiatan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kegiatan->judul }}</td>
                    <td>
                        @if ($kegiatan->kategori)
                            <span class="badge" style="background-color: {{ $kegiatan->kategori->warna }}">
                                {{ $kegiatan->kategori->nama }}
                            </span>
                        @else
                            <span class="text-muted">Tanpa kategori</span>
                        @endif
                    </td>
                    <td>{{ $kegiatan->tanggal->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($kegiatan->status) }}</td>
                    <td>
                        <a href="{{ route('kegiatan.show', $kegiatan) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada kegiatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection