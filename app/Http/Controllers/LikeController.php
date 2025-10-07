<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // Toggle like/unlike pada post
    public function toggle($postId)
    {
        $userId = Auth::id();

        $like = Like::where('post_id', $postId)
                    ->where('user_id', $userId)
                    ->first();

        if ($like) {
            $like->delete(); // Jika sudah like → hapus (unlike)
            $message = 'Kamu membatalkan like.';
        } else {
            Like::create([
                'user_id' => $userId,
                'post_id' => $postId,
            ]);
            $message = 'Kamu menyukai post ini!';
        }

        return back()->with('success', $message);
    }
}
