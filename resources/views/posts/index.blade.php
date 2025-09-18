@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📚 Semua Post</h2>

    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-primary mb-4">+ Tambah Post</a>
    @endauth

    <form method="GET" action="{{ route('posts.index') }}" class="mb-4">
        <select name="category" onchange="this.form.submit()" class="form-select w-auto d-inline">
            <option value="">-- Semua Kategori --</option>
            @foreach(\App\Models\Category::all() as $cat)
                <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug?'selected':'' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="row">
        @forelse($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('posts.show', $post) }}" class="text-decoration-none">
                                {{ $post->title }}
                            </a>
                        </h5>
                        <p class="card-text text-muted small">
                            {{ $post->user->name }} · {{ $post->category->name ?? 'Umum' }}
                        </p>
                        <p class="card-text">{{ Str::limit($post->excerpt, 120) }}</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                        <div>
                            @can('update', $post)
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                            @endcan
                            @can('delete', $post)
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada post.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
