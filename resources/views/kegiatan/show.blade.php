@extends('layouts.app')

@section('title', $kegiatan->judul)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>{{ $kegiatan->judul }}</h4>
    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Kategori:</strong>
            @if ($kegiatan->kategori)
                <span class="badge" style="background-color: {{ $kegiatan->kategori->warna }}">{{ $kegiatan->kategori->nama }}</span>
            @else
                <span class="text-muted">Tanpa kategori</span>
            @endif
        </p>
        <p class="mb-1"><strong>Tanggal:</strong> {{ $kegiatan->tanggal->format('d-m-Y') }}</p>
        <p class="mb-1"><strong>Waktu:</strong>
            {{ $kegiatan->jam_mulai ? substr($kegiatan->jam_mulai, 0, 5) : '-' }}
            sampai
            {{ $kegiatan->jam_selesai ? substr($kegiatan->jam_selesai, 0, 5) : '-' }}
        </p>
        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($kegiatan->status) }}</p>
        <p class="mb-0"><strong>Deskripsi:</strong> {{ $kegiatan->deskripsi ?: '-' }}</p>
    </div>
</div>

@include('checklist.section')
@include('catatan.section')

@endsection