@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
<h4 class="mb-3">Tambah Kegiatan</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('kegiatan.store') }}" method="POST">
            @csrf
            @include('kegiatan.form')
        </form>
    </div>
</div>
@endsection