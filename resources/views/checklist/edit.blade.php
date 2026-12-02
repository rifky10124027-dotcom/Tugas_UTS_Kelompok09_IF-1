@extends('layouts.app')

@section('title', 'Edit Item Checklist')

@section('content')
<h4 class="mb-3">Edit Item Checklist</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('checklist.update', $checklist) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Item</label>
                <input type="text" name="item" value="{{ old('item', $checklist->item) }}"
                       class="form-control @error('item') is-invalid @enderror">
                @error('item')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kegiatan.show', $checklist->kegiatan_id) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection