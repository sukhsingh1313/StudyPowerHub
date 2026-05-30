<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Note $note)
    {
        $like = $note->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            $status = 'unliked';
        } else {
            $note->likes()->create([
                'user_id' => auth()->id()
            ]);
            $status = 'liked';
        }

        // Check if request is AJAX (for future AlpineJS/Axios integration)
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status' => $status,
                'likes_count' => $note->likes()->count()
            ]);
        }

        return back();
    }
}
