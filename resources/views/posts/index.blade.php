@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Semua Post</h2>

    {{-- Tombol tambah hanya untuk user login --}}
    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">+ Tambah Post</a>
    @endauth

    {{-- Filter kategori --}}
    <form method="GET" action="{{ route('posts.index') }}" class="mb-4">
        <select name="category" onchange="this.form.submit()" class="form-select" style="width:auto;">
            <option value="">-- Semua Kategori --</option>
            @foreach(\App\Models\Category::all() as $cat)
                <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug?'selected':'' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </form>

    {{-- List post --}}
    @forelse($posts as $post)
        <div class="mb-4 border-bottom pb-2">
            <h4>
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h4>
            <small>
                {{ $post->user->name }} · {{ $post->category->name ?? 'Umum' }} · {{ $post->created_at->diffForHumans() }}
            </small>
            <p>{{ $post->excerpt }}</p>

            {{-- Tombol edit & hapus untuk author / admin --}}
            @can('update', $post)
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
            @endcan
            @can('delete', $post)
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            @endcan
        </div>
    @empty
        <p>Tidak ada post.</p>
    @endforelse

    <div>
        {{ $posts->links() }}
    </div>
</div>
@endsection
