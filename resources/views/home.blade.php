@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<h4 class="mb-3">Selamat datang, {{ auth()->user()->name }}</h4>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="fs-2 fw-bold">{{ $jumlahHariIni }}</div>
                <div class="text-muted">Kegiatan hari ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="fs-2 fw-bold">{{ $jumlahProses }}</div>
                <div class="text-muted">Sedang diproses</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="fs-2 fw-bold">{{ $jumlahSelesai }}</div>
                <div class="text-muted">Selesai</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="fs-2 fw-bold">{{ $jumlahKategori }}</div>
                <div class="text-muted">Kategori</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Kegiatan hari ini ({{ now()->format('d-m-Y') }})</span>
        <a href="{{ route('kegiatan.create') }}" class="btn btn-sm btn-primary">Tambah Kegiatan</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($kegiatanHariIni as $kegiatan)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-decoration-none">
                        {{ $kegiatan->judul }}
                    </a>
                    <div class="small text-muted">
                        {{ $kegiatan->jam_mulai ? substr($kegiatan->jam_mulai, 0, 5) : '-' }}
                        @if ($kegiatan->kategori)
                            <span class="badge" style="background-color: {{ $kegiatan->kategori->warna }}">
                                {{ $kegiatan->kategori->nama }}
                            </span>
                        @endif
                    </div>
                </div>
                <span class="badge text-bg-secondary">{{ ucfirst($kegiatan->status) }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Tidak ada kegiatan hari ini.</li>
        @endforelse
    </ul>
</div>
@endsection