@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $post->title }}</h2>
    <small>
        {{ $post->user->name }} · {{ $post->category->name ?? 'Umum' }} · {{ $post->created_at->diffForHumans() }}
    </small>
    <hr>
    <div>{!! nl2br(e($post->body)) !!}</div>

    <div class="mt-3">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Kembali</a>

        @can('update', $post)
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
        @endcan
        @can('delete', $post)
            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        @endcan
    </div>
</div>
@endsection
