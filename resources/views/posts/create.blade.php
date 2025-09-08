@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Buat Post Baru</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        @include('posts.form')
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
