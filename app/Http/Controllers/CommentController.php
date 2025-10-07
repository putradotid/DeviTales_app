<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Simpan komentar baru
    public function store(Request $request, $postId)
    {
        $request->validate(['content' => 'required|string']);

        Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'post_id' => $postId,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }

    // Hapus komentar (opsional)
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        if ($comment->user_id === Auth::id()) {
            $comment->delete();
            return back()->with('success', 'Komentar berhasil dihapus!');
        }

        return back()->with('error', 'Tidak diizinkan menghapus komentar ini!');
    }
}
