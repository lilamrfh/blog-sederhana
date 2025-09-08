@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Kategori</h1>

<a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">+ Tambah Kategori</a>

<table class="w-full mt-4 border">
  <thead class="bg-gray-100">
    <tr>
      <th class="p-2 border">#</th>
      <th class="p-2 border">Nama</th>
      <th class="p-2 border">Slug</th>
      <th class="p-2 border">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $cat)
    <tr>
      <td class="p-2 border">{{ $loop->iteration }}</td>
      <td class="p-2 border">{{ $cat->name }}</td>
      <td class="p-2 border">{{ $cat->slug }}</td>
      <td class="p-2 border">
        <a href="{{ route('categories.edit',$cat) }}" class="underline">Edit</a>
        <form class="inline" action="{{ route('categories.destroy',$cat) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori?')">
          @csrf @method('DELETE')
          <button class="underline text-red-600">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">
  {{ $categories->links() }}
</div>
@endsection
