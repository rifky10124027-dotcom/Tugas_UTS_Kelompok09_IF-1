@extends('layouts.app')

@section('title', 'Edit Catatan')

@section('content')
<h4 class="mb-3">Edit Catatan</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('catatan.update', $catatan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Isi Catatan</label>
                <textarea name="isi" rows="4"
                          class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $catatan->isi) }}</textarea>
                @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kegiatan.show', $catatan->kegiatan_id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection