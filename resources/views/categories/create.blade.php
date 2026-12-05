@extends('app')

@section('title', 'Tambah Kategori Alat')

@section('content')
    <h1>Tambah Kategori Alat</h1>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    @include('categories._fields')

    <button type="submit">Simpan</button>
    <a href="{{ route('categories.index') }}">Batal</a>
</form>
    @endsection
