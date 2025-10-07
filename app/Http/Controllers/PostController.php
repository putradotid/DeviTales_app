<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // Menampilkan semua post (halaman utama)
    public function index()
    {
        $posts = Post::with('user', 'category')->latest()->get();
        $categories = Category::all();
        return view('posts.index', compact('posts', 'categories'));
    }

    // Menampilkan satu post berdasarkan ID
    public function show($id)
    {
        $post = Post::with(['user', 'comments.user', 'likes'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    // Menampilkan form untuk membuat post baru
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    // Menyimpan post baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('home')->with('success', 'Artikel berhasil diposting!');
    }

    // Menampilkan form edit post
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    // Update post
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->only('title', 'content', 'category_id'));

        return redirect()->route('home')->with('success', 'Artikel berhasil diperbarui!');
    }

    // Hapus post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('home')->with('success', 'Artikel berhasil dihapus!');
    }
}
