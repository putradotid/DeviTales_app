@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex items-center mb-6">
            <h1 class="text-2xl font-bold mb-4">Daftar Artikel</h1>
            @auth
                @if (Auth::user()->role === 'author')
                    <a href="{{ route('post.create') }}" class="ml-auto bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Buat Artikel Baru</a>
                @endif
            @endauth
        </div>
        
        @foreach ($posts as $post)
        <div class="bg-white p-4 rounded-lg shadow mb-4">
            <h2 class="text-xl font-semibold text-indigo-600">
                <a href="{{ route('post.show', $post->id) }}">{{ $post->title }}</a>
            </h2>
            <p class="text-gray-700 mt-2">{{ Str::limit($post->content, 150) }}</p>
            <div class="text-sm text-gray-500 mt-2">
                Oleh <strong>{{ $post->user->name }}</strong> dalam 
                <span class="italic">{{ $post->category->name }}</span> 
                • {{ $post->created_at->diffForHumans() }}
            </div>
        </div>
        @endforeach
    </div>
@endsection
