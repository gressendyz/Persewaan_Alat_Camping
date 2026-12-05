@extends('app')

@section('title', 'Kategori Alat')

@section('content')
    <h1>Kategori Alat</h1>

    <ul>
        @forelse ($categories as $category)
            <li>
                <strong>{{ $category->name }}</strong>
                @if ($category->description)
                    <p>{{ $category->description }}</p>
                @endif
            </li>
        @empty
            <li>Belum ada kategori aktif.</li>
        @endforelse
    </ul>

    {{ $categories->links() }}

    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
@endsection
