@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="card-title">{{ $post->title }}</h2>
            <p class="text-muted">
                ✍️ {{ $post->user->name }} · {{ $post->category->name ?? 'Umum' }} · 
                {{ $post->created_at->diffForHumans() }}
            </p>
            <hr>
            <div class="fs-5">{!! nl2br(e($post->body)) !!}</div>
        </div>
        <div class="card-footer">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Kembali</a>
            @can('update', $post)
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
            @endcan
            @can('delete', $post)
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endsection
