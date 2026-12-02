@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')
<h4 class="mb-3">Edit Kegiatan</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('kegiatan.form')
        </form>
    </div>
</div>
@endsection