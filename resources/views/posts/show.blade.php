@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Postingan --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-indigo-600 mb-2">{{ $post->title }}</h1>
        <p class="text-gray-500 text-sm">
        Oleh {{ $post->user->name }} • {{ $post->created_at->format('d M Y') }} 
        • Kategori: <strong>{{ $post->category->name }}</strong>
    </p>

    <div class="mt-4 text-gray-800 leading-relaxed">
        {{ $post->content }}
    </div>

    <div class="mt-4 flex items-center space-x-3">
        @auth
            <form action="{{ route('like.toggle', $post->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-600">
                    ❤️ {{ $post->likes->count() }} Suka
                </button>
            </form>
        @else
        <p class="text-gray-500">Login untuk menyukai postingan ini.</p>
        @endauth
    </div>
</div>

{{-- Komentar --}}
<div class="mt-8">
    <h2 class="text-xl font-semibold mb-4">Komentar ({{ $post->comments->count() }})</h2>
    
    @foreach ($post->comments as $comment)
        <div class="bg-gray-100 p-3 rounded mb-2">
            <p class="text-gray-800">{{ $comment->content }}</p>
            <small class="text-gray-500">Oleh {{ $comment->user->name }} • {{ $comment->created_at->diffForHumans() }}</small>
        </div>
    @endforeach
    
    @auth
        <form action="{{ route('comment.store', $post->id) }}" method="POST" class="mt-4">
            @csrf
            <textarea name="content" rows="3" class="w-full border rounded p-2" placeholder="Tulis komentar..."></textarea>
            <button type="submit" class="mt-2 bg-indigo-500 text-white px-4 py-1 rounded hover:bg-indigo-600">Kirim</button>
        </form>
        @else
        <p class="text-gray-500 mt-4 text-center">Login untuk mengirim komentar.</p>
        @endauth
    </div>
</div>
@endsection
    