@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Kategori</h1>

    <ul class="bg-white rounded shadow divide-y">
        @foreach ($categories as $category)
            <li class="p-3 hover:bg-gray-50">{{ $category->name }}</li>
        @endforeach
    </ul>
</div>
@endsection
