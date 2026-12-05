@extends('app')

@section('title', 'Edit Kategori Alat')

@section('content')
    <h1>Edit Kategori Alat</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        @include('categories._fields')

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('categories.index') }}">Batal</a>
    </form>
@endsection
