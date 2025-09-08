@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Kategori</h1>

<form method="POST" action="{{ route('categories.update',$category) }}" class="space-y-4">
  @csrf @method('PUT')
  <div>
    <label class="block">Nama Kategori</label>
    <input type="text" name="name" value="{{ old('name',$category->name) }}" class="w-full border rounded p-2">
    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
