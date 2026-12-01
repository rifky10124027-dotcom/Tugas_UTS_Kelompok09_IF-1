@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<h4>Selamat datang, {{ auth()->user()->name }}</h4>
@endsection