@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Tulis Artikel Baru</h1>
    
    <form action="{{ route('post.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
    
        <div class="mb-4">
            <label class="block font-semibold mb-1">Judul</label>
            <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title') }}">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    
        <div class="mb-4">
            <label class="block font-semibold mb-1">Kategori</label>
            <select name="category_id" class="w-full border rounded p-2">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    
        <div class="mb-4">
            <label class="block font-semibold mb-1">Konten</label>
            <textarea name="content" rows="6" class="w-full border rounded p-2">{{ old('content') }}</textarea>
            @error('content') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Publikasikan</button>
    </form>
</div>
@endsection
